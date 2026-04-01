<!DOCTYPE html>
<html lang="id" x-data="{ darkMode: localStorage.getItem('soalai_theme') === 'dark' }" :class="{ dark: darkMode }">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SoalAI') — {{ config('soalai.school.name', 'SMP YPPGI Bethani Bomou') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Lora:ital,wght@0,600;1,400&display=swap"
        rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @yield('styles')
</head>

<body>
    <button class="dm-toggle" style="position:fixed;z-index:999;"
        @click="darkMode=!darkMode; localStorage.setItem('soalai_theme', darkMode?'dark':'light')">
        <i class="bi" :class="darkMode ? 'bi-sun-fill' : 'bi-moon-fill'"></i>
        <span x-text="darkMode ? 'Terang' : 'Gelap'"></span>
    </button>

    @yield('content')

    @yield('scripts')
</body>

</html>
