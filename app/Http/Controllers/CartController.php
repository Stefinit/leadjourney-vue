<?php

namespace App\Http\Controllers;

use App\Http\Requests\CartStoreRequest;
use App\Http\Requests\CartUpdateRequest;
use App\Models\CartItem;
use App\Services\CartService;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CartController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        protected CartService $cartService
    ) {}

    public function index(): Response
    {
        $cartItems = $this->cartService->getUserCart();
        $total = $this->cartService->calculateTotal($cartItems);

        return Inertia::render('Cart/Index', [
            'cartItems' => $cartItems,
            'total'     => $total,
        ]);
    }

    public function store(CartStoreRequest $request): RedirectResponse
    {
        $data = $request->validated();

        try {
            $this->cartService->addProduct($data['product_id'], $data['quantity']);
            return back()->with('success', 'Product added to cart.');
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function update(CartUpdateRequest $request, CartItem $cartItem): RedirectResponse
    {
        $data = $request->validated();

        try {
            $this->cartService->updateQuantity($cartItem, $data['quantity']);
            return back()->with('success', 'Cart updated successfully.');
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * @throws AuthorizationException
     */
    public function destroy(CartItem $cartItem): RedirectResponse
    {
        $this->authorize('delete', $cartItem);

        $this->cartService->removeItem($cartItem);

        return back()->with('success', 'Item removed from cart.');
    }
}
