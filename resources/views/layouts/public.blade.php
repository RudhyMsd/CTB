<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', ($siteSettings['site_name'] ?? 'Kecamatan Tarakan Barat'))</title>

    <meta
        name="description"
        content="{{ $siteSettings['description'] ?? 'Website resmi Kecamatan Tarakan Barat, Pemerintah Kota Tarakan.' }}"
    >

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Outfit:wght@500;600;700&display=swap"
        rel="stylesheet"
    >

    {{-- Material Symbols --}}
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet"
    >

    {{-- Laravel Vite --}}
    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])
</head>

<body class="bg-background text-on-background antialiased fade-in">

    {{-- Navbar --}}
    @include('components.public.navbar')

    {{-- Page Content --}}
    <div class="{{ request()->routeIs('home') ? '' : 'pt-16 lg:pt-[72px]' }}">
        @yield('content')
    </div>

    {{-- Footer --}}
    @include('components.public.footer')

</body>
</html>