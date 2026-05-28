<?php

namespace App\Support;

use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class ShopWishlist
{
    /**
     * @return list<int>
     */
    public static function productIds(Request $request): array
    {
        if ($user = $request->user()) {
            /** @var User $user */
            return $user->wishlistProducts()
                ->pluck('products.id')
                ->map(fn ($id) => (int) $id)
                ->values()
                ->all();
        }

        return array_values(array_unique(array_map('intval', $request->session()->get('wishlist', []))));
    }

    public static function has(Request $request, int $productId): bool
    {
        return in_array($productId, self::productIds($request), true);
    }

    public static function syncSessionFromUser(User $user, Request $request): void
    {
        $ids = $user->wishlistProducts()
            ->pluck('products.id')
            ->map(fn ($id) => (int) $id)
            ->values()
            ->all();

        $request->session()->put('wishlist', $ids);
    }

    public static function mergeSessionIntoUser(User $user, Request $request): void
    {
        $sessionIds = array_unique(array_map('intval', $request->session()->get('wishlist', [])));

        foreach ($sessionIds as $pid) {
            if ($pid <= 0) {
                continue;
            }

            if (Product::query()->where('status', true)->whereKey($pid)->exists()) {
                $user->wishlistProducts()->syncWithoutDetaching([$pid]);
            }
        }

        self::syncSessionFromUser($user, $request);
    }
}
