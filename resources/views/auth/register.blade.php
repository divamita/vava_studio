<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | VADIVVA STUDIO</title>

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

        .register-container {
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
            margin-bottom: 19px;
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

        .register-button {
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

        .register-button:hover {
            background: #51483e;
        }

        .login-link {
            text-align: center;
            font-size: 12px;
            color: #81796f;
            margin-top: 25px;
        }

        .login-link a {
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
            .register-container {
                padding: 30px 23px;
            }
        }
    </style>
</head>

<body>

    <div class="register-container">

        <div class="brand">VADIVVA</div>
        <div class="subtitle">PHOTOGRAPHY STUDIO</div>

        <h2>Create Account</h2>
        <p class="description">
            Buat akun untuk memulai perjalanan fotografimu.
        </p>

        <form action="/register" method="POST">
            @csrf

            <div class="form-group">
                <label>FULL NAME</label>
                <input
                    type="text"
                    name="name"
                    placeholder="Masukkan nama lengkap"
                    value="{{ old('name') }}"
                    required
                >
                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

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
                    placeholder="Minimal 8 karakter"
                    required
                >
                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>CONFIRM PASSWORD</label>
                <input
                    type="password"
                    name="password_confirmation"
                    placeholder="Ulangi password"
                    required
                >
            </div>

            <button type="submit" class="register-button">
                CREATE ACCOUNT
            </button>
        </form>

        <div class="login-link">
            Already have an account?
            <a href="/login">Sign In</a>
        </div>

        <a href="/" class="back-link">BACK TO HOMEPAGE</a>

    </div>

</body>
</html>
