<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - iPos Web</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            padding: 24px;
            display: grid;
            place-items: center;
            font-family: "Segoe UI", Arial, sans-serif;
            color: #1e293b;
            background: #eef2f7;
        }

        .login-card {
            width: min(100%, 420px);
            padding: 34px;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            background: white;
            box-shadow: 0 18px 50px rgba(15, 23, 42, .08);
        }

        .brand {
            margin-bottom: 8px;
            color: #17283e;
            font-size: 27px;
            font-weight: 800;
        }

        .brand span {
            color: #2563eb;
        }

        .subtitle {
            margin-bottom: 28px;
            color: #64748b;
            font-size: 14px;
        }

        .field {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-size: 13px;
            font-weight: 600;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            min-height: 46px;
            padding: 11px 13px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            outline: none;
            font: inherit;
        }

        input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
        }

        .remember label {
            margin: 0;
            font-weight: 400;
        }

        .submit-button {
            width: 100%;
            min-height: 46px;
            border: 0;
            border-radius: 8px;
            color: white;
            background: #1d4ed8;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
        }

        .submit-button:hover {
            background: #1e40af;
        }

        .error {
            margin-top: 7px;
            color: #dc2626;
            font-size: 12px;
        }

        .footer {
            margin-top: 24px;
            color: #94a3b8;
            font-size: 11px;
            text-align: center;
        }

        @media (max-width: 480px) {
            body {
                padding: 16px;
            }

            .login-card {
                padding: 25px 21px;
            }

            .brand {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>
    <main class="login-card">

        <div class="brand">iPos<span>Web.</span></div>

        <p class="subtitle">
            Masuk untuk melanjutkan ke aplikasi.
        </p>

        <form method="POST" action="{{ route('login.store') }}">
            @csrf

            <div class="field">
                <label for="username">Username</label>

                <input id="username" name="username" type="text" value="{{ old('username') }}" autocomplete="username"
                    maxlength="50" required autofocus>

                @error('username')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="password">Password</label>

                <input id="password" name="password" type="password" autocomplete="current-password" required>

                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="remember">
                <input id="remember" name="remember" type="checkbox" value="1">
                <label for="remember">Ingat saya</label>
            </div>

            <button class="submit-button" type="submit">
                Masuk
            </button>
        </form>

        <div class="footer">
            iPos Web Development · Laravel 12
        </div>

    </main>
</body>

</html>