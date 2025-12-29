<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrderStoreRequest;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;

class OrderController extends Controller
{
    public function __construct(
        protected OrderService $orderService
    ) {}

    public function store(OrderStoreRequest $request): RedirectResponse
    {
        $user = $request->user();
        $cartItems = $user->cartItems()->with('product')->get();

        try {
            $this->orderService->placeOrder($user->id, $cartItems);

            return redirect()
                ->route('products.index')
                ->with('success', 'Order placed successfully!');
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        } catch (\Exception $e) {
            report($e);
            return back()->with('error', 'An unexpected error occurred while placing your order.');
        }
    }
}
