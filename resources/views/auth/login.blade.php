<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Admin Login | FashionVault</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #eae4d9;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
        }

        .login-card {
            background: white;
            width: 100%;
            max-width: 420px;
            padding: 40px;
            box-shadow: 0 15px 40px #00000012;
        }

        .brand {
            letter-spacing: 3px;
            font-size: 27px;
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="login-card">
    <div class="text-center mb-4">
        <div class="brand">FASHIONVAULT.</div>
        <p class="text-secondary small">ADMINISTRATION PORTAL</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login.process') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username"
                class="form-control"
                value="{{ old('username') }}"
                required autofocus>
        </div>

        <div class="mb-4">
            <label class="form-label">Password</label>
            <input type="password" name="password"
                class="form-control" required>
        </div>

        <button class="btn btn-dark w-100 py-2">
            Sign In
        </button>
    </form>

    <div class="text-center mt-4">
        <a href="{{ route('home') }}"
           class="text-decoration-none text-secondary small">
            Back to Website
        </a>
    </div>
</div>

</body>
</html>