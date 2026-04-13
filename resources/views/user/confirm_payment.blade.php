@extends('layouts.app')

@section('content')
<div class="page-header">
    <h2 class="page-title">Konfirmasi Pembayaran</h2>
    <a href="/history" class="btn" style="border: 1px solid var(--light-gray); background: var(--white); color: var(--dark);">&larr; Lihat Riwayat</a>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 2rem; align-items: start;">
    {{-- Ringkasan Booking --}}
    <div class="card">
        <h3 style="margin-bottom: 1.5rem; color: var(--primary);">Ringkasan Pesanan</h3>
        
        <div class="summary-item">
            <div class="summary-label">Nama Pesawat</div>
            <div class="summary-value">{{ $booking->schedule->plane_name }}</div>
        </div>
        
        <div class="summary-item">
            <div class="summary-label">Rute</div>
            <div class="summary-value">{{ $booking->schedule->origin }} <span style="color:var(--gray);">&rarr;</span> {{ $booking->schedule->destination }}</div>
        </div>
        
        <div class="summary-item">
            <div class="summary-label">Waktu Berangkat</div>
            <div class="summary-value">{{ $booking->schedule->departure }}</div>
        </div>

        <div class="summary-item">
            <div class="summary-label">Jumlah Kursi</div>
            <div class="summary-value">{{ $booking->total_seats }} Kursi</div>
        </div>
        
        <div style="background: linear-gradient(135deg, #4F46E5 0%, #7C3AED 100%); padding: 1.5rem; border-radius: 0.75rem; margin-top: 1rem;">
            <div style="font-size: 0.85rem; color: rgba(255,255,255,0.8); margin-bottom: 0.25rem;">Total Pembayaran</div>
            <div style="font-size: 2rem; font-weight: 800; color: #fff;">Rp {{ number_format($booking->total_price) }}</div>
        </div>
    </div>

    {{-- Form Konfirmasi Pembayaran --}}
    <div class="card">
        <h3 style="margin-bottom: 1.5rem;">Pilih Metode & Upload Bukti</h3>
        
        <form action="/transaction/{{ $booking->id }}/confirm" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- Pilih Kategori Pembayaran --}}
            <div class="form-group">
                <label class="form-label">Kategori Pembayaran</label>
                <div class="payment-category-grid">
                    <label class="payment-category-card">
                        <input type="radio" name="payment_category" value="bank" required onchange="showProviders('bank')">
                        <div class="payment-category-content">
                            <span class="payment-category-icon">🏦</span>
                            <span class="payment-category-name">Bank Transfer</span>
                        </div>
                    </label>
                    <label class="payment-category-card">
                        <input type="radio" name="payment_category" value="ewallet" onchange="showProviders('ewallet')">
                        <div class="payment-category-content">
                            <span class="payment-category-icon">📱</span>
                            <span class="payment-category-name">E-Wallet</span>
                        </div>
                    </label>
                </div>
            </div>

            {{-- Pilih Provider --}}
            <div class="form-group" id="provider-section" style="display: none;">
                <label class="form-label">Pilih Provider</label>
                <div class="provider-grid" id="bank-providers" style="display: none;">
                    <label class="provider-card">
                        <input type="radio" name="payment_method" value="Bank Transfer - BCA">
                        <div class="provider-content">
                            <span class="provider-name">BCA</span>
                        </div>
                    </label>
                    <label class="provider-card">
                        <input type="radio" name="payment_method" value="Bank Transfer - BNI">
                        <div class="provider-content">
                            <span class="provider-name">BNI</span>
                        </div>
                    </label>
                    <label class="provider-card">
                        <input type="radio" name="payment_method" value="Bank Transfer - BRI">
                        <div class="provider-content">
                            <span class="provider-name">BRI</span>
                        </div>
                    </label>
                    <label class="provider-card">
                        <input type="radio" name="payment_method" value="Bank Transfer - Mandiri">
                        <div class="provider-content">
                            <span class="provider-name">Mandiri</span>
                        </div>
                    </label>
                </div>
                <div class="provider-grid" id="ewallet-providers" style="display: none;">
                    <label class="provider-card">
                        <input type="radio" name="payment_method" value="E-Wallet - GoPay">
                        <div class="provider-content">
                            <span class="provider-name">GoPay</span>
                        </div>
                    </label>
                    <label class="provider-card">
                        <input type="radio" name="payment_method" value="E-Wallet - OVO">
                        <div class="provider-content">
                            <span class="provider-name">OVO</span>
                        </div>
                    </label>
                    <label class="provider-card">
                        <input type="radio" name="payment_method" value="E-Wallet - DANA">
                        <div class="provider-content">
                            <span class="provider-name">DANA</span>
                        </div>
                    </label>
                    <label class="provider-card">
                        <input type="radio" name="payment_method" value="E-Wallet - ShopeePay">
                        <div class="provider-content">
                            <span class="provider-name">ShopeePay</span>
                        </div>
                    </label>
                </div>
            </div>

            {{-- Upload Bukti Pembayaran --}}
            <div class="form-group">
                <label class="form-label">Upload Bukti Pembayaran</label>
                <div class="upload-area" id="upload-area" onclick="document.getElementById('proof-input').click()">
                    <input type="file" name="proof_of_payment" id="proof-input" accept="image/jpg,image/jpeg,image/png" required style="display: none;" onchange="previewImage(event)">
                    <div id="upload-placeholder">
                        <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">📤</div>
                        <div style="font-weight: 600; color: var(--dark);">Klik untuk upload bukti</div>
                        <div style="font-size: 0.85rem; color: var(--gray); margin-top: 0.25rem;">Format: JPG, JPEG, PNG (maks. 2MB)</div>
                    </div>
                    <img id="preview-image" src="" alt="Preview" style="display: none; max-width: 100%; max-height: 200px; border-radius: 0.5rem; object-fit: contain;">
                </div>
            </div>

            @if ($errors->any())
                <div style="background: #fef2f2; border: 1px solid #fecaca; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;">
                    <ul style="margin: 0; padding-left: 1.25rem; color: #dc2626; font-size: 0.9rem;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <button type="submit" class="btn btn-primary btn-block" style="padding: 1rem; font-size: 1.1rem; margin-top: 0.5rem;">
                Konfirmasi Pembayaran
            </button>
        </form>
    </div>
</div>

<script>
    function showProviders(category) {
        document.getElementById('provider-section').style.display = 'block';
        document.getElementById('bank-providers').style.display = category === 'bank' ? 'grid' : 'none';
        document.getElementById('ewallet-providers').style.display = category === 'ewallet' ? 'grid' : 'none';

        // Uncheck semua provider radio saat ganti kategori
        document.querySelectorAll('input[name="payment_method"]').forEach(r => r.checked = false);
    }

    function previewImage(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                document.getElementById('preview-image').src = e.target.result;
                document.getElementById('preview-image').style.display = 'block';
                document.getElementById('upload-placeholder').style.display = 'none';
            };
            reader.readAsDataURL(file);
        }
    }
</script>
@endsection
