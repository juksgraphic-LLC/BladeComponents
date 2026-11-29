{{-- Shared <head> content for every page (docs layout and welcome page). --}}
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $title ?? 'Juksgraphic Components' }}</title>
<meta name="description" content="{{ $description ?? 'Blade UI components built with Tailwind CSS and Alpine.js, for Laravel and standalone PHP.' }}">

{{-- Favicons (Juksgraphic logo) --}}
<link rel="icon" href="/favicon.ico" sizes="any">
<link rel="icon" type="image/png" sizes="32x32" href="/favicon/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/favicon/favicon-16x16.png">
<link rel="apple-touch-icon" sizes="180x180" href="/favicon/apple-touch-icon.png">

{{-- Cache busting: build files keep the same name, so the ?v= value (file modification time)
     changes on every deploy and forces browsers and the Hostinger CDN to fetch the new version. --}}
@php
    $buildDir   = PROJECT_ROOT . '/docs/public/build';
    $jsVersion  = @filemtime($buildDir . '/app.js')  ?: '1';
    $cssVersion = @filemtime($buildDir . '/app.css') ?: '1';
@endphp

<script type="module" src="/build/app.js?v={{ $jsVersion }}"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Google+Sans:ital,opsz,wght@0,17..18,400..700;1,17..18,400..700&display=swap">
<link rel="stylesheet" href="/build/app.css?v={{ $cssVersion }}">
