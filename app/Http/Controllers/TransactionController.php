<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    // Menampilkan form konfirmasi pembayaran
    public function create($bookingId)
    {
        $booking = Booking::with('schedule')->findOrFail($bookingId);

        // Pastikan booking milik user yang login
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        // Pastikan belum ada transaksi untuk booking ini
        if ($booking->transaction) {
            return redirect('/history')->with('error', 'Transaksi sudah dikonfirmasi sebelumnya.');
        }

        // Pastikan booking statusnya masih Menunggu
        if ($booking->status !== 'Menunggu') {
            return redirect('/history');
        }

        return view('user.confirm_payment', compact('booking'));
    }

    // Menyimpan konfirmasi pembayaran
    public function store(Request $request, $bookingId)
    {
        $booking = Booking::findOrFail($bookingId);

        // Pastikan booking milik user yang login
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        // Pastikan belum ada transaksi
        if ($booking->transaction) {
            return redirect('/history');
        }

        // Validasi input
        $request->validate([
            'payment_method' => 'required|string',
            'proof_of_payment' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Upload bukti pembayaran
        $proofPath = $request->file('proof_of_payment')->store('proofs', 'public');

        // Buat transaksi
        Transaction::create([
            'booking_id' => $booking->id,
            'payment_method' => $request->payment_method,
            'proof_of_payment' => $proofPath,
            'status' => 'Menunggu Verifikasi',
        ]);

        // Update status booking
        $booking->update(['status' => 'Menunggu Verifikasi']);

        return redirect('/history')->with('success', 'Pembayaran berhasil dikonfirmasi. Menunggu verifikasi admin.');
    }
}
