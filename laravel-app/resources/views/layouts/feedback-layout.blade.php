<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PHILIPS | Laser Predictive Maintenance')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/feedback.css') }}">
</head>
<body>
    <header class="brand-header" role="banner">
        <div class="brand-header-inner">
            <span class="brand-wordmark" aria-label="Philips">PHILIPS</span>
            <span class="brand-divider" aria-hidden="true"></span>
            <span class="brand-title">Laser Predictive Maintenance</span>
        </div>
    </header>

    <main class="page-main">
        @yield('content')
    </main>

    <script src="{{ asset('js/feedback.js') }}" defer></script>
</body>
</html>
