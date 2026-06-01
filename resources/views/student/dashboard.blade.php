<x-dashboard-layout>
    <div class="absolute top-4 right-4">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-sm text-red-500 hover:text-red-700">Logout</button>
        </form>
    </div>

    <h1 class="text-2xl font-bold text-gray-800">Welcome, {{ auth()->user()->name }}</h1>
    <p class="mt-4 text-gray-600">You are logged in as a student. Transcript view will be available here soon.</p>
    <a href="{{ url('/') }}" class="inline-block mt-6 text-sm font-semibold text-indigo-600 hover:text-indigo-800">
        Go to CGPA search on homepage →
    </a>
</x-dashboard-layout>
