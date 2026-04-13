@extends('layouts.app')

@section('content')
<div class="page-header">
    <h2 class="page-title">Edit Jadwal Penerbangan</h2>
    <a href="/dashboard" class="btn" style="border: 1px solid var(--light-gray); background: var(--white); color: var(--dark);">&larr; Kembali</a>
</div>

<div class="card" style="max-width: 600px; margin: 0 auto;">
    <form action="/admin/schedules/update/{{ $schedule->id }}" method="POST">
        @csrf
        <div class="form-group">
            <label class="form-label">Nama Pesawat</label>
            <input type="text" name="plane_name" value="{{ $schedule->plane_name }}" class="form-control" required>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div class="form-group">
                <label class="form-label">Asal (Origin)</label>
                <input type="text" name="origin" value="{{ $schedule->origin }}" class="form-control" required>
            </div>

            <div class="form-group">
                <label class="form-label">Tujuan (Destination)</label>
                <input type="text" name="destination" value="{{ $schedule->destination }}" class="form-control" required>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Waktu Keberangkatan</label>
            <input type="datetime-local" name="departure" value="{{ date('Y-m-d\TH:i', strtotime($schedule->departure)) }}" class="form-control" required>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div class="form-group">
                <label class="form-label">Harga per Tiket (Rp)</label>
                <input type="number" name="price" value="{{ $schedule->price }}" class="form-control" required>
            </div>

            <div class="form-group">
                <label class="form-label">Stok Kursi</label>
                <input type="number" name="stock" value="{{ $schedule->stock }}" class="form-control" required>
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-block" style="margin-top: 1rem;">Update Jadwal</button>
    </form>
</div>
@endsection