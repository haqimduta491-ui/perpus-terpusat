<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Akun</title>
    <style>
        body { font-family: system-ui, sans-serif; margin: 2rem auto; max-width: 420px; padding: 0 1rem; color: #222; }
        label { display: block; margin-top: 1rem; }
        input { width: 100%; padding: .5rem; border: 1px solid #bbb; border-radius: 6px; box-sizing: border-box; }
        button { margin-top: 1.2rem; padding: .6rem 1rem; border: 0; border-radius: 6px; background: #2563eb; color: #fff; cursor: pointer; }
        .galat { background: #fee2e2; color: #991b1b; padding: .6rem; border-radius: 6px; margin-top: 1rem; }
    </style>
</head>
<body>
    <a href="{{ url('/') }}">&larr; Kembali ke katalog</a>
    <h1>Daftar Akun</h1>

    @if ($errors->any())
        <div class="galat">
            @foreach ($errors->all() as $e)
                <div>{{ $e }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ url('/daftar') }}">
        @csrf
        <label>Nama
            <input type="text" name="name" value="{{ old('name') }}" required>
        </label>
        <label>Email
            <input type="email" name="email" value="{{ old('email') }}" required>
        </label>
        <label>Password (minimal 8 karakter)
            <input type="password" name="password" required>
        </label>
        <label>Ulangi password
            <input type="password" name="password_confirmation" required>
        </label>
        <button type="submit">Daftar</button>
    </form>

    <p>Sudah punya akun? <a href="{{ url('/login') }}">Login</a></p>
</body>
</html>