<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'مساحتي — لوحة اليوم')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body id="top">
    @include('partials.ticker')
    @include('partials.header')

    <main class="page">
        @if (session('status'))
            <div class="flash" role="status">{{ session('status') }}</div>
        @endif

        @yield('content')
    </main>

    @include('partials.footer')

    <script>window.DASHBOARD = @json($js ?? []);</script>
    <script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>
