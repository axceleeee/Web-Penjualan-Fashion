<!-- Header -->
{{-- <header class="position-fixed top-0 start-0 w-100 z-1030 shadow-sm" --}}
<header class="fixed-top"
    style="backdrop-filter: blur(10px); background-color: rgba(255,255,255,0.95); box-shadow: 0 2px 8px rgba(0,0,0,0.1);">

    <!-- Top Info -->
    <div class="d-none d-lg-flex justify-content-between px-4 py-2 border-bottom bg-light">
        <div class="text-muted small">
            <i class="fas fa-map-marker-alt me-1 text-primary"></i>
            <a href="https://maps.app.goo.gl/ArzYodtQ2pj2Kprt7" class="text-decoration-none text-muted">Cikahuripan, 40911</a>
            <span class="mx-3">|</span>
            <i class="fas fa-envelope me-1 text-primary"></i>
            <a href="mailto:gegefashion@gmail.com" class="text-decoration-none text-muted">gegefashion@gmail.com</a>
        </div>
        <div>
            @auth
                <a href="{{ route('profile.edit') }}" class="text-muted"><i class="fas fa-user me-1"></i>Hi, {{ Auth::user()->name }}</a>
            @else
                <a href="{{ route('login') }}" class="text-muted"><i class="fas fa-user me-1"></i>Login</a>
            @endauth
        </div>
    </div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-xl navbar-light bg-transparent px-4 py-3">
        <a href="{{ route('home') }}" class="navbar-brand fw-bold text-primary fs-3">Gege Fashion</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="fa fa-bars text-primary"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav mx-auto text-center">
                <li class="nav-item">
                    <a href="{{ route('home') }}" class="nav-link{{ request()->routeIs('home') ? ' active fw-bold text-primary' : '' }}">Home</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('shop') }}" class="nav-link{{ request()->routeIs('shop') ? ' active fw-bold text-primary' : '' }}">Shop All</a>
                </li>

                <!-- Dropdown Categories -->
                <li class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                        Categories
                    </a>
                    <ul class="dropdown-menu shadow">
                        @foreach ($categories as $category)
                            <li>
                                <a class="dropdown-item" href="{{ route('shop', ['category[]' => $category->id]) }}">
                                    {{ $category->name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </li>

                <li class="nav-item">
                    <a href="{{ route('contact') }}" class="nav-link{{ request()->routeIs('contact') ? ' active fw-bold text-primary' : '' }}">Contact</a>
                </li>
            </ul>

            <div class="d-flex align-items-center">
                @auth
                    @if(Auth::user()->is_admin != 1)
                        <a href="{{ route('cart.index') }}" class="text-dark position-relative me-3">
                            <i class="fa fa-shopping-bag fa-lg"></i>
                            @php
                                $carts = \App\Models\Cart::where('users_id', Auth::id())->count();
                            @endphp
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                {{ $carts }}
                            </span>
                        </a>
                    @endif
                @endauth


                <!-- User Dropdown -->
                <div class="dropdown">
                    <a href="#" class="text-dark" data-bs-toggle="dropdown">
                        <i class="fas fa-user fa-lg"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end mt-2">
                        @auth
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Hi, {{ Auth::user()->name }}</a></li>
                            @auth
                                @if (Auth::user()->is_admin == 0)
                                    <li><a class="dropdown-item" href="{{ route('order') }}">Riwayat Pesanan</a></li>
                                    <li>
                                @endif
                            @endauth
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item" type="submit">Logout</button>
                                </form>
                            </li>
                        @else
                            <li><a class="dropdown-item" href="{{ route('login') }}">Login</a></li>
                            <li><a class="dropdown-item" href="{{ route('register') }}">Register</a></li>
                        @endauth
                    </ul>
                </div>
            </div>
        </div>
    </nav>
</header>

<!-- Spacer for fixed navbar -->
<div style="height: 130px;"></div>
