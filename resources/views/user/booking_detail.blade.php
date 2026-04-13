@extends('layouts.app')

@section('content')
<div class="page-header">
    <h2 class="page-title">Konfirmasi Pemesanan Tiket</h2>
    <a href="/dashboard" class="btn" style="border: 1px solid var(--light-gray); background: var(--white); color: var(--dark);">&larr; Kembali ke Jadwal</a>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; align-items: start;">
    <div class="card">
        <h3 style="margin-bottom: 1.5rem; color: var(--primary);">Rincian Pesawat</h3>
        
        <div style="margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 1px solid var(--light-gray);">
            <div style="font-size: 0.9rem; color: var(--gray);">Nama Pesawat</div>
            <div style="font-size: 1.1rem; font-weight: 600;">{{ $schedule->plane_name }}</div>
        </div>
        
        <div style="margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 1px solid var(--light-gray);">
            <div style="font-size: 0.9rem; color: var(--gray);">Rute</div>
            <div style="font-size: 1.1rem; font-weight: 600;">{{ $schedule->origin }} <span style="color:var(--gray);">&rarr;</span> {{ $schedule->destination }}</div>
        </div>
        
        <div style="margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 1px solid var(--light-gray);">
            <div style="font-size: 0.9rem; color: var(--gray);">Waktu Berangkat</div>
            <div style="font-size: 1.1rem; font-weight: 600;">{{ $schedule->departure }}</div>
        </div>

        <div style="display: flex; justify-content: space-between; margin-bottom: 1rem;">
            <div>
                <div style="font-size: 0.9rem; color: var(--gray);">Harga per Kursi</div>
                <div style="font-size: 1.2rem; font-weight: 700; color: var(--primary);">Rp {{ number_format($schedule->price) }}</div>
            </div>
            <div style="text-align: right;">
                <div style="font-size: 0.9rem; color: var(--gray);">Stok Tersedia</div>
                <div style="font-size: 1.2rem; font-weight: 700;">{{ $schedule->stock }} Kursi</div>
            </div>
        </div>
    </div>
    
    <div class="card">
        <h3 style="margin-bottom: 1.5rem;">Formulir Pemesanan</h3>
        
        <form action="/booking/{{ $schedule->id }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Masukkan Jumlah Kursi</label>
                <input type="number" name="total_seats" min="1" max="{{ $schedule->stock }}" class="form-control" required id="input_kursi" placeholder="Contoh: 2">
            </div>
            
            <div style="background: #f8fafc; padding: 1.5rem; border-radius: 0.5rem; margin: 1.5rem 0; border: 1px solid var(--light-gray);">
                <div style="font-size: 0.9rem; color: var(--gray); margin-bottom: 0.5rem;">Total Harga:</div>
                <div id="total_harga" style="font-size: 1.8rem; font-weight: 800; color: var(--primary);">Rp 0</div>
            </div>
            
            <button type="submit" class="btn btn-primary btn-block" style="padding: 1rem; font-size: 1.1rem;">Konfirmasi &amp; Pesan Sekarang</button>
        </form>
    </div>
</div>

<script>
    const inputKursi = document.getElementById('input_kursi');
    const displayTotal = document.getElementById('total_harga');
    const hargaSatuan = {{ $schedule->price }};

    inputKursi.addEventListener('input', function() {
        const jumlah = inputKursi.value;
        const total = jumlah * hargaSatuan;
        
        // Format ke rupiah sederhana
        displayTotal.innerText = "Rp " + total.toLocaleString('id-ID');
    });
</script>
@endsection