<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\CartService;
use App\Services\WishlistService; // Reuse logic Cart
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class WishlistController extends Controller
{
    protected WishlistService $wishlistService;

    protected CartService $cartService;

    public function __construct(WishlistService $wishlistService, CartService $cartService)
    {
        $this->wishlistService = $wishlistService;
        $this->cartService = $cartService;
    }

    public function index(): Response
    {
        // Data diambil fresh dari DB via Service
        $wishlist = $this->wishlistService->getWishlist();

        return Inertia::render('Wishlist/Index', [
            // array_values agar di Javascript terbaca sebagai Array [], bukan Object {}
            'wishlist' => array_values($wishlist),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_variant_id' => 'required|integer',
        ]);

        try {
            $this->wishlistService->addToWishlist((int) $validated['product_variant_id']);

            return back()->with('toast_success', 'Berhasil ditambahkan ke Wishlist!');

        } catch (ValidationException $e) {
            return back()->with('toast_error', collect($e->errors())->flatten()->first() ?? __('errors.wishlist'));
        }
    }

    public function destroy($variantId): RedirectResponse
    {
        $this->wishlistService->removeFromWishlist((int) $variantId);

        return back()->with('toast_success', 'Dihapus dari Wishlist.');
    }

    /**
     * Fitur Move to Cart (Gabungan Logic)
     */
    public function moveToCart(Request $request, $variantId): RedirectResponse
    {
        try {
            $variantId = (int) $variantId;

            // 1. Coba masukkan ke Cart dulu (CartService akan cek Stok real-time)
            // Jika stok habis, CartService akan throw Exception, code berhenti disini.
            $this->cartService->addToCart($variantId, 1);

            // 2. Jika sukses masuk cart (tidak error), baru hapus dari wishlist
            $this->wishlistService->removeFromWishlist($variantId);

            return back()->with('toast_success', 'Produk berhasil dipindahkan ke Keranjang!');

        } catch (ValidationException $e) {
            // Stok habis / batas pembelian dari CartService.
            return back()->with('toast_error', collect($e->errors())->flatten()->first() ?? __('errors.stock'));
        } catch (\Throwable $e) {
            Log::error('Move to cart failed', [
                'user_id' => Auth::id(),
                'variant_id' => $variantId,
                'exception' => $e,
            ]);

            return back()->with('toast_error', __('errors.cart'));
        }
    }

    /**
     * Endpoint untuk Navbar (Cek jumlah wishlist)
     */
    public function status()
    {
        return response()->json([
            'success' => true,
            'wishlist_count' => $this->wishlistService->getCount(),
        ]);
    }
}
