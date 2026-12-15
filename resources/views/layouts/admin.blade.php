<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Admin Dashboard') | FashionVault</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.css">

    <style>
        body {
            background: #f5f5f5;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 250px;
            background: #202027;
            min-height: 100vh;
            color: white;
            position: fixed;
            left: 0;
            top: 0;
            padding: 25px 15px;
        }

        .sidebar h4 {
            letter-spacing: 2px;
            padding: 10px;
        }

        .sidebar a {
            display: block;
            color: #c9c9d1;
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 6px;
            margin: 5px 0;
        }

        .sidebar a:hover {
            background: #444450;
            color: white;
        }

        .main-content {
            margin-left: 250px;
            padding: 30px;
        }

        .topbar {
            background: white;
            padding: 18px 25px;
            border-radius: 8px;
            margin-bottom: 25px;
        }

        .content-card {
            background: white;
            padding: 25px;
            border-radius: 8px;
        }

        @media(max-width:768px) {
            .sidebar {
                width: 100%;
                position: relative;
                min-height: auto;
            }

            .main-content {
                margin-left: 0;
                padding: 15px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<aside class="sidebar">
    <h4>FASHIONVAULT.</h4>
    <p class="small text-secondary px-3">ADMIN PANEL</p>

    <hr>

    <a href="{{ route('admin.dashboard') }}">Dashboard</a>

    <a href="{{ route('admin.fashions.index') }}">Data Fashion</a>

    <a href="{{ route('admin.reports.index') }}">Laporan PDF</a>

    <a href="{{ route('home') }}">Lihat Website</a>

    <hr>

    <form action="{{ route('admin.logout') }}" method="POST">
        @csrf
        <button class="btn btn-outline-light btn-sm w-100">
            Logout
        </button>
    </form>
</aside>

<div class="main-content">

    <div class="topbar d-flex justify-content-between align-items-center">
        <strong>@yield('page-heading', 'Dashboard')</strong>
        <span class="small text-secondary">
            Admin: {{ auth()->user()->username }}
        </span>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.datatables.net/2.1.8/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.js"></script>

@stack('scripts')

</body>
</html>