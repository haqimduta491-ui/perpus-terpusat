<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Katalog Perpustakaan Terpusat')</title>
    <style>
        body { font-family: system-ui, sans-serif; margin: 2rem auto; max-width: 1000px; padding: 0 1rem; color: #222; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { text-align: left; padding: .6rem; border-bottom: 1px solid #e5e5e5; vertical-align: top; }
        th { background: #f3f4f6; }
        .badge { padding: .15rem .5rem; border-radius: 999px; font-size: .85rem; }
        .ok { background: #dcfce7; color: #166534; }
        .out { background: #fee2e2; color: #991b1b; }
        .pesan { background: #dcfce7; color: #166534; padding: .6rem; border-radius: 6px; margin-top: 1rem; }
        .galat { background: #fee2e2; color: #991b1b; padding: .6rem; border-radius: 6px; margin-top: 1rem; }
        small { color: #666; }
        form.inline { display: inline; }
        button { cursor: pointer; padding: 4px 8px; margin: 2px 0; }
        .topbar { text-align: right; font-size: 14px; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="topbar">
        @auth
            Halo, {{ auth()->user()->name }} ({{ auth()->user()->role }})
            @if (in_array(auth()->user()->role, ['admin_perpus', 'admin_pusat']))
                | <a href="{{ route('admin.loans.index') }}">Dashboard Admin</a> |
            @endif
            @if (auth()->user()->role === 'user')
                | <a href="{{ route('my.loans') }}">Peminjaman Saya</a> |
            @endif
            <form class="inline" method="POST" action="{{ url('/logout') }}">
                @csrf
                <button type="submit">Keluar</button>
            </form>
        @else
            <a href="{{ url('/login') }}">Login</a> | <a href="{{ url('/daftar') }}">Daftar</a>
        @endauth
    </div>

    @if (session('pesan'))
        <div class="pesan">{{ session('pesan') }}</div>
    @endif
    @if (session('galat'))
        <div class="galat">{{ session('galat') }}</div>
    @endif

    @yield('content')
</body>
</html>