<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | VADIVVA STUDIO</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Playfair+Display:wght@500;600&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #f5f1eb;
            color: #292621;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 20px;
        }

        .login-container {
            width: 100%;
            max-width: 460px;
            background: #fffefa;
            padding: 45px;
            border: 1px solid #e9e3d9;
        }

        .brand {
            font-family: 'Playfair Display', serif;
            font-size: 30px;
            letter-spacing: 5px;
            text-align: center;
            margin-bottom: 8px;
        }

        .subtitle {
            text-align: center;
            color: #8a8175;
            font-size: 12px;
            letter-spacing: 2px;
            margin-bottom: 35px;
        }

        h2 {
            font-family: 'Playfair Display', serif;
            font-size: 27px;
            font-weight: 500;
            margin-bottom: 8px;
        }

        .description {
            color: #888078;
            font-size: 13px;
            margin-bottom: 28px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 12px;
            margin-bottom: 9px;
            font-weight: 600;
        }

        input {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #ded8ce;
            background: transparent;
            font-family: inherit;
            font-size: 13px;
            outline: none;
        }

        input:focus {
            border-color: #766b5e;
        }

        .error {
            color: #b33b3b;
            font-size: 12px;
            margin-top: 6px;
        }

        .login-button {
            width: 100%;
            padding: 15px;
            background: #292621;
            color: white;
            border: none;
            font-family: inherit;
            font-size: 12px;
            letter-spacing: 2px;
            cursor: pointer;
            margin-top: 8px;
        }

        .login-button:hover {
            background: #51483e;
        }

        .register-link {
            text-align: center;
            font-size: 12px;
            color: #81796f;
            margin-top: 25px;
        }

        .register-link a {
            color: #292621;
            font-weight: 600;
            text-decoration: none;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: #8a8175;
            text-decoration: none;
            font-size: 11px;
        }

        @media (max-width: 480px) {
            .login-container {
                padding: 30px 23px;
            }
        }
    </style>
</head>

<body>

    <div class="login-container">

        <div class="brand">VADIVVAA</div>
        <div class="subtitle">PHOTOGRAPHY STUDIO</div>

        <h2>Welcome Back</h2>
        <p class="description">
            Silakan masuk untuk melanjutkan reservasi fotografimu.
        </p>

        <form action="/login" method="POST">
            @csrf

            <div class="form-group">
                <label>EMAIL ADDRESS</label>
                <input
                    type="email"
                    name="email"
                    placeholder="nama@email.com"
                    value="{{ old('email') }}"
                    required
                >
                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>PASSWORD</label>
                <input
                    type="password"
                    name="password"
                    placeholder="Masukkan password"
                    required
                >
                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="login-button">
                SIGN IN
            </button>
        </form>

        <div class="register-link">
            Don't have an account?
            <a href="/register">Create Account</a>
        </div>

        <a href="/" class="back-link">BACK TO HOMEPAGE</a>

    </div>

</body>
</html>
