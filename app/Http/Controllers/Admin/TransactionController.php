<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function approve($id)
    {
        $transaction = Transaction::with('booking.schedule')->findOrFail($id);

        if ($transaction->status === 'Menunggu Verifikasi') {
            $transaction->update([
                'status' => 'Disetujui',
                'verified_at' => now(),
            ]);

            $transaction->booking->update(['status' => 'Lunas']);

            $transaction->booking->schedule->decrement('stock', $transaction->booking->total_seats);
        }

        return redirect('/dashboard');
    }

    public function reject($id)
    {
        $transaction = Transaction::with('booking')->findOrFail($id);

        if ($transaction->status === 'Menunggu Verifikasi') {
            $transaction->update([
                'status' => 'Ditolak',
                'verified_at' => now(),
            ]);

            $transaction->booking->update(['status' => 'Ditolak']);
        }

        return redirect('/dashboard');
    }
}
