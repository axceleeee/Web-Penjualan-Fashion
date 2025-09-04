<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;
use App\Models\CustomerReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerReviewController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = CustomerReview::with(['product', 'user'])
            ->when($search, function ($q) use ($search) {
                $q->whereHas('user', function ($queryUser) use ($search) {
                    $queryUser->where('name', 'like', '%' . $search . '%');
                })->orWhereHas('product', function ($queryProduct) use ($search) {
                    $queryProduct->where('name', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return view('pages.admin.reviews.index', [
            'query' => $query
        ]);
    }

    

    // public function store(Request $request)
    // {
    //     CustomerReview::create([
    //         'products_id' => $request->products_id,
    //         'transactions_id' => $request->transactions_id,
    //         'users_id' => Auth::user()->id,
    //         'description_review' => $request->description_review,
    //         // 'rating' => 5
    //         'rating' => $request->rating

    //     ]);

    //     return redirect()->back();
    // }
    public function store(Request $request)
    {
        $request->validate([
            'products_id' => 'required|uuid',
            'transactions_id' => 'required|uuid',
            'description_review' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        CustomerReview::create([
            'products_id' => $request->products_id,
            'transactions_id' => $request->transactions_id,
            'users_id' => Auth::user()->id,
            'description_review' => $request->description_review,
            'rating' => $request->rating,
        ]);

        return redirect()->back()->with('success', 'Review berhasil dikirim.');
    }


    // public function edit(string $id)
    // {
    //     $item = CustomerReview::findOrFail($id);

    //     return view('pages.admin.reviews.edit', [
    //         'item' => $item,
    //     ]);
    // }
    public function show(string $id)
{
    $item = CustomerReview::with(['product', 'user'])->findOrFail($id);

    return view('pages.admin.reviews.show', [
        'item' => $item,
    ]);
}


    // public function update(Request $request, string $id)
    // {
    //     $data = $request->all();
    //     $item = CustomerReview::findOrFail($id);
    //     $item->update($data);

    //     return redirect()->back();
    // }
    public function update(Request $request, string $id)
    {
        $request->validate([
            'description_review' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        $item = CustomerReview::findOrFail($id);
        $item->update([
            'description_review' => $request->description_review,
            'rating' => $request->rating,
        ]);

        return redirect()->back()->with('success', 'Review berhasil diperbarui.');
    }
    

}
