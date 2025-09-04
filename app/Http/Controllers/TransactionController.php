<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // public function index()
    // {
    //     $query = Transaction::with(['transactionDetail'])
    //         ->orderBy('created_at', 'desc')
    //         ->paginate(10);
    
    //     return view('pages.admin.transaction.index', [
    //         'query' => $query
    //     ]);
    // }
    public function index(Request $request)
{
    $search = $request->input('search');

    $query = Transaction::with(['transactionDetail'])
        ->when($search, function ($q) use ($search) {
            $q->where('first_name', 'like', "%{$search}%")
              ->orWhere('last_name', 'like', "%{$search}%");
                // ->orWhere('phone', 'like', "%{$search}%")
                // ->orWhere('address', 'like', "%{$search}%")
                // ->orWhere('notes', 'like', "%{$search}%");

        })
        ->orderBy('created_at', 'desc')
        ->paginate(10);

    // Jika permintaan AJAX, kirim hanya isi tabelnya
    if ($request->ajax()) {
        $html = '';
        foreach ($query as $key => $transaction) {
            $status = $transaction->transaction_status;
            $badgeColor = match ($status) {
                'pending' => 'bg-gray-500',
                'failed' => 'bg-red-500',
                'completed' => 'bg-green-500',
                default => 'bg-gray-400',
            };

            $html .= '
            <tr>
                <td>' . ($key + 1) . '</td>
                <td>' . $transaction->first_name . ' ' . $transaction->last_name . '</td>
                <td>' . \Carbon\Carbon::parse($transaction->created_at)->format('d M Y H:i:s') . '</td>
                <td>Rp.' . number_format($transaction->total_price) . '</td>
                <td>' . $transaction->address . '</td>
                <td>' . $transaction->phone . '</td>
                <td>' . $transaction->notes . '</td>
                <td>
                    <span class="px-2 inline-flex leading-5 text-base font-semibold rounded-full ' . $badgeColor . ' text-white">'
                    . $status . '</span>
                </td>
                <td>
                    <a href="' . route('transaction.edit', $transaction->id) . '" class="mb-1 mr-1 btn btn-primary">Edit</a>
                </td>
            </tr>';
        }

        return response($html);
    }

    return view('pages.admin.transaction.index', [
        'query' => $query
    ]);
}



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $transactions_id)
    {
        
        $items = TransactionDetail::with(['transaction', 'product'])
        ->where('transactions_id', $transactions_id)
        ->firstOrFail();

        $itemDetails = TransactionDetail::with(['transaction', 'product'])
        ->where('transactions_id', $transactions_id)
        ->get();
    
        return view('pages.admin.transaction.edit', [
            'items' => $items,
            'itemDetails' => $itemDetails
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    // public function update(Request $request, string $id)
    // {
    //     $data = $request->all();

    //     $item = Transaction::findOrFail($id);

    //     $item->update($data);

    //     return redirect()->route('transaction');
    // }

    public function update(Request $request, string $id)
    {
        $data = $request->all();

        $transaction = Transaction::findOrFail($id);

        // Cek jika status berubah menjadi COMPLETED dan sebelumnya belum COMPLETED
        if (
            isset($data['transaction_status']) &&
            $data['transaction_status'] === 'COMPLETED' &&
            $transaction->transaction_status !== 'COMPLETED'
        ) {
            // Ambil semua detail transaksi
            $details = TransactionDetail::where('transactions_id', $id)->get();

            foreach ($details as $detail) {
                // Update produk terjual
                $detail->product->increment('sold', $detail->qty);

                // Kurangi stok produk jika perlu
                $detail->product->decrement('quantity', $detail->qty);
            }
        }

        // Update data transaksi
        $transaction->update($data);

        return redirect()->route('transaction')->with('success', 'Status transaksi berhasil diperbarui.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
