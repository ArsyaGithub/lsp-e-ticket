@extends('layouts.app')

@section('content')
<div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
    <div>
        <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Panel Admin</h2>
        <p class="text-slate-500 mt-1">Kelola data jadwal penerbangan dan verifikasi transaksi tiket.</p>
    </div>
    <a href="/admin/schedules/create" class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 text-white font-semibold rounded-xl hover:bg-indigo-700 transition-colors shadow-md hover:shadow-indigo-200">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
        Tambah Jadwal Baru
    </a>
</div>

<div class="mb-10 bg-white border border-slate-200/60 rounded-2xl shadow-sm overflow-hidden">
    <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
        <h3 class="font-bold text-lg text-slate-900 flex items-center gap-2">
            <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            Daftar Jadwal Penerbangan Aktif
        </h3>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm whitespace-nowrap">
            <thead class="bg-slate-50 text-slate-500 uppercase text-xs font-semibold tracking-wider">
                <tr>
                    <th class="px-6 py-4">Maskapai</th>
                    <th class="px-6 py-4">Rute Perjalanan</th>
                    <th class="px-6 py-4">Waktu</th>
                    <th class="px-6 py-4">Harga / Kursi</th>
                    <th class="px-6 py-4">Sisa Stok</th>
                    <th class="px-6 py-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($schedules as $s)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-4 font-bold text-slate-900">{{ $s->plane_name }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2 text-slate-700 font-medium">
                                <span>{{ $s->origin }}</span>
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                                <span>{{ $s->destination }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-slate-600">
                            <div class="flex flex-col gap-1 text-xs">
                                <span><strong class="font-semibold text-slate-500">Berangkat:</strong> {{ \Carbon\Carbon::parse($s->departure)->format('d/m/y, H:i') }}</span>
                                <span><strong class="font-semibold text-slate-500">Tiba:</strong> {{ \Carbon\Carbon::parse($s->arrival)->format('d/m/y, H:i') }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 font-bold text-indigo-600">Rp {{ number_format($s->price, 0, ',', '.') }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-md font-semibold text-xs {{ $s->stock > 5 ? 'bg-emerald-50 text-emerald-700 border border-emerald-100' : 'bg-red-50 text-red-700 border border-red-100' }}">
                                {{ $s->stock }} Kursi
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <a href="/admin/schedules/edit/{{ $s->id }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-slate-100 text-slate-600 hover:bg-slate-200 hover:text-slate-900 transition-colors" title="Edit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                            </a>
                            <form action="/admin/schedules/delete/{{ $s->id }}" method="GET" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus jadwal ini? Tindakan ini tidak dapat dibatalkan.')">
                                <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-red-50 text-red-500 hover:bg-red-100 hover:text-red-700 transition-colors" title="Hapus">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    @if ($schedules->isEmpty())
        <div class="p-10 text-center flex flex-col items-center">
            <svg class="w-12 h-12 text-slate-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
            <p class="text-slate-500 font-medium">Belum ada jadwal penerbangan yang ditambahkan.</p>
        </div>
    @endif
</div>

<div class="bg-white border border-slate-200/60 rounded-2xl shadow-sm overflow-hidden">
    <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
        <h3 class="font-bold text-lg text-slate-900 flex items-center gap-2">
            <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            Pemantauan Transaksi Pesanan
        </h3>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm whitespace-nowrap">
            <thead class="bg-slate-50 text-slate-500 uppercase text-xs font-semibold tracking-wider">
                <tr>
                    <th class="px-6 py-4">ID / User</th>
                    <th class="px-6 py-4">Detail Pesanan</th>
                    <th class="px-6 py-4">Total & Metode</th>
                    <th class="px-6 py-4">Bukti TF</th>
                    <th class="px-6 py-4">Status Transaksi</th>
                    <th class="px-6 py-4 text-right">Verifikasi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($bookings as $b)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-4">
                            <span class="block text-xs font-bold text-slate-400 mb-0.5">#{{ str_pad($b->id, 5, '0', STR_PAD_LEFT) }}</span>
                            <span class="block font-bold text-slate-900">{{ $b->user->name }}</span>
                            <span class="block text-xs text-slate-500 mt-1">{{ $b->created_at->format('d/m/y, H:i') }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="block font-bold text-slate-800">{{ $b->schedule->plane_name }}</span>
                            <span class="block text-xs text-slate-600 mt-0.5">{{ $b->total_seats }} Kursi</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="block font-bold text-emerald-600">Rp {{ number_format($b->total_price, 0, ',', '.') }}</span>
                            <span class="block text-xs text-slate-500 mt-0.5 font-medium">
                                {{ $b->transaction ? $b->transaction->payment_method : 'Belum memilih' }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            @if($b->transaction && $b->transaction->proof_of_payment)
                                <a href="{{ asset('storage/' . $b->transaction->proof_of_payment) }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-slate-100 text-indigo-600 hover:bg-slate-200 hover:text-indigo-700 text-xs font-semibold rounded-lg transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                    Lihat File
                                </a>
                            @else
                                <span class="text-xs text-slate-400 italic">Tidak ada</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($b->status === 'Lunas')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold uppercase tracking-wide border border-emerald-100">
                                    <div class="w-1.5 h-1.5 rounded-full bg-emerald-500"></div> Lunas
                                </span>
                            @elseif($b->status === 'Menunggu Verifikasi')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-bold uppercase tracking-wide border border-blue-100">
                                    <div class="w-1.5 h-1.5 rounded-full bg-blue-500 animate-pulse"></div> Check Antrean
                                </span>
                            @elseif($b->status === 'Ditolak')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-red-50 text-red-700 text-xs font-bold uppercase tracking-wide border border-red-100">
                                    <div class="w-1.5 h-1.5 rounded-full bg-red-500"></div> Ditolak
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 text-amber-700 text-xs font-bold uppercase tracking-wide border border-amber-100">
                                    <div class="w-1.5 h-1.5 rounded-full bg-amber-500"></div> Menunggu
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            @if($b->transaction && $b->transaction->status === 'Menunggu Verifikasi')
                                <div class="flex items-center justify-end gap-2">
                                    <form action="/admin/transactions/approve/{{ $b->transaction->id }}" method="POST" onsubmit="return confirm('Apakah Anda yakin setuju pembayaran bukti ini benar dan lunas?')">
                                        @csrf
                                        <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 bg-emerald-50 text-emerald-600 hover:bg-emerald-100 hover:text-emerald-700 text-xs font-bold rounded-lg transition-colors border border-emerald-100">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                            Terima
                                        </button>
                                    </form>
                                    <form action="/admin/transactions/reject/{{ $b->transaction->id }}" method="POST" onsubmit="return confirm('Tolak transaksi ini? Transaksi ini akan ditandai invalid.')">
                                        @csrf
                                        <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 bg-red-50 text-red-500 hover:bg-red-100 hover:text-red-700 text-xs font-bold rounded-lg transition-colors border border-red-100">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                            Tolak
                                        </button>
                                    </form>
                                </div>
                            @elseif($b->status === 'Lunas')
                                <span class="text-xs text-emerald-600 font-bold italic flex items-center justify-end gap-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg> Selesai</span>
                            @else
                                <span class="text-xs text-slate-400 italic">Belum dikonfirmasi via web</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if ($bookings->isEmpty())
        <div class="p-10 text-center flex flex-col items-center">
            <svg class="w-12 h-12 text-slate-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 00-3 3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
            <p class="text-slate-500 font-medium">Belum ada transaksi pemesanan sama sekali.</p>
        </div>
    @endif
</div>
@endsection
