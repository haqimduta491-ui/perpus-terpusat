<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Katalog Perpustakaan Terpusat</title>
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
    </style>
</head>
<body>
    <div style="text-align:right; font-size:14px; margin-bottom:10px;">
                @auth
            Halo, {{ auth()->user()->name }} ({{ auth()->user()->role }})
            @if (in_array(auth()->user()->role, ['admin_perpus', 'admin_pusat']))
                | <a href="{{ route('admin.loans.index') }}">Dashboard Admin</a> |
            @endif
            <form method="POST" action="{{ url('/logout') }}" style="display:inline;">
                @csrf
                <button type="submit">Keluar</button>
            </form>
        @else
            <a href="{{ url('/login') }}">Login</a>
        @endauth
    </div>

    <h1>Katalog Perpustakaan Terpusat</h1>
    <small>Data dari Perpustakaan A, B, dan C</small>

    @if (session('pesan'))
        <div class="pesan">{{ session('pesan') }}</div>
    @endif
    @if (session('galat'))
        <div class="galat">{{ session('galat') }}</div>
    @endif

    <form method="GET" action="/" style="margin:1rem 0; display:flex; gap:.5rem;">
        <input type="text" name="q" value="{{ $q }}" placeholder="Cari judul atau penulis..."
               style="flex:1; padding:.5rem; border:1px solid #bbb; border-radius:6px;">
        <button type="submit" style="padding:.5rem 1rem; border:0; border-radius:6px; background:#2563eb; color:#fff; cursor:pointer;">Cari</button>
        @if ($q !== '')
            <a href="/" style="padding:.5rem 1rem; border-radius:6px; background:#6b7280; color:#fff; text-decoration:none;">Reset</a>
        @endif
    </form>
    <p>{{ $books->count() }} buku ditemukan.</p>

    <table>
        <thead>
            <tr>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Lokasi</th>
                <th>Status</th>
                <th>E-book</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        @foreach ($books as $book)
            @php
                $loanAktif = $book->loans->first();
                $bisaPinjam = false;

                if ($book->status_asal !== 'tersedia') {
                    $label = 'Dipinjam (perpus asal)';
                    $kelas = 'out';
                } elseif ($loanAktif) {
                    $label = $loanAktif->status === 'requested' ? 'Dipesan' : 'Dipinjam';
                    $kelas = 'out';
                } else {
                    $label = 'Tersedia';
                    $kelas = 'ok';
                    $bisaPinjam = true;
                }
            @endphp
            <tr>
                <td>{{ $book->judul }}</td>
                <td>{{ $book->penulis }}</td>
                <td>
                    <strong>{{ $book->library->nama }}</strong><br>
                    <small>{{ $book->library->alamat }}, {{ $book->library->kota }}</small>
                </td>
                <td><span class="badge {{ $kelas }}">{{ $label }}</span></td>
                <td>
                    @if ($book->link_ebook)
                        <a href="{{ $book->link_ebook }}" target="_blank" rel="noopener">Baca</a>
                    @else
                        -
                    @endif
                </td>
                <td>
                    @if ($bisaPinjam && auth()->check() && auth()->user()->role === 'user')
                        <form method="POST" action="{{ route('loans.store', $book) }}">
                            @csrf
                            <button type="submit">Pinjam</button>
                        </form>
                    @else
                        -
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</body>
</html>