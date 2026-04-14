@extends('layouts.app')

@section('content')
<div class="mb-8">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Pemesanan Tiket</h2>
            <p class="text-slate-500 mt-1">Lengkapi detail pemesanan untuk jadwal penerbangan yang Anda pilih.</p>
        </div>
        <a href="/dashboard" class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-slate-200 rounded-lg text-sm font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-50 transition-colors shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Jadwal
        </a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
    
    <div class="lg:col-span-5 flex flex-col gap-6">
        <div class="bg-white border border-slate-200/60 rounded-2xl p-6 md:p-8 shadow-sm">
            <h3 class="text-lg font-bold text-slate-900 mb-6 flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Rincian Penerbangan
            </h3>
            
            <div class="space-y-5">
                <div class="pb-5 border-b border-slate-100 flex justify-between items-center">
                    <span class="text-slate-500 text-sm font-medium">Maskapai</span>
                    <span class="text-slate-900 font-bold">{{ $schedule->plane_name }}</span>
                </div>
                
                <div class="pb-5 border-b border-slate-100 flex flex-col gap-3">
                    <span class="text-slate-500 text-sm font-medium">Rute Perjalanan</span>
                    <div class="flex items-center justify-between bg-slate-50 p-3 rounded-xl border border-slate-100">
                        <span class="font-bold text-slate-900">{{ $schedule->origin }}</span>
                        <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        <span class="font-bold text-slate-900">{{ $schedule->destination }}</span>
                    </div>
                </div>
                
                <div class="pb-5 border-b border-slate-100 grid grid-cols-2 gap-4">
                    <div>
                        <span class="block text-slate-500 text-sm font-medium mb-1">Berangkat</span>
                        <span class="font-semibold text-slate-900">{{ \Carbon\Carbon::parse($schedule->departure)->format('d M Y, H:i') }}</span>
                    </div>
                    <div>
                        <span class="block text-slate-500 text-sm font-medium mb-1">Tiba</span>
                        <span class="font-semibold text-slate-900">{{ \Carbon\Carbon::parse($schedule->arrival)->format('d M Y, H:i') }}</span>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 pt-2">
                    <div class="bg-indigo-50/50 p-4 rounded-xl border border-indigo-100/50">
                        <span class="block text-indigo-600/80 text-xs font-semibold uppercase tracking-wider mb-1">Harga / Kursi</span>
                        <span class="text-lg font-bold text-indigo-700">Rp {{ number_format($schedule->price, 0, ',', '.') }}</span>
                    </div>
                    <div class="bg-emerald-50/50 p-4 rounded-xl border border-emerald-100/50">
                        <span class="block text-emerald-600/80 text-xs font-semibold uppercase tracking-wider mb-1">Stok Tersedia</span>
                        <span class="text-lg font-bold text-emerald-700">{{ $schedule->stock }} Kursi</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="lg:col-span-7">
        <div class="bg-white border border-slate-200/60 rounded-2xl p-6 md:p-8 shadow-md shadow-indigo-100/10 relative overflow-hidden">
            <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-indigo-500 to-blue-500"></div>
            
            <h3 class="text-xl font-bold text-slate-900 mb-6 flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                Formulir Reservasi
            </h3>
            
            <form action="/booking/{{ $schedule->id }}" method="POST">
                @csrf
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Jumlah Penumpang / Kursi</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        </div>
                        <input type="number" name="total_seats" min="1" max="{{ $schedule->stock }}" required id="input_kursi" 
                               class="w-full pl-12 pr-4 py-3 bg-slate-50 border border-slate-200 text-slate-900 rounded-xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all outline-none font-medium" 
                               placeholder="Contoh: 2">
                    </div>
                    <p class="text-xs text-slate-500 mt-2">Maksimal pemesanan Anda dibatasi oleh sisa stok tiket ({{ $schedule->stock }} kursi).</p>
                </div>
                
                <div class="bg-indigo-50 border border-indigo-100 p-6 rounded-xl mb-8 flex flex-col sm:flex-row justify-between items-center sm:items-start gap-4 transition-all">
                    <div>
                        <span class="block text-sm font-semibold text-indigo-900 mb-1">Total yang harus dibayar</span>
                        <span class="text-xs text-indigo-700/80">Harga akan dihitung otomatis.</span>
                    </div>
                    <div id="total_harga" class="text-2xl md:text-3xl font-extrabold text-indigo-600 tracking-tight">
                        Rp 0
                    </div>
                </div>
                
                <button type="submit" class="w-full py-4 px-6 bg-slate-900 text-white rounded-xl font-bold text-lg shadow-lg hover:bg-indigo-600 hover:-translate-y-1 hover:shadow-indigo-200 transition-all outline-none flex justify-center items-center gap-2">
                    Lanjutkan ke Pembayaran
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </button>
            </form>
        </div>
        
        
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const inputKursi = document.getElementById('input_kursi');
        const displayTotal = document.getElementById('total_harga');
        const hargaSatuan = {{ $schedule->price }};

        if(inputKursi) {
            inputKursi.addEventListener('input', function() {
                const jumlah = parseInt(inputKursi.value) || 0;
                const total = jumlah * hargaSatuan;
                
                displayTotal.innerText = "Rp " + total.toLocaleString('id-ID');
                
                displayTotal.classList.add('scale-105', 'text-indigo-700');
                setTimeout(() => {
                    displayTotal.classList.remove('scale-105', 'text-indigo-700');
                }, 200);
            });
        }
    });
</script>
@endsection