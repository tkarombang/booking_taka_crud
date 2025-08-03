@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold uppercase">Daftar Booking</h1>
    <a href="{{ route('bookings.create') }}" class="bg-slate-400 text-white px-6 py-2 rounded hover:bg-slate-600">+ Booking Baru</a>
</div>

<table class="w-full table-auto bg-white rounded shadow">
    <thead>
        <tr class="bg-stone-400 text-left">
            <th class="px-4 py-2">Nama</th>
            <th class="px-4 py-2">Layanan</th>
            <th class="px-4 py-2">Tanggal</th>
            <th class="px-4 py-2">Jam</th>
            <th class="px-4 py-2">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($bookings as $booking)
        <tr class="border-t">
            <td class="px-4 py-2">{{ $booking->nama }}</td>
            <td class="px-4 py-2">{{ $booking->servis }}</td>
            <td class="px-4 py-2">{{ $booking->tgl_booking }}</td>
            <td class="px-4 py-2">{{ $booking->waktu_booking }}</td>
            <td class="px-4 py-2 flex gap-2">
                <a href="{{ route('bookings.edit', $booking) }}" class="bg-yellow-500 text-stone-200 px-3 py-1 rounded hover:bg-yellow-600">Edit</a>
                <form action="{{ route('bookings.destroy', $booking) }}" method="POST" onsubmit="return confirm('Kamu Yakin Menghapusnya..?')">
                    @csrf @method('DELETE')
                    <button class="bg-rose-500 text-stone-200 px-3 py-2 rounded hover:bg-rose-600 cursor-pointer">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
