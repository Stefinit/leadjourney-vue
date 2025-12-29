<?php

namespace App\Services;

use App\Models\CartItem;
use App\Models\Product;
use App\Repositories\CartRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;

class CartService
{
    public function __construct(
        protected CartRepository $cartRepository
    ) {}

    /**
     * Get all cart items for the current user.
     */
    public function getUserCart(): Collection
    {
        return $this->cartRepository->getByUserId(Auth::id());
    }

    /**
     * Add or update product in the user's cart.
     *
     * @throws \RuntimeException
     */
    public function addProduct(int $productId, int $quantity): void
    {
        $userId = Auth::id();
        $product = Product::findOrFail($productId);

        $cartItem = $this->cartRepository->findByUserAndProduct($userId, $product->id);
        $newQuantity = $cartItem
            ? $cartItem->quantity + $quantity
            : $quantity;

        if ($product->stock_quantity < $newQuantity) {
            throw new \RuntimeException('Not enough stock available.');
        }

        if ($cartItem) {
            $this->cartRepository->updateQuantity($cartItem, $newQuantity);
        } else {
            $this->cartRepository->create($userId, $product->id, $quantity);
        }
    }

    /**
     * Update cart item quantity.
     *
     * @throws \RuntimeException
     */
    public function updateQuantity(CartItem $cartItem, int $quantity): void
    {
        $productStock = $cartItem->product->stock_quantity;

        if ($quantity > $productStock) {
            throw new \RuntimeException('Not enough stock available.');
        }

        $this->cartRepository->updateQuantity($cartItem, $quantity);
    }

    /**
     * Remove an item from the cart.
     */
    public function removeItem(CartItem $cartItem): void
    {
        $this->cartRepository->delete($cartItem);
    }

    /**
     * Calculate total value of cart.
     */
    public function calculateTotal(Collection $cartItems): float
    {
        $total = $cartItems->sum(fn(CartItem $item) =>
            $item->quantity * $item->product->price
        );

        return round($total, 2);
    }

    /**
     * Get the total number of items in the cart.
     */
    public function getCartCount(?int $userId = null): int
    {
        $userId = $userId ?? Auth::id();

        if (!$userId) {
            return 0;
        }

        return $this->cartRepository->getByUserId($userId)->sum('quantity');
    }
}
