@extends('layouts.app')

@section('content')
<div class="page-header">
    <h2 class="page-title">Panel Admin - Manajemen E-Ticket</h2>
    <a href="/admin/schedules/create" class="btn btn-primary">+ Tambah Jadwal Baru</a>
</div>

<div class="card" style="margin-bottom: 2rem;">
    <h3 style="margin-bottom: 1.5rem; color: var(--dark);">1. Daftar Jadwal Pesawat</h3>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Pesawat</th>
                    <th>Rute</th>
                    <th>Keberangkatan</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($schedules as $s)
                    <tr>
                        <td style="font-weight: 600;">{{ $s->plane_name }}</td>
                        <td>{{ $s->origin }} &rarr; {{ $s->destination }}</td>
                        <td>{{ $s->departure }}</td>
                        <td style="font-weight: 600; color: var(--primary);">Rp {{ number_format($s->price) }}</td>
                        <td>{{ $s->stock }}</td>
                        <td>
                            <div style="display: flex; gap: 0.5rem;">
                                <a href="/admin/schedules/edit/{{ $s->id }}" class="btn" style="background: #f1f5f9; color: var(--dark); padding: 0.4rem 0.8rem; font-size: 0.85rem;">Edit</a>
                                <a href="/admin/schedules/delete/{{ $s->id }}" onclick="return confirm('Hapus jadwal ini?')" class="btn btn-danger" style="padding: 0.4rem 0.8rem; font-size: 0.85rem;">Hapus</a>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if ($schedules->isEmpty())
        <div style="padding: 2rem; text-align: center; color: var(--gray);">Belum ada jadwal yang ditambahkan.</div>
    @endif
</div>

<div class="card">
    <h3 style="margin-bottom: 1.5rem; color: var(--dark);">2. Riwayat Transaksi (Semua User)</h3>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Pemesan</th>
                    <th>Pesawat</th>
                    <th>Jumlah Kursi</th>
                    <th>Total Bayar</th>
                    <th>Metode Bayar</th>
                    <th>Bukti Bayar</th>
                    <th>Status</th>
                    <th>Waktu</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($bookings as $b)
                    <tr>
                        <td>{{ $b->id }}</td>
                        <td style="font-weight: 600;">{{ $b->user->name }}</td>
                        <td>{{ $b->schedule->plane_name }}</td>
                        <td>{{ $b->total_seats }} Kursi</td>
                        <td style="font-weight: 700; color: #10b981;">Rp {{ number_format($b->total_price) }}</td>
                        <td>
                            @if($b->transaction)
                                <span style="font-size: 0.85rem;">{{ $b->transaction->payment_method }}</span>
                            @else
                                <span style="font-size: 0.85rem; color: var(--gray);">—</span>
                            @endif
                        </td>
                        <td>
                            @if($b->transaction && $b->transaction->proof_of_payment)
                                <a href="{{ asset('storage/' . $b->transaction->proof_of_payment) }}" target="_blank" class="btn" style="background: #f1f5f9; color: var(--primary); padding: 0.3rem 0.6rem; font-size: 0.8rem;">
                                    Lihat Bukti
                                </a>
                            @else
                                <span style="font-size: 0.85rem; color: var(--gray);">—</span>
                            @endif
                        </td>
                        <td>
                            @if($b->status === 'Lunas')
                                <span class="status-badge status-lunas">Lunas</span>
                            @elseif($b->status === 'Menunggu Verifikasi')
                                <span class="status-badge status-verifikasi">Menunggu Verifikasi</span>
                            @elseif($b->status === 'Ditolak')
                                <span class="status-badge status-ditolak">Ditolak</span>
                            @else
                                <span class="status-badge status-menunggu">Menunggu Pembayaran</span>
                            @endif
                        </td>
                        <td style="color: var(--gray);">{{ $b->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            @if($b->transaction && $b->transaction->status === 'Menunggu Verifikasi')
                                <div style="display: flex; gap: 0.4rem;">
                                    <form action="/admin/transactions/approve/{{ $b->transaction->id }}" method="POST" style="margin:0;" onsubmit="return confirm('Setujui transaksi ini?')">
                                        @csrf
                                        <button type="submit" class="btn btn-primary" style="padding: 0.4rem 0.7rem; font-size: 0.8rem;">Setujui</button>
                                    </form>
                                    <form action="/admin/transactions/reject/{{ $b->transaction->id }}" method="POST" style="margin:0;" onsubmit="return confirm('Tolak transaksi ini?')">
                                        @csrf
                                        <button type="submit" class="btn btn-danger" style="padding: 0.4rem 0.7rem; font-size: 0.8rem;">Tolak</button>
                                    </form>
                                </div>
                            @else
                                <span style="color: var(--gray); font-size: 0.85rem;">—</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if ($bookings->isEmpty())
        <div style="padding: 2rem; text-align: center; color: var(--gray);">Belum ada transaksi pemesanan.</div>
    @endif
</div>
@endsection
