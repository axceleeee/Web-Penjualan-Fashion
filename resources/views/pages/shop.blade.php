@extends('layouts.home')

@section('title')
    Shop | Gege Fashion
@endsection

@section('content')
    <!-- Hero Page Header -->
    <div class="py-5 container-fluid page-header">
        <h1 class="text-center text-white display-6">Shop All</h1>
        <ol class="mb-0 breadcrumb justify-content-center">
            <li class="breadcrumb-item"><a href="{{ route('home')}}">Home</a></li>
            <li class="breadcrumb-item text-white active">Shop All</li>
        </ol>
    </div>

    <!-- Main Shop Content -->
    <div class="py-5 container">
        <div class="row">
            <!-- Sidebar Filter -->
            <div class="col-lg-3">
                <form method="GET" action="{{ route('shop') }}">
                    <div class="card p-3 shadow-sm rounded-3">
                        <!-- Search -->
                        <div class="mb-3">
                            <input type="text" name="search" class="form-control" placeholder="Cari produk..."
                                   value="{{ request('search') }}"
                                   onchange="this.form.submit()">
                        </div>

                        <!-- Accordion Filter -->
                        <div class="accordion" id="filterAccordion">
                            <!-- Harga Maksimal -->
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseHarga">
                                        Harga
                                    </button>
                                </h2>
                                <div id="collapseHarga" class="accordion-collapse collapse">
                                {{-- <div id="collapseHarga" class="accordion-collapse collapse" data-bs-parent="#filterAccordion"> --}}
                                    <div class="accordion-body">
                                        <label for="price">Rp <span id="priceValue">{{ request('price') ?? 200000 }}</span></label>
                                        <input type="range" id="price" name="price" min="0" max="200000"
                                               value="{{ request('price') ?? 200000 }}"
                                               oninput="document.getElementById('priceValue').innerText = this.value"
                                               onchange="this.form.submit()" class="form-range">
                                    </div>
                                </div>
                            </div>

                            <!-- Kategori -->
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseKategori">
                                        Kategori
                                    </button>
                                </h2>
                                {{-- <div id="collapseKategori" class="accordion-collapse collapse" data-bs-parent="#filterAccordion"> hanya terbuka salahsatu --}}
                                <div id="collapseKategori" class="accordion-collapse collapse">
                                    <div class="accordion-body">
                                        @foreach ($categories as $category)
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="category[]"
                                                       value="{{ $category->id }}"
                                                       {{ is_array(request('category')) && in_array($category->id, request('category')) ? 'checked' : '' }}
                                                       onchange="this.form.submit()">
                                                <label class="form-check-label">{{ $category->name }}</label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Produk List -->
            <div class="col-lg-9">
                <div class="mb-4">
                    {{-- <h2 class="fw-bold">All Products</h2> --}}
                    <h2 class="mb-4">
                        {{ request('category') 
                            ? '' . implode(', ', \App\Models\Category::whereIn('id', request('category'))->pluck('name')->toArray()) 
                            : 'All Products' }}
                    </h2>
                </div>
                <div class="row g-4">
                    @forelse ($products as $item)
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 shadow-sm border-0">
                                <a href="{{ route('shop-detail', $item->id) }}">
                                    {{-- <img src="{{ Storage::url($item->photos) }}" class="card-img-top" alt="{{ $item->name }}"> --}}
                                    <img src="{{ asset('storage/' . $item->photos) }}" class="card-img-top" alt="{{ $item->name }}">

                                </a>
                                <div class="card-body">
                                    <span class="badge bg-secondary mb-2">{{ $item->category->name }}</span>
                                    <h6 class="card-title">{{ $item->name }}</h6>
                                    <p class="fw-bold">Rp {{ number_format($item->price) }}</p>
                                    <p class="text-muted small">{{ Str::limit($item->thumb_description, 35) }}</p>
                                </div>
                                <div class="card-footer bg-transparent border-0">
                                    <a href="{{ route('shop-detail', $item->id) }}"
                                       class="btn btn-outline-primary w-100">Detail</a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <p class="text-center">Produk tidak ditemukan.</p>
                        </div>
                    @endforelse

                    <!-- Pagination -->
                    <div class="col-12 d-flex justify-content-center mt-4">
                        {{ $products->withQueryString()->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Tambahkan script jika belum ada -->
    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @endpush
@endsection
