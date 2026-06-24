<!DOCTYPE html>
<html lang="en" class="{{ session('theme', 'light') === 'dark' ? 'dark' : '' }}">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <meta name="theme-color" content="#0F172A" />
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <title>@yield('title', config('app.name'))</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 dark:bg-slate-950 text-slate-800 dark:text-slate-100">

@yield('body')

@if (session('success'))
    <script>document.addEventListener('alpine:initialized', () => toast(@json(session('success')), 'success'));</script>
@endif
@if ($errors->any())
    <script>document.addEventListener('alpine:initialized', () => toast(@json($errors->first()), 'error'));</script>
@endif

@stack('scripts')
</body>
</html>
