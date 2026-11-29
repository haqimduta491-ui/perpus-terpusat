@extends('layouts.app')

@section('title', 'Katalog Perpustakaan Terpusat')

@section('content')
    <h1>Katalog Perpustakaan Terpusat</h1>
    <small>Data dari Perpustakaan A, B, dan C</small>

    <form method="GET" action="/" style="margin:1rem 0; display:flex; gap:.5rem;">
        <input type="text" name="q" value="{{ $q }}" placeholder="Cari judul atau penulis..."
               style="flex:1; padding:.5rem; border:1px solid #bbb; border-radius:6px;">
        <button type="submit" style="padding:.5rem 1rem; border:0; border-radius:6px; background:#2563eb; color:#fff;">Cari</button>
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
                        <form class="inline" method="POST" action="{{ route('loans.store', $book) }}"
                              onsubmit="var b=this.querySelector('button'); if (b.disabled) { return false; } b.disabled = true; b.textContent = 'Memproses...';">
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
@endsection