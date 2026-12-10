<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#193D2F">
    <title>@yield('title', 'Open Trip Mendaki')</title>
    <meta name="description" content="Temukan open trip pendakian pilihan, cek jadwal dan harga, lalu booking perjalanan dengan mudah.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-stone-bg text-gray-900 min-h-screen flex flex-col">
    @include('partials.navbar')
    <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-8 sm:px-6 lg:py-10">
        <x-flash />
        @yield('content')
    </main>
    @include('partials.footer')
</body>
</html>
