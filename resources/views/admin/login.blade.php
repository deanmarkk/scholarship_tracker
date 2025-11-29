<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Fixed login toggle button in top-right */
        .login-toggle-btn {
            position: fixed;
            top: 18px;
            right: 18px;
            z-index: 1050;
            border-radius: 999px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.12);
        }

        @media (max-width: 576px) {
            .login-toggle-btn { top: 12px; right: 12px; padding: 6px 10px; font-size: 0.85rem; }
        }
    </style>
</head>

<body class="bg-light">

    <!-- Student login quick link (fixed top-right) -->
    <a href="{{ route('login') }}" class="btn btn-outline-dark login-toggle-btn">
        Student Login
    </a>

<div class="container d-flex justify-content-center align-items-center" style="height: 100vh;">
    <div class="card p-4 shadow" style="width: 420px; border-radius: 20px;">

        <h3 class="text-center mb-4 text-danger">Admin Login</h3>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.post') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required autofocus>
                @error('email')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
                @error('password')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="btn btn-danger w-100">Login</button>

        </form>

    </div>
</div>

</body>
</html>
