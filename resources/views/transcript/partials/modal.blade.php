<div id="courseModal" class="fixed inset-0 z-[100] hidden items-center justify-center p-4" aria-hidden="true">
    <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" id="courseModalBackdrop"></div>
    <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden">
        <button type="button" id="courseModalClose"
                class="absolute top-3 right-3 w-8 h-8 flex items-center justify-center rounded-full text-gray-400 hover:bg-gray-100 hover:text-gray-700 transition-colors"
                aria-label="Close">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
        <div class="p-6 sm:p-8">
            <h3 id="modalCode" class="text-2xl font-black text-[#1e3a5f] mb-1"></h3>
            <p id="modalTitle" class="text-sm text-gray-500 mb-6"></p>
            <dl class="space-y-3 text-sm">
                <div class="flex justify-between gap-4 border-b border-gray-100 pb-2">
                    <dt class="text-[#1e6bb8] font-semibold shrink-0">Respected Teacher</dt>
                    <dd id="modalTeacher" class="text-gray-800 text-right"></dd>
                </div>
                <div class="flex justify-between gap-4 border-b border-gray-100 pb-2">
                    <dt class="text-[#1e6bb8] font-semibold">Credit Hours</dt>
                    <dd id="modalCredits" class="text-gray-800 font-medium"></dd>
                </div>
                <div class="flex justify-between gap-4 border-b border-gray-100 pb-2">
                    <dt class="text-[#1e6bb8] font-semibold">Mid Marks</dt>
                    <dd id="modalMid" class="text-gray-800 font-medium"></dd>
                </div>
                <div class="flex justify-between gap-4 border-b border-gray-100 pb-2">
                    <dt class="text-[#1e6bb8] font-semibold">Sessional Marks</dt>
                    <dd id="modalSessional" class="text-gray-800 font-medium"></dd>
                </div>
                <div class="flex justify-between gap-4 border-b border-gray-100 pb-2">
                    <dt class="text-[#1e6bb8] font-semibold">Practical Marks</dt>
                    <dd id="modalPractical" class="text-gray-800 font-medium"></dd>
                </div>
                <div class="flex justify-between gap-4 border-b border-gray-100 pb-2">
                    <dt class="text-[#1e6bb8] font-semibold">Final Marks</dt>
                    <dd id="modalFinal" class="text-gray-800 font-medium"></dd>
                </div>
                <div class="flex justify-between gap-4 border-b border-gray-100 pb-2">
                    <dt class="text-[#1e6bb8] font-semibold">Total Marks</dt>
                    <dd id="modalTotal" class="text-green-600 font-bold text-lg"></dd>
                </div>
                <div class="flex justify-between gap-4 border-b border-gray-100 pb-2">
                    <dt class="text-[#1e6bb8] font-semibold">Grade</dt>
                    <dd id="modalGrade" class="text-gray-800 font-bold"></dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-[#1e6bb8] font-semibold">Quality Points</dt>
                    <dd id="modalQuality" class="text-gray-800 font-medium"></dd>
                </div>
            </dl>
        </div>
    </div>
</div>
