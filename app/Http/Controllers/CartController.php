<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreCartItemRequest;
use App\Http\Requests\UpdateCartItemRequest;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class CartController extends Controller
{
    protected CartService $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function index(): Response
    {
        // Panggil getCart dari service agar data disinkronkan dengan DB
        // (Harga terupdate, Stok terupdate)
        $cart = $this->cartService->getCart();

        return Inertia::render('Cart/Index', [
            'cart' => $cart,
        ]);
    }

    public function store(StoreCartItemRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        try {
            $this->cartService->addToCart(
                $validated['variant_id'],
                $validated['quantity']
            );

            return back()->with('toast_success', 'Berhasil ditambahkan ke keranjang.');

        } catch (ValidationException $e) {
            $first = collect($e->errors())->flatten()->first();

            return back()
                ->withErrors($e->errors())
                ->with('toast_error', $first ?? __('errors.cart'));
        }
    }

    public function update(UpdateCartItemRequest $request, $variantId): RedirectResponse
    {
        try {
            $this->cartService->updateQuantity($variantId, $request->validated()['quantity']);

            return back()->with('toast_success', 'Keranjang diperbarui.');

        } catch (ValidationException $e) {
            return back()->with('toast_error', 'Stok tidak mencukupi.');
        }
    }

    public function destroy($variantId): RedirectResponse
    {
        $this->cartService->removeFromCart($variantId);

        return back()->with('toast_success', 'Item dihapus dari keranjang.');
    }
}
