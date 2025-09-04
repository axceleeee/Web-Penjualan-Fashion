@extends('layouts.home')

@section('title')
    Shop Detail | Gege Fashion
@endsection

@section('content')
    <!-- HEADER HALAMAN -->
    <div class="py-5 container-fluid page-header">
        <h1 class="text-center text-white display-6">Shop Detail</h1>
        <ol class="mb-0 breadcrumb justify-content-center">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="#">Pages</a></li>
            <li class="text-white breadcrumb-item active">Shop Detail</li>
        </ol>
    </div>

    <!-- DETAIL PRODUK -->
    <div class="py-3 mt-3 container-fluid">
        <div class="container py-4">
            <div class="mb-5 row g-4">

                <!-- TOMBOL KEMBALI -->
                <a href="{{ route('shop') }}" class="text-blue-500 text-xs hover:underline">&laquo; Back to all products</a>

                <div class="col-lg-8 col-xl-9">
                    <div class="row g-4">

                        <!-- FOTO PRODUK -->
                        <div class="col-lg-6">
                            <div class="border rounded">
                                <img src="{{ Storage::url($product->photos) }}" class="rounded img-fluid" alt="Product Image">
                            </div>
                        </div>

                        <!-- INFORMASI PRODUK -->
                        <div class="col-lg-6">
                            @php
                                // Hitung stok tersisa berdasarkan total quantity - total yang terjual
                                $stock = $product->quantity - $product->sold;
                            @endphp

                            <h4 class="fw-bold">{{ $product->name }}</h4>
                            <p>Category: {{ $product->category->name }}</p>
                            <h5 class="fw-bold text-danger">Rp {{ number_format($product->price) }}</h5>

                            <!-- BINTANG RATING -->
                            <div class="mb-3">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i class="fa fa-star {{ $i <= $product->averageRating() ? 'text-secondary' : '' }}"></i>
                                @endfor
                            </div>

                            <p>{!! $product->short_description !!}</p>

                            <!-- INFORMASI STOK -->

                             <p>Sisa stok:
                                @if ($product->stock <= 0)
                                    <span class="text-danger fw-bold">Stok habis</span>
                                @else
                                    {{ $product->stock }} pcs
                                @endif
                            </p>

                            <!-- FORM TAMBAH KE KERANJANG -->
                            @if (session('success'))
                                <div id="success-alert" class="alert alert-success text-center mb-3">
                                    {{ session('success') }}
                                </div>

                                <script>
                                    setTimeout(() => {
                                        const alert = document.getElementById('success-alert');
                                        if (alert) alert.remove();
                                    }, 3000); // Hilang setelah 3 detik
                                </script>
                            @endif
                            @if (session('error'))
                                <div id="error-alert" class="alert alert-danger text-center mb-3">
                                    {{ session('error') }}
                                </div>

                                <script>
                                    setTimeout(() => {
                                        const alert = document.getElementById('error-alert');
                                        if (alert) alert.remove();
                                    }, 3000); // Hilang setelah 3 detik
                                </script>
                            @endif
                         
                            
                            <form action="{{ route('add-to-cart', $product->id) }}" method="POST">
                                @csrf

                                <!-- INPUT KUANTITAS (QTY) -->
                            @auth
                                @if (Auth::user()->is_admin == 0)
                                    <div class="mb-4 input-group quantity" style="width: 130px;">
                                        <div class="input-group-btn">
                                            <button type="button" id="btn-minus" class="btn btn-sm btn-minus border rounded-circle bg-light">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                        </div>
                                        <input id="qty-input" type="text" name="qty"
                                            class="text-center border-0 form-control form-control-sm" value="1"
                                            min="1" max="{{ $stock }}" {{ $stock <= 0 ? 'disabled' : '' }}>
                                        <div class="input-group-btn">
                                            <button type="button" id="btn-plus" class="btn btn-sm btn-plus border rounded-circle bg-light">
                                                <i class="fa fa-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                @endif
                            @endauth

                                <!-- TOMBOL ADD TO CART -->
                                {{-- @auth
                                    <button type="submit" class="btn btn-primary rounded-pill"
                                        {{ $stock <= 0 ? 'disabled' : '' }}>
                                        <i class="fa fa-shopping-bag me-2"></i> Add to cart
                                    </button>
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-outline-primary rounded-pill">
                                        Login to Buy
                                    </a>
                                @endauth --}}
                                @auth
                                    @if (Auth::user()->is_admin == 0)
                                        <button type="submit" class="btn btn-primary rounded-pill"
                                            {{ $stock <= 0 ? 'disabled' : '' }}>
                                            <i class="fa fa-shopping-bag me-2"></i> Add to cart
                                        </button>
                                    @else
                                        <button type="button" class="btn btn-secondary rounded-pill" disabled>
                                            Admin cannot add to cart
                                        </button>
                                    @endif
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-outline-primary rounded-pill">
                                        Login to Buy
                                    </a>
                                @endauth

                            </form>
                        </div>

                        <!-- TAB DESKRIPSI & REVIEW -->
                        <div class="col-lg-12 mt-5">
                            <ul class="nav nav-tabs mb-3" id="productTabs">
                                <li class="nav-item">
                                    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#desc">Description</button>
                                </li>
                                <li class="nav-item">
                                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#reviews">Reviews</button>
                                </li>
                            </ul>

                            <div class="tab-content">
                                <!-- TAB DESKRIPSI -->
                                <div class="tab-pane fade show active" id="desc">
                                    <p>{!! $product->long_description !!}</p>
                                </div>

                                <!-- TAB REVIEW -->
                                <div class="tab-pane fade" id="reviews">
                                    @forelse ($review as $item)
                                        <div class="d-flex mb-3">
                                            <img src="{{ asset('img/avatar.jpg') }}" class="rounded-circle me-3" style="width: 60px; height: 60px;" alt="avatar">
                                            <div>
                                                <strong>{{ $item->user->name }}</strong>
                                                <div class="mb-1">
                                                    @for ($i = 1; $i <= 5; $i++)
                                                        <i class="fa fa-star {{ $i <= $item->rating ? 'text-warning' : '' }}"></i>
                                                    @endfor
                                                </div>
                                                <p class="text-muted text-sm">{{ \Carbon\Carbon::parse($item->created_at)->format('d M Y') }}</p>
                                                <p>{{ $item->description_review }}</p>
                                            </div>
                                        </div>
                                        <hr>
                                    @empty
                                        <p>No reviews yet.</p>
                                    @endforelse
                                </div>
                            </div>
                        </div>

                    </div> <!-- end .row -->
                </div> <!-- end .col -->
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<!-- SCRIPT UNTUK TOMBOL +/- QTY -->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const minusBtn = document.getElementById('btn-minus');
        const plusBtn = document.getElementById('btn-plus');
        const qtyInput = document.getElementById('qty-input');
        const maxQty = parseInt(qtyInput.getAttribute("max"));

        minusBtn.addEventListener('click', function () {
            let current = parseInt(qtyInput.value);
            if (current > 1) {
                qtyInput.value = current - 1;
            }
        });

        plusBtn.addEventListener('click', function () {
            let current = parseInt(qtyInput.value);
            if (current < maxQty) {
                qtyInput.value = current + 1;
            }
        });
    });
</script>
@endpush
