@extends('layouts.app')

@section('content')
<div class="page-header">
    <h2 class="page-title">Jadwal Penerbangan Tersedia</h2>
</div>

@if($schedules->isEmpty())
    <div class="alert">
        Maaf, saat ini tidak ada jadwal penerbangan yang tersedia.
    </div>
@else
    <div class="schedule-grid">
        @foreach($schedules as $item)
        <div class="card schedule-card">
            <div class="schedule-header">
                <div class="schedule-plane">{{ $item->plane_name }}</div>
                <div class="schedule-route">
                    <span>{{ $item->origin }}</span>
                    <span style="color: var(--gray); font-size: 0.8rem;">&rarr;</span>
                    <span>{{ $item->destination }}</span>
                </div>
            </div>
            
            <div class="schedule-time">
                Berangkat: <strong>{{ $item->departure }}</strong>
            </div>
            
            <div class="schedule-meta">
                Sisa Kursi: <strong>{{ $item->stock }}</strong>
            </div>
            
            <div class="schedule-price">
                Rp {{ number_format($item->price) }}
            </div>
            
            <div class="schedule-footer">
                <a href="/booking/{{ $item->id }}" class="btn btn-primary btn-block">Pesan Sekarang</a>
            </div>
        </div>
        @endforeach
    </div>
@endif
@endsection