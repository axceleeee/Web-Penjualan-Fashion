<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />

    <title>@yield('title')</title>

    {{-- style link --}}
    @stack('prepend-style')
    @include('includes.style')
    @stack('addon-style')

    {{-- <style>
    #mainNavbar.sticky {
        position: fixed !important;
        top: 0;
        left: 0;
        right: 0;
        z-index: 1050;
        background-color: rgba(255, 255, 255, 0.95);
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        transition: top 0.3s, background-color 0.3s;
    }

    .top-space {
        margin-top: 160px; /* Jarak pengganti tinggi topbar */
    }
    </style> --}}


</head>

<body>
    {{-- {{ navbar }} --}}
    @include('includes.navbar')

    {{-- page content --}}
    @yield('content')

    {{-- footer --}}
    @include('includes.footer')

    {{-- script link --}}
    @stack('prepend-script')
    @include('includes.script')
    @stack('addon-script')

    {{-- <script>
    const topInfo = document.getElementById("topInfo");
    const navbar = document.getElementById("mainNavbar");
    const body = document.body;

    window.addEventListener("scroll", function () {
        let scrollY = window.scrollY;

        if (scrollY > 50) {
            topInfo.style.transform = "translateY(-100%)";
            topInfo.style.transition = "transform 0.3s ease";
            navbar.classList.add("sticky");
            document.body.classList.add("top-space");
        } else {
            topInfo.style.transform = "translateY(0)";
            navbar.classList.remove("sticky");
            document.body.classList.remove("top-space");
        }
    });
</script> --}}


</body>

</html>
