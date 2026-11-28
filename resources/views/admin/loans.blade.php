<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin - Peminjaman</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; color: #222; }
        h1 { margin-bottom: 4px; }
        .nav { margin-bottom: 16px; }
        .nav a { margin-right: 12px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; vertical-align: top; }
        th { background: #f0f0f0; }
        .pesan { background: #e6f6e6; border: 1px solid #8c8; padding: 8px; margin-bottom: 12px; }
        .galat { background: #fde8e8; border: 1px solid #d88; padding: 8px; margin-bottom: 12px; }
        form { display: inline; }
        button { cursor: pointer; padding: 4px 8px; margin: 2px 0; }
    </style>
</head>
<body>
    <h1>Dashboard Admin</h1>
    <div class="nav">
        <a href="{{ url('/') }}">&larr; Kembali ke katalog</a>
    </div>

    @if (session('pesan'))
        <div class="pesan">{{ session('pesan') }}</div>
    @endif
    @if (session('galat'))
        <div class="galat">{{ session('galat') }}</div>
    @endif

    <h2>Peminjaman aktif</h2>

    <table>
        <thead>
            <tr>
                <th>Judul buku</th>
                <th>Peminjam</th>
                <th>Perpus</th>
                <th>Status</th>
                <th>Tanggal pinjam</th>
                <th>Batas ambil</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($loans as $loan)
                <tr>
                    <td>{{ $loan->book->judul }}</td>
                    <td>{{ $loan->user->name }}</td>
                    <td>{{ $loan->book->library->nama }}</td>
                    <td>
                        @if ($loan->status === 'requested')
                            Menunggu diambil
                        @elseif ($loan->status === 'picked_up')
                            Sedang dipinjam
                        @else
                            {{ $loan->status }}
                        @endif
                    </td>
                    <td>
                        {{ $loan->tanggal_pinjam ? \Illuminate\Support\Carbon::parse($loan->tanggal_pinjam)->format('d-m-Y H:i') : '-' }}
                    </td>
                    <td>
                        {{ $loan->batas_ambil ? \Illuminate\Support\Carbon::parse($loan->batas_ambil)->format('d-m-Y H:i') : '-' }}
                    </td>
                    <td>
                        @if ($loan->status === 'requested')
                            <form method="POST" action="{{ route('admin.loans.ambil', $loan) }}">
                                @csrf
                                <button type="submit">Konfirmasi diambil</button>
                            </form>
                            <form method="POST" action="{{ route('admin.loans.batal', $loan) }}"
                                  onsubmit="return confirm('Batalkan pengajuan ini?')">
                                @csrf
                                <button type="submit">Batalkan</button>
                            </form>
                        @elseif ($loan->status === 'picked_up')
                            <form method="POST" action="{{ route('admin.loans.kembali', $loan) }}">
                                @csrf
                                <button type="submit">Konfirmasi dikembalikan</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Tidak ada peminjaman aktif.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>