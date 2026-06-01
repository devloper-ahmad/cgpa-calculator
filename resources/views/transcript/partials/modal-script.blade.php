<script>
(function () {
    const modal = document.getElementById('courseModal');
    const backdrop = document.getElementById('courseModalBackdrop');
    const closeBtn = document.getElementById('courseModalClose');

    if (!modal || !closeBtn) return;

    function formatMark(value) {
        if (value === null || value === undefined || value === '') return '—';
        return Number(value).toFixed(Number(value) % 1 === 0 ? 0 : 1);
    }

    function openCourseModal(course) {
        document.getElementById('modalCode').textContent = course.code;
        document.getElementById('modalTitle').textContent = course.title || 'Course details';
        document.getElementById('modalTeacher').textContent = course.teacher_name || '—';
        document.getElementById('modalCredits').textContent = course.credit_hours;
        document.getElementById('modalMid').textContent = formatMark(course.mid_marks);
        document.getElementById('modalSessional').textContent = formatMark(course.sessional_marks);
        document.getElementById('modalPractical').textContent = formatMark(course.practical_marks);
        document.getElementById('modalFinal').textContent = formatMark(course.final_marks);
        document.getElementById('modalTotal').textContent = course.marks;
        document.getElementById('modalGrade').textContent = course.grade || '—';
        document.getElementById('modalQuality').textContent = Number(course.grade_points).toFixed(2);

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function closeCourseModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = '';
    }

    document.querySelectorAll('.course-detail-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            try {
                openCourseModal(JSON.parse(this.dataset.course));
            } catch (e) {
                console.error(e);
            }
        });
    });

    closeBtn.addEventListener('click', closeCourseModal);
    backdrop.addEventListener('click', closeCourseModal);
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeCourseModal();
    });
})();
</script>
