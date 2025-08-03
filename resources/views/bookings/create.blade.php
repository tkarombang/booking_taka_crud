@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4 uppercase">form boking baru</h1>
<a href="{{ route('bookings.index') }}" class="bg-amber-500 text-white px-4 py-2 rounded-tr-sm hover:bg-amber-600"><- Kembali</a>

<form action="{{ route('bookings.store') }}" method="POST" class="bg-stone-300 p-6 mt-5 rounded shadow">
    @csrf

    @include('bookings.form', ['booking' => null])
    <button class="bg-slate-600 text-stone-100 px-4 py-2 rounded hover:bg-slate-700 uppercase cursor-pointer mt-2">simpan</button>
</form>
@endsection
