<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
{
    $query = Product::with('category');

    // Filter berdasarkan kategori
    if ($request->has('category') && is_array($request->category)) {
        $query->whereIn('categories_id', $request->category);
    }

    // Filter berdasarkan harga maksimum
    if ($request->has('price') && $request->price != '') {
        $query->where('price', '<=', $request->price);
    }

    // Pencarian
    if ($request->has('search') && $request->search != '') {
        $query->where('name', 'like', '%' . $request->search . '%');
    }

    $products = $query->simplePaginate(9);
    $categories = Category::all();

    return view('pages.shop', [
        'products' => $products,
        'categories' => $categories
    ]);
}




    // public function index()
    // {
    //     $products = Product::with(['category'])->simplePaginate(6);
    //     $categories = Category::all();

    //     return view('pages.shop', [
    //         'products'    => $products,
    //         'categories'  => $categories
    //     ]);
    // }
    

    // /**
    //  * Show the form for creating a new resource.
    //  */
    // public function create()
    // {
    //     //
    // }

    // /**
    //  * Store a newly created resource in storage.
    //  */
    // public function store(Request $request)
    // {
    //     //
    // }

    // /**
    //  * Display the specified resource.
    //  */
    // public function show(string $id)
    // {
    //     //
    // }

    // /**
    //  * Show the form for editing the specified resource.
    //  */
    // public function edit(string $id)
    // {
    //     //
    // }

    // /**
    //  * Update the specified resource in storage.
    //  */
    // public function update(Request $request, string $id)
    // {
    //     //
    // }

    // /**
    //  * Remove the specified resource from storage.
    //  */
    // public function destroy(string $id)
    // {
    //     //
    // }
}
