<?php

namespace App\Services\Checkout;

use App\Models\ProductVariant;
use Illuminate\Support\Collection;

final readonly class CheckoutQuote
{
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
    public function __construct(
        public Collection $lines,
        public float $subtotal,
        public float $shippingCost,
        public float $taxCost,
        public float $total,
        public string $currency,
    ) {}

    public function fingerprint(): string
    {
        $parts = $this->lines
            ->map(fn (array $line): string => implode(':', [
                (string) $line['variant']->id,
                (string) $line['quantity'],
                number_format($line['unit_price'], 2, '.', ''),
            ]))
            ->sort()
            ->implode('|');

        return hash(
            'sha256',
            $parts.'|'.number_format($this->shippingCost, 2, '.', '').'|'.number_format($this->taxCost, 2, '.', '').'|'.number_format($this->total, 2, '.', ''),
        );
    }
}
