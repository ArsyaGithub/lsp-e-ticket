<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    // Menyetujui transaksi → booking Lunas, stok dikurangi
    public function approve($id)
    {
        $transaction = Transaction::with('booking.schedule')->findOrFail($id);

        if ($transaction->status === 'Menunggu Verifikasi') {
            $transaction->update([
                'status' => 'Disetujui',
                'verified_at' => now(),
            ]);

            // Update booking status menjadi Lunas
            $transaction->booking->update(['status' => 'Lunas']);

            // Kurangi stok kursi
            $transaction->booking->schedule->decrement('stock', $transaction->booking->total_seats);
        }

        return redirect('/dashboard');
    }

    // Menolak transaksi → booking Ditolak
    public function reject($id)
    {
        $transaction = Transaction::with('booking')->findOrFail($id);

        if ($transaction->status === 'Menunggu Verifikasi') {
            $transaction->update([
                'status' => 'Ditolak',
                'verified_at' => now(),
            ]);

            // Update booking status menjadi Ditolak
            $transaction->booking->update(['status' => 'Ditolak']);
        }

        return redirect('/dashboard');
    }
}
