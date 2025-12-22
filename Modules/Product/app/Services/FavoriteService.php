<?php

namespace Modules\Product\Services;

use Modules\Product\Models\ProductVariant;
use Modules\Product\Repositories\FavoriteRepository;

class FavoriteService
{
    public function __construct(protected FavoriteRepository $repo) {}

    public function getFavorites($user)
    {
        return $this->repo->getFavorites($user);
    }

    public function toggleFavorite($user, $variantId)
    {
        // Validate variant exists
        $variant = ProductVariant::find($variantId);
        if (! $variant) {
            throw new \Exception(__('Item Not Found'));
        }

        $existing = $this->repo->findFavorite($user, $variantId);

        if ($existing) {
            $this->repo->remove($existing);

            return ['status' => 'removed', 'message' => __('Item removed from favorites')];
        } else {
            $this->repo->add($user, $variantId);

            return ['status' => 'added', 'message' => __('Item added to favorites')];
        }
    }
}
