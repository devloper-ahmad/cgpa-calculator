@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_heading', 'Dashboard')

@section('content')
    <p class="text-[#1a6b3a]/80 text-sm mb-6">
        Welcome, {{ auth()->user()->name }}. Upload a CSV file to import student transcript data — no manual entry required.
    </p>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-2xl border border-[#0a3d1f]/8 shadow-sm p-5">
            <p class="text-xs uppercase tracking-wider text-[#1a6b3a]/60 font-semibold mb-1">Students</p>
            <p class="font-playfair text-3xl font-black text-[#0a3d1f]">{{ $studentCount }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-[#0a3d1f]/8 shadow-sm p-5">
            <p class="text-xs uppercase tracking-wider text-[#1a6b3a]/60 font-semibold mb-1">Semesters</p>
            <p class="font-playfair text-3xl font-black text-[#0a3d1f]">{{ $semesterCount }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-[#0a3d1f]/8 shadow-sm p-5">
            <p class="text-xs uppercase tracking-wider text-[#1a6b3a]/60 font-semibold mb-1">Subjects</p>
            <p class="font-playfair text-3xl font-black text-[#0a3d1f]">{{ $subjectCount }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-[#0a3d1f]/8 shadow-sm p-5">
            <p class="text-xs uppercase tracking-wider text-[#1a6b3a]/60 font-semibold mb-1">Results</p>
            <p class="font-playfair text-3xl font-black text-[#0a3d1f]">{{ $resultCount }}</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-[#0a3d1f]/8 shadow-sm p-6 max-w-2xl">
        <h2 class="font-semibold text-[#0a3d1f] mb-2">Quick actions</h2>
        <p class="text-sm text-[#1a6b3a]/70 mb-4">
            Import multiple students, semesters, subjects, and marks in one upload.
        </p>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.upload.index') }}"
               class="inline-flex items-center px-5 py-2.5 rounded-xl bg-[#0a3d1f] text-white text-sm font-bold hover:bg-[#1a6b3a] transition-colors">
                Upload CSV
            </a>
            <a href="{{ route('admin.upload.students50') }}"
               class="inline-flex items-center px-5 py-2.5 rounded-xl border border-[#c8922a] text-[#0a3d1f] text-sm font-semibold hover:bg-[#c8922a]/10 transition-colors">
                Download 50 students CSV
            </a>
        </div>
    </div>
@endsection
