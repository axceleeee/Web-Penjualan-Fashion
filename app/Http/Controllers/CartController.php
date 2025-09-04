<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // public function index()
    // {
    //     $carts = Cart::with(['product', 'user'])->where('users_id', Auth::user()->id)->get();

    //     return view('pages.cart', [
    //         'carts' => $carts
    //     ]);
    // }
    public function index()
    {
        // Ambil semua cart milik user saat ini, beserta relasi product dan user
        $carts = Cart::with(['product', 'user'])->where('users_id', Auth::id())->get();

        // Filter data: hanya tampilkan cart yang memiliki produk
        $carts = $carts->filter(function($cart) {
            return $cart->product !== null;
        });

        // (Opsional) Hapus dari database jika ingin benar-benar bersih
        foreach ($carts as $cart) {
            if ($cart->product === null) {
                $cart->delete(); // menghapus dari database
            }
        }

        return view('pages.cart', [
            'carts' => $carts
        ]);
    }


    public function delete(Request $request, $id)
    {
        $cart = Cart::findOrFail($id);
        if ($cart->users_id != Auth::id()) {
            return redirect()->route('cart')->with('error', 'Tidak diizinkan.');
        }
        $cart->delete();
        return redirect()->route('cart.index')->with('success', 'Produk berhasil dihapus dari keranjang.');
    }


    public function checkoutSelected(Request $request)
    {
    $selectedItems = $request->input('selected_items', []);

    if (empty($selectedItems)) {
        return redirect()->route('cart')->with('error', 'Pilih produk terlebih dahulu.');
    }

    $carts = Cart::with('product')
        ->where('users_id', Auth::id())
        ->whereIn('id', $selectedItems)
        ->get();

        // Simpan ke sesi atau oper ke halaman checkout
        return view('pages.checkout-selected', [
            'selectedCarts' => $carts
        ]);
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = Cart::findOrFail($id);
        $cart->qty = $request->quantity;
        $cart->save();

        return response()->json(['success' => true]);
    }
    public function addToCart(Request $request)
    {
        $userId = Auth::id();
        $productId = $request->product_id;
        $qty = $request->qty ?? 1;

        // Cari apakah sudah ada produk ini di cart user
        $existingCart = Cart::where('users_id', $userId)
                            ->where('product_id', $productId)
                            ->first();

        if ($existingCart) {
            // Jika ada, cukup tambahkan qty
            $existingCart->qty += $qty;
            $existingCart->save();
        } else {
            // Jika belum ada, buat entri baru
            Cart::create([
                'users_id' => $userId,
                'product_id' => $productId,
                'qty' => $qty
            ]);
        }

        return redirect()->route('cart')->with('success', 'Produk ditambahkan ke keranjang.');
    }



}
