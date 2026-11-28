<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Katalog Perpustakaan Terpusat</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }
        .kotak {
            background: #fff;
            width: 100%;
            max-width: 360px;
            padding: 28px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        h1 { font-size: 20px; margin: 0 0 18px; }
        label { display: block; font-size: 14px; margin-bottom: 4px; }
        input[type=email], input[type=password] {
            width: 100%;
            padding: 8px;
            margin-bottom: 14px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .ingat { font-size: 14px; margin-bottom: 16px; }
        button {
            width: 100%;
            padding: 10px;
            background: #2563eb;
            color: #fff;
            border: 0;
            border-radius: 4px;
            font-size: 15px;
            cursor: pointer;
        }
        .error { color: #b91c1c; font-size: 14px; margin-bottom: 12px; }
        .demo { margin-top: 18px; font-size: 12px; color: #555; border-top: 1px solid #eee; padding-top: 12px; }
        a { color: #2563eb; }
    </style>
</head>
<body>
    <div class="kotak">
        <h1>Login</h1>

        @error('email')
            <div class="error">{{ $message }}</div>
        @enderror

        <form method="POST" action="{{ url('/login') }}">
            @csrf

            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

            <div class="ingat">
                <label><input type="checkbox" name="remember" value="1"> Ingat saya</label>
            </div>

            <button type="submit">Masuk</button>
        </form>

        <div class="demo">
            <strong>Akun DEMO (hanya lokal):</strong><br>
            adminpusat@demo.test<br>
            adminperpusa@demo.test<br>
            user@demo.test<br>
            Password semuanya: demo12345
        </div>

        <p><a href="{{ url('/') }}">&larr; Kembali ke katalog</a></p>
    </div>
</body>
</html>