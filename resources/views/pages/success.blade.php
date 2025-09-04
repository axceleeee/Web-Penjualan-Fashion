@extends('layouts.home')

@section('title')
    Order Success
@endsection

@section('content')
<div class="container text-center py-5">
    <h2 class="text-success">🎉 Transaksi Berhasil!</h2>
    <p>Terima kasih sudah belanja di Gege Fashion!</p>
    <a href="{{ route('home') }}" class="btn btn-primary mt-4">Kembali ke Beranda</a>
</div>
@endsection
