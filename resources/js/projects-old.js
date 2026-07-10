document.addEventListener('DOMContentLoaded', function () {

    // auto search project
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
                const currentKeyword = new URLSearchParams(window.location.search).get('search') || '';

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
    
    // add
    const addProjectModal = document.getElementById('addProjectModal');
    const openAddProjectModal = document.getElementById('openAddProjectModal');
    const closeAddProjectModal = document.getElementById('closeAddProjectModal');
    const cancelAddProjectModal = document.getElementById('cancelAddProjectModal');
    const addProjectName = document.getElementById('addProjectName');

    function showAddProjectModal() {
        if (!addProjectModal) return;

        addProjectModal.classList.remove('hidden');
        addProjectModal.classList.add('flex');

        setTimeout(function () {
            if (addProjectName) {
                addProjectName.focus();
            }
        }, 100);
    }

    function hideAddProjectModal() {
        if (!addProjectModal) return;

        addProjectModal.classList.add('hidden');
        addProjectModal.classList.remove('flex');
    }

    if (openAddProjectModal) {
        openAddProjectModal.addEventListener('click', showAddProjectModal);
    }

    if (closeAddProjectModal) {
        closeAddProjectModal.addEventListener('click', hideAddProjectModal);
    }

    if (cancelAddProjectModal) {
        cancelAddProjectModal.addEventListener('click', hideAddProjectModal);
    }

    if (addProjectModal) {
        addProjectModal.addEventListener('click', function (event) {
            if (event.target === addProjectModal) {
                hideAddProjectModal();
            }
        });
    }

    // project action menu
    document.querySelectorAll('.projectActionButton').forEach(function (button) {
        button.addEventListener('click', function (event) {
            event.stopPropagation();

            const wrapper = button.closest('.project-action-wrapper');
            const menu = wrapper ? wrapper.querySelector('.projectActionMenu') : null;

            document.querySelectorAll('.projectActionMenu').forEach(function (item) {
                if (item !== menu) {
                    item.classList.add('hidden');
                }
            });

            if (menu) {
                menu.classList.toggle('hidden');
            }
        });
    });

    document.addEventListener('click', function () {
        document.querySelectorAll('.projectActionMenu').forEach(function (menu) {
            menu.classList.add('hidden');
        });
    });

    // edit
    const editProjectModal = document.getElementById('editProjectModal');
    const editProjectForm = document.getElementById('editProjectForm');
    const editProjectName = document.getElementById('editProjectName');
    const editProjectDescription = document.getElementById('editProjectDescription');
    const editProjectStatus = document.getElementById('editProjectStatus');
    const closeEditProjectModal = document.getElementById('closeEditProjectModal');
    const cancelEditProjectModal = document.getElementById('cancelEditProjectModal');

    function showEditProjectModal() {
        if (!editProjectModal) return;

        editProjectModal.classList.remove('hidden');
        editProjectModal.classList.add('flex');

        setTimeout(function () {
            if (editProjectName) {
                editProjectName.focus();
            }
        }, 100);
    }

    function hideEditProjectModal() {
        if (!editProjectModal) return;

        editProjectModal.classList.add('hidden');
        editProjectModal.classList.remove('flex');
    }

    document.querySelectorAll('.editProjectButton').forEach(function (button) {
        button.addEventListener('click', function () {
            if (editProjectForm) {
                editProjectForm.action = button.dataset.action;
            }

            if (editProjectName) {
                editProjectName.value = button.dataset.name || '';
            }

            if (editProjectDescription) {
                editProjectDescription.value = button.dataset.description || '';
            }

            if (editProjectStatus) {
                editProjectStatus.value = button.dataset.status || 'active';
            }

            const statusValue = button.dataset.status || 'active';
            const statusLabel = statusValue === 'completed'
                ? 'Completed'
                : statusValue === 'archived'
                    ? 'Archived'
                    : 'Active';

            if (editProjectStatus) {
                editProjectStatus.value = statusValue;
            }

            const editStatusDropdown = document.getElementById('editProjectStatusDropdown');

            if (editStatusDropdown) {
                const label = editStatusDropdown.querySelector('[data-dropdown-label]');
                const options = editStatusDropdown.querySelectorAll('[data-dropdown-option]');

                if (label) {
                    label.textContent = statusLabel;
                }

                options.forEach(function (option) {
                    option.classList.remove('selected');

                    if (option.dataset.value === statusValue) {
                        option.classList.add('selected');
                    }
                });
            }

            showEditProjectModal();
        });
    });

    if (closeEditProjectModal) {
        closeEditProjectModal.addEventListener('click', hideEditProjectModal);
    }

    if (cancelEditProjectModal) {
        cancelEditProjectModal.addEventListener('click', hideEditProjectModal);
    }

    if (editProjectModal) {
        editProjectModal.addEventListener('click', function (event) {
            if (event.target === editProjectModal) {
                hideEditProjectModal();
            }
        });
    }

    // delete
    const deleteProjectModal = document.getElementById('deleteProjectModal');
    const deleteProjectForm = document.getElementById('deleteProjectForm');
    const deleteProjectName = document.getElementById('deleteProjectName');
    const cancelDeleteProjectModal = document.getElementById('cancelDeleteProjectModal');

    function showDeleteProjectModal(button) {
        if (!deleteProjectModal || !deleteProjectForm) return;

        deleteProjectForm.action = button.dataset.action;

        if (deleteProjectName) {
            deleteProjectName.textContent = '"' + (button.dataset.name || 'this project') + '"';
        }

        deleteProjectModal.classList.remove('hidden');
        deleteProjectModal.classList.add('flex');
    }

    function hideDeleteProjectModal() {
        if (!deleteProjectModal) return;

        deleteProjectModal.classList.add('hidden');
        deleteProjectModal.classList.remove('flex');
    }

    document.querySelectorAll('.deleteProjectButton').forEach(function (button) {
        button.addEventListener('click', function () {
            showDeleteProjectModal(button);
        });
    });

    if (cancelDeleteProjectModal) {
        cancelDeleteProjectModal.addEventListener('click', hideDeleteProjectModal);
    }

    if (deleteProjectModal) {
        deleteProjectModal.addEventListener('click', function (event) {
            if (event.target === deleteProjectModal) {
                hideDeleteProjectModal();
            }
        });
    }

    // open add project modal from dashboard quick action
    const projectUrlParams = new URLSearchParams(window.location.search);

    if (projectUrlParams.get('open') === 'add') {
        const openAddProjectButton = document.getElementById('openAddProjectModal');

        if (openAddProjectButton) {
            openAddProjectButton.click();
        }
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            hideAddProjectModal();
            hideEditProjectModal();
            hideDeleteProjectModal();
        }
    });
});