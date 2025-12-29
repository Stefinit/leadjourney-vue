<?php

namespace App\Repositories;

use App\Models\CartItem;
use Illuminate\Database\Eloquent\Collection;

class CartRepository
{
    /**
     * Get all cart items for a given user with product loaded.
     */
    public function getByUserId(int $userId): Collection
    {
        return CartItem::with('product')
            ->where('user_id', $userId)
            ->get();
    }

    /**
     * Find an existing cart item for the user and product.
     */
    public function findByUserAndProduct(int $userId, int $productId): ?CartItem
    {
        return CartItem::where('user_id', $userId)
            ->where('product_id', $productId)
            ->first();
    }

    /**
     * Create a new cart item.
     */
    public function create(int $userId, int $productId, int $quantity): CartItem
    {
        return CartItem::create([
            'user_id'    => $userId,
            'product_id' => $productId,
            'quantity'   => $quantity,
        ]);
    }

    /**
     * Update an existing cart item’s quantity.
     */
    public function updateQuantity(CartItem $cartItem, int $quantity): bool
    {
        return $cartItem->update(['quantity' => $quantity]);
    }

    /**
     * Delete a cart item.
     */
    public function delete(CartItem $cartItem): bool
    {
        return $cartItem->delete();
    }
}
