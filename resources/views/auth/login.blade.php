<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Fixed admin button in top-right */
        .admin-login-btn {
            position: fixed;
            top: 18px;
            right: 18px;
            z-index: 1050;
            border-radius: 999px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.12);
        }

        @media (max-width: 576px) {
            .admin-login-btn { top: 12px; right: 12px; padding: 6px 10px; font-size: 0.85rem; }
        }
    </style>
</head>

<body class="bg-light">

    <!-- Admin login quick link (fixed top-right) -->
    <a href="{{ route('admin.login') }}" class="btn btn-outline-dark admin-login-btn">
        Admin Login
    </a>

<div class="container d-flex justify-content-center align-items-center" style="height: 100vh;">
    <div class="card p-4 shadow" style="width: 420px; border-radius: 20px;">
        
        <h3 class="text-center mb-4">Student Login</h3>

        @if(session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email -->
            <div class="mb-3">
                <label>Email</label>
                <input type="email" class="form-control" name="email" required autofocus>
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label>Password</label>
                <input type="password" class="form-control" name="password" required>
            </div>

            <!-- Remember Me -->
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="remember_me" name="remember">
                <label class="form-check-label" for="remember_me">Remember me</label>
            </div>

            <button class="btn btn-primary w-100">Login</button>

            <p class="text-center mt-3">
                No account? <a href="{{ route('register') }}">Register</a>
            </p>
        </form>

    </div>
</div>

</body>
</html>
