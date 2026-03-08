<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .register-box {
            background: #ffffff;
            padding: 30px;
            width: 380px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .register-box h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #111827;
        }

        .register-box input {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 6px;
            border: 1px solid #d1d5db;
            outline: none;
            font-size: 14px;
        }

        .register-box input:focus {
            border-color: #4f46e5;
        }

        .register-box button {
            width: 100%;
            padding: 12px;
            background: #4f46e5;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }

        .register-box button:hover {
            background: #4338ca;
        }

        .login-link {
            text-align: center;
            margin-top: 15px;
        }

        .login-link a {
            text-decoration: none;
            color: #4f46e5;
        }
    </style>
</head>

<body>

<div class="register-box">
    <h2>Create Account</h2>

    <form method="POST" action="/register">
        @csrf

        <input name="name" placeholder="Name">
        <input name="email" placeholder="Email">
        <input type="password" name="password" placeholder="Password">
        <input type="password" name="password_confirmation" placeholder="Confirm Password">

        <button type="submit">Register</button>
    </form>

    <div class="login-link">
        <p>Already have an account?
            <a href="/login">Login</a>
        </p>
    </div>
</div>

</body>
</html>