<?php

namespace App\Services\Checkout;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\SimulatedPaymentMethod;
use App\Enums\UserRole;
use App\Exceptions\CheckoutException;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductVariant;
use App\Services\Cart\SessionCart;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

class PlaceOrderService
{
    public function __construct(
        private SessionCart $cart,
        private CheckoutService $checkout,
        private SimulatedPaymentGateway $payments,
    ) {}

    /**
     * @param  array{
     *     customer_name: string,
     *     customer_email: string,
     *     shipping_name: string,
     *     shipping_phone: string,
     *     shipping_address_line: string,
     *     shipping_city: string,
     *     shipping_postal_code: string,
     *     shipping_country: string,
     *     payment_method: SimulatedPaymentMethod,
     *     placement_key: string
     * }  $payload
     */
    public function place(Request $request, array $payload): Order
    {
        $user = $request->user();

        if ($user !== null && $user->role !== UserRole::Customer) {
            abort(403, 'Customer access required.');
        }

        $sessionKey = $payload['placement_key'];
        $existing = Order::query()->where('placement_key', $sessionKey)->first();

        if ($existing !== null) {
            $this->assertSessionMayReuse($request, $existing);

            return $existing;
        }

        $activeKey = $request->session()->get(CheckoutSession::PLACEMENT_KEY);

        if (! is_string($activeKey) || ! hash_equals($activeKey, $sessionKey)) {
            throw new CheckoutException('Your checkout session expired. Review your order and try again.');
        }

        try {
            $order = DB::transaction(function () use ($request, $payload, $sessionKey, $user): Order {
                $quantities = $this->cart->quantities();

                if ($quantities === []) {
                    throw new CheckoutException('Your cart is empty. Add items before checkout.');
                }

                $ids = array_keys($quantities);
                sort($ids);

                $variants = ProductVariant::query()
                    ->with(['product', 'size', 'color'])
                    ->whereIn('id', $ids)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                if ($variants->count() !== count($ids)) {
                    throw new CheckoutException('One or more items in your cart are no longer available. Update your cart before checkout.');
                }

                foreach ($ids as $id) {
                    $variant = $variants->get($id);
                    $product = $variant->product;
                    $quantity = $quantities[$id];

                    if ($product === null || ! $variant->is_active || ! $product->is_active) {
                        throw new CheckoutException('One or more items in your cart are no longer available. Update your cart before checkout.');
                    }

                    if ($quantity < 1 || $quantity > $variant->stock_quantity) {
                        throw new CheckoutException("Only {$variant->stock_quantity} in stock for {$product->name}. Update your cart before checkout.");
                    }
                }

                $quote = $this->checkout->quoteFromVariants($variants, $quantities);
                $expectedFingerprint = $request->session()->get(CheckoutSession::QUOTE_FINGERPRINT);

                if (! is_string($expectedFingerprint) || ! hash_equals($expectedFingerprint, $quote->fingerprint())) {
                    throw new CheckoutException('Prices or availability changed. Review your order and try again.');
                }

                $this->payments->charge($payload['payment_method'], $quote->total);

                $order = Order::query()->create([
                    'user_id' => $this->checkout->ownerUserId($user),
                    'reference' => $this->uniqueReference(),
                    'placement_key' => $sessionKey,
                    'status' => OrderStatus::Paid,
                    'payment_status' => PaymentStatus::Paid,
                    'currency' => $quote->currency,
                    'subtotal' => $quote->subtotal,
                    'shipping_cost' => $quote->shippingCost,
                    'total' => $quote->total,
                    'customer_name' => $payload['customer_name'],
                    'customer_email' => $payload['customer_email'],
                    'shipping_name' => $payload['shipping_name'],
                    'shipping_phone' => $payload['shipping_phone'],
                    'shipping_address_line' => $payload['shipping_address_line'],
                    'shipping_city' => $payload['shipping_city'],
                    'shipping_postal_code' => $payload['shipping_postal_code'],
                    'shipping_country' => $payload['shipping_country'],
                ]);

                foreach ($quote->lines as $line) {
                    OrderItem::query()->create([
                        'order_id' => $order->id,
                        'product_id' => $line['variant']->product_id,
                        'product_variant_id' => $line['variant']->id,
                        'product_name' => $line['product_name'],
                        'size_name' => $line['size'],
                        'color_name' => $line['color'],
                        'sku' => $line['sku'],
                        'unit_price' => $line['unit_price'],
                        'quantity' => $line['quantity'],
                        'line_total' => $line['line_total'],
                    ]);
                }

                foreach ($ids as $id) {
                    $quantity = $quantities[$id];
                    $updated = ProductVariant::query()
                        ->whereKey($id)
                        ->where('stock_quantity', '>=', $quantity)
                        ->decrement('stock_quantity', $quantity);

                    if ($updated !== 1) {
                        throw new CheckoutException('Stock changed. Update your cart and try again.');
                    }
                }

                return $order;
            });
        } catch (CheckoutException $exception) {
            throw $exception;
        } catch (UniqueConstraintViolationException $exception) {
            $existing = Order::query()->where('placement_key', $sessionKey)->first();

            if ($existing !== null) {
                $this->assertSessionMayReuse($request, $existing);

                return $existing;
            }

            report($exception);

            throw new CheckoutException('Unable to complete your order. Please try again.');
        } catch (Throwable $exception) {
            report($exception);

            throw new CheckoutException('Unable to complete your order. Please try again.');
        }

        $this->cart->clear();
        $request->session()->put(CheckoutSession::CONFIRMED_ORDER_ID, $order->id);
        $request->session()->forget([
            CheckoutSession::PLACEMENT_KEY,
            CheckoutSession::QUOTE_FINGERPRINT,
        ]);

        return $order;
    }

    public function canViewConfirmation(Request $request, Order $order): bool
    {
        $user = $request->user();

        if ($user !== null) {
            return $user->role === UserRole::Customer
                && $order->user_id !== null
                && (int) $order->user_id === (int) $user->id;
        }

        $confirmedId = $request->session()->get(CheckoutSession::CONFIRMED_ORDER_ID);

        return $confirmedId !== null && (int) $confirmedId === (int) $order->id;
    }

    private function assertSessionMayReuse(Request $request, Order $order): void
    {
        $user = $request->user();

        if (
            $user !== null
            && $user->role === UserRole::Customer
            && $order->user_id !== null
            && (int) $order->user_id === (int) $user->id
        ) {
            return;
        }

        $sessionKey = $request->session()->get(CheckoutSession::PLACEMENT_KEY);
        $confirmedId = $request->session()->get(CheckoutSession::CONFIRMED_ORDER_ID);

        $ownsKey = is_string($sessionKey) && hash_equals($order->placement_key, $sessionKey);
        $ownsConfirmation = $confirmedId !== null && (int) $confirmedId === (int) $order->id;

        if ($ownsKey || $ownsConfirmation) {
            return;
        }

        abort(403);
    }

    private function uniqueReference(): string
    {
        do {
            $reference = 'VEL-'.now()->format('Ymd').'-'.Str::upper(Str::random(8));
        } while (Order::query()->where('reference', $reference)->exists());

        return $reference;
    }
}
