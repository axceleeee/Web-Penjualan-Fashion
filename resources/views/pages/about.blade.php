@extends('layouts.home')

@section('title')
    Tentang Kami | Gege Fashion
@endsection

@section('content')

    <!-- Hero Section -->
    <div class="py-5 container-fluid page-header">
        <h1 class="text-center text-white display-6">About Us</h1>
        <ol class="mb-0 breadcrumb justify-content-center">
            {{-- <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li> --}}
            <li class="breadcrumb-item text-white active"> Be Bold, Be Stylish, Be You!</li>
        </ol>
    </div>



    <!-- About Section -->
    <section class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 mb-4">
                    <img src="{{ asset('img/gege.png') }}" class="img-fluid rounded shadow" alt="GegeFashion Store">
                </div>
                <div class="col-md-6">
                    <h2 class="mb-3">Siapa Kami?</h2>
                    <p>GegeFashion adalah toko online <span class="text-danger fw-semibold">fashion wanita</span> yang berdiri sejak tahun 2020 dan berlokasi di Bandung.</p>
                    <p>Kami menyediakan <span class="text-danger fw-semibold">pakaian berkualitas</span> seperti kemeja, gamis, blazer, cardigan, dan lainnya. Dengan pelayanan ramah dan sistem belanja mudah, kami siap mempercantik penampilan Anda.</p>
                    <p><strong>Misi kami:</strong> memberikan <span class="text-danger fw-semibold">pengalaman belanja yang menyenangkan</span> dan memperluas jangkauan pasar melalui website modern berbasis Laravel.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Visi Misi -->
    {{-- <section class="py-5 bg-light">
        <div class="container text-center">
            <h3 class="mb-4">Visi & Misi</h3>
            <div class="row">
                <div class="col-md-6">
                    <h5>Visi</h5>
                    <p>Menjadi brand fashion wanita lokal yang digemari karena kualitas dan layanan terbaik.</p>
                </div>
                <div class="col-md-6">
                    <h5>Misi</h5>
                    <ul class="list-unstyled">
                        <li>✔ Menyediakan produk up to date</li>
                        <li>✔ Memberikan layanan ramah dan cepat</li>
                        <li>✔ Mengedepankan kualitas dan kepuasan pelanggan</li>
                    </ul>
                </div>
            </div>
        </div>
    </section> --}}

@endsection
