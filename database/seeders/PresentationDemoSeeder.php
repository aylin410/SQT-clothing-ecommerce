<?php

namespace Database\Seeders;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\ShipmentStatus;
use App\Enums\UserRole;
use App\Models\ContactMessage;
use App\Models\ContactMessageReply;
use App\Models\CustomerAddress;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductVariant;
use App\Models\ShipmentEvent;
use App\Models\User;
use App\Services\Admin\OrderFulfillment;
use App\Services\Checkout\ShippingCalculator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Additive presentation data. Safe to rerun: demo emails, placement keys, and
 * message subjects are unique keys. Existing records and stock are left alone
 * when the matching demo order already exists.
 */
class PresentationDemoSeeder extends Seeder
{
    public const PRIMARY_EMAIL = 'maya.chen@example.com';

    public function run(): void
    {
        $customers = $this->seedCustomers();
        $this->seedOrders($customers);
        $this->seedMessages($customers);
        $this->seedDemoReplies();
        $this->seedDemoShipments();

        $this->command?->info('Demo customers: '.count($customers));
        $this->command?->info('Demo placement orders: '.Order::query()->where('placement_key', 'like', 'demo-presentation-order-%')->count());
        $this->command?->info('Demo messages: '.ContactMessage::query()->whereIn('subject', collect($this->messageDefinitions())->pluck('subject'))->count());
    }

    /**
     * @return array<string, User>
     */
    private function seedCustomers(): array
    {
        $password = Hash::make((string) env('DEMO_CUSTOMER_PASSWORD', 'password'));
        $customers = [];

        foreach ($this->customerDefinitions() as $definition) {
            $user = User::query()->firstOrCreate(
                ['email' => $definition['email']],
                [
                    'name' => $definition['name'],
                    'password' => $password,
                    'role' => UserRole::Customer,
                    'email_verified_at' => now()->subDays($definition['registered_days_ago']),
                ],
            );

            if ($user->wasRecentlyCreated) {
                $user->forceFill([
                    'created_at' => now()->subDays($definition['registered_days_ago']),
                    'updated_at' => now()->subDays($definition['registered_days_ago']),
                ])->save();
            }

            foreach ($definition['addresses'] as $index => $address) {
                CustomerAddress::query()->firstOrCreate(
                    [
                        'user_id' => $user->id,
                        'address_line' => $address['address_line'],
                    ],
                    [
                        'recipient_name' => $address['recipient_name'],
                        'phone' => $address['phone'],
                        'city' => $address['city'],
                        'postal_code' => $address['postal_code'],
                        'country' => $address['country'],
                        'is_default' => $index === 0,
                    ],
                );
            }

            $customers[$definition['email']] = $user->fresh('addresses');
        }

        return $customers;
    }

    /**
     * @param  array<string, User>  $customers
     */
    private function seedOrders(array $customers): void
    {
        $shipping = app(ShippingCalculator::class);
        $fulfillment = app(OrderFulfillment::class);

        foreach ($this->orderDefinitions() as $definition) {
            if (Order::query()->where('placement_key', $definition['placement_key'])->exists()) {
                continue;
            }

            $user = $definition['guest'] ? null : ($customers[$definition['email']] ?? null);
            $placedAt = now()->subDays($definition['days_ago'])->setTime($definition['hour'], $definition['minute']);

            try {
                $created = $this->placeDemoOrder($definition, $user, $shipping, $placedAt);
            } catch (\RuntimeException $exception) {
                $this->command?->warn('Skipped '.$definition['placement_key'].' — '.$exception->getMessage());

                continue;
            }

            if ($definition['outcome'] === 'fulfilled') {
                $fulfillment->transition($created, OrderStatus::Fulfilled);
            }

            if ($definition['outcome'] === 'cancelled') {
                $fulfillment->transition($created, OrderStatus::Cancelled);
            }

            $created->forceFill([
                'created_at' => $placedAt,
                'updated_at' => $placedAt->copy()->addHours(6),
            ])->save();
        }
    }

    /**
     * @param  array<string, mixed>  $definition
     */
    private function placeDemoOrder(array $definition, ?User $user, ShippingCalculator $shipping, Carbon $placedAt): Order
    {
        return DB::transaction(function () use ($definition, $user, $shipping, $placedAt): Order {
            $skus = array_keys($definition['items']);
            sort($skus);

            $variants = ProductVariant::query()
                ->with(['product', 'size', 'color'])
                ->whereIn('sku', $skus)
                ->orderBy('sku')
                ->lockForUpdate()
                ->get()
                ->keyBy('sku');

            if ($variants->count() !== count($skus)) {
                throw new \RuntimeException('missing variant');
            }

            foreach ($definition['items'] as $sku => $quantity) {
                $variant = $variants->get($sku);

                if ($variant === null || $variant->product === null || ! $variant->is_active || ! $variant->product->is_active) {
                    throw new \RuntimeException('unavailable variant');
                }

                if ($quantity < 1 || $quantity > $variant->stock_quantity) {
                    throw new \RuntimeException('insufficient stock');
                }
            }

            $subtotal = 0.0;
            $lines = [];

            foreach ($definition['items'] as $sku => $quantity) {
                $variant = $variants->get($sku);
                $unitPrice = round($variant->effectivePrice(), 2);
                $lineTotal = round($unitPrice * $quantity, 2);
                $subtotal += $lineTotal;
                $lines[] = [
                    'variant' => $variant,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'line_total' => $lineTotal,
                ];
            }

            $subtotal = round($subtotal, 2);
            $shippingCost = $shipping->forSubtotal($subtotal);
            $ship = $definition['shipping'];

            $order = Order::query()->create([
                'user_id' => $user?->id,
                'reference' => $this->uniqueReference($placedAt),
                'placement_key' => $definition['placement_key'],
                'status' => OrderStatus::Paid,
                'payment_status' => PaymentStatus::Paid,
                'shipment_status' => ShipmentStatus::AwaitingShipment,
                'currency' => ShippingCalculator::CURRENCY,
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'total' => round($subtotal + $shippingCost, 2),
                'customer_name' => $ship['recipient_name'],
                'customer_email' => $definition['email'],
                'shipping_name' => $ship['recipient_name'],
                'shipping_phone' => $ship['phone'],
                'shipping_address_line' => $ship['address_line'],
                'shipping_city' => $ship['city'],
                'shipping_postal_code' => $ship['postal_code'],
                'shipping_country' => $ship['country'],
            ]);

            foreach ($lines as $line) {
                OrderItem::query()->create([
                    'order_id' => $order->id,
                    'product_id' => $line['variant']->product_id,
                    'product_variant_id' => $line['variant']->id,
                    'product_name' => $line['variant']->product->name,
                    'size_name' => $line['variant']->size?->name ?? '',
                    'color_name' => $line['variant']->color?->name ?? '',
                    'sku' => $line['variant']->sku,
                    'unit_price' => $line['unit_price'],
                    'quantity' => $line['quantity'],
                    'line_total' => $line['line_total'],
                ]);
            }

            foreach ($definition['items'] as $sku => $quantity) {
                $updated = ProductVariant::query()
                    ->where('sku', $sku)
                    ->where('stock_quantity', '>=', $quantity)
                    ->decrement('stock_quantity', $quantity);

                if ($updated !== 1) {
                    throw new \RuntimeException('stock changed');
                }
            }

            return $order;
        });
    }

    /**
     * @param  array<string, User>  $customers
     */
    private function seedMessages(array $customers): void
    {
        foreach ($this->messageDefinitions() as $definition) {
            $user = $customers[$definition['email']] ?? null;

            $message = ContactMessage::query()->firstOrCreate(
                [
                    'email' => $definition['email'],
                    'subject' => $definition['subject'],
                ],
                [
                    'user_id' => $user?->id,
                    'name' => $definition['name'],
                    'body' => $definition['body'],
                    'read_at' => $definition['read'] ? now()->subDays($definition['days_ago'] - 1) : null,
                ],
            );

            if ($message->wasRecentlyCreated) {
                $message->forceFill([
                    'created_at' => now()->subDays($definition['days_ago']),
                    'updated_at' => now()->subDays($definition['days_ago']),
                ])->save();
            }
        }
    }

    private function uniqueReference(Carbon $placedAt): string
    {
        do {
            $reference = 'VEL-'.$placedAt->format('Ymd').'-'.Str::upper(Str::random(8));
        } while (Order::query()->where('reference', $reference)->exists());

        return $reference;
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function customerDefinitions(): array
    {
        return [
            [
                'name' => 'Maya Chen',
                'email' => self::PRIMARY_EMAIL,
                'registered_days_ago' => 40,
                'addresses' => [
                    $this->address('Maya Chen', '+12025550101', '18 Mercer Street, Apt 4B', 'New York', '10013', 'United States'),
                    $this->address('Maya Chen', '+12025550101', '72 Beacon Hill Road', 'Boston', '02108', 'United States'),
                ],
            ],
            [
                'name' => 'Aylin Demo',
                'email' => 'aylin.demo.task05@example.com',
                'registered_days_ago' => 20,
                'addresses' => [
                    $this->address('Aylin Demo', '+12025550111', '410 Lexington Avenue', 'New York', '10174', 'United States'),
                ],
            ],
            [
                'name' => 'Noah Patel',
                'email' => 'noah.patel@example.com',
                'registered_days_ago' => 28,
                'addresses' => [
                    $this->address('Noah Patel', '+14155550102', '900 Market Street', 'San Francisco', '94103', 'United States'),
                ],
            ],
            [
                'name' => 'Elena Rossi',
                'email' => 'elena.rossi@example.com',
                'registered_days_ago' => 18,
                'addresses' => [
                    $this->address('Elena Rossi', '+13125550103', '55 W Monroe Street', 'Chicago', '60603', 'United States'),
                ],
            ],
            [
                'name' => 'James Okonkwo',
                'email' => 'james.okonkwo@example.com',
                'registered_days_ago' => 14,
                'addresses' => [
                    $this->address('James Okonkwo', '+12135550104', '200 S Grand Avenue', 'Los Angeles', '90012', 'United States'),
                ],
            ],
            [
                'name' => 'Sofia Berg',
                'email' => 'sofia.berg@example.com',
                'registered_days_ago' => 11,
                'addresses' => [
                    $this->address('Sofia Berg', '+12065550105', '1201 Third Avenue', 'Seattle', '98101', 'United States'),
                ],
            ],
            [
                'name' => 'Liam Walsh',
                'email' => 'liam.walsh@example.com',
                'registered_days_ago' => 9,
                'addresses' => [
                    $this->address('Liam Walsh', '+16175550106', '100 Cambridge Street', 'Boston', '02114', 'United States'),
                ],
            ],
            [
                'name' => 'Hana Suzuki',
                'email' => 'hana.suzuki@example.com',
                'registered_days_ago' => 7,
                'addresses' => [
                    $this->address('Hana Suzuki', '+15035550107', '111 SW Fifth Avenue', 'Portland', '97204', 'United States'),
                ],
            ],
            [
                'name' => 'Omar Haddad',
                'email' => 'omar.haddad@example.com',
                'registered_days_ago' => 5,
                'addresses' => [
                    $this->address('Omar Haddad', '+15125550108', '600 Congress Avenue', 'Austin', '78701', 'United States'),
                ],
            ],
            [
                'name' => 'Priya Nair',
                'email' => 'priya.nair@example.com',
                'registered_days_ago' => 3,
                'addresses' => [
                    $this->address('Priya Nair', '+13035550109', '1700 Broadway', 'Denver', '80202', 'United States'),
                ],
            ],
            [
                'name' => 'Riley Quinn',
                'email' => 'riley.quinn@example.com',
                'registered_days_ago' => 0,
                'addresses' => [],
            ],
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function orderDefinitions(): array
    {
        $maya = $this->address('Maya Chen', '+12025550101', '18 Mercer Street, Apt 4B', 'New York', '10013', 'United States');
        $mayaBoston = $this->address('Maya Chen', '+12025550101', '72 Beacon Hill Road', 'Boston', '02108', 'United States');
        $aylin = $this->address('Aylin Demo', '+12025550111', '410 Lexington Avenue', 'New York', '10174', 'United States');
        $noah = $this->address('Noah Patel', '+14155550102', '900 Market Street', 'San Francisco', '94103', 'United States');
        $elena = $this->address('Elena Rossi', '+13125550103', '55 W Monroe Street', 'Chicago', '60603', 'United States');
        $james = $this->address('James Okonkwo', '+12135550104', '200 S Grand Avenue', 'Los Angeles', '90012', 'United States');
        $sofia = $this->address('Sofia Berg', '+12065550105', '1201 Third Avenue', 'Seattle', '98101', 'United States');
        $liam = $this->address('Liam Walsh', '+16175550106', '100 Cambridge Street', 'Boston', '02114', 'United States');
        $hana = $this->address('Hana Suzuki', '+15035550107', '111 SW Fifth Avenue', 'Portland', '97204', 'United States');
        $omar = $this->address('Omar Haddad', '+15125550108', '600 Congress Avenue', 'Austin', '78701', 'United States');
        $priya = $this->address('Priya Nair', '+13035550109', '1700 Broadway', 'Denver', '80202', 'United States');

        return [
            $this->order('01', 29, 10, 12, self::PRIMARY_EMAIL, false, ['VEL-TS-BLA-M' => 1], 'fulfilled', $maya),
            $this->order('02', 27, 14, 5, self::PRIMARY_EMAIL, false, ['VEL-TR-BLA-M' => 1, 'VEL-TS-WHI-S' => 1], 'paid', $mayaBoston),
            $this->order('03', 21, 11, 40, self::PRIMARY_EMAIL, false, ['VEL-SW-CHA-M' => 1], 'fulfilled', $maya),
            $this->order('04', 6, 16, 22, self::PRIMARY_EMAIL, false, ['VEL-SH-WHI-M' => 1, 'VEL-TS-BLA-L' => 2], 'paid', $maya),
            $this->order('05', 25, 9, 18, 'aylin.demo.task05@example.com', false, ['VEL-TS-WHI-M' => 1], 'fulfilled', $aylin),
            $this->order('06', 12, 13, 8, 'aylin.demo.task05@example.com', false, ['VEL-SH-NAV-M' => 1], 'paid', $aylin),
            $this->order('07', 2, 19, 31, 'aylin.demo.task05@example.com', false, ['VEL-SW-CAM-M' => 1, 'VEL-TS-BLA-S' => 1], 'paid', $aylin),
            $this->order('08', 24, 8, 50, 'noah.patel@example.com', false, ['VEL-SH-NAV-L' => 1], 'fulfilled', $noah),
            $this->order('09', 8, 15, 3, 'noah.patel@example.com', false, ['VEL-TS-BLA-XL' => 1], 'cancelled', $noah),
            $this->order('10', 22, 12, 14, 'elena.rossi@example.com', false, ['VEL-TR-STO-M' => 1], 'fulfilled', $elena),
            $this->order('11', 4, 18, 44, 'elena.rossi@example.com', false, ['VEL-SW-CHA-S' => 1], 'paid', $elena),
            $this->order('12', 19, 10, 20, 'james.okonkwo@example.com', false, ['VEL-SH-WHI-L' => 1], 'fulfilled', $james),
            $this->order('13', 17, 11, 55, 'sofia.berg@example.com', false, ['VEL-TR-BLA-S' => 1], 'paid', $sofia),
            $this->order('14', 15, 9, 10, 'liam.walsh@example.com', false, ['VEL-TS-WHI-L' => 2], 'fulfilled', $liam),
            $this->order('15', 13, 17, 27, 'hana.suzuki@example.com', false, ['VEL-SW-CHA-L' => 1], 'paid', $hana),
            $this->order('16', 10, 13, 41, 'omar.haddad@example.com', false, ['VEL-SH-NAV-S' => 1], 'fulfilled', $omar),
            $this->order('17', 3, 20, 5, 'priya.nair@example.com', false, ['VEL-TS-BLA-M' => 1, 'VEL-TR-STO-L' => 1], 'paid', $priya),
            $this->order('18', 28, 7, 15, 'guest.harper@example.com', true, ['VEL-TS-WHI-XS' => 1], 'fulfilled', $this->address('Harper Lane', '+12025550901', '12 Pine Street', 'Portland', '04101', 'United States')),
            $this->order('19', 23, 16, 48, 'guest.rowan@example.com', true, ['VEL-SH-WHI-S' => 1], 'paid', $this->address('Rowan Ellis', '+13035550902', '88 Colfax Avenue', 'Denver', '80204', 'United States')),
            $this->order('20', 20, 12, 6, 'guest.iris@example.com', true, ['VEL-SW-CAM-S' => 1], 'cancelled', $this->address('Iris Nguyen', '+14085550903', '1 Infinite Loop Drive', 'Cupertino', '95014', 'United States')),
            $this->order('21', 16, 14, 33, 'guest.theo@example.com', true, ['VEL-TS-BLA-S' => 1, 'VEL-TS-WHI-M' => 1], 'fulfilled', $this->address('Theo Marin', '+12125550904', '30 Rockefeller Plaza', 'New York', '10112', 'United States')),
            $this->order('22', 11, 8, 21, 'guest.nina@example.com', true, ['VEL-TR-BLA-L' => 1], 'paid', $this->address('Nina Alvarez', '+13125550905', '233 S Wacker Drive', 'Chicago', '60606', 'United States')),
            $this->order('23', 7, 19, 12, 'guest.caleb@example.com', true, ['VEL-SH-NAV-M' => 1], 'cancelled', $this->address('Caleb Brooks', '+16175550906', '4 Copley Place', 'Boston', '02116', 'United States')),
            $this->order('24', 5, 11, 59, 'guest.amira@example.com', true, ['VEL-SW-CHA-M' => 1], 'fulfilled', $this->address('Amira Farouk', '+15125550907', '98 San Jacinto Boulevard', 'Austin', '78701', 'United States')),
            $this->order('25', 1, 9, 4, 'guest.julian@example.com', true, ['VEL-TS-BLA-L' => 1], 'paid', $this->address('Julian Park', '+12065550908', '701 Fifth Avenue', 'Seattle', '98104', 'United States')),
            $this->order('26', 26, 15, 37, 'noah.patel@example.com', false, ['VEL-TS-WHI-XL' => 1], 'fulfilled', $noah),
            $this->order('27', 9, 10, 16, 'james.okonkwo@example.com', false, ['VEL-SW-CAM-L' => 1], 'cancelled', $james),
            $this->order('28', 0, 8, 45, self::PRIMARY_EMAIL, false, ['VEL-TS-BLA-M' => 1], 'paid', $maya),
        ];
    }

    /**
     * @param  array<string, int>  $items
     * @param  array<string, string>  $shipping
     * @return array<string, mixed>
     */
    private function order(
        string $suffix,
        int $daysAgo,
        int $hour,
        int $minute,
        string $email,
        bool $guest,
        array $items,
        string $outcome,
        array $shipping,
    ): array {
        return [
            'placement_key' => 'demo-presentation-order-'.$suffix,
            'days_ago' => $daysAgo,
            'hour' => $hour,
            'minute' => $minute,
            'email' => $email,
            'guest' => $guest,
            'items' => $items,
            'outcome' => $outcome,
            'shipping' => $shipping,
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function messageDefinitions(): array
    {
        return [
            [
                'name' => 'Maya Chen',
                'email' => self::PRIMARY_EMAIL,
                'subject' => 'Sizing for the merino crew sweater',
                'body' => 'I usually wear a small in knits. Does the merino crew run true to size, or should I size up for layering?',
                'days_ago' => 6,
                'read' => true,
            ],
            [
                'name' => 'Noah Patel',
                'email' => 'noah.patel@example.com',
                'subject' => 'Availability of the navy oxford',
                'body' => 'The navy oxford in XL looks limited. Will more stock arrive before the presentation week, or should I choose another size?',
                'days_ago' => 4,
                'read' => false,
            ],
            [
                'name' => 'Elena Rossi',
                'email' => 'elena.rossi@example.com',
                'subject' => 'Shipping time for a paid order',
                'body' => 'My order is marked paid. How is shipping handled in this storefront, and when would the status move to fulfilled?',
                'days_ago' => 3,
                'read' => true,
            ],
            [
                'name' => 'Guest Harper',
                'email' => 'guest.harper@example.com',
                'subject' => 'Returns after a simulated purchase',
                'body' => 'If I need to return a fulfilled order for the course demo, is that done in the admin panel rather than a carrier pickup?',
                'days_ago' => 2,
                'read' => false,
            ],
            [
                'name' => 'James Okonkwo',
                'email' => 'james.okonkwo@example.com',
                'subject' => 'Question about the wool-blend overcoat',
                'body' => 'The camel overcoat in XL appears out of stock. Is that expected, or should I look at charcoal instead?',
                'days_ago' => 2,
                'read' => false,
            ],
            [
                'name' => 'Priya Nair',
                'email' => 'priya.nair@example.com',
                'subject' => 'Saving an extra delivery address',
                'body' => 'Can I keep two addresses on my account and choose one at checkout? I would like a home and an office option.',
                'days_ago' => 1,
                'read' => true,
            ],
            [
                'name' => 'Sofia Berg',
                'email' => 'sofia.berg@example.com',
                'subject' => 'Gift wrapping for a guest checkout',
                'body' => 'This is a general enquiry. Does VELORA offer gift notes at checkout, or is that outside the course scope?',
                'days_ago' => 1,
                'read' => false,
            ],
        ];
    }

    private function seedDemoReplies(): void
    {
        $admin = User::query()->where('role', UserRole::Admin)->first();

        if ($admin === null) {
            return;
        }

        foreach ($this->replyDefinitions() as $definition) {
            $message = ContactMessage::query()
                ->where('email', $definition['email'])
                ->where('subject', $definition['subject'])
                ->first();

            if ($message === null) {
                continue;
            }

            ContactMessageReply::query()->firstOrCreate(
                [
                    'contact_message_id' => $message->id,
                    'body' => $definition['body'],
                ],
                [
                    'user_id' => $admin->id,
                ],
            );
        }
    }

    /**
     * @return list<array{email: string, subject: string, body: string}>
     */
    private function replyDefinitions(): array
    {
        return [
            [
                'email' => self::PRIMARY_EMAIL,
                'subject' => 'Sizing for the merino crew sweater',
                'body' => 'The merino crew is true to size. Stay with small unless you want a looser layering fit. This reply is stored in the admin panel and was not emailed.',
            ],
            [
                'email' => 'elena.rossi@example.com',
                'subject' => 'Shipping time for a paid order',
                'body' => 'Paid orders appear under Shipping & Delivery. Status is updated manually for the course demonstration and is not sent to a carrier.',
            ],
        ];
    }

    private function seedDemoShipments(): void
    {
        $this->applyDemoShipment('demo-presentation-order-02', ShipmentStatus::Preparing, null, null, null);
        $this->applyDemoShipment('demo-presentation-order-06', ShipmentStatus::Shipped, 'VELORA Demo Carrier', 'DEMO-VEL-06', 4);
        $this->applyDemoShipment('demo-presentation-order-11', ShipmentStatus::OutForDelivery, 'VELORA Demo Carrier', 'DEMO-VEL-11', 2);
        $this->applyDemoShipment('demo-presentation-order-25', ShipmentStatus::Preparing, null, null, null);
    }

    private function applyDemoShipment(
        string $placementKey,
        ShipmentStatus $target,
        ?string $carrier,
        ?string $tracking,
        ?int $etaDays,
    ): void {
        $order = Order::query()
            ->where('placement_key', $placementKey)
            ->where('payment_status', PaymentStatus::Paid)
            ->where('status', '!=', OrderStatus::Cancelled)
            ->first();

        if ($order === null) {
            return;
        }

        if ($order->shipment_status === $target && ($tracking === null || $order->tracking_number === $tracking)) {
            return;
        }

        $order->shipment_status = $target;
        $order->shipping_carrier = $carrier ?? $order->shipping_carrier;
        $order->tracking_number = $tracking ?? $order->tracking_number;

        if ($etaDays !== null && $order->estimated_delivery_date === null) {
            $order->estimated_delivery_date = now()->addDays($etaDays)->toDateString();
        }

        if (in_array($target, [ShipmentStatus::Shipped, ShipmentStatus::OutForDelivery, ShipmentStatus::Delivered], true) && $order->shipped_at === null) {
            $order->shipped_at = now()->subDay();
        }

        $order->save();

        if ($order->shipmentEvents()->exists()) {
            return;
        }

        $from = ShipmentStatus::AwaitingShipment;
        $cursor = $from;

        while ($cursor !== $target) {
            $next = $cursor->next();

            if ($next === null) {
                break;
            }

            ShipmentEvent::query()->create([
                'order_id' => $order->id,
                'user_id' => null,
                'from_status' => $cursor,
                'to_status' => $next,
                'note' => 'Presentation demo shipment step',
            ]);

            $cursor = $next;
        }
    }

    /**
     * @return array<string, string>
     */
    private function address(string $name, string $phone, string $line, string $city, string $postal, string $country): array
    {
        return [
            'recipient_name' => $name,
            'phone' => $phone,
            'address_line' => $line,
            'city' => $city,
            'postal_code' => $postal,
            'country' => $country,
        ];
    }
}
