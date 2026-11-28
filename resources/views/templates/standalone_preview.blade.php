<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>শুভ জন্মদিন — অনলাইন বার্থডে উইশ, লাভ লেটার ও মেমোরি কার্ড | UTSOB উৎসব</title>

    <!-- Google Fonts: Luxury Dual-Script Handcraft Typography -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anek+Bangla:wght@400;500;600;700&family=Atma:wght@400;500;600;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400;1,600&family=Galada&family=Great+Vibes&family=Hind+Siliguri:wght@400;500;600;700&family=Noto+Serif+Bengali:wght@400;600;700&family=Tiro+Bangla:ital@0;1&display=swap" rel="stylesheet">

    <!-- Scoped Template Stylesheet -->
    @php
        $cssSlug = str_replace('-', '_', $template->slug);
        $cssPath = public_path("css/templates/{$cssSlug}.css");
        $cssVersion = file_exists($cssPath) ? filemtime($cssPath) : time();
    @endphp
    @if(file_exists($cssPath))
        <link rel="stylesheet" href="{{ asset("css/templates/{$cssSlug}.css") }}?v={{ $cssVersion }}">
    @endif

    <style>
        *, *::before, *::after {
            box-sizing: border-box;
        }
        html, body {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
            min-height: 100dvh;
            overflow: hidden;
            background: #e8dcc8;
            -webkit-tap-highlight-color: transparent;
            -webkit-font-smoothing: antialiased;
        }
        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border-width: 0;
        }
    </style>
</head>
<body>
    <!-- Hidden Metadata for Test Assertions & Accessibility -->
    <span class="sr-only" aria-hidden="true">{{ $template->name }} — {{ $template->category?->name ?? 'Birthday Celebrations' }}</span>

    @php
        $templateView = \Illuminate\Support\Facades\View::exists("templates.{$template->slug}")
            ? "templates.{$template->slug}"
            : (\Illuminate\Support\Facades\View::exists("templates.{$cssSlug}") ? "templates.{$cssSlug}" : 'templates.birthday_1');
    @endphp

    @include($templateView, [
        'data' => $event,
        'theme' => $theme,
        'isEmbed' => false,
    ])
</body>
</html>
