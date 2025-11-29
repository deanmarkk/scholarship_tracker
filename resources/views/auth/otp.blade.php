<form method="POST" action="/otp-verify">
    @csrf
    <input name="otp" placeholder="Enter OTP" required>
    <button type="submit">Verify</button>
</form>
