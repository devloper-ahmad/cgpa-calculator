@php
    $displayReg = strtoupper($student->registration_no);
    $semesterCount = $transcript['semesters']->count();
@endphp

<section class="relative py-10 sm:py-14 px-4 sm:px-6 bg-gradient-to-br from-[#f0e6f5] via-[#e8eef8] to-[#dce8f5]">
    <div class="max-w-6xl mx-auto">

        <div class="bg-white rounded-2xl shadow-card border border-[#1e3a5f]/10 p-6 sm:p-8 mb-8 text-center">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 text-sm mb-6">
                <div>
                    <p class="text-[#1e3a5f]/60 font-semibold uppercase tracking-wide text-xs mb-1">Registration #</p>
                    <p class="text-[#1e3a5f] font-bold text-lg">{{ $displayReg }}</p>
                </div>
                <div>
                    <p class="text-[#1e3a5f]/60 font-semibold uppercase tracking-wide text-xs mb-1">Name</p>
                    <p class="text-[#1e3a5f] font-bold text-lg">{{ $student->name }}</p>
                </div>
                <div>
                    <p class="text-[#1e3a5f]/60 font-semibold uppercase tracking-wide text-xs mb-1">Total Semesters</p>
                    <p class="text-[#1e3a5f] font-bold text-lg">{{ $semesterCount }}</p>
                </div>
                <div>
                    <p class="text-[#1e3a5f]/60 font-semibold uppercase tracking-wide text-xs mb-1">Total CGPA</p>
                    <p class="text-[#1e3a5f] font-bold text-lg">{{ number_format($transcript['cgpa'], 4) }}</p>
                </div>
                <div>
                    <p class="text-[#1e3a5f]/60 font-semibold uppercase tracking-wide text-xs mb-1">CGPA Percentage</p>
                    <p class="text-[#1e3a5f] font-bold text-lg">{{ number_format($transcript['cgpa_percentage'], 2) }}%</p>
                </div>
                <div>
                    <p class="text-[#1e3a5f]/60 font-semibold uppercase tracking-wide text-xs mb-1">Semester with highest GPA</p>
                    <p class="text-[#1e3a5f] font-bold">{{ $transcript['best_semester_name'] ?? '—' }}</p>
                </div>
                <div class="sm:col-span-2 lg:col-span-1">
                    <p class="text-[#1e3a5f]/60 font-semibold uppercase tracking-wide text-xs mb-1">Highest GPA</p>
                    <p class="text-[#1e3a5f] font-bold text-lg">
                        {{ $transcript['best_semester_gpa'] !== null ? number_format($transcript['best_semester_gpa'], 2) : '—' }}
                    </p>
                </div>
            </div>

            <a href="{{ route('home') }}#search"
               class="inline-block px-8 py-2.5 rounded-lg bg-[#1e3a5f] text-white text-sm font-bold hover:bg-[#2a4d7a] transition-colors">
                Check Again
            </a>
            <p class="text-xs text-[#1e3a5f]/50 mt-4">Each semester has its own subjects. Click a subject code for full marks.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-10">
            @foreach ($transcript['semesters'] as $semester)
                <div class="bg-white rounded-xl shadow-md overflow-hidden border border-[#1e3a5f]/10">
                    <div class="bg-[#1e3a5f] text-white text-center py-3 px-4">
                        <p class="text-gold-400 text-xs font-bold uppercase tracking-widest mb-1">
                            Semester {{ $loop->iteration }}
                        </p>
                        <h3 class="font-bold text-sm sm:text-base">{{ $semester['name'] }}</h3>
                        <p class="text-white/70 text-xs mt-0.5">{{ $semester['results']->count() }} subject(s)</p>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="bg-[#2a4d7a] text-white text-xs">
                                    <th class="py-2.5 px-3 text-left font-semibold">Subject</th>
                                    <th class="py-2.5 px-2 text-center font-semibold w-16">Cr. Hr.</th>
                                    <th class="py-2.5 px-2 text-center font-semibold w-20">Grade Pt.</th>
                                    <th class="py-2.5 px-2 text-center font-semibold w-16">Marks</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($semester['results'] as $result)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="py-2.5 px-3">
                                            <button
                                                type="button"
                                                class="text-[#1e6bb8] font-semibold hover:underline cursor-pointer course-detail-btn"
                                                data-course='@json($result)'
                                            >
                                                {{ $result['code'] }}
                                            </button>
                                        </td>
                                        <td class="py-2.5 px-2 text-center text-gray-700">{{ $result['credit_hours'] }}</td>
                                        <td class="py-2.5 px-2 text-center text-gray-700">{{ number_format($result['grade_points'], 2) }}</td>
                                        <td class="py-2.5 px-2 text-center text-gray-700">{{ $result['marks'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="bg-gray-50 border-t border-gray-200 py-3 px-4 text-center">
                        <p class="text-sm font-bold text-[#1e3a5f]">
                            GPA of Semester {{ $loop->iteration }}:
                            <span class="text-[#1e6bb8]">{{ number_format($semester['gpa'], 4) }}</span>
                        </p>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="bg-white rounded-2xl shadow-lg border-2 border-[#1e3a5f]/15 py-8 px-6 text-center max-w-md mx-auto">
            <p class="text-[#1e3a5f]/70 text-sm font-semibold uppercase tracking-wider mb-1">Total CGPA</p>
            <p class="font-playfair text-4xl sm:text-5xl font-black text-[#1e3a5f]">
                ± {{ number_format($transcript['cgpa'], 4) }}
            </p>
        </div>
    </div>
</section>

@include('transcript.partials.modal')
