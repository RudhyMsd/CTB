<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel Administrasi - Kecamatan Tarakan Barat')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script>

      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            "colors": {
                    "on-primary-container": "#86a0cd",
                    "surface-tint": "#455f88",
                    "on-tertiary-fixed-variant": "#5f4100",
                    "tertiary-fixed-dim": "#f8bc4b",
                    "on-primary": "#ffffff",
                    "surface": "#f9f9ff",
                    "on-primary-fixed": "#001b3c",
                    "success-accessible": "#38A169",
                    "on-primary-fixed-variant": "#2d476f",
                    "inverse-on-surface": "#ebf1ff",
                    "tertiary": "#2d1d00",
                    "on-background": "#121c2c",
                    "secondary-fixed": "#a5eff0",
                    "error": "#ba1a1a",
                    "inverse-primary": "#adc7f7",
                    "on-tertiary-container": "#cb9524",
                    "on-secondary-fixed-variant": "#004f50",
                    "background": "#f9f9ff",
                    "surface-container": "#e7eeff",
                    "on-tertiary-fixed": "#271900",
                    "primary": "#002045",
                    "outline-variant": "#c4c6cf",
                    "surface-container-high": "#dee8ff",
                    "indigo-subtle": "#E2E8F0",
                    "surface-bright": "#f9f9ff",
                    "on-secondary-container": "#1a6d6e",
                    "error-alert": "#E53E3E",
                    "on-tertiary": "#ffffff",
                    "surface-variant": "#d9e3f9",
                    "surface-container-low": "#f0f3ff",
                    "secondary-fixed-dim": "#89d3d4",
                    "surface-container-lowest": "#ffffff",
                    "on-surface": "#121c2c",
                    "on-surface-variant": "#43474e",
                    "surface-light": "#F7FAFC",
                    "secondary-container": "#a2eded",
                    "tertiary-fixed": "#ffdeaa",
                    "primary-container": "#1a365d",
                    "inverse-surface": "#273141",
                    "primary-fixed": "#d6e3ff",
                    "on-secondary": "#ffffff",
                    "error-container": "#ffdad6",
                    "tertiary-container": "#493100",
                    "on-error-container": "#93000a",
                    "on-secondary-fixed": "#002020",
                    "primary-fixed-dim": "#adc7f7",
                    "outline": "#74777f",
                    "surface-dim": "#d0daf0",
                    "surface-container-highest": "#d9e3f9",
                    "on-error": "#ffffff",
                    "secondary": "#13696a",
                    "sidebar-navy": "#0b2347",
                    "border-subtle": "#e2e8f0",
                    "status-success": "#16a34a",
                    "status-warning": "#d97706",
                    "status-error": "#dc2626"
            },
            "borderRadius": {
                    "DEFAULT": "0.25rem",
                    "lg": "0.5rem",
                    "xl": "0.75rem",
                    "full": "9999px"
            },
            "spacing": {
                    "stack-sm": "8px",
                    "stack-lg": "32px",
                    "stack-md": "16px",
                    "margin-desktop": "40px",
                    "gutter": "24px",
                    "container-max": "1280px",
                    "unit": "4px",
                    "margin-mobile": "16px",
                    "margin-page": "32px",
                    "sidebar-width": "260px",
                    "topbar-height": "64px"
            },
            "fontFamily": {
                    "body-md": [
                            "Inter"
                    ],
                    "body-lg": [
                            "Inter"
                    ],
                    "label-bold": [
                            "Inter"
                    ],
                    "display-lg-mobile": [
                            "Plus Jakarta Sans"
                    ],
                    "headline-md": [
                            "Plus Jakarta Sans"
                    ],
                    "label-sm": [
                            "Inter"
                    ],
                    "display-lg": [
                            "Plus Jakarta Sans"
                    ],
                    "headline-lg": [
                            "Plus Jakarta Sans"
                    ],
                    "data-mono": [
                            "ui-monospace",
                            "SFMono-Regular",
                            "Menlo",
                            "Consolas",
                            "monospace"
                    ]
            },
            "fontSize": {
                    "body-md": [
                            "16px",
                            {
                                    "lineHeight": "24px",
                                    "fontWeight": "400"
                            }
                    ],
                    "body-lg": [
                            "18px",
                            {
                                    "lineHeight": "28px",
                                    "fontWeight": "400"
                            }
                    ],
                    "label-bold": [
                            "14px",
                            {
                                    "lineHeight": "20px",
                                    "letterSpacing": "0.02em",
                                    "fontWeight": "600"
                            }
                    ],
                    "display-lg-mobile": [
                            "32px",
                            {
                                    "lineHeight": "40px",
                                    "letterSpacing": "-0.01em",
                                    "fontWeight": "700"
                            }
                    ],
                    "headline-md": [
                            "24px",
                            {
                                    "lineHeight": "32px",
                                    "fontWeight": "600"
                            }
                    ],
                    "label-sm": [
                            "12px",
                            {
                                    "lineHeight": "16px",
                                    "fontWeight": "500"
                            }
                    ],
                    "display-lg": [
                            "48px",
                            {
                                    "lineHeight": "60px",
                                    "letterSpacing": "-0.02em",
                                    "fontWeight": "700"
                            }
                    ],
                    "headline-lg": [
                            "32px",
                            {
                                    "lineHeight": "40px",
                                    "fontWeight": "700"
                            }
                    ],
                    "headline-lg-mobile": [
                            "28px",
                            {
                                    "lineHeight": "36px",
                                    "letterSpacing": "-0.01em",
                                    "fontWeight": "700"
                            }
                    ],
                    "headline-sm": [
                            "18px",
                            {
                                    "lineHeight": "24px",
                                    "fontWeight": "600"
                            }
                    ],
                    "body-sm": [
                            "14px",
                            {
                                    "lineHeight": "20px",
                                    "fontWeight": "400"
                            }
                    ],
                    "data-mono": [
                            "13px",
                            {
                                    "lineHeight": "18px",
                                    "fontWeight": "400"
                            }
                    ]
            }
        },
        },
      }
    
    </script>
    <style>
        .login-motif {
            background-image:
                radial-gradient(rgba(255, 255, 255, 0.05) 1px, transparent 1px),
                radial-gradient(ellipse at 20% 0%, rgba(14, 124, 134, 0.28), transparent 55%),
                radial-gradient(ellipse at 90% 110%, rgba(173, 199, 247, 0.16), transparent 50%);
            background-size: 26px 26px, 100% 100%, 100% 100%;
        }
    </style>
</head>
<body class="bg-background text-on-background antialiased">
    @php
        $breadcrumb = match (true) {
            request()->routeIs('admin.dashboard') => 'Dashboard',
            request()->routeIs('admin.berita.*') => 'Berita',
            request()->routeIs('admin.pejabat.*') => 'Pejabat',
            request()->routeIs('admin.layanan.*') => 'Layanan',
            request()->routeIs('admin.slide-banner.*') => 'Slide Banner',
            request()->routeIs('admin.kelurahan.*') => 'Kelurahan',
            request()->routeIs('admin.galeri.*') => 'Galeri Foto',
            request()->routeIs('admin.agenda.*') => 'Agenda',
            request()->routeIs('admin.dokumen-ppid.*') => 'Dokumen PPID',
            request()->routeIs('admin.formulir.*') => 'Download Formulir',
            request()->routeIs('admin.pesan-masuk.*') => 'Pesan Masuk',
            request()->routeIs('admin.manajemen-admin.*') => 'Manajemen Admin',
            request()->routeIs('admin.activity') => 'Log Aktivitas',
            request()->routeIs('admin.settings') => 'Pengaturan Website',
            default => 'Dashboard',
        };
    @endphp

    @if (request()->routeIs('admin.login'))
        @yield('content')
    @else
        @include('components.admin.sidebar')

        <div class="ml-[260px] flex flex-col h-screen overflow-hidden bg-background">
            @include('components.admin.topbar', ['title' => $breadcrumb])

            <main class="flex-1 mt-[64px] overflow-y-auto p-margin-page">
                <div class="max-w-[1440px] mx-auto space-y-gutter">
                    @yield('content')
                </div>
            </main>
        </div>
    @endif
</body>
</html>
