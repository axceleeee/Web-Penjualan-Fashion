<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\TransactionDetail;
use App\Models\Transaction; // pastikan model ini sudah ada

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::take(6)->get();
        $products = Product::take(6)->get();

        $totalUsers = User::count();
        $totalProducts = Product::count();
        // $totalTransactions = Transaction::where('status', 'completed')->count(); // pastikan ada kolom 'status'
        // $totalSold = Product::sum('sold');
        $transactionCompleted = Transaction::where('transaction_status', 'COMPLETED')->count();
        // $totalAvailable = Product::sum('quantity');
        $totalSold = TransactionDetail::whereHas('transaction', function ($query) {
            $query->where('transaction_status', 'COMPLETED');
        })->sum('qty');

        return view('pages.home', [
            'categories' => $categories,
            'products' => $products,
            'totalUsers' => $totalUsers,
            // 'totalAvailable'=> $totalAvailable,
            'totalSold' => $totalSold,
            'transactionCompleted'=> $transactionCompleted,
            'totalProducts'=>$totalProducts
        ]);
    }
}
