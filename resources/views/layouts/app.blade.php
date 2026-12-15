<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'FashionVault')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'DM Sans', sans-serif;
            background: #faf9f6;
            color: #202020;
        }

        .brand-font {
            font-family: 'Playfair Display', serif;
        }

        .navbar {
            background: #fff;
            border-bottom: 1px solid #e9e6df;
        }

        .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            letter-spacing: 2px;
        }

        .hero {
            background: #eae4d9;
            padding: 85px 0;
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2.5rem, 5vw, 4.5rem);
        }

        .fashion-card {
            background: white;
            border: 0;
            border-radius: 4px;
            overflow: hidden;
            transition: .3s;
        }

        .fashion-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px #00000012;
        }

        .fashion-card img {
            width: 100%;
            height: 310px;
            object-fit: cover;
        }

        .btn-dark-custom {
            background: #202020;
            color: white;
            border-radius: 0;
            padding: 12px 25px;
        }

        .btn-dark-custom:hover {
            background: #8a775d;
            color: white;
        }

        footer {
            background: #202020;
            color: white;
            padding: 35px 0;
            margin-top: 80px;
        }
    </style>

    @stack('styles')
</head>

<body>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container py-2">
        <a class="navbar-brand" href="{{ route('home') }}">
            FASHIONVAULT.
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">Beranda</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('catalog') }}">Katalog</a>
                </li>

                <li class="nav-item">
                    <a class="btn btn-dark btn-sm px-4" href="{{ route('login') }}">
                        Admin Login
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main>
    @yield('content')
</main>

<footer>
    <div class="container text-center">
        <h4 class="brand-font">FASHIONVAULT.</h4>
        <p class="small mb-0">Fashion Collection Management System</p>
        <p class="small mt-2 mb-0">© {{ date('Y') }} FashionVault. All Rights Reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>