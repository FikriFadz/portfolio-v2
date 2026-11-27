<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', config('portfolio.name') . ' — ' . config('portfolio.title'))</title>
<meta name="description" content="@yield('description', 'Raka Pratama, a software developer in Malaysia. Websites, apps, and tools built with clean code.')">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/portfolio.css') }}">
@stack('head')
</head>
<body>
<div class="grain"></div>
<div class="glow a"></div>
<div class="glow b"></div>
<div class="bar-top"></div>
<div class="bar-bot"></div>

@yield('content')

<script src="{{ asset('js/portfolio.js') }}" defer></script>
@stack('scripts')
</body>
</html>
