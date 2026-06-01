<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') — {{ config('app.name', 'CGPA System') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: "DM Sans", sans-serif; }
        .font-playfair { font-family: "Playfair Display", serif; }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-[#f5f0e8] via-[#eaf2ed] to-[#ddeee4] text-[#0a3d1f]">

<div class="flex min-h-screen">
    <aside class="w-64 shrink-0 bg-[#0a3d1f] text-white flex flex-col">
        <div class="p-5 border-b border-[#c8922a]/30">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-[#c8922a] flex items-center justify-center font-playfair text-sm font-black text-[#0a3d1f]">UAF</div>
                <div>
                    <p class="font-playfair font-bold text-sm leading-tight">CGPA Admin</p>
                    <p class="text-white/50 text-[0.65rem] uppercase tracking-wider">UAF Okara Campus</p>
                </div>
            </div>
        </div>

        <nav class="flex-1 p-4 space-y-1">
            <a href="{{ route('admin.dashboard') }}"
               class="block px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-[#c8922a] text-[#0a3d1f]' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                Dashboard
            </a>
            <a href="{{ route('admin.upload.index') }}"
               class="block px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.upload.*') ? 'bg-[#c8922a] text-[#0a3d1f]' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                Upload CSV
            </a>
            <a href="{{ route('profile.edit') }}"
               class="block px-3 py-2.5 rounded-lg text-sm font-medium text-white/75 hover:bg-white/10 hover:text-white transition-colors">
                Profile
            </a>
            <a href="{{ url('/') }}"
               class="block px-3 py-2.5 rounded-lg text-sm font-medium text-white/75 hover:bg-white/10 hover:text-white transition-colors">
                Public Site
            </a>
        </nav>

        <div class="p-4 border-t border-white/10">
            <p class="text-white/60 text-xs truncate mb-2">{{ auth()->user()->name }}</p>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left text-sm text-red-300 hover:text-red-200 transition-colors">
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white/80 backdrop-blur border-b border-[#0a3d1f]/10 px-6 py-4">
            <h1 class="font-playfair text-xl font-bold text-[#0a3d1f]">@yield('page_heading', 'Admin Panel')</h1>
        </header>

        <main class="flex-1 p-6 overflow-auto">
            @if (session('success'))
                <div class="mb-4 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

</body>
</html>
