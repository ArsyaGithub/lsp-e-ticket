<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>E-Ticket System - Beranda</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet" />

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="antialiased bg-slate-50 text-slate-800 selection:bg-indigo-500 selection:text-white">

    <!-- Navbar -->
    <nav class="fixed w-full z-50 transition-all duration-300 bg-white/80 backdrop-blur-md border-b border-slate-200/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center gap-2 cursor-pointer">
                    <div class="w-10 h-10 rounded-xl bg-indigo-600 flex items-center justify-center text-white font-bold text-xl shadow-lg shadow-indigo-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <span class="font-bold text-2xl tracking-tight text-slate-900">E-Ticket.</span>
                </div>

                <!-- Navigation Links -->
                <div class="hidden md:flex space-x-8 items-center">
                    <a href="#features" class="text-slate-600 hover:text-indigo-600 font-medium transition-colors">Fitur Utama</a>
                    <a href="#" class="text-slate-600 hover:text-indigo-600 font-medium transition-colors">Destinasi</a>
                    <a href="#" class="text-slate-600 hover:text-indigo-600 font-medium transition-colors">Testimoni</a>
                </div>

                <!-- Auth Buttons -->
                <div class="flex items-center space-x-4">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-5 py-2.5 rounded-full bg-indigo-600 text-white font-semibold hover:bg-indigo-700 transition-all shadow-md hover:shadow-indigo-200 hover:-translate-y-0.5">
                            Buka Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="hidden md:block font-medium text-slate-600 hover:text-indigo-600 transition-colors">Masuk</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-full bg-indigo-600 text-white font-semibold hover:bg-indigo-700 transition-all shadow-md hover:shadow-indigo-200 hover:-translate-y-0.5">
                                Daftar Sekarang
                            </a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden">
        <!-- Background Elements -->
        <div class="absolute inset-0 -z-10 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-indigo-50 via-white to-white"></div>
        <div class="absolute right-0 top-0 -translate-y-12 translate-x-1/3 -z-10 opacity-30">
            <div class="w-96 h-96 rounded-full bg-indigo-300 blur-3xl"></div>
        </div>
        <div class="absolute left-0 bottom-0 translate-y-1/3 -translate-x-1/3 -z-10 opacity-30">
            <div class="w-96 h-96 rounded-full bg-blue-300 blur-3xl"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative text-center">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-indigo-50 border border-indigo-100 text-indigo-700 font-medium text-sm mb-8 animate-fade-in-up md:mt-10 mt-5">
                <span class="flex h-2 w-2 relative">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-2 w-2 bg-indigo-500"></span>
                </span>
                Pemesanan Tiket Pesawat Lebih Mudah
            </div>
            
            <h1 class="text-5xl md:text-6xl lg:text-7xl font-extrabold text-slate-900 tracking-tight mb-8 leading-tight animate-fade-in-up" style="animation-delay: 100ms;">
                Keliling Dunia,<br/>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-blue-500">
                    Mulai Dari Sini.
                </span>
            </h1>
            
            <p class="mt-4 max-w-2xl text-lg md:text-xl text-slate-600 mx-auto mb-10 animate-fade-in-up" style="animation-delay: 200ms;">
                Temukan jadwal penerbangan terbaik dengan harga bersaing. Pemesanan instan, pembayaran aman, dan konfirmasi langsung di genggaman Anda.
            </p>
            
            <div class="flex flex-col sm:flex-row justify-center gap-4 animate-fade-in-up" style="animation-delay: 300ms;">
                @auth
                    <a href="{{ url('/dashboard') }}" class="px-8 py-4 rounded-full bg-indigo-600 text-white font-semibold text-lg hover:bg-indigo-700 transition-all shadow-xl shadow-indigo-200 hover:-translate-y-1 flex items-center justify-center gap-2">
                        Cari Tiket Sekarang
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                @else
                    <a href="{{ route('register') }}" class="px-8 py-4 rounded-full bg-indigo-600 text-white font-semibold text-lg hover:bg-indigo-700 transition-all shadow-xl shadow-indigo-200 hover:-translate-y-1 flex items-center justify-center gap-2">
                        Mulai Perjalanan
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                    <a href="{{ route('login') }}" class="px-8 py-4 rounded-full bg-white text-slate-700 border border-slate-200 font-semibold text-lg hover:bg-slate-50 transition-all shadow-sm hover:shadow hover:-translate-y-1 flex justify-center items-center">
                        Sudah Punya Akun?
                    </a>
                @endauth
            </div>
            
            <!-- Dashboard Mockup Element -->
            <div class="mt-20 mx-auto max-w-6xl relative animate-fade-in-up" style="animation-delay: 500ms;">
                <div class="absolute -inset-1 bg-gradient-to-r from-indigo-500 to-blue-500 rounded-2xl blur opacity-20"></div>
                <div class="relative rounded-2xl bg-white border border-slate-200/60 shadow-2xl overflow-hidden flex flex-col items-center h-auto sm:h-96 w-full pt-8 px-8 text-center">
                    
                    <div class="w-full h-8 flex justify-start items-center gap-2 mb-6 border-b border-slate-100 pb-4">
                        <div class="w-3 h-3 rounded-full bg-slate-200"></div>
                        <div class="w-3 h-3 rounded-full bg-slate-200"></div>
                        <div class="w-3 h-3 rounded-full bg-slate-200"></div>
                    </div>
                
                   <div class="w-full max-w-5xl space-y-4">
                       <div class="h-10 w-48 bg-slate-100 rounded-lg animate-pulse mb-8"></div>
                       <div class="grid grid-cols-1 md:grid-cols-3 gap-6 opacity-80">
                           <div class="h-44 bg-slate-50 border border-slate-100 p-6 rounded-xl flex flex-col justify-between">
                               <div>
                                    <div class="h-6 w-24 bg-indigo-100 rounded-md mb-4 inline-block"></div>
                                    <div class="h-4 w-3/4 bg-slate-200 rounded-md mb-2"></div>
                                    <div class="h-4 w-1/2 bg-slate-200 rounded-md mb-6"></div>
                               </div>
                               <div class="h-10 w-full bg-indigo-50 rounded-lg"></div>
                           </div>
                           <div class="h-44 bg-slate-50 border border-slate-100 p-6 rounded-xl flex flex-col justify-between">
                               <div>
                                    <div class="h-6 w-24 bg-blue-100 rounded-md mb-4 inline-block"></div>
                                    <div class="h-4 w-3/4 bg-slate-200 rounded-md mb-2"></div>
                                    <div class="h-4 w-1/2 bg-slate-200 rounded-md mb-6"></div>
                               </div>
                               <div class="h-10 w-full bg-indigo-50 rounded-lg"></div>
                           </div>
                           <div class="h-44 bg-slate-50 border border-slate-100 p-6 rounded-xl flex-col justify-between hidden md:flex">
                               <div>
                                    <div class="h-6 w-24 bg-emerald-100 rounded-md mb-4 inline-block"></div>
                                    <div class="h-4 w-3/4 bg-slate-200 rounded-md mb-2"></div>
                                    <div class="h-4 w-1/2 bg-slate-200 rounded-md mb-6"></div>
                               </div>
                               <div class="h-10 w-full bg-indigo-50 rounded-lg"></div>
                           </div>
                       </div>
                   </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div id="features" class="py-24 bg-white relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-indigo-600 font-semibold tracking-wide uppercase text-sm mb-3">Mengapa Menggunakan E-Ticket?</h2>
                <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-slate-900 sm:text-4xl text-balance">
                    Sistem Pemesanan Cerdas, Cepat, dan Terpercaya
                </p>
                <p class="mt-4 max-w-2xl text-xl text-slate-500 mx-auto">
                    Kami menghadirkan pengalaman booking tiket pesawat yang berbeda dari yang lain, dengan fokus pada kemudahan Anda.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <!-- Feature 1 -->
                <div class="bg-slate-50 rounded-2xl p-8 hover:bg-white hover:shadow-xl hover:shadow-indigo-100/50 transition-all duration-300 border border-transparent hover:border-slate-100 hover:-translate-y-2 group">
                    <div class="w-14 h-14 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-indigo-600 group-hover:text-white transition-all">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Pemesanan Instan</h3>
                    <p class="text-slate-600 leading-relaxed">Booking tiket impian Anda dalam hitungan detik. Antarmuka yang intuitif membantu Anda menyelesaikan transaksi tanpa ribet.</p>
                </div>

                <!-- Feature 2 -->
                <div class="bg-slate-50 rounded-2xl p-8 hover:bg-white hover:shadow-xl hover:shadow-indigo-100/50 transition-all duration-300 border border-transparent hover:border-slate-100 hover:-translate-y-2 group">
                    <div class="w-14 h-14 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-blue-600 group-hover:text-white transition-all">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Transaksi Aman</h3>
                    <p class="text-slate-600 leading-relaxed">Sistem pembayaran yang dijamin keamanannya dan verifikasi admin real-time memastikan tiket yang Anda booking 100% valid.</p>
                </div>

                <!-- Feature 3 -->
                <div class="bg-slate-50 rounded-2xl p-8 hover:bg-white hover:shadow-xl hover:shadow-indigo-100/50 transition-all duration-300 border border-transparent hover:border-slate-100 hover:-translate-y-2 group">
                    <div class="w-14 h-14 rounded-xl bg-purple-100 text-purple-600 flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-purple-600 group-hover:text-white transition-all">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Beragam Rute</h3>
                    <p class="text-slate-600 leading-relaxed">Pilihan rute penerbangan domestik dan internasional yang lengkap dari berbagai maskapai terkemuka dalam satu platform.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="bg-slate-900 py-20 relative overflow-hidden">
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute -top-1/2 -right-1/4 w-full h-full bg-gradient-to-b from-indigo-500/20 to-transparent rounded-full blur-3xl mix-blend-overlay transform -rotate-12"></div>
        </div>
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <h2 class="text-3xl font-extrabold text-white sm:text-4xl tracking-tight">
                <span class="block">Siap Memulai Perjalanan Anda?</span>
            </h2>
            <p class="mt-4 text-xl leading-6 text-indigo-100 max-w-2xl mx-auto">
                Buat akun Anda hari ini juga dan nikmati kemudahan booking penerbangan tanpa batas.
            </p>
            <div class="mt-10 flex justify-center gap-4 flex-col sm:flex-row">
                <a href="{{ route('register') }}" class="px-8 py-4 border border-transparent text-lg font-semibold rounded-full text-indigo-700 bg-white hover:bg-slate-50 transition-all shadow-lg hover:shadow-xl hover:-translate-y-1">
                    Daftar Sekarang Secara Gratis
                </a>
               <a href="{{ route('login') }}" class="px-8 py-4 text-lg font-semibold rounded-full text-white bg-slate-800 hover:bg-slate-700 transition-all shadow-lg hover:-translate-y-1">
                    Masuk
                </a>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-slate-950 text-slate-400 py-12 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-indigo-600 flex items-center justify-center text-white font-bold shadow-md">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <span class="font-bold text-xl text-white tracking-tight">E-Ticket.</span>
            </div>
            
            <p class="text-sm">
                &copy; {{ date('Y') }} E-Ticket System. All rights reserved.
            </p>
            
            <div class="flex space-x-6">
                <a href="#" class="text-slate-400 hover:text-white transition-colors">
                    <span class="sr-only">Twitter</span>
                    <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24"><path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84"></path></svg>
                </a>
                <a href="#" class="text-slate-400 hover:text-white transition-colors">
                    <span class="sr-only">GitHub</span>
                    <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z" clip-rule="evenodd"></path></svg>
                </a>
            </div>
        </div>
    </footer>

    <style>
        .animate-fade-in-up {
            animation: fadeInUp 0.8s ease-out forwards;
            opacity: 0;
            transform: translateY(20px);
        }
        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</body>
</html>
