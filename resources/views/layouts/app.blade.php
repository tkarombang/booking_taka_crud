<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Booking CRUD</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-stone-100 font-sans">
    <div class="container mx-auto p-6">
        @if (session('Sukses'))
            <div class="bg-green-200 border border-green-400 text-green-800 px-4 py-2 rounded mb-4">
                {{ session('Sukses') }}
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>
