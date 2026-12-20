<?php

namespace App\Services\Checkout;

use App\Enums\UserRole;
use App\Models\ProductVariant;
use App\Models\User;
use App\Services\Cart\SessionCart;
use Illuminate\Support\Collection;

class CheckoutService
{
    public function __construct(
        private SessionCart $cart,
        private ShippingCalculator $shippingCalculator,
        private TaxCalculator $taxCalculator,
    ) {}

    public function isEmpty(): bool
    {
        return $this->cart->itemCount() === 0;
    }

    public function blockingIssue(): ?string
    {
        foreach ($this->cart->lines() as $line) {
            $variant = $line['variant'];
            $product = $variant->product;

            if (! $variant->is_active || $product === null || ! $product->is_active) {
                return 'One or more items in your cart are no longer available. Update your cart before checkout.';
            }

            if ($line['quantity'] > $variant->stock_quantity) {
                return "Only {$variant->stock_quantity} in stock for {$line['product_name']} ({$line['color']} · {$line['size']}). Update your cart before checkout.";
            }
        }

        return null;
    }

    public function ownerUserId(?User $user): ?int
    {
        if ($user === null || $user->role !== UserRole::Customer) {
            return null;
        }

        return $user->id;
    }

    public function quote(): CheckoutQuote
    {
        return $this->quoteFromLines($this->cart->lines());
    }

    /**
     * @param  Collection<int, ProductVariant>  $variants
     * @param  array<int, int>  $quantities
     */
    public function quoteFromVariants(Collection $variants, array $quantities): CheckoutQuote
    {
        $lines = $variants
            ->map(function (ProductVariant $variant) use ($quantities): array {
                $quantity = $quantities[$variant->id];
                $unitPrice = round($variant->effectivePrice(), 2);

                return [
                    'variant' => $variant,
                    'product_name' => $variant->product->name,
                    'color' => $variant->color?->name ?? '',
                    'size' => $variant->size?->name ?? '',
                    'sku' => $variant->sku,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'line_total' => round($unitPrice * $quantity, 2),
                ];
            })
            ->values();

        return $this->quoteFromLines($lines);
    }

    /**
     * @param  Collection<int, array{
     *     variant: ProductVariant,
     *     product_name: string,
     *     color: string,
     *     size: string,
     *     sku: string,
     *     quantity: int,
     *     unit_price: float,
     *     line_total: float
     * }>  $lines
     */
    private function quoteFromLines(Collection $lines): CheckoutQuote
    {
        $subtotal = round((float) $lines->sum('line_total'), 2);
        $shippingCost = $this->shippingCalculator->forSubtotal($subtotal);
        $taxCost = $this->taxCalculator->forSubtotal($subtotal);

        return new CheckoutQuote(
            lines: $lines,
            subtotal: $subtotal,
            shippingCost: $shippingCost,
            taxCost: $taxCost,
            total: round($subtotal + $shippingCost + $taxCost, 2),
            currency: ShippingCalculator::CURRENCY,
        );
    }
}
