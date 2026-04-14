@extends('layouts.app')

@section('content')
<div class="mb-8">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Riwayat Perjalanan</h2>
            <p class="text-slate-500 mt-1">Daftar semua tiket yang telah Anda pesan.</p>
        </div>
        <a href="/dashboard" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 border border-transparent rounded-lg text-sm font-semibold text-white hover:bg-indigo-700 transition-colors shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Pesan Tiket Baru
        </a>
    </div>
</div>

@if ($orders->isEmpty())
    <div class="bg-white border border-slate-200 rounded-2xl p-10 text-center shadow-sm max-w-2xl mx-auto">
        <div class="w-20 h-20 mx-auto bg-indigo-50 text-indigo-300 rounded-full flex items-center justify-center mb-4">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 5v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
        </div>
        <h3 class="text-lg font-bold text-slate-900 mb-1">Belum Ada Riwayat Tiket</h3>
        <p class="text-slate-500 mb-6">Anda belum pernah melakukan pemesanan tiket sebelumnya. Mulai perjalanan Anda sekarang.</p>
        <a href="/dashboard" class="px-6 py-2.5 rounded-full bg-slate-900 text-white font-semibold hover:bg-indigo-600 transition-colors inline-block">
            Cari Penerbangan
        </a>
    </div>
@else
    <div class="grid grid-cols-1 gap-6">
        @foreach ($orders as $item)
        <div class="bg-white border border-slate-200/60 rounded-2xl shadow-sm hover:shadow-md transition-shadow duration-300 overflow-hidden relative">
            
            <div class="flex flex-col md:flex-row">
                <!-- Status Bar Indicator -->
                <div class="w-full md:w-2 
                    @if($item->status === 'Lunas') bg-emerald-500 
                    @elseif($item->status === 'Menunggu Verifikasi') bg-blue-500 
                    @elseif($item->status === 'Ditolak') bg-red-500 
                    @else bg-amber-500 @endif
                "></div>
                
                <div class="flex-1 p-6 md:p-8">
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-lg text-slate-900">{{ $item->schedule->plane_name }}</h3>
                                <p class="text-xs text-slate-500 font-medium">Order ID: #{{ str_pad($item->id, 5, '0', STR_PAD_LEFT) }} • {{ $item->created_at->format('d M Y') }}</p>
                            </div>
                        </div>

                        <div>
                            @if($item->status === 'Lunas')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold uppercase tracking-wide border border-emerald-100">
                                    <div class="w-1.5 h-1.5 rounded-full bg-emerald-500"></div> Lunas
                                </span>
                            @elseif($item->status === 'Menunggu Verifikasi')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-bold uppercase tracking-wide border border-blue-100">
                                    <div class="w-1.5 h-1.5 rounded-full bg-blue-500 animate-pulse"></div> Verifikasi Admin
                                </span>
                            @elseif($item->status === 'Ditolak')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-red-50 text-red-700 text-xs font-bold uppercase tracking-wide border border-red-100">
                                    <div class="w-1.5 h-1.5 rounded-full bg-red-500"></div> Ditolak
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 text-amber-700 text-xs font-bold uppercase tracking-wide border border-amber-100">
                                    <div class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></div> Menunggu Pembayaran
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center bg-slate-50/50 p-4 rounded-xl border border-slate-100">
                        <div class="md:col-span-4 flex items-center justify-between md:justify-start gap-4">
                            <div class="text-center md:text-left">
                                <span class="block text-xs font-medium text-slate-400 mb-1">Berangkat</span>
                                <span class="block font-bold text-slate-900 text-lg">{{ $item->schedule->origin }}</span>
                            </div>
                            <svg class="w-5 h-5 text-indigo-400 mx-2 rotate-90 md:rotate-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            <div class="text-center md:text-left">
                                <span class="block text-xs font-medium text-slate-400 mb-1">Tujuan</span>
                                <span class="block font-bold text-slate-900 text-lg">{{ $item->schedule->destination }}</span>
                            </div>
                        </div>

                        <div class="md:col-span-8 flex flex-wrap justify-between items-center gap-4 border-t md:border-t-0 md:border-l border-slate-200 pt-4 md:pt-0 md:pl-6">
                            <div>
                                <span class="block text-xs font-medium text-slate-500">Penumpang</span>
                                <span class="font-bold text-slate-900">{{ $item->total_seats }} Kursi</span>
                            </div>
                            <div>
                                <span class="block text-xs font-medium text-slate-500">Metode Pembayaran</span>
                                <span class="font-bold text-slate-900 text-sm">
                                    @if($item->transaction)
                                        {{ $item->transaction->payment_method }}
                                    @else
                                        <span class="text-slate-400 italic">Belum dipilih</span>
                                    @endif
                                </span>
                            </div>
                            <div class="text-right">
                                <span class="block text-xs font-medium text-slate-500">Total Harga</span>
                                <span class="font-extrabold text-indigo-600 text-lg">Rp {{ number_format($item->total_price, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    @if($item->status === 'Menunggu' && !$item->transaction)
                        <div class="mt-6 flex justify-end">
                            <a href="/transaction/{{ $item->id }}/confirm" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold rounded-lg shadow-sm hover:shadow-indigo-200 transition-all flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                                Lanjutkan Pembayaran
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
@endif

@endsection
