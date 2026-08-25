<!DOCTYPE html>
<html lang="id" class="@yield('html-class')">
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
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Outfit:wght@500;600;700&family=Poppins:wght@600;700&display=swap"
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

    {{-- Skip to content --}}
    <a
        href="#content"
        class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[70] focus:rounded-full focus:bg-primary focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white"
    >Langsung ke konten</a>

    {{-- Grain overlay --}}
    <div class="ctb-grain" aria-hidden="true"></div>

    {{-- Navbar --}}
    @include('components.public.navbar')

    {{-- Page Content --}}
    <main id="content">
        @yield('splash')
        <div class="page-body">
            @yield('content')
        </div>
    </main>

    {{-- Footer --}}
    @include('components.public.footer')

</body>
</html>