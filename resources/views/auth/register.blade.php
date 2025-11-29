<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Register</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- reCAPTCHA -->
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>

</head>

<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center" style="height: 100vh;">
    <div class="card p-4 shadow" style="width: 450px; border-radius: 20px;">

        <h3 class="text-center mb-4">Create Account</h3>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-3">
                <label>Full Name</label>
                <input type="text" class="form-control" name="name" required>
            </div>

            <div class="mb-3">
                <label>Email Address</label>
                <input type="email" class="form-control" name="email" required>
            </div>

            <div class="mb-3">
                <label>Course</label>
                <input type="text" class="form-control" name="course" required>
            </div>

            <div class="mb-3">
                <label>Age</label>
                <input type="number" class="form-control" name="age" required>
            </div>

            <div class="mb-3">
                <label>Password</label>
                <input type="password" class="form-control" name="password" required>
            </div>

            <div class="mb-3">
                <label>Confirm Password</label>
                <input type="password" class="form-control" name="password_confirmation" required>
            </div>

            <!-- GOOGLE reCAPTCHA -->
            <div class="g-recaptcha mb-3" data-sitekey="{{ env('RECAPTCHA_SITE') }}"></div>

            <button class="btn btn-success w-100">Register</button>

            <p class="text-center mt-3">
                Already registered? <a href="{{ route('login') }}">Login</a>
            </p>

        </form>

    </div>
</div>

</body>
</html>
