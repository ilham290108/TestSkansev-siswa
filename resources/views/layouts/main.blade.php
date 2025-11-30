<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TestSkansev')</title>

    {{-- Fonts & Icons --}}
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    {{-- Laravel Vite --}}
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    {{-- Custom Navbar Style --}}
    <style>
        body {
            background-color: rgb(250, 250, 250);
            font-family: 'Nunito', sans-serif;
            min-height: 100vh;
        }

        .nav-menu {
            position: relative;
            color: rgba(0, 0, 0, 0.4);
            font-weight: 600;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .nav-menu:hover,
        .nav-menu.active {
            color: #000;
        }

        .nav-menu::after {
            content: '';
            position: absolute;
            left: 50%;
            bottom: 4px;
            width: 0;
            height: 3px;
            background-color: #000;
            border-radius: 9px;
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }

        .nav-menu:hover::after,
        .nav-menu.active::after {
            width: 20px;
        }

        main {
            padding: 20px 40px;
        }
    </style>
</head>

<body>
    {{-- HEADER --}}
    @include('layouts.component.header')

    {{-- ISI HALAMAN --}}
    <main>
        @yield('content')
    </main>

    {{-- FOOTER --}}
    @include('layouts.component.footer')
</body>

</html>
