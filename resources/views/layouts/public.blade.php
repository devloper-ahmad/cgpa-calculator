<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'CGPA Calculator') — UAF Okara Campus</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet"/>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            playfair: ["Playfair Display", "serif"],
            dm: ["DM Sans", "sans-serif"],
          },
          colors: {
            forest: { 900: "#0a3d1f", 700: "#1a6b3a" },
            gold: { 500: "#c8922a", 400: "#e8b84b" },
            cream: { 100: "#faf6ee" },
          },
          boxShadow: {
            card: "0 8px 40px rgba(10,61,31,0.12), 0 2px 8px rgba(10,61,31,0.06)",
          }
        }
      }
    }
    </script>
    <style>
        body { font-family: "DM Sans", sans-serif; }
        .font-playfair { font-family: "Playfair Display", serif; }
    </style>
    @stack('head')
</head>
<body class="bg-cream-100 text-forest-900 min-h-screen flex flex-col">

<div class="bg-gold-500 text-forest-900 text-center py-2 px-4 text-xs font-bold tracking-wider">
    UAF Sub-Campus Depalpur, Okara — Academic Portal
</div>

<header class="sticky top-0 z-50 bg-forest-900/95 backdrop-blur-md border-b border-gold-500/25">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
        <a href="{{ route('home') }}" class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-gold-500 flex items-center justify-center font-playfair text-sm font-black text-forest-900">UAF</div>
            <span class="font-playfair text-white text-sm font-bold hidden sm:block">CGPA Calculator</span>
        </a>
        <a href="{{ route('home') }}#search" class="text-sm font-semibold text-gold-400 hover:text-gold-300 transition-colors">
            ← Back to search
        </a>
    </div>
</header>

<main class="flex-1">
    @yield('content')
</main>

<footer class="bg-forest-900 text-white/40 text-center text-xs py-4 px-4">
    © {{ date('Y') }} University of Agriculture, Faisalabad — Okara Campus
</footer>

@stack('scripts')
</body>
</html>
