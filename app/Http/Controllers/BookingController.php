<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    // Menampilkan halaman detail sebelum memesan
    public function show($id)
    {
        $schedule = Schedule::findOrFail($id);
        return view('user.booking_detail', compact('schedule'));
    }

    // Memproses pesanan ke database
    public function store(Request $request, $id)
    {
        $schedule = Schedule::findOrFail($id);

        // Hitung total harga
        $total_price = $request->total_seats * $schedule->price;

        // Simpan ke tabel Bookings dengan status Menunggu
        $booking = Booking::create([
            'user_id' => Auth::id(),
            'schedule_id' => $schedule->id,
            'total_seats' => $request->total_seats,
            'total_price' => $total_price,
            'status' => 'Menunggu'
        ]);

        // Stok akan dikurangi setelah admin menyetujui pesanan

        // Redirect ke halaman konfirmasi pembayaran
        return redirect('/transaction/' . $booking->id . '/confirm');
    }

    // Menampilkan riwayat pesanan user yang sedang login
    public function history()
    {
        $orders = Booking::where('user_id', Auth::id())
                        ->with(['schedule', 'transaction']) 
                        ->latest()
                        ->get();

        return view('user.history', compact('orders'));
    }
}