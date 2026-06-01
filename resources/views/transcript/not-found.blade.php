@extends('layouts.public')

@section('title', 'Student Not Found')

@section('content')
    <section class="py-16 px-4 sm:px-6">
        <div class="max-w-lg mx-auto bg-white rounded-2xl shadow-card border border-red-200 p-8 text-center">
            <p class="text-red-600 font-semibold text-sm uppercase tracking-wider mb-2">No record found</p>
            <h1 class="font-playfair text-2xl font-bold text-[#1e3a5f] mb-3">
                {{ strtoupper($registrationNo) }}
            </h1>
            <p class="text-gray-600 text-sm mb-6">
                We could not find transcript data for this registration number. Please check the number and try again.
            </p>
            <a href="{{ route('home') }}#search"
               class="inline-block px-6 py-2.5 rounded-xl bg-[#1e3a5f] text-white text-sm font-bold hover:bg-[#2a4d7a] transition-colors">
                Back to search
            </a>
        </div>
    </section>
@endsection
