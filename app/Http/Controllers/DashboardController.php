<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Product;
use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Models\TransactionDetail;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman dashboard utama.
     */
    public function index()
{
    $product = Product::count();
    $revenue = Transaction::where('transaction_status', 'completed')->sum('total_price');
    $transactionPending = Transaction::where('transaction_status', 'PENDING')->count();
    $transactionCompleted = Transaction::where('transaction_status', 'COMPLETED')->count();
    $totalAvailable = Product::sum('quantity');
    $totalSold = TransactionDetail::whereHas('transaction', function ($query) {
        $query->where('transaction_status', 'COMPLETED');
    })->sum('qty');

    // Kembalikan kategori dengan data stok awal & sold (default semua kategori)
    // Untuk halaman utama
  // ...
    $categorySales = Category::with(['products.transactionDetails' => function ($q) {
        $q->whereHas('transaction', fn ($t) => $t->where('transaction_status', 'COMPLETED'));
    }])
    ->get()
    ->map(function ($cat) {
        $initial = $cat->products->sum('quantity'); // GANTI INI
        $sold = $cat->products->sum(fn ($p) => $p->transactionDetails->sum('qty'));
        return ['name' => $cat->name, 'initial_stock' => $initial, 'sold' => $sold];
    });

    return view('pages.admin.home', [
        'product'            => $product,
        'revenue'            => $revenue,
        'transactionPending' => $transactionPending,
        'totalAvailable'     => $totalAvailable,
        'totalSold'          => $totalSold,
        'categorySales'      => $categorySales,
        'transactionCompleted' => $transactionCompleted
    ]);
}



// public function categorySalesChart(Request $request)
// {
//     $categoryName = $request->get('categories');
//     $query = Category::with(['products.transactionDetails' => function ($q) {
//         $q->whereHas('transaction', fn ($t) => $t->where('status', 'SUCCESS'));
//     }]);

//     if ($categoryName && $categoryName !== 'all') {
//         $query->where('name', $categoryName);
//     }

//     $categories = $query->get()->map(function ($cat) {
//         $initial = $cat->products->sum('quantity');
//         $sold = $cat->products->sum(fn ($p) => $p->transactionDetails->sum('qty'));
//         return ['name' => $cat->name, 'quantity' => $initial, 'sold' => $sold];
//     });

//     return response()->json($categories);
// }

public function categorySalesChart(Request $request)
{
    $categoryName = $request->get('category');

    if ($categoryName && $categoryName !== 'all') {
        // Tampilkan per produk dalam kategori tertentu
        $category = Category::where('name', $categoryName)->first();
        $products = $category->products()->with(['transactionDetails' => function ($q) {
            $q->whereHas('transaction', fn ($t) => $t->where('transaction_status', 'COMPLETED'));
        }])->get();

        $result = $products->map(function ($prod) {
            $sold = $prod->transactionDetails->sum('qty');
            return [
                'name' => $prod->name,
                'sold' => $sold,
                'remaining_stock' => max(0, $prod->quantity - $sold), // Hindari minus
            ];
        });

        return response()->json($result);
    }

    // Jika semua kategori, tampilkan ringkasan per kategori
    $categories = Category::with(['products.transactionDetails' => function ($q) {
        $q->whereHas('transaction', fn ($t) => $t->where('transaction_status', 'COMPLETED'));
    }])->get();

    $result = $categories->map(function ($cat) {
        $totalInitial = $cat->products->sum('quantity');
        $totalSold = $cat->products->sum(fn ($p) => $p->transactionDetails->sum('qty'));
        return [
            'name' => $cat->name,
            'sold' => $totalSold,
            'remaining_stock' => max(0, $totalInitial - $totalSold),
        ];
    });

    return response()->json($result);
}




    








    //     return view('pages.admin.home', [
    //         'product'            => $product,
    //         'revenue'            => $revenue,
    //         'transactionPending' => $transactionPending,
    //         'totalAvailable'     => $totalAvailable,
    //         'totalSold'          => $totalSold,
    //          'categorySales'      => $categorySales
    //     ]);
    // }

    /**
     * API untuk grafik penjualan per tanggal (JSON)
     */
    // public function salesChart(Request $request)
    // {
    //     $start = $request->start_date ?? Carbon::now()->subDays(6)->format('Y-m-d');
    //     $end = $request->end_date ?? Carbon::now()->format('Y-m-d');

    //     $sales = DB::table('transactions')
    //         ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(total_price) as total'))
    //         ->where('transaction_status', 'completed')
    //         ->whereBetween(DB::raw('DATE(created_at)'), [$start, $end])
    //         ->groupBy(DB::raw('DATE(created_at)'))
    //         ->orderBy('date')
    //         ->get();

    //     return response()->json($sales);
    // }

    public function salesChart(Request $request)
{
    $start = $request->start_date ?? Carbon::now()->subDays(6)->format('Y-m-d');
    $end = $request->end_date ?? Carbon::now()->format('Y-m-d');

    $sales = DB::table('transactions')
        ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(total_price) as total'))
        ->where('transaction_status', 'completed')
        ->whereBetween(DB::raw('DATE(created_at)'), [$start, $end])
        ->groupBy(DB::raw('DATE(created_at)'))
        ->orderBy('date')
        ->get();

    // Tambahan info ringkasan
    $totalRevenue = $sales->sum('total');
    $totalSold = TransactionDetail::whereHas('transaction', function ($q) use ($start, $end) {
        $q->where('transaction_status', 'completed')
          ->whereBetween(DB::raw('DATE(created_at)'), [$start, $end]);
    })->sum('qty');

    $totalTransaction = Transaction::where('transaction_status', 'completed')
        ->whereBetween(DB::raw('DATE(created_at)'), [$start, $end])
        ->count();

    return response()->json([
        'chart' => $sales,
        'totalRevenue' => $totalRevenue,
        'totalSold' => $totalSold,
        'totalTransaction' => $totalTransaction
    ]);
}


    // Fungsi CRUD lainnya tidak digunakan dalam dashboard, bisa dihapus atau dikosongkan:
    public function create() {}
    public function store(Request $request) {}
    public function show(string $id) {}
    public function edit(string $id) {}
    public function update(Request $request, string $id) {}
    public function destroy(string $id) {}
}
