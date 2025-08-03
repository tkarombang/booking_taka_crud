@extends('layouts.app')
@section('content')
<h1 class="text-2xl font-bold mb-4 uppercase">edit booking</h1>
<a href="{{ route('bookings.index') }}" class="bg-amber-500 text-white px-4 py-2 rounded-tr-sm hover:bg-amber-600"><- Kembali</a>

<form action="{{ route('bookings.update', $booking) }}" method="POST" class="mt-5 bg-stone-100 p-6 rounded  shadow">
    @csrf @method("PUT")

    @include('bookings.form', ['booking' => $booking])

    <button class="bg-slate-600 text-stone-100 px-4 py-2 rounded hover:bg-slate-800 uppercase cursor-pointer mt-2">update</button>
</form>
@endsection
