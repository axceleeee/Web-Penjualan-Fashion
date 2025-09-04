@extends('layouts.home')

@section('title')
    Home | Gege Fashion
@endsection

@section('content')
    <!-- Modal Search Start -->
    <div class="modal fade" id="searchModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content rounded-0">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Search by keyword</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body d-flex align-items-center">
                    <div class="mx-auto input-group w-75 d-flex">
                        <input type="search" class="p-3 form-control" placeholder="keywords"
                            aria-describedby="search-icon-1">
                        <span id="search-icon-1" class="p-3 input-group-text"><i class="fa fa-search"></i></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal Search End -->


    <!-- Hero Start -->
    <div class="container-fluid hero-header  position-relative p-0" style="height: 80vh;">
        <div class="container h-100 d-flex align-items-center">
            <div class="row g-5 align-items-center">
                <div class="col-md-12 col-lg-8">

                    <!-- Headline -->
                    <h1 class="mb-5 display-5 text-dark fw-bold">
                        Glow Up with Gege –<br>
                        Be Bold, Be Stylish, Be You!
                    </h1>

                    <!-- Tombol -->
                    <a href="{{ route('shop') }}" 
                    class="btn btn-primary px-5 py-3 rounded-pill text-white fw-semibold">
                        Shop Now
                    </a>
                </div>
            </div>
        </div>
    </div>
    <!-- Hero End -->


    <!-- Featurs Section Start -->
    <div class="py-5 container-fluid featurs ">
        <div class="container py-4">
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="p-4 text-center rounded featurs-item bg-light">
                        <div class="mx-auto mb-5 featurs-icon btn-square rounded-circle bg-secondary">
                            <i class="text-white fas fa-tshirt fa-3x"></i>
                        </div>
                        <div class="text-center featurs-content">
                            <h5>Trusted Local Brand</h5>
                            <p class="mb-0">Brand fashion lokal terpercaya sejak 2020 <br><br></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="p-4 text-center rounded featurs-item bg-light">
                        <div class="mx-auto mb-5 featurs-icon btn-square rounded-circle bg-secondary">
                            <i class="text-white fas fa-users fa-3x"></i>
                        </div>
                        <div class="text-center featurs-content">
                            <h5>Wholesale Price Available</h5>
                            <p class="mb-0">Order grosir dengan harga lebih hemat untuk reseller & dropshipper</p>
                        </div>
                    </div>     
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="p-4 text-center rounded featurs-item bg-light">
                        <div class="mx-auto mb-5 featurs-icon btn-square rounded-circle bg-secondary">
                            <i class="text-white fas fa-credit-card fa-3x"></i>
                        </div>
                        <div class="text-center featurs-content">
                            <h5>COD & Midtrans Ready</h5>
                            <p class="mb-0">Pembayaran praktis dengan COD & Midtrans <br><br></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="p-4 text-center rounded featurs-item bg-light">
                        <div class="mx-auto mb-5 featurs-icon btn-square rounded-circle bg-secondary">
                            <i class="text-white fas fa-headset fa-3x"></i>
                        </div>
                        <div class="text-center featurs-content">
                            <h5>Fast Response Support</h5>
                            <p class="mb-0">Admin fast response via DM & Chat <br><br></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Featurs Section End -->

    <!-- Vesitable Shop Start-->
    <div class="py-5 container-fluid vesitable">
        <div class="container py-5">
            <h1 class="mb-4 text-center">New Drop</h1>
            <div class="owl-carousel vegetable-carousel">
                @foreach ($products as $product)
                    <div class="product-card">
                        <div class="product-img-wrapper">
                            <img src="{{ Storage::url($product->photos) }}" alt="{{ $product->name }}">
                        </div>
                        <div class="product-info text-center">
                            <p class="product-name">{{ $product->name }}</p>
                            <p class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                            <a href="{{ route('shop-detail', $product->id) }}" class="btn btn-outline-dark beli-btn">Beli</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- Vesitable Shop End -->

    <!-- Bestsaler Product Start -->
    <section class="py-5">
        <div class="container text-center">
            <h2 class="fw-bold display-5 mb-2">Bestseller Products</h2>
            <p class="text-muted mb-5 fs-5">Top Rated Looks — Udah Coba yang Ini?</p>

            <div class="row g-4">
                @foreach ($products as $product)
                    <div class="col-sm-6 col-md-4 col-lg-4">
                        <div class="p-4 rounded bg-light h-100 shadow-sm">
                            <div class="row align-items-center">
                                <div class="col-6">
                                    <img src="{{ Storage::url($product->photos) }}"
                                        class="img-fluid rounded-circle w-100" 
                                        alt="{{ $product->name }}">
                                </div>
                                <div class="col-6 text-start">
                                    <a href="{{ route('shop-detail', $product->id) }}" class="h6 d-block text-dark mb-1">
                                        {{ $product->name }}
                                    </a>

                                    <!-- Rating -->
                                    <div class="my-2 d-flex">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i class="fas fa-star {{ $i <= 4 ? 'text-warning' : 'text-secondary' }}"></i>
                                        @endfor
                                    </div>

                                    <!-- Harga -->
                                    <h5 class="mb-3 text-dark fw-semibold">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </h5>

                                    <!-- Tombol -->
                                    <a href="{{ route('shop-detail', $product->id) }}" 
                                    class="btn border border-dark rounded-pill text-dark">
                                        <i class="fa fa-shopping-bag me-2 text-dark"></i> Add to cart
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    <!-- Bestsaler Product End -->


    <!-- Fact Start -->
    {{-- <div class="py-5 container-fluid">
        <div class="container">
            <div class="p-5 rounded bg-light">
                <div class="row g-4 justify-content-center">
                    <div class="col-md-6 col-lg-6 col-xl-3">
                        <div class="p-5 bg-white rounded counter">
                            <i class="fa fa-users text-secondary"></i>
                            <h4>Pelanggan Terdaftar</h4>
                            <h1>{{ number_format($totalUsers) }}</h1>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-6 col-xl-3">
                        <div class="p-5 bg-white rounded counter">
                            <i class="fa fa-users text-secondary"></i> --}}
                            {{-- <h4>quality of service</h4>
                            <h1>99%</h1> --}}
                            {{-- <h4>Koleksi Produk</h4>
                            <h1>{{ number_format($totalProducts) }}</h1>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-6 col-xl-3">
                        <div class="p-5 bg-white rounded counter">
                            <i class="fa fa-users text-secondary"></i>
                            <h4>Transaksi Selesai</h4>
                            <h1>{{ number_format($transactionCompleted) }}</h1>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-6 col-xl-3">
                        <div class="p-5 bg-white rounded counter">
                            <i class="fa fa-users text-secondary"></i>
                            <h4>Produk Terjual</h4>
                            <h1>{{ number_format($totalSold) }}</h1>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}
    <!-- Fact Start -->


    <!-- Tastimonial Start -->
    <div class="py-5 container-fluid testimonial">
        <div class="container py-5">
            <div class="text-center testimonial-header">
                <h4 class="text-primary">Our Testimonial</h4>
                <h1 class="mb-5 display-5 text-dark">Our Client Saying!</h1>
            </div>
            <div class="owl-carousel testimonial-carousel">
                {{-- <div class="p-4 rounded testimonial-item img-border-radius bg-light">
                    <div class="position-relative">
                        <i class="fa fa-quote-right fa-2x text-secondary position-absolute"
                            style="bottom: 30px; right: 0;"></i>
                        <div class="pb-4 mb-4 border-bottom border-secondary">
                            <p class="mb-0">
                            </p>
                        </div>
                        <div class="d-flex align-items-center flex-nowrap">
                            <div class="rounded bg-secondary">
                                <img src="img/testimonial-1.jpg" class="rounded img-fluid"
                                    style="width: 100px; height: 100px;" alt="">
                            </div>
                            <div class="ms-4 d-block">
                                <h4 class="text-dark">Client Name</h4>
                                <p class="pb-3 m-0">Profession</p>
                                <div class="d-flex pe-5">
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> --}}
                <div class="p-4 rounded testimonial-item img-border-radius bg-light">
                    <div class="position-relative">
                        <i class="fa fa-quote-right fa-2x text-secondary position-absolute"
                            style="bottom: 30px; right: 0;"></i>
                        <div class="pb-4 mb-4 border-bottom border-secondary">
                            <p class="mb-0">Lorem Ipsum is simply dummy text of the printing Ipsum has been the
                                industry's standard dummy text ever since the 1500s,
                            </p>
                        </div>
                        <div class="d-flex align-items-center flex-nowrap">
                            <div class="rounded bg-secondary">
                                <img src="img/testimonial-1.jpg" class="rounded img-fluid"
                                    style="width: 100px; height: 100px;" alt="">
                            </div>
                            <div class="ms-4 d-block">
                                <h4 class="text-dark">Client Name</h4>
                                {{-- <p class="pb-3 m-0">Profession</p> --}}
                                {{-- <div class="d-flex pe-5">
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                </div> --}}
                                <div class="my-2 d-flex">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i class="fas fa-star {{ $i <= 4 ? 'text-warning' : 'text-secondary' }}"></i>
                                        @endfor
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- <div class="p-4 rounded testimonial-item img-border-radius bg-light">
                    <div class="position-relative">
                        <i class="fa fa-quote-right fa-2x text-secondary position-absolute"
                            style="bottom: 30px; right: 0;"></i>
                        <div class="pb-4 mb-4 border-bottom border-secondary">
                            <p class="mb-0">Lorem Ipsum is simply dummy text of the printing Ipsum has been the
                                industry's standard dummy text ever since the 1500s,
                            </p>
                        </div>
                        <div class="d-flex align-items-center flex-nowrap">
                            <div class="rounded bg-secondary">
                                <img src="img/testimonial-1.jpg" class="rounded img-fluid"
                                    style="width: 100px; height: 100px;" alt="">
                            </div>
                            <div class="ms-4 d-block">
                                <h4 class="text-dark">Client Name</h4>
                                <p class="pb-3 m-0">Profession</p>
                                <div class="d-flex pe-5">
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                    <i class="fas fa-star text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> --}}
            </div>
        </div>
    </div>
    <!-- Tastimonial End -->
@endsection
