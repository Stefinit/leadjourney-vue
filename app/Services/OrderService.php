<?php

namespace App\Services;

use App\Jobs\LowStockNotification;
use App\Models\Order;
use App\Models\Product;
use App\Repositories\OrderRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function __construct(
        protected OrderRepository $orderRepository
    ) {}

    /**
     * Place an order from the user's cart.
     *
     * @throws \Exception
     */
    public function placeOrder(int $userId, Collection $cartItems): Order
    {
        if ($cartItems->isEmpty()) {
            throw new \RuntimeException('Your cart is empty.');
        }

        return DB::transaction(function () use ($userId, $cartItems) {
            $totalAmount = $this->calculateTotalAmount($cartItems);

            $order = $this->orderRepository->createOrder($userId, $totalAmount);
            $this->orderRepository->createOrderItems($order, $cartItems);

            foreach ($cartItems as $cartItem) {
                $product = $cartItem->product;

                if ($product->stock_quantity < $cartItem->quantity) {
                    throw new \RuntimeException("Not enough stock for {$product->name}.");
                }

                $product->decrement('stock_quantity', $cartItem->quantity);

                if ($product->fresh()->isLowStock()) {
                    LowStockNotification::dispatch($product);
                }
            }

            $this->orderRepository->deleteUserCartItems($userId);

            return $order;
        });
    }

    protected function calculateTotalAmount(Collection $cartItems): float
    {
        $total = $cartItems->sum(fn($item) =>
            $item->quantity * $item->product->price
        );

        return round($total, 2);
    }
}
