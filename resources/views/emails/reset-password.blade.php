<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
</head>
<body>
    <h1>Password Reset Request</h1>
    <p>Hi,</p>
    <p>We received a request to reset your password for your account. Your verification code is:</p>
    <h2>{{ $verificationCode }}</h2>
    <p>Click the button below to reset your password:</p>
    <a href="{{ url('password/reset', $token) }}">Reset Password</a>
    <p>If you didn't request a password reset, no further action is required.</p>
    <p>Thanks,</p>
    <p>Your Application Name</p>
</body>
</html>
