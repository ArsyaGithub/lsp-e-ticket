@extends('layouts.app')

@section('content')
<div class="mb-8">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Konfirmasi Pembayaran</h2>
            <p class="text-slate-500 mt-1">Selesaikan pembayaran untuk mengamankan tiket Anda.</p>
        </div>
        <a href="/history" class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-slate-200 rounded-lg text-sm font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-50 transition-colors shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Riwayat
        </a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
    
    <div class="lg:col-span-5 flex flex-col gap-6">
        <div class="bg-white border border-slate-200/60 rounded-2xl shadow-sm overflow-hidden">
            <div class="bg-indigo-50/50 px-6 py-4 border-b border-indigo-100 flex items-center justify-between">
                <h3 class="font-bold text-indigo-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Ringkasan Pesanan
                </h3>
            </div>
            
            <div class="p-6 space-y-4">
                <div class="flex justify-between items-center pb-4 border-b border-slate-100">
                    <span class="text-sm font-medium text-slate-500">Maskapai Penerbangan</span>
                    <span class="font-bold text-slate-900">{{ $booking->schedule->plane_name }}</span>
                </div>
                
                <div class="flex flex-col gap-2 pb-4 border-b border-slate-100">
                    <span class="text-sm font-medium text-slate-500">Rute Perjalanan</span>
                    <div class="flex items-center justify-between text-slate-900 font-bold bg-slate-50 px-3 py-2 rounded-lg border border-slate-100">
                        <span>{{ $booking->schedule->origin }}</span>
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        <span>{{ $booking->schedule->destination }}</span>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 pb-4 border-b border-slate-100">
                    <div>
                        <span class="block text-xs font-medium text-slate-500 mb-1">Berangkat</span>
                        <span class="text-sm font-bold text-slate-900">{{ \Carbon\Carbon::parse($booking->schedule->departure)->format('d M y, H:i') }}</span>
                    </div>
                    <div>
                        <span class="block text-xs font-medium text-slate-500 mb-1">Tiba</span>
                        <span class="text-sm font-bold text-slate-900">{{ \Carbon\Carbon::parse($booking->schedule->arrival)->format('d M y, H:i') }}</span>
                    </div>
                </div>

                <div class="flex justify-between items-center pb-4">
                    <span class="text-sm font-medium text-slate-500">Jumlah Penumpang</span>
                    <span class="font-bold text-slate-900 px-3 py-1 bg-slate-100 rounded-full text-sm">{{ $booking->total_seats }} Kursi</span>
                </div>
            </div>

            <div class="p-6 bg-slate-900 text-white relative overflow-hidden">
                <div class="absolute -top-10 -right-10 w-32 h-32 bg-indigo-500 rounded-full blur-2xl opacity-40"></div>
                <div class="relative z-10">
                    <span class="block text-sm font-medium text-indigo-200 mb-1">Total Pembayaran</span>
                    <div class="text-3xl font-extrabold tracking-tight">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="lg:col-span-7 flex flex-col gap-6">
        <form action="/transaction/{{ $booking->id }}/confirm" method="POST" enctype="multipart/form-data" class="bg-white border border-slate-200/60 rounded-2xl p-6 md:p-8 shadow-sm">
            @csrf

            <h3 class="text-xl font-bold text-slate-900 mb-6 flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                Pilih Metode & Upload Bukti
            </h3>

            <div class="mb-6">
                <label class="block text-sm font-semibold text-slate-700 mb-3">Pilih Kategori Pembayaran</label>
                <div class="grid grid-cols-2 gap-4">
                    <label class="cursor-pointer relative group">
                        <input type="radio" name="payment_category" value="bank" required class="peer sr-only" onchange="showProviders('bank')">
                        <div class="p-4 rounded-xl border-2 border-slate-200 bg-white text-center hover:bg-slate-50 peer-checked:border-indigo-600 peer-checked:bg-indigo-50/50 transition-all flex flex-col items-center gap-2">
                            <span class="text-3xl">🏦</span>
                            <span class="font-semibold text-sm text-slate-700 peer-checked:text-indigo-700">Transfer Bank</span>
                        </div>
                        <div class="absolute top-2 right-2 flex w-5 h-5 opacity-0 peer-checked:opacity-100 transition-opacity justify-center items-center rounded-full bg-indigo-600 text-white">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                    </label>
                    
                    <label class="cursor-pointer relative group">
                        <input type="radio" name="payment_category" value="ewallet" class="peer sr-only" onchange="showProviders('ewallet')">
                        <div class="p-4 rounded-xl border-2 border-slate-200 bg-white text-center hover:bg-slate-50 peer-checked:border-indigo-600 peer-checked:bg-indigo-50/50 transition-all flex flex-col items-center gap-2">
                            <span class="text-3xl">📱</span>
                            <span class="font-semibold text-sm text-slate-700 peer-checked:text-indigo-700">E-Wallet</span>
                        </div>
                        <div class="absolute top-2 right-2 flex w-5 h-5 opacity-0 peer-checked:opacity-100 transition-opacity justify-center items-center rounded-full bg-indigo-600 text-white">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                    </label>
                </div>
            </div>

            <div id="provider-section" class="mb-6 hidden animate-fade-in-up">
                <label class="block text-sm font-semibold text-slate-700 mb-3">Pilih Provider Transaksi</label>
                
                @php
                $banks = [
                    'BCA' => '1234 5678 90',
                    'BNI' => '0987 6543 21',
                    'BRI' => '1122 3344 55',
                    'Mandiri' => '9988 7766 55'
                ];
                $ewallets = [
                    'GoPay' => '0812 3456 7890',
                    'OVO' => '0812 3456 7890',
                    'DANA' => '0812 3456 7890',
                    'ShopeePay' => '0812 3456 7890'
                ];
                @endphp

                <div id="bank-providers" class="hidden grid-cols-1 sm:grid-cols-2 gap-3">
                    @foreach($banks as $bank => $rek)
                    <label class="cursor-pointer">
                        <input type="radio" name="payment_method" value="Bank Transfer - {{ $bank }}" class="peer sr-only">
                        <div class="py-3 px-4 rounded-xl border border-slate-200 bg-slate-50 text-left peer-checked:border-indigo-500 peer-checked:bg-indigo-50 peer-checked:text-indigo-700 peer-checked:ring-1 peer-checked:ring-indigo-500 hover:border-slate-300 transition-all flex flex-col">
                            <span class="font-bold text-sm">{{ $bank }}</span>
                            <span class="text-sm font-mono mt-1 text-slate-600 peer-checked:text-indigo-700">{{ $rek }}</span>
                            <span class="text-[11px] font-medium text-slate-400 mt-0.5 peer-checked:text-indigo-500">a.n E-Ticket Official</span>
                        </div>
                    </label>
                    @endforeach
                </div>

                <div id="ewallet-providers" class="hidden grid-cols-1 sm:grid-cols-2 gap-3">
                    @foreach($ewallets as $ewallet => $phone)
                    <label class="cursor-pointer">
                        <input type="radio" name="payment_method" value="E-Wallet - {{ $ewallet }}" class="peer sr-only">
                        <div class="py-3 px-4 rounded-xl border border-slate-200 bg-slate-50 text-left peer-checked:border-indigo-500 peer-checked:bg-indigo-50 peer-checked:text-indigo-700 peer-checked:ring-1 peer-checked:ring-indigo-500 hover:border-slate-300 transition-all flex flex-col">
                            <span class="font-bold text-sm text-balance">{{ $ewallet }}</span>
                            <span class="text-sm font-mono mt-1 text-slate-600 peer-checked:text-indigo-700">{{ $phone }}</span>
                            <span class="text-[11px] font-medium text-slate-400 mt-0.5 peer-checked:text-indigo-500">a.n E-Ticket Official</span>
                        </div>
                    </label>
                    @endforeach
                </div>
            </div>

            <div class="mb-8">
                <label class="block text-sm font-semibold text-slate-700 mb-3">Upload Bukti Transfer</label>
                <div id="upload-area" onclick="document.getElementById('proof-input').click()" 
                     class="border-2 border-dashed border-slate-300 rounded-2xl p-8 text-center cursor-pointer hover:bg-slate-50 hover:border-indigo-400 transition-all relative group flex flex-col items-center justify-center min-h-[200px]">
                    <input type="file" name="proof_of_payment" id="proof-input" accept="image/jpg,image/jpeg,image/png" required class="hidden" onchange="previewImage(event)">
                    
                    <div id="upload-placeholder" class="space-y-2 pointer-events-none">
                        <div class="w-16 h-16 bg-indigo-50 text-indigo-500 rounded-full flex items-center justify-center mx-auto mb-3 group-hover:-translate-y-1 transition-transform">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                        </div>
                        <h4 class="text-sm font-bold text-slate-800">Klik atau Drag untuk upload bukti</h4>
                        <p class="text-xs text-slate-500">Format yang didukung: JPG, JPEG, PNG (Maks. 2MB)</p>
                    </div>

                    <div id="preview-container" class="hidden w-full relative">
                        <img id="preview-image" src="" alt="Preview Bukti Pembayaran" class="mx-auto rounded-xl max-h-[250px] shadow-sm object-contain border border-slate-200">
                        <div class="absolute inset-0 bg-slate-900/40 opacity-0 hover:opacity-100 rounded-xl transition-opacity flex items-center justify-center pointer-events-none">
                            <span class="bg-black/70 text-white px-3 py-1.5 rounded-full text-xs font-semibold backdrop-blur-sm">Klik untuk mengubah file</span>
                        </div>
                    </div>
                </div>
            </div>

            @if ($errors->any())
                <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-600">
                    <div class="flex items-center gap-2 mb-2 font-bold text-red-700">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Terdapat kesalahan:
                    </div>
                    <ul class="list-disc pl-5 text-sm space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <button type="submit" class="w-full py-4 px-6 bg-indigo-600 text-white rounded-xl font-bold text-lg shadow-lg hover:bg-indigo-700 hover:-translate-y-1 hover:shadow-indigo-200 transition-all outline-none focus:ring-2 ring-indigo-500 focus:ring-offset-2">
                Konfirmasi Pembayaran
            </button>
        </form>
    </div>
</div>

<script>
    function showProviders(category) {
        const section = document.getElementById('provider-section');
        const bankProviders = document.getElementById('bank-providers');
        const ewalletProviders = document.getElementById('ewallet-providers');
        
        section.classList.remove('hidden');
        
        if (category === 'bank') {
            bankProviders.classList.remove('hidden');
            bankProviders.classList.add('grid');
            ewalletProviders.classList.add('hidden');
            ewalletProviders.classList.remove('grid');
        } else {
            ewalletProviders.classList.remove('hidden');
            ewalletProviders.classList.add('grid');
            bankProviders.classList.add('hidden');
            bankProviders.classList.remove('grid');
        }

        document.querySelectorAll('input[name="payment_method"]').forEach(r => r.checked = false);
    }

    function previewImage(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                document.getElementById('preview-image').src = e.target.result;
                document.getElementById('preview-container').classList.remove('hidden');
                document.getElementById('upload-placeholder').classList.add('hidden');
            };
            reader.readAsDataURL(file);
        }
    }
</script>

<style>
    .animate-fade-in-up {
        animation: fadeInUp 0.4s ease-out forwards;
    }
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
@endsection
