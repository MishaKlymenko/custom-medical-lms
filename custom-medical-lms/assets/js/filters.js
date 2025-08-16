document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('courseSearch');
    const courses = document.querySelectorAll('#coursesGrid .course-card');

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const searchTerm = this.value.trim().toLowerCase();

            courses.forEach(card => {
                const searchData = card.getAttribute('data-search');
                if (searchData.includes(searchTerm)) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    }

    // Логіка для відкриття/закриття сайдбару на мобілці
    const filtersToggle = document.querySelector('.filters-toggle');
    const sidebar = document.querySelector('.courses-filters');
    if (filtersToggle && sidebar) {
        filtersToggle.addEventListener('click', function () {
            sidebar.classList.toggle('active');
            document.body.classList.toggle('filters-open');
        });
    }
});
