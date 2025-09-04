@extends('layouts.home')

@section('title', 'Checkout')

@section('content')
<div class="container py-5">
    <h3>Checkout Produk Terpilih</h3>
<form action="{{ route('checkout.selected') }}" method="POST">
    @csrf
    @foreach ($carts as $cart)
        <input type="checkbox" name="selected_items[]" value="{{ $cart->id }}">
        {{ $cart->product->name }}
    @endforeach
    <button type="submit">Checkout Terpilih</button>
</form>

<!-- Midtrans Snap.js -->
  <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>

<script>
document.getElementById('checkout-form').addEventListener('submit', function (e) {
    e.preventDefault(); // Cegah submit default
    const method = document.querySelector('input[name="payment_method"]:checked')?.value;

    if (method === 'bank_transfer') {
        fetch('/snap-token', {
            method: 'GET',
        })
        .then(res => res.json())
        .then(data => {
            window.snap.pay(data.snap_token, {
                onSuccess: function (result) {
                    // Set data transaksi ke input hidden
                    document.getElementById('midtrans_result').value = JSON.stringify(result);

                    // Submit form setelah sukses
                    e.target.submit();
                },
                onPending: function (result) {
                    alert('Transaksi sedang diproses');
                },
                onError: function (result) {
                    alert('Terjadi kesalahan pembayaran.');
                },
                onClose: function () {
                    alert('Kamu menutup pembayaran sebelum selesai.');
                }
            });
        });
    } else {
        // Jika COD, langsung submit form
        e.target.submit();
    }
});
</script>

    </script>
@endsection
