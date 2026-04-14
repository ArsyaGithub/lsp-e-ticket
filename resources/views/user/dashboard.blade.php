@extends('layouts.app')

@section('content')
<div class="mb-8 md:mb-12">
    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-indigo-50 border border-indigo-100 text-indigo-700 font-medium text-xs mb-4">
        <span class="flex h-1.5 w-1.5 relative">
          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
          <span class="relative inline-flex rounded-full h-1.5 w-1.5 bg-indigo-500"></span>
        </span>
        Penerbangan Tersedia
    </div>
    <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 tracking-tight">Temukan Jadwal<br>Penerbangan Anda</h2>
    <p class="text-slate-500 mt-2 text-lg">Pilih dari berbagai rute perjalanan dengan harga terbaik hari ini.</p>
</div>

@if($schedules->isEmpty())
    <div class="bg-white border border-slate-200 rounded-2xl p-10 text-center shadow-sm">
        <div class="w-20 h-20 mx-auto bg-slate-50 text-slate-300 rounded-full flex items-center justify-center mb-4">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
        </div>
        <h3 class="text-lg font-bold text-slate-900 mb-1">Tidak Ada Jadwal</h3>
        <p class="text-slate-500">Maaf, saat ini tidak ada jadwal penerbangan yang tersedia. Silakan cek kembali nanti.</p>
    </div>
@else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($schedules as $item)
        <div class="bg-white border border-slate-200/60 rounded-2xl p-6 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col group relative overflow-hidden">
            <!-- Decorative Gradient -->
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-bl from-indigo-50 to-transparent -z-10 rounded-bl-full opacity-50 group-hover:from-indigo-100 transition-colors"></div>

            <div class="mb-5 pb-5 border-b border-slate-100 flex justify-between items-start">
                <div>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-slate-100 text-slate-600 text-xs font-semibold uppercase tracking-wider mb-2">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                        Maskapai
                    </span>
                    <h3 class="font-bold text-xl text-slate-900">{{ $item->plane_name }}</h3>
                </div>
                <!-- Stock Badge -->
                <div class="px-3 py-1 rounded-full bg-emerald-50 border border-emerald-100 text-emerald-700 text-xs font-bold leading-tight flex items-center gap-1 shadow-sm">
                    <div class="w-1.5 h-1.5 rounded-full bg-emerald-500"></div>
                    Sisa {{ $item->stock }} Kursi
                </div>
            </div>
            
            <div class="flex items-center justify-between mb-5">
                <div class="text-center">
                    <p class="text-xl font-bold text-slate-900">{{ $item->origin }}</p>
                    <p class="text-sm text-slate-500 mt-0.5">{{ \Carbon\Carbon::parse($item->departure)->format('d M - H:i') }}</p>
                </div>
                
                <div class="flex-1 flex flex-col items-center px-4">
                    <div class="w-full flex items-center">
                        <div class="h-px bg-slate-300 flex-1"></div>
                        <svg class="w-5 h-5 text-indigo-400 mx-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        <div class="h-px bg-slate-300 flex-1"></div>
                    </div>
                </div>

                <div class="text-center">
                    <p class="text-xl font-bold text-slate-900">{{ $item->destination }}</p>
                    <p class="text-sm text-slate-500 mt-0.5">{{ \Carbon\Carbon::parse($item->arrival)->format('d M - H:i') }}</p>
                </div>
            </div>
            
            <div class="mt-auto pt-5 border-t border-slate-100 flex items-center justify-between">
                <div>
                    <p class="text-xs text-slate-500 font-medium mb-0.5">Harga Tiket</p>
                    <p class="text-2xl font-extrabold text-indigo-600">Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                </div>
                <a href="/booking/{{ $item->id }}" class="px-5 py-2.5 rounded-xl bg-slate-900 text-white font-semibold text-sm hover:bg-indigo-600 transition-colors shadow-md">
                    Pesan
                </a>
            </div>
        </div>
        @endforeach
    </div>
@endif
@endsection