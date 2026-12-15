<?php

namespace App\Services\Cart;

use App\Models\ProductVariant;
use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Collection;

class SessionCart
{
    public const SESSION_KEY = 'cart.items';

    public function __construct(private Session $session) {}

    /**
     * @return array<int, int>
     */
    public function quantities(): array
    {
        $items = [];

        foreach ($this->session->get(self::SESSION_KEY, []) as $variantId => $quantity) {
            $items[(int) $variantId] = (int) $quantity;
        }

        return $items;
    }

    public function quantityFor(int $variantId): int
    {
        return $this->quantities()[$variantId] ?? 0;
    }

    public function itemCount(): int
    {
        return (int) array_sum($this->quantities());
    }

    public function add(ProductVariant $variant, int $quantity): void
    {
        $this->put($variant->id, $this->quantityFor($variant->id) + $quantity);
    }

    public function setQuantity(int $variantId, int $quantity): void
    {
        if ($quantity < 1) {
            $this->remove($variantId);

            return;
        }

        $this->put($variantId, $quantity);
    }

    public function remove(int $variantId): void
    {
        $items = $this->quantities();
        unset($items[$variantId]);
        $this->session->put(self::SESSION_KEY, $items);
    }

    public function clear(): void
    {
        $this->session->forget(self::SESSION_KEY);
    }

    /**
     * @return Collection<int, array{
     *     variant: ProductVariant,
     *     product_name: string,
     *     color: string,
     *     size: string,
     *     sku: string,
     *     quantity: int,
     *     unit_price: float,
     *     line_total: float
     * }>
     */
    public function lines(): Collection
    {
        $quantities = $this->quantities();

        if ($quantities === []) {
            return collect();
        }

        $variants = ProductVariant::query()
            ->with(['product.images', 'size', 'color'])
            ->whereIn('id', array_keys($quantities))
            ->get()
            ->keyBy('id');

        $missingIds = array_diff(array_keys($quantities), $variants->keys()->all());
        foreach ($missingIds as $missingId) {
            $this->remove((int) $missingId);
        }

        return $variants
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
    }

    public function total(): float
    {
        return round((float) $this->lines()->sum('line_total'), 2);
    }

    private function put(int $variantId, int $quantity): void
    {
        $items = $this->quantities();
        $items[$variantId] = $quantity;
        $this->session->put(self::SESSION_KEY, $items);
    }
}
