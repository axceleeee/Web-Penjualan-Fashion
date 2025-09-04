@extends('layouts.home')

@section('content')
    <h2>Mohon tunggu, mengarahkan ke Midtrans...</h2>

    <script src="https://app.sandbox.midtrans.com/snap/snap.js" 
            data-client-key="{{ config('midtrans.client_key') }}"></script>
    <script>
        snap.pay('{{ $snapToken }}', {
            onSuccess: function(result) {
                window.location.href = "{{ route('checkout.success') }}";
            },
            onPending: function(result) {
                window.location.href = "{{ route('checkout.success') }}";
            },
            onError: function(result) {
                alert('Pembayaran gagal. Silakan ulangi.');
            }
        });
    </script>
@endsection
