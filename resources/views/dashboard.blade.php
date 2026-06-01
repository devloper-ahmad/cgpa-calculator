{{-- <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout> --}}


<x-dashboard-layout>
<div class="absolute top-4 right-4">
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="text-sm text-red-500">
            Logout
        </button>
    </form>
</div>
    <h1 class="text-2xl font-bold">
        Welcome {{ auth()->user()->name }}
    </h1>

    @php
        $user = auth()->user();
    @endphp

    @if($user->role_id == 1)
        <p class="mt-4">You are logged in as Admin</p>
    @else
        <p class="mt-4">You are logged in as Student</p>
    @endif

</x-dashboard-layout>