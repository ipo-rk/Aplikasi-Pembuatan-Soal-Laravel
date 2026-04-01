<!DOCTYPE html>
<html lang="id" x-data="app()" x-init="init()" :class="{ 'dark': settings.theme === 'dark' }">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>SoalAI — Dashboard</title>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&display=swap"
        rel="stylesheet">

    {{-- Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    {{-- FIX: hapus resources/js/app.js dari Vite — hanya load CSS saja --}}
    @vite(['resources/css/app.css'])

    {{-- Custom Dashboard CSS --}}
    <link rel="stylesheet" href="{{ asset('assets/css/dashboard.css') }}">

</head>

<body class="font-sans bg-gray-50 text-gray-800 dark:bg-gray-900 dark:text-gray-100">

    {{-- MAIN CONTENT --}}
    @yield('content')

    {{-- Logout form --}}
    <form id="form-logout" action="{{ route('logout') }}" method="POST" class="hidden">
        @csrf
    </form>

    {{-- Global config untuk Alpine --}}
    <script>
        window.__SOALAI__ = {
            csrf: "{{ csrf_token() }}",
            school: "{{ config('soalai.school.name', 'SMP YPPGI Bethani Bomou') }}",
            year: "{{ config('soalai.school.year', '2024/2025') }}",
            mapel: @json(config('soalai.mapel', [])),
        };
    </script>

    {{-- SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- FIX: app.js HARUS sebelum Alpine agar fungsi app() sudah terdefinisi
         saat Alpine mulai menginisialisasi x-data="app()" --}}
    <script src="{{ asset('assets/js/app.js') }}"></script>

    {{-- Alpine — defer agar jalan setelah DOM + app.js siap --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

</body>

</html>
