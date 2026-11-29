@extends('layouts.app')

@section('title', 'Peminjaman Saya')

@section('content')
    <a href="{{ url('/') }}">&larr; Kembali ke katalog</a>
    <h1>Peminjaman Saya</h1>

    <table>
        <thead>
            <tr>
                <th>Judul</th>
                <th>Perpus</th>
                <th>Status</th>
                <th>Tanggal pinjam</th>
                <th>Batas ambil</th>
                <th>Tanggal kembali</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($loans as $loan)
                <tr>
                    <td>{{ $loan->book->judul }}</td>
                    <td>
                        <strong>{{ $loan->book->library->nama }}</strong><br>
                        <small>{{ $loan->book->library->alamat }}, {{ $loan->book->library->kota }}</small>
                    </td>
                    <td>
                        @switch($loan->status)
                            @case('requested') Menunggu diambil @break
                            @case('picked_up') Sedang dipinjam @break
                            @case('returned') Sudah dikembalikan @break
                            @case('cancelled') Dibatalkan @break
                            @default {{ $loan->status }}
                        @endswitch
                    </td>
                    <td>{{ $loan->tanggal_pinjam ? \Illuminate\Support\Carbon::parse($loan->tanggal_pinjam)->format('d-m-Y H:i') : '-' }}</td>
                    <td>{{ $loan->status === 'requested' && $loan->batas_ambil ? \Illuminate\Support\Carbon::parse($loan->batas_ambil)->format('d-m-Y H:i') : '-' }}</td>
                    <td>{{ $loan->tanggal_kembali ? \Illuminate\Support\Carbon::parse($loan->tanggal_kembali)->format('d-m-Y H:i') : '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="6">Belum ada peminjaman.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection