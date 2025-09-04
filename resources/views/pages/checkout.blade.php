{{-- @extends('layouts.home')

@section('title')
    Checkout | Gege Fashion
@endsection

@section('content')
    <!-- Single Page Header -->
    <div class="py-5 container-fluid page-header">
        <h1 class="text-center text-white display-6">Checkout</h1>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="#">Pages</a></li>
            <li class="breadcrumb-item active text-white">Checkout</li>
        </ol>
    </div>

    <!-- Checkout Form -->
    <div class="py-5 container-fluid">
        <div class="container py-5">
            <h1 class="mb-4">Billing details</h1>
            <form id="checkout-form" method="POST" action="{{ route('checkout.store') }}">
                @csrf
                <div class="row g-5">
                    <!-- Left Section: Form -->
                    <div class="col-md-12 col-lg-6 col-xl-7">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-item">
                                    <label class="form-label">First Name<sup>*</sup></label>
                                    <input type="text" name="first_name" class="form-control @error('first_name') is-invalid @enderror" value="{{ old('first_name') }}">
                                    @error('first_name') <div class="text-danger">{{ $message }}</div> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-item">
                                    <label class="form-label">Last Name<sup>*</sup></label>
                                    <input type="text" name="last_name" class="form-control @error('last_name') is-invalid @enderror" value="{{ old('last_name') }}">
                                    @error('last_name') <div class="text-danger">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="form-item">
                            <label class="form-label">Address<sup>*</sup></label>
                            <input type="text" name="address" class="form-control @error('address') is-invalid @enderror" value="{{ old('address') }}">
                            @error('address') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                        <div class="form-item">
                            <label class="form-label">City<sup>*</sup></label>
                            <input type="text" name="city" class="form-control @error('city') is-invalid @enderror" value="{{ old('city') }}">
                            @error('city') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                        <div class="form-item">
                            <label class="form-label">Country<sup>*</sup></label>
                            <input type="text" name="country" class="form-control @error('country') is-invalid @enderror" value="{{ old('country') }}">
                            @error('country') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                        <div class="form-item">
                            <label class="form-label">Zip Code<sup>*</sup></label>
                            <input type="text" name="zip_code" class="form-control @error('zip_code') is-invalid @enderror" value="{{ old('zip_code') }}">
                            @error('zip_code') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                        <div class="form-item">
                            <label class="form-label">Phone<sup>*</sup></label>
                            <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}">
                            @error('phone') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <!-- Right Section: Summary -->
                    <div class="col-md-12 col-lg-6 col-xl-5">
                        <div class="table-responsive mb-4">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Products</th>
                                        <th>Name</th>
                                        <th>Price</th>
                                        <th>Qty</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $totalPrice = 0; @endphp
                                    @foreach ($checkouts as $checkout)
                                        @php
                                            $subtotal = $checkout->product->price * $checkout->qty;
                                            $totalPrice += $subtotal;
                                        @endphp
                                        <tr>
                                            <td><img src="{{ Storage::url($checkout->product->photos) }}" alt="Product" width="70"></td>
                                            <td>{{ $checkout->product->name }}</td>
                                            <td>Rp.{{ number_format($checkout->product->price) }}</td>
                                            <td>{{ $checkout->qty }}</td>
                                            <td>Rp.{{ number_format($subtotal) }}</td>
                                            <input type="hidden" name="qty" value="{{ $checkout->qty }}">
                                        </tr>
                                    @endforeach
                                    @php
                                        $ppn = $totalPrice * 0.10;
                                        $grandTotal = $totalPrice + $ppn;
                                    @endphp
                                    <tr>
                                        <td colspan="4" class="text-end"><strong>PPN 10%</strong></td>
                                        <td>Rp.{{ number_format($ppn) }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="4" class="text-end"><strong>Grand Total</strong></td>
                                        <td>
                                            <input type="hidden" name="total_price" value="{{ $grandTotal }}">
                                            <strong>Rp.{{ number_format($grandTotal) }}</strong>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="mb-4">
                            <label for="order_notes" class="form-label">Catatan untuk Penjual (opsional)</label>
                            <textarea name="order_notes" id="order_notes" class="form-control" rows="3" placeholder="Contoh: Warna dusty, ukuran 140cm, kirim hari Senin ya"></textarea>
                        </div>


                        <!-- Payment Method -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Payment Method</label>
                            <div class="form-check">
                                <input type="radio" class="form-check-input" name="payment_method" value="bank_transfer" id="bank_transfer" checked>
                                <label class="form-check-label" for="bank_transfer">Bank Transfer (via Midtrans)</label>
                            </div>
                            <div class="form-check">
                                <input type="radio" class="form-check-input" name="payment_method" value="cod" id="cod">
                                <label class="form-check-label" for="cod">Cash on Delivery (COD)</label>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="pt-4">
                            <button type="submit" id="pay-button" class="btn btn-primary w-100 py-3">Place Order</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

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
@endsection --}}

@extends('layouts.home')

@section('title')
    Checkout | Gege Fashion
@endsection

@section('content')
    <!-- Single Page Header -->
    <div class="py-5 container-fluid page-header">
        <h1 class="text-center text-white display-6">Checkout</h1>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="#">Pages</a></li>
            <li class="breadcrumb-item active text-white">Checkout</li>
        </ol>
    </div>

    <!-- Checkout Form -->
    <div class="py-5 container-fluid">
        <div class="container py-5">
            <h1 class="mb-4">Rincian Pengiriman</h1>
            <form id="checkout-form" method="POST" action="{{ route('checkout.store') }}">
                @csrf
                <input type="hidden" name="midtrans_result" id="midtrans_result"> <!-- Tambahan penting -->

                <div class="row g-5">
                    <!-- Left Section -->
                    <div class="col-md-12 col-lg-6 col-xl-7">
                        <div class="row">
                            <!-- Nama depan -->
                            <div class="col-md-6">
                                <label class="form-label">Nama Depan*</label>
                                <input type="text" name="first_name" class="form-control" required>
                            </div>
                            <!-- Nama belakang -->
                            <div class="col-md-6">
                                <label class="form-label">Nama Belakang*</label>
                                <input type="text" name="last_name" class="form-control" required>
                            </div>
                        </div>

                        <!-- Alamat dst -->
                        <label class="form-label mt-3">Alamat*</label>
                        <input type="text" name="address" class="form-control" required>

                        <label class="form-label mt-3">Kota*</label>
                        <input type="text" name="city" class="form-control" required>

                        <label class="form-label mt-3">Prov*</label>
                        <input type="text" name="country" class="form-control" required>

                        <label class="form-label mt-3">Kode Pos*</label>
                        <input type="text" name="zip_code" class="form-control" required>

                        <label class="form-label mt-3">No Telepon*</label>
                        <input type="text" name="phone" class="form-control" required>
                    </div>

                    <!-- Right Section: Ringkasan & Metode -->
                    <div class="col-md-12 col-lg-6 col-xl-5">
                        <div class="table-responsive mb-4">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Produk</th>
                                        <th>Harga</th>
                                        <th>Qty</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $totalPrice = 0; @endphp
                                    @foreach ($checkouts as $checkout)
                                        @php
                                            $subtotal = $checkout->product->price * $checkout->qty;
                                            $totalPrice += $subtotal;
                                        @endphp
                                        <tr>
                                            <td>{{ $checkout->product->name }}</td>
                                            <td>Rp.{{ number_format($checkout->product->price) }}</td>
                                            <td>{{ $checkout->qty }}</td>
                                            <td>Rp.{{ number_format($subtotal) }}</td>
                                        </tr>
                                    @endforeach
                                    @php
                                        $ppn = $totalPrice * 0.10;
                                        $grandTotal = $totalPrice + $ppn;
                                    @endphp
                                    <tr>
                                        <td colspan="3" class="text-end"><strong>PPN 10%</strong></td>
                                        <td>Rp.{{ number_format($ppn) }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="3" class="text-end"><strong>Total</strong></td>
                                        <td>
                                            <input type="hidden" name="total_price" value="{{ $grandTotal }}">
                                            <strong>Rp.{{ number_format($grandTotal) }}</strong>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <label for="order_notes" class="form-label">Catatan untuk Penjual (opsional)</label>
                        <textarea name="order_notes" id="order_notes" class="form-control" rows="3"></textarea>

                        <!-- Metode Pembayaran -->
                   <!-- Payment Method -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Metode Pembayaran</label>
                        <div class="form-check">
                            <input type="radio" class="form-check-input" name="payment_method" value="midtrans" id="midtrans" checked>
                            <label class="form-check-label" for="midtrans">Bank Transfer (Midtrans)</label>
                        </div>
                        <div class="form-check">
                            <input type="radio" class="form-check-input" name="payment_method" value="cod" id="cod">
                            <label class="form-check-label" for="cod">Cash on Delivery (COD)</label>
                        </div>
                    </div>

                        <!-- Tombol Submit -->
                        <div class="pt-4">
                            <button type="submit" class="btn btn-primary w-100">Place Order</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- <!-- Snap.js Midtrans -->
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>
    <script>
        const form = document.getElementById('checkout-form');
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const method = document.querySelector('input[name="payment_method"]:checked').value;

            if (method === 'bank_transfer') {
                fetch('/snap-token')
                    .then(res => res.json())
                    .then(data => {
                        if (!data.snap_token) {
                            alert("Gagal mendapatkan token Midtrans");
                            return;
                        }
                        window.snap.pay(data.snap_token, {
                            onSuccess: function(result) {
                                document.getElementById('midtrans_result').value = JSON.stringify(result);
                                form.submit();
                            },
                            onPending: function(result) {
                                alert('Transaksi sedang diproses.');
                            },
                            onError: function(result) {
                                alert('Pembayaran gagal.');
                            },
                            onClose: function() {
                                alert('Kamu menutup halaman pembayaran.');
                            }
                        });
                    });
            } else {
                form.submit(); // COD langsung
            }
        });
    </script> --}}
@endsection

<!-- Midtrans Snap.js -->
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>

<script>
    const form = document.getElementById('checkout-form');
    form.addEventListener('submit', function (e) {
        e.preventDefault(); // cegah submit awal

        const method = document.querySelector('input[name="payment_method"]:checked').value;

        if (method === 'bank_transfer') {
            fetch("{{ route('snap.token') }}")
                .then(res => res.json())
                .then(data => {
                    if (!data.snap_token) {
                        alert("Gagal mendapatkan Snap Token Midtrans.");
                        return;
                    }

                    // Tampilkan pop-up Midtrans
                    window.snap.pay(data.snap_token, {
                        onSuccess: function (result) {
                            // Kirim hasil ke backend lewat form
                            document.getElementById('midtrans_result').value = JSON.stringify(result);
                            form.submit(); // submit form ke checkout.store
                        },
                        onPending: function (result) {
                            alert('Transaksi sedang diproses.');
                        },
                        onError: function (result) {
                            alert('Transaksi gagal. Coba lagi.');
                        },
                        onClose: function () {
                            alert('Kamu menutup pop-up pembayaran.');
                        }
                    });
                });
        } else {
            // Jika COD, langsung submit form
            form.submit();
        }
    });
</script>

