

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Registration Completed</title>
</head>
<body>
    <h2>Hello {{ $user->name }},</h2>

    <p>
        🎉 Your registration has been completed successfully.
    </p>

    <p>
        You can now login using your email and password.
    </p>

    <p>
        <a href="{{ url('/user/login-register') }}">
            👉 Click here to Login
        </a>
    </p>

    <br>

    <p>Thanks,<br>
    {{ config('app.name') }}</p>
</body>
</html>
