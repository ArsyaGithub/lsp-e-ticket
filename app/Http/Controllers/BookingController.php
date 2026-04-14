<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function show($id)
    {
        $schedule = Schedule::findOrFail($id);
        return view('user.booking_detail', compact('schedule'));
    }

    public function store(Request $request, $id)
    {
        $schedule = Schedule::findOrFail($id);

        $total_price = $request->total_seats * $schedule->price;

        $booking = Booking::create([
            'user_id' => Auth::id(),
            'schedule_id' => $schedule->id,
            'total_seats' => $request->total_seats,
            'total_price' => $total_price,
            'status' => 'Menunggu'
        ]);


        return redirect('/transaction/' . $booking->id . '/confirm');
    }

    public function history()
    {
        $orders = Booking::where('user_id', Auth::id())
                        ->with(['schedule', 'transaction']) 
                        ->latest()
                        ->get();

        return view('user.history', compact('orders'));
    }
}