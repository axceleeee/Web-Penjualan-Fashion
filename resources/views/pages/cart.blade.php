@extends('layouts.home')

@section('title')
    Cart | Gege Fashion
@endsection

@section('content')
<!-- Page Header -->
<div class="py-5 container-fluid page-header">
    <h1 class="text-center text-white display-6">Cart</h1>
    <ol class="mb-0 breadcrumb justify-content-center">
        <li class="breadcrumb-item"><a href="{{ route('home')}}">Home</a></li>
        <li class="breadcrumb-item"><a href="#">Pages</a></li>
        <li class="text-white breadcrumb-item active">Cart</li>
    </ol>
</div>

@if (session('success'))
    <div id="success-alert" class="alert alert-success text-center">
        {{ session('success') }}
    </div>
    <script>
        setTimeout(() => {
            const alert = document.getElementById('success-alert');
            if (alert) alert.remove();
        }, 3000);
    </script>
@endif

@if (session('error'))
    <div id="error-alert" class="alert alert-danger text-center">
        {{ session('error') }}
    </div>
    <script>
        setTimeout(() => {
            const alert = document.getElementById('error-alert');
            if (alert) alert.remove();
        }, 3000);
    </script>
@endif


<!-- Cart Page Start -->
<div class="py-5 container-fluid">
    <div class="container py-5">

        <!-- Checkout Form -->
        <form id="checkout-form" action="{{ route('checkout.selected') }}" method="POST">
            @csrf
            <div class="table-responsive">
                <table class="table align-middle text-center">
                    <thead>
                        <tr>
                            <th></th>
                            <th>Products</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                            <th>Hapus</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($carts as $cart)
                            @php $itemTotal = $cart->product->price * $cart->qty; @endphp
                            <tr data-cart-id="{{ $cart->id }}">
                                <td>
                                    <input type="checkbox" name="selected_items[]" class="select-item"
                                        value="{{ $cart->id }}" data-total="{{ $itemTotal }}">
                                </td>
                                {{-- <td>
                                    <img src="{{ Storage::url($cart->product->photos) }}"
                                        class="img-fluid me-5 rounded-circle"
                                        style="width: 80px; height: 80px;" alt="">
                                </td> --}}
                                <td>
                                    <a href="{{ route('shop-detail', $cart->product->id) }}">
                                        <img src="{{ Storage::url($cart->product->photos) }}"
                                            class="img-fluid me-5 rounded-circle"
                                            style="width: 80px; height: 80px;" 
                                            alt="{{ $cart->product->name }}">
                                    </a>
                                </td>
                                <td> 
                                    <a href="{{ route('shop-detail', $cart->product->id) }}" style="text-decoration: none; color: inherit;">
                                        {{ $cart->product->name }}
                                    </a>
                                </td>
                                <td>Rp.{{ number_format($cart->product->price) }}</td>
                                <td>
                                    <input type="number" name="quantity" value="{{ $cart->qty }}" min="1"
                                        class="form-control form-control-sm text-center quantity-input"
                                        style="width: 70px; margin: 0 auto;" data-id="{{ $cart->id }}">
                                </td>
                                <td>Rp.<span class="item-total">{{ number_format($itemTotal) }}</span></td>
                                <td>
                                    <!-- Tombol hapus -->
                                    <button type="button" class="btn btn-sm btn-outline-danger rounded-circle delete-cart-btn"
                                        data-id="{{ $cart->id }}">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if(count($carts) > 0)
            <div class="row g-4 justify-content-between align-items-center mt-4">
                <div class="col-md-6">
                    <div class="d-flex align-items-center">
                        <input type="checkbox" id="select-all" class="me-2">
                        <label for="select-all" class="mb-0">Pilih semua produk</label>
                    </div>
                </div>
                <div class="col-md-6 text-end">
                    <div class="d-flex justify-content-end align-items-center bg-light p-3 rounded">
                        <h5 class="me-3 mb-0">Total: Rp.<span id="totalAmount">0</span></h5>
                        <button type="submit" id="checkoutBtn" class="btn btn-outline-warning ms-3" disabled>
                            PROCEED CHECKOUT
                        </button>
                    </div>
                </div>
            </div>
            @endif
        </form>
    </div>
</div>
<!-- Cart Page End -->

<!-- Hidden Delete Form -->
<form id="delete-form" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<!-- Script -->
<script>
    const checkboxes = document.querySelectorAll('.select-item');
    const totalAmount = document.getElementById('totalAmount');
    const selectAll = document.getElementById('select-all');
    const checkoutBtn = document.getElementById('checkoutBtn');

    function updateTotal() {
        let total = 0;
        let anyChecked = false;
        checkboxes.forEach(cb => {
            if (cb.checked) {
                total += parseInt(cb.getAttribute('data-total'));
                anyChecked = true;
            }
        });
        totalAmount.textContent = total.toLocaleString('id-ID');
        checkoutBtn.disabled = !anyChecked;
    }

    if (selectAll) {
        selectAll.addEventListener('change', function () {
            checkboxes.forEach(cb => cb.checked = this.checked);
            updateTotal();
        });
    }

    checkboxes.forEach(cb => {
        cb.addEventListener('change', updateTotal);
    });

    updateTotal();

    // Quantity update
    document.querySelectorAll('.quantity-input').forEach(input => {
        input.addEventListener('change', function () {
            const cartId = this.dataset.id;
            const quantity = this.value;

            fetch(`/cart/${cartId}`, {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ quantity: quantity }),
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const row = document.querySelector(`tr[data-cart-id="${cartId}"]`);
                    const price = parseInt(row.querySelector('td:nth-child(4)').innerText.replace(/[^\d]/g, ''));
                    const total = price * quantity;

                    row.querySelector('.item-total').innerText = total.toLocaleString('id-ID');
                    row.querySelector('.select-item').setAttribute('data-total', total);
                    updateTotal();
                }
            });
        });
    });

    // Delete item
    document.querySelectorAll('.delete-cart-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const cartId = this.dataset.id;
            if (confirm('Yakin ingin menghapus item ini dari keranjang?')) {
                const form = document.getElementById('delete-form');
                form.action = `/cart/${cartId}`;
                form.submit();
            }
        });
    });
</script>
@endsection
