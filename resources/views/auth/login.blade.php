<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: #f2f4f7;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-card {
            background: white;
            width: 380px;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            text-align: center;
        }

        .login-card h2 {
            margin-bottom: 20px;
            color: #333;
        }

        .input-group {
            text-align: left;
            margin-bottom: 15px;
        }

        label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
            color: #555;
        }

        input[type=email], input[type=password] {
            width: 100%;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #0066ff;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
        }

        button:hover {
            background: #0050d4;
        }

        .social-btn {
            display: block;
            padding: 12px;
            border-radius: 6px;
            text-decoration: none;
            color: white;
            font-size: 15px;
            margin-top: 10px;
        }

        .google-btn {
            background: #db4437;
        }

        .facebook-btn {
            background: #1877f2;
        }

        .google-btn:hover {
            background: #ba3a2f;
        }

        .facebook-btn:hover {
            background: #0f63d1;
        }

        .register-text {
            margin-top: 15px;
        }

        .error-box {
            background: #ffe6e6;
            border-left: 4px solid red;
            padding: 10px;
            margin-bottom: 15px;
            color: #b00000;
            border-radius: 4px;
            text-align: left;
        }
    </style>
</head>

<body>

<div class="login-card">

    <h2>Login</h2>

    @if ($errors->any())
        <div class="error-box">
            <ul style="margin: 0; padding-left: 18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="input-group">
            <label>Email:</label>
            <input type="email" name="email" value="{{ old('email') }}">
        </div>

        <div class="input-group">
            <label>Password:</label>
            <input type="password" name="password">
        </div>

        <button type="submit">Login</button>
    </form>

    <a class="social-btn google-btn" href="{{ route('google.login') }}">Login with Google</a>
    <a class="social-btn facebook-btn" href="{{ route('facebook.login') }}">Login with Facebook</a>

    <p class="register-text">
        Don't have an account? <a href="{{ route('register.form') }}">Register</a>
    </p>

</div>

</body>
</html>
