<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex">

@php
    $user = auth()->user();
@endphp

    {{-- Sidebar --}}
    <div class="w-64 bg-gray-800 text-white min-h-screen p-4">
        <h2 class="text-xl font-bold mb-6">CGPA System</h2>

        <ul>
            <li class="mb-2">
                <a href="{{ route('dashboard') }}">Dashboard</a>
            </li>

            <li class="mb-2">
                <a href="{{ route('profile.edit') }}">Profile</a>
            </li>

            {{-- Admin Only --}}
            @if($user->role_id == 1)
                <li class="mb-2">
                    <a href="{{ route('upload.page') }}">Upload CSV</a>
                </li>
            @endif
        </ul>
    </div>

    {{-- Main Content --}}
    <div class="flex-1 p-6 bg-gray-100">
        {{ $slot }}
    </div>

</body>
</html>