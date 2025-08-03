<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::latest()->get();
        return view('bookings.index', compact('bookings'));
    }

    public function create()
    {
        return view('bookings.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'email' => 'required',
            'nohape' => 'required',
            'servis' => 'required',
            'tgl_booking' => 'required|date',
            'waktu_booking' => 'required',
        ]);

        Booking::create($request->all());
        return redirect()->route('bookings.index')->with('Sukses', 'Booking Berhasil Dibuat');
    }


    public function edit(Booking $booking)
    {
        return view('bookings.edit', compact('booking'));
    }
    public function update(Request $request, Booking $booking)
    {
        $request->validate([
            'nama' => 'required',
            'email' => 'required',
            'nohape' => 'required',
            'servis' => 'required',
            'tgl_booking' => 'required|date',
            'waktu_booking' => 'required',
        ]);

        $booking->update($request->all());
        return redirect()->route('bookings.index')->with('Sukses', 'Booking Berhasil Terupdate');
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();
        return redirect()->route('bookings.index')->with('Sukses', 'Booking Telah Dihapus');
    }
}
