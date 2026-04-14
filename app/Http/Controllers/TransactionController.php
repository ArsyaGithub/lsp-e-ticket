<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function create($bookingId)
    {
        $booking = Booking::with('schedule')->findOrFail($bookingId);

        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        if ($booking->transaction) {
            return redirect('/history')->with('error', 'Transaksi sudah dikonfirmasi sebelumnya.');
        }

        if ($booking->status !== 'Menunggu') {
            return redirect('/history');
        }

        return view('user.confirm_payment', compact('booking'));
    }

    public function store(Request $request, $bookingId)
    {
        $booking = Booking::findOrFail($bookingId);

        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        if ($booking->transaction) {
            return redirect('/history');
        }

        $request->validate([
            'payment_method' => 'required|string',
            'proof_of_payment' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $proofPath = $request->file('proof_of_payment')->store('proofs', 'public');

        Transaction::create([
            'booking_id' => $booking->id,
            'payment_method' => $request->payment_method,
            'proof_of_payment' => $proofPath,
            'status' => 'Menunggu Verifikasi',
        ]);

        $booking->update(['status' => 'Menunggu Verifikasi']);

        return redirect('/history')->with('success', 'Pembayaran berhasil dikonfirmasi. Menunggu verifikasi admin.');
    }
}
