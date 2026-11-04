<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'UNPAM - Prodi SI')</title>

    <!-- Panggil CSS dan JS via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Memastikan tinggi dokumen mengambil 100% tinggi layar */
        html, body {
            height: 100%;
        }
    </style>
</head>
<!-- Tambahkan class flexbox: d-flex flex-column min-vh-100 -->
<body class="bg-light d-flex flex-column min-vh-100">

    @include('partials.header')

    <!-- Tambahkan flex-grow-1 agar main mendorong footer ke bawah -->
    <main class="py-4 flex-grow-1">
        @yield('content')
    </main>

    @include('partials.footer')

</body>
</html>