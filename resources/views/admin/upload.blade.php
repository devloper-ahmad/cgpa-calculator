@extends('layouts.admin')

@section('title', 'Upload CSV')
@section('page_heading', 'Upload Student Data (CSV)')

@section('content')
    <div class="max-w-3xl">
        <p class="text-sm text-[#1a6b3a]/80 mb-6 leading-relaxed">
            Upload one CSV file containing all students. Each row is one course result.
            Re-uploading the same registration number and course will update existing records.
        </p>

        <div class="bg-white rounded-2xl border border-[#0a3d1f]/8 shadow-sm p-6 sm:p-8 mb-6">
            <form method="POST" action="{{ route('admin.upload.store') }}" enctype="multipart/form-data" class="space-y-5">
                @csrf

                <div>
                    <label for="csv_file" class="block text-sm font-semibold text-[#0a3d1f] mb-2">
                        CSV file
                    </label>
                    <input
                        id="csv_file"
                        type="file"
                        name="csv_file"
                        accept=".csv,text/csv"
                        required
                        class="block w-full text-sm text-[#0a3d1f] file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-[#0a3d1f] file:text-white hover:file:bg-[#1a6b3a] border border-[#0a3d1f]/15 rounded-xl bg-gray-50 p-2"
                    />
                </div>

                <div class="flex flex-wrap gap-3 pt-2">
                    <button type="submit"
                            class="inline-flex items-center px-6 py-2.5 rounded-xl bg-[#0a3d1f] text-white text-sm font-bold hover:bg-[#1a6b3a] transition-colors">
                        Import data
                    </button>
                    <a href="{{ route('admin.upload.students50') }}"
                       class="inline-flex items-center px-6 py-2.5 rounded-xl border border-[#c8922a] text-[#0a3d1f] text-sm font-semibold hover:bg-[#c8922a]/10 transition-colors">
                        Download 50 students CSV
                    </a>
                    <a href="{{ route('admin.upload.demo') }}"
                       class="inline-flex items-center px-6 py-2.5 rounded-xl border border-[#0a3d1f]/20 text-[#0a3d1f] text-sm font-semibold hover:bg-[#0a3d1f]/5 transition-colors">
                        Small demo (2 students)
                    </a>
                </div>
            </form>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
            <div class="bg-white/70 rounded-xl border border-[#0a3d1f]/8 p-4">
                <p class="text-xs uppercase tracking-wider text-[#1a6b3a]/60 font-semibold">Students in DB</p>
                <p class="font-playfair text-2xl font-black text-[#0a3d1f]">{{ $studentCount }}</p>
            </div>
            <div class="bg-white/70 rounded-xl border border-[#0a3d1f]/8 p-4">
                <p class="text-xs uppercase tracking-wider text-[#1a6b3a]/60 font-semibold">Results in DB</p>
                <p class="font-playfair text-2xl font-black text-[#0a3d1f]">{{ $resultCount }}</p>
            </div>
        </div>

        <div class="bg-[#0a3d1f]/5 rounded-2xl border border-[#0a3d1f]/10 p-5">
            <h3 class="text-sm font-bold text-[#0a3d1f] mb-2">Required CSV columns</h3>
            <p class="text-xs text-[#1a6b3a]/80 leading-relaxed font-mono break-all">
                registration_no, student_name, semester_name, subject_code, credit_hours, total_marks, grade_points
            </p>
            <p class="text-xs text-[#1a6b3a]/70 mt-3">
                Optional: semester_gpa, subject_title, teacher_name, mid_marks, sessional_marks, practical_marks, final_marks, grade
            </p>
        </div>
    </div>
@endsection
