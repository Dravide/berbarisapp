<!DOCTYPE html>
<html lang="id" class="scroll-smooth overflow-x-clip">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">

    @php
        $eventner = $eventner ?? $subdomainEventner ?? null;
        $themeConfig = $eventner?->theme_config ?? [];
        $primaryColor = $themeConfig['primary_color'] ?? '#0062ff';
        $accentColor = $themeConfig['accent_color'] ?? '#a3e635';
        $fontSans = $themeConfig['font_sans'] ?? 'Inter';
        $fontDisplay = $themeConfig['font_display'] ?? 'Plus Jakarta Sans';
    @endphp

    @if($eventner?->logo_event)
        <link rel="shortcut icon" type="image/png" href="{{ asset('storage/' . $eventner->logo_event) }}">
    @else
        <link rel="shortcut icon" type="image/png" href="{{ asset('templates/zubaz/assets/images/favicon.ico') }}">
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family={{ str_replace(' ', '+', $fontSans) }}:wght@400;500;600;700&family={{ str_replace(' ', '+', $fontDisplay) }}:wght@500;600;700;800&display=swap" rel="stylesheet">

    {{-- Tabler Icons --}}
    <link rel="stylesheet" href="{{ asset('templates/assets/fonts/tabler-icons/tabler-icons.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">

    <style>
        .ti-rosette-discount-check:before { content: "\f1f8"; }
        :root {
            --event-primary: {{ $primaryColor }};
            --event-accent: {{ $accentColor }};
            --color-primary: {{ $primaryColor }};
            --color-secondary: {{ $accentColor }};
            --font-sans: '{{ $fontSans }}', ui-sans-serif, system-ui, sans-serif;
            --font-display: '{{ $fontDisplay }}', ui-sans-serif, system-ui, sans-serif;
        }
    </style>

    @vite(['resources/css/landing.css', 'resources/js/app.js'])

    <style>
        body, .font-sans {
            font-family: '{{ $fontSans }}', ui-sans-serif, system-ui, sans-serif !important;
        }
        .font-display, h1, h2, h3, h4, h5, h6,
        [class*="font-display"] {
            font-family: '{{ $fontDisplay }}', ui-sans-serif, system-ui, sans-serif !important;
        }
    </style>

    <title>{{ $title ?? ('Portal Kontingen — ' . ($eventner?->nama_event ?? get_setting('site_title', 'Berbaris App'))) }}</title>

    @livewireStyles
    @stack('styles')
</head>

<body class="bg-slate-50 text-on-surface font-sans antialiased min-h-screen" style="padding-bottom: env(safe-area-inset-bottom);">
    {{ $slot }}

    @livewireScripts
    @stack('scripts')
</body>

</html>
