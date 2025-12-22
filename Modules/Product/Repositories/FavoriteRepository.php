<?php

namespace Modules\Product\Repositories;

use Modules\Product\Models\Favorite;

class FavoriteRepository
{
    public function getFavorites($user)
    {
        return Favorite::with(['productVariant.product', 'productVariant.variant'])
            ->where('user_id', $user->id)
            ->where('user_type', get_class($user))
            ->whereHas('productVariant', function ($q) {
                $q->where('is_active', true)
                    ->whereHas('product', function ($pq) {
                        $pq->where('is_active', true);
                    });
            })
            ->latest()
            ->get();
    }

    public function findFavorite($user, $variantId)
    {
        return Favorite::where('user_id', $user->id)
            ->where('user_type', get_class($user))
            ->where('product_variant_id', $variantId)
            ->first();
    }

    public function add($user, $variantId)
    {
        return Favorite::create([
            'user_id' => $user->id,
            'user_type' => get_class($user),
            'product_variant_id' => $variantId,
        ]);
    }

    public function remove($favorite)
    {
        return $favorite->delete();
    }
}
