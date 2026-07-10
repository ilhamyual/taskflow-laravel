document.addEventListener('DOMContentLoaded', function () {

    const projectFilterForm = document.getElementById('projectFilterForm');
    const projectSearchInput = document.getElementById('projectSearchInput');

    if (projectSearchInput && projectSearchInput.value.trim().length > 0) {
        projectSearchInput.focus({ preventScroll: true });

        projectSearchInput.setSelectionRange(
            projectSearchInput.value.length,
            projectSearchInput.value.length
        );
    }

    let projectSearchTimer = null;

    if (projectFilterForm && projectSearchInput) {

        projectSearchInput.addEventListener('input', function () {

            clearTimeout(projectSearchTimer);

            projectSearchTimer = setTimeout(function () {

                const keyword = projectSearchInput.value.trim();

                const currentKeyword =
                    new URLSearchParams(window.location.search).get('search') || '';

                if (keyword === currentKeyword) return;

                if (keyword.length === 0 || keyword.length >= 2) {
                    projectFilterForm.submit();
                }

            }, 600);

        });

        projectSearchInput.addEventListener('keydown', function (event) {

            if (event.key === 'Enter') {

                event.preventDefault();

                clearTimeout(projectSearchTimer);

                projectFilterForm.submit();

            }

        });

    }

});