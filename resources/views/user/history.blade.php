@extends('layouts.app')

@section('content')
<div class="page-header">
    <h2 class="page-title">Riwayat Pemesanan Tiket Anda</h2>
    <a href="/dashboard" class="btn" style="border: 1px solid var(--light-gray); background: var(--white); color: var(--dark);">&larr; Kembali ke Dashboard</a>
</div>

@if ($orders->isEmpty())
    <div class="alert">
        Anda belum memiliki riwayat pemesanan.
    </div>
@else
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Pesawat</th>
                    <th>Rute</th>
                    <th>Kursi</th>
                    <th>Total Harga</th>
                    <th>Pembayaran</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($orders as $item)
                    <tr>
                        <td style="font-weight: 600;">{{ $item->schedule->plane_name }}</td>
                        <td>{{ $item->schedule->origin }} &rarr; {{ $item->schedule->destination }}</td>
                        <td>{{ $item->total_seats }} Kursi</td>
                        <td style="font-weight: 700;">Rp {{ number_format($item->total_price) }}</td>
                        <td>
                            @if($item->transaction)
                                <span style="font-size: 0.85rem;">{{ $item->transaction->payment_method }}</span>
                            @else
                                <span style="font-size: 0.85rem; color: var(--gray);">Belum dikonfirmasi</span>
                            @endif
                        </td>
                        <td>
                            @if($item->status === 'Lunas')
                                <span class="status-badge status-lunas">Lunas</span>
                            @elseif($item->status === 'Menunggu Verifikasi')
                                <span class="status-badge status-verifikasi">Menunggu Verifikasi</span>
                            @elseif($item->status === 'Ditolak')
                                <span class="status-badge status-ditolak">Ditolak</span>
                            @else
                                <span class="status-badge status-menunggu">Menunggu Pembayaran</span>
                            @endif
                        </td>
                        <td style="color: var(--gray);">{{ $item->created_at->format('d M Y') }}</td>
                        <td>
                            @if($item->status === 'Menunggu' && !$item->transaction)
                                <a href="/transaction/{{ $item->id }}/confirm" class="btn btn-primary" style="padding: 0.4rem 0.8rem; font-size: 0.85rem;">Bayar</a>
                            @else
                                <span style="color: var(--gray); font-size: 0.85rem;">—</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
