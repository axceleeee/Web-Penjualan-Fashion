<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Midtrans\Snap;
use Midtrans\Config;

class CheckoutController extends Controller
{

    /**
     * Menampilkan halaman checkout dengan semua item di keranjang.
     */
    public function index()
    {
        $checkouts = Cart::with(['product', 'user'])
            ->where('users_id', Auth::id())
            ->get();

        return view('pages.checkout', compact('checkouts'));
    }

    /**
     * Menampilkan halaman checkout hanya untuk produk yang dipilih dari keranjang.
     */
    public function selected(Request $request)
{
    $selectedItems = $request->input('selected_items', []);

    if (empty($selectedItems)) {
        return redirect()->route('cart')->with('error', 'Pilih produk terlebih dahulu.');
    }

    $carts = Cart::with('product')
                ->whereIn('id', $selectedItems)
                ->where('users_id', Auth::id())
                ->get();

    if ($carts->isEmpty()) {
        return redirect()->route('cart')->with('error', 'Data tidak ditemukan.');
    }

    return view('pages.checkout', ['checkouts' => $carts]);
}



public function success()
{
    return view('pages.success');
}
    /**
     * Proses penyimpanan transaksi dari checkout.
     */
    public function store(Request $request)
{
    $request->validate([
        'first_name' => 'required|string|max:255',
        'last_name' => 'required|string|max:255',
        'address' => 'required|string',
        'city' => 'required|string',
        'country' => 'required|string',
        'zip_code' => 'required|string',
        'phone' => 'required|string',
        'payment_method' => 'required|string',
        'total_price' => 'required|numeric',
    ]);

    // Buat transaksi
    $transaction = Transaction::create([
        'users_id' => Auth::id(),
        'first_name' => $request->first_name,
        'last_name' => $request->last_name,
        'address' => $request->address,
        'city' => $request->city,
        'country' => $request->country,
        'zip_code' => $request->zip_code,
        'phone' => $request->phone,
        'payment_method' => $request->payment_method,
        'total_price' => $request->total_price,
        'notes' => $request->order_notes,
        'status' => $request->payment_method === 'cod' ? 'PENDING' : 'UNPAID',
        'transaction_status' => $request->payment_method === 'cod' ? 'PENDING' : 'UNPAID',
    ]);

    // Pindahkan cart ke transaction details
    $carts = Cart::with('product')
        ->where('users_id', Auth::id())
        ->get();

    foreach ($carts as $cart) {
        TransactionDetail::create([
            'transactions_id' => $transaction->id,
            'products_id' => $cart->product->id,
            'qty' => $cart->qty,
            'price' => $cart->product->price,
        ]);
    }

    // Kosongkan keranjang
    Cart::where('users_id', Auth::id())->delete();

    // Jika pembayaran via Midtrans
    if ($request->payment_method === 'midtrans') {
        $snapToken = Snap::getSnapToken([
            'transaction_details' => [
                'order_id' => 'ORDER-' . $transaction->id,
                'gross_amount' => $transaction->total_price,
            ],
            'customer_details' => [
                'first_name' => $transaction->first_name,
                'last_name' => $transaction->last_name,
                'email' => Auth::user()->email,
                'phone' => $transaction->phone,
            ]
        ]);

        return view('pages.snap', compact('snapToken'));
    }

    // Jika pembayaran COD, langsung redirect ke success
    return redirect()->route('checkout.success')->with('success', 'Pesanan berhasil dibuat dengan metode COD.');
}


    /**
     * Mendapatkan Snap Token (via AJAX opsional).
     */
public function __construct()
{
    Config::$serverKey = config('midtrans.server_key');
    Config::$isProduction = config('midtrans.is_production');
    Config::$isSanitized = config('midtrans.is_sanitized');
    Config::$is3ds = config('midtrans.is_3ds');
}

public function getSnapToken()
{
    $user = Auth::user();
    $carts = Cart::with('product')->where('users_id', $user->id)->get();
    $totalPrice = $carts->sum(fn($c) => $c->product->price * $c->qty);
    $ppn = $totalPrice * 0.1;

    $params = [
        'transaction_details' => [
            'order_id' => 'ORDER-' . Str::uuid(),
            'gross_amount' => $totalPrice + $ppn,
        ],
        'customer_details' => [
            'first_name' => $user->name,
            'email' => $user->email,
        ]
    ];

    $snapToken = Snap::getSnapToken($params);
    return response()->json(['snap_token' => $snapToken]);
}

    

    // Optional methods (bisa dihapus jika tidak dipakai)
    public function create() {}
    public function edit(string $id) {}
    public function update(Request $request, string $id) {}
    public function destroy(string $id) {}
}
