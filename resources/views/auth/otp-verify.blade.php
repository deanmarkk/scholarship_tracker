<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OTP Verification</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center" style="height: 100vh;">
    <div class="card p-4 shadow" style="width: 450px; border-radius: 20px;">

        <h3 class="text-center mb-4">OTP Verification</h3>

        @if(session('otp_info'))
            <div class="alert alert-warning">
                <strong>Development Mode:</strong> {{ session('otp_info') }}
            </div>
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

        <p class="text-center text-muted mb-3">Enter the 6-digit OTP sent to your email</p>

        <form method="POST" action="{{ url('/otp-verify') }}">
            @csrf

            <div class="mb-3">
                <label for="otp" class="form-label">OTP Code</label>
                <input type="text" class="form-control @error('otp') is-invalid @enderror" id="otp" name="otp" maxlength="6" placeholder="000000" required autofocus>
                @error('otp')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary w-100">Verify OTP</button>

        </form>

    </div>
</div>

</body>
</html>
