<?php

namespace App\Services\Wishlist;

use App\Enums\UserRole;
use App\Models\Product;
use App\Models\User;
use App\Models\WishlistItem;
use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Collection;

class WishlistService
{
    public const SESSION_KEY = 'wishlist.product_ids';

    public function __construct(private Session $session) {}

    /**
     * @return list<int>
     */
    public function ids(?User $user = null): array
    {
        $user ??= auth()->user();

        if ($this->usesDatabase($user)) {
            return $user->wishlistItems()->pluck('product_id')->map(fn ($id): int => (int) $id)->all();
        }

        return $this->sessionIds();
    }

    public function count(?User $user = null): int
    {
        return count($this->ids($user));
    }

    public function contains(int $productId, ?User $user = null): bool
    {
        return in_array($productId, $this->ids($user), true);
    }

    public function toggle(Product $product, ?User $user = null): bool
    {
        if ($this->contains($product->id, $user)) {
            $this->remove($product, $user);

            return false;
        }

        $this->add($product, $user);

        return true;
    }

    public function add(Product $product, ?User $user = null): void
    {
        $user ??= auth()->user();

        if ($this->usesDatabase($user)) {
            WishlistItem::query()->firstOrCreate([
                'user_id' => $user->id,
                'product_id' => $product->id,
            ]);

            return;
        }

        $ids = $this->sessionIds();
        $ids[] = $product->id;
        $this->session->put(self::SESSION_KEY, array_values(array_unique($ids)));
    }

    public function remove(Product $product, ?User $user = null): void
    {
        $user ??= auth()->user();

        if ($this->usesDatabase($user)) {
            $user->wishlistItems()->where('product_id', $product->id)->delete();

            return;
        }

        $this->session->put(
            self::SESSION_KEY,
            array_values(array_filter($this->sessionIds(), fn (int $id): bool => $id !== $product->id)),
        );
    }

    public function mergeGuestIntoUser(User $user): void
    {
        if ($user->role !== UserRole::Customer) {
            return;
        }

        foreach ($this->sessionIds() as $productId) {
            WishlistItem::query()->firstOrCreate([
                'user_id' => $user->id,
                'product_id' => $productId,
            ]);
        }

        $this->session->forget(self::SESSION_KEY);
    }

    /**
     * @return Collection<int, Product>
     */
    public function products(?User $user = null): Collection
    {
        $ids = $this->ids($user);

        if ($ids === []) {
            return collect();
        }

        return Product::query()
            ->with(['images', 'category', 'variants'])
            ->whereIn('id', $ids)
            ->get()
            ->sortBy(fn (Product $product): int => array_search($product->id, $ids, true))
            ->values();
    }

    /**
     * @return list<int>
     */
    private function sessionIds(): array
    {
        $ids = [];

        foreach ($this->session->get(self::SESSION_KEY, []) as $id) {
            $ids[] = (int) $id;
        }

        return array_values(array_unique($ids));
    }

    private function usesDatabase(?User $user): bool
    {
        return $user !== null && $user->role === UserRole::Customer;
    }
}
