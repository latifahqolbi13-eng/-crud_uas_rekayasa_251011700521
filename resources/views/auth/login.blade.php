<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Perpustakaan</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            background-color: #FEF3C7;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-card {
            background-color: #FFFFFF;
            border: 2px solid #FFE5EC;
            border-radius: 18px;
            padding: 36px 32px;
            width: 100%;
            max-width: 390px;
            box-shadow: 0 8px 24px rgba(219, 39, 119, 0.08);
            text-align: center;
        }
        .badge-petugas {
            display: inline-block;
            background-color: #FDE68A;
            color: #92400E;
            font-size: 12px;
            font-weight: 700;
            padding: 5px 14px;
            border-radius: 20px;
            margin-bottom: 14px;
        }
        .login-card h2 {
            color: #1E293B;
            font-size: 24px;
            margin-bottom: 6px;
        }
        .login-card p {
            color: #64748B;
            font-size: 13px;
            margin-bottom: 24px;
        }
        .alert-error {
            background-color: #FEE2E2;
            color: #B91C1C;
            padding: 10px 14px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 18px;
            text-align: left;
        }
        .form-group {
            text-align: left;
            margin-bottom: 16px;
        }
        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
        }
        .form-group input {
            width: 100%;
            padding: 11px 14px;
            border: 2px solid #FDE68A;
            border-radius: 10px;
            font-size: 14px;
            outline: none;
        }
        .form-group input:focus {
            border-color: #FF758F;
        }
        .btn-pink {
            width: 100%;
            background-color: #FF758F;
            color: #FFFFFF;
            border: none;
            padding: 12px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 6px;
        }
        .btn-pink:hover {
            background-color: #FF4D6D;
        }
        .back-link {
            display: inline-block;
            margin-top: 18px;
            color: #FF4D6D;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <span class="badge-petugas">Area Petugas</span>
        <h2>Login Admin</h2>
        <p>Masuk untuk mengelola data buku perpustakaan</p>

        @if($errors->any())
            <div class="alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" value="{{ old('username') }}" required autofocus>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn-pink">Masuk</button>
        </form>

        <a href="{{ route('landing') }}" class="back-link">&larr; Kembali ke Katalog</a>
    </div>
</body>
</html>
