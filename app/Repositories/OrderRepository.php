<?php

namespace App\Repositories;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Collection;

class OrderRepository
{
    public function createOrder(int $userId, float $totalAmount): Order
    {
        return Order::create([
            'user_id'      => $userId,
            'total_amount' => $totalAmount,
        ]);
    }

    public function createOrderItems(Order $order, Collection $cartItems): void
    {
        foreach ($cartItems as $cartItem) {
            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $cartItem->product_id,
                'quantity'   => $cartItem->quantity,
                'price'      => $cartItem->product->price,
            ]);
        }
    }

    public function deleteUserCartItems(int $userId): void
    {
        CartItem::where('user_id', $userId)->delete();
    }
}
