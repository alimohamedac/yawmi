<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#13263F">
    <title>@yield('title', 'يومي — لوحة اليوم')</title>

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="32x32">
    <link rel="icon" href="{{ asset('brand/favicon.svg') }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('brand/apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Noto+Kufi+Arabic:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
</head>
<body id="top" class="@yield('body-class')">
    @unless (app()->isProduction())
        @include('partials.ticker')
    @endunless

    @hasSection('bare')
        @yield('bare')
    @else
        @include('partials.header')

        <main class="page">
            @if (session('status'))
                <div class="flash" role="status" data-flash>{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="flash is-error" role="alert">{{ $errors->first() }}</div>
            @endif

            @yield('content')
        </main>

        @include('partials.footer')
    @endif

    <script>window.DASHBOARD = @json($js ?? []);</script>
    <script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}" defer></script>
</body>
</html>
