document.addEventListener('DOMContentLoaded', function () {

    // auto search task
    const mainFilterForm = document.getElementById('mainFilterForm');
    const taskSearchInput = document.getElementById('taskSearchInput');

    if (taskSearchInput && taskSearchInput.value.trim().length > 0) {
        taskSearchInput.focus({ preventScroll: true });

        taskSearchInput.setSelectionRange(
            taskSearchInput.value.length,
            taskSearchInput.value.length
        );
    }

    let taskSearchTimer = null;

    if (mainFilterForm && taskSearchInput) {
        taskSearchInput.addEventListener('input', function () {
            clearTimeout(taskSearchTimer);

            taskSearchTimer = setTimeout(function () {
                const keyword = taskSearchInput.value.trim();
                const currentKeyword = new URLSearchParams(window.location.search).get('search') || '';

                if (keyword === currentKeyword) return;

                if (keyword.length === 0 || keyword.length >= 2) {
                    mainFilterForm.submit();
                }
            }, 600);
        });

        taskSearchInput.addEventListener('keydown', function (event) {
            if (event.key === 'Enter') {
                event.preventDefault();

                clearTimeout(taskSearchTimer);
                mainFilterForm.submit();
            }
        });
    }

    // success toast
    const successToast = document.getElementById('successToast');
    const closeSuccessToast = document.getElementById('closeSuccessToast');

    if (successToast) {
        setTimeout(function () {
            successToast.classList.remove('opacity-0', 'translate-x-8', 'scale-95');
            successToast.classList.add('opacity-100', 'translate-x-0', 'scale-100');
        }, 100);

        setTimeout(function () {
            successToast.classList.add('opacity-0', 'translate-x-8', 'scale-95');
        }, 3500);
    }

    if (closeSuccessToast && successToast) {
        closeSuccessToast.addEventListener('click', function () {
            successToast.classList.add('opacity-0', 'translate-x-8', 'scale-95');
        });
    }

    // helper close dropdown
    function taskflowCloseAllDropdowns() {
        document.querySelectorAll('[data-dropdown-menu]').forEach(function (menu) {
            menu.classList.remove('open');
        });

        document.querySelectorAll('[data-dropdown-trigger]').forEach(function (trigger) {
            trigger.classList.remove('open');
        });
    }

    // helper set dropdown value
    function taskflowSetDropdownValue(input, value) {
        if (!input) return;

        const dropdown = input.closest('[data-dropdown]');
        if (!dropdown) return;

        const label = dropdown.querySelector('[data-dropdown-label]');
        const options = dropdown.querySelectorAll('[data-dropdown-option]');

        input.value = value;

        options.forEach(function (option) {
            option.classList.remove('selected');

            if ((option.dataset.value || '') === value) {
                option.classList.add('selected');

                if (label) {
                    label.textContent = option.dataset.label || option.textContent.trim();
                }
            }
        });
    }

    // dropdown trigger
    document.querySelectorAll('[data-dropdown-trigger]').forEach(function (trigger) {
        trigger.addEventListener('click', function (event) {
            event.preventDefault();
            event.stopPropagation();

            const dropdown = trigger.closest('[data-dropdown]');
            const menu = dropdown.querySelector('[data-dropdown-menu]');
            const isOpen = menu.classList.contains('open');

            taskflowCloseAllDropdowns();

            if (!isOpen) {
                trigger.classList.add('open');
                menu.classList.add('open');
            }
        });
    });

    // dropdown option
    document.querySelectorAll('[data-dropdown-option]').forEach(function (option) {
        option.addEventListener('click', function () {
            const dropdown = option.closest('[data-dropdown]');
            const input = dropdown.querySelector('[data-dropdown-input]');
            const trigger = dropdown.querySelector('[data-dropdown-trigger]');
            const menu = dropdown.querySelector('[data-dropdown-menu]');

            taskflowSetDropdownValue(input, option.dataset.value || '');

            trigger.classList.remove('open');
            menu.classList.remove('open');

            if (dropdown.dataset.autoSubmit === 'true') {
                const form = dropdown.closest('form');

                if (form) {
                    form.submit();
                }
            }
        });
    });

    // close dropdown outside
    document.addEventListener('click', function (event) {
        if (!event.target.closest('[data-dropdown]')) {
            taskflowCloseAllDropdowns();
        }
    });

    // task action menu
    document.querySelectorAll(".taskActionButton").forEach((button)=>{

        button.addEventListener("click",(e)=>{

            e.stopPropagation();

            document.querySelectorAll(".taskActionMenu").forEach(menu=>{
                menu.classList.remove("show");
            });

            const menu = button.parentElement.querySelector(".taskActionMenu");

            const rect = button.getBoundingClientRect();

            menu.style.left = `${rect.right - 176}px`;

            menu.style.top = `${rect.bottom + 6}px`;

            menu.classList.add("show");

            const menuRect = menu.getBoundingClientRect();

            if(menuRect.bottom > window.innerHeight){

                menu.style.top =
                    `${rect.top - menuRect.height - 6}px`;

            }

        });

    });

    document.addEventListener("click",()=>{

        document.querySelectorAll(".taskActionMenu").forEach(menu=>{

            menu.classList.remove("show");

        });

    });

    const mainContent = document.getElementById("mainContent");

    if (mainContent) {
        mainContent.addEventListener("scroll", () => {

            document.querySelectorAll(".taskActionMenu").forEach(menu => {
                menu.classList.remove("show");
            });

        });
    }

    window.addEventListener("scroll", () => {

        document.querySelectorAll(".taskActionMenu").forEach(menu => {

            menu.classList.remove("show");

        });

    });

    window.addEventListener("resize", () => {

        document.querySelectorAll(".taskActionMenu").forEach(menu => {

            menu.classList.remove("show");

        });

    });

    // add task modal
    const addTaskModal = document.getElementById('addTaskModal');
    const openAddTaskModal = document.getElementById('openAddTaskModal');
    const closeAddTaskModal = document.getElementById('closeAddTaskModal');
    const cancelAddTaskModal = document.getElementById('cancelAddTaskModal');

    function hideAddModal() {
        if (!addTaskModal) return;

        addTaskModal.classList.add('hidden');
        addTaskModal.classList.remove('flex');
    }

    if (closeAddTaskModal) {
        closeAddTaskModal.addEventListener('click', hideAddModal);
    }

    if (cancelAddTaskModal) {
        cancelAddTaskModal.addEventListener('click', hideAddModal);
    }

    if (openAddTaskModal && addTaskModal) {
        openAddTaskModal.addEventListener('click', function () {
            addTaskModal.classList.remove('hidden');
            addTaskModal.classList.add('flex');
        });
    }

    // advanced filter drawer
    const openAdvancedFilter = document.getElementById('openAdvancedFilter');
    const closeAdvancedFilter = document.getElementById('closeAdvancedFilter');
    const advancedFilterDrawer = document.getElementById('advancedFilterDrawer');
    const advancedFilterOverlay = document.getElementById('advancedFilterOverlay');

    function showAdvancedFilter() {
        if (!advancedFilterDrawer || !advancedFilterOverlay) return;

        advancedFilterOverlay.classList.remove('hidden');

        setTimeout(function () {
            advancedFilterDrawer.classList.remove('translate-x-full');
        }, 10);
    }

    function hideAdvancedFilter() {
        if (!advancedFilterDrawer || !advancedFilterOverlay) return;

        advancedFilterDrawer.classList.add('translate-x-full');

        setTimeout(function () {
            advancedFilterOverlay.classList.add('hidden');
        }, 300);
    }

    if (openAdvancedFilter) {
        openAdvancedFilter.addEventListener('click', showAdvancedFilter);
    }

    if (closeAdvancedFilter) {
        closeAdvancedFilter.addEventListener('click', hideAdvancedFilter);
    }

    if (advancedFilterOverlay) {
        advancedFilterOverlay.addEventListener('click', hideAdvancedFilter);
    }

    // view task modal
    const viewTaskModal = document.getElementById('viewTaskModal');
    const closeViewTaskModal = document.getElementById('closeViewTaskModal');
    const cancelViewTaskModal = document.getElementById('cancelViewTaskModal');

    const viewTaskTitle = document.getElementById('viewTaskTitle');
    const viewTaskDescription = document.getElementById('viewTaskDescription');
    const viewTaskProject = document.getElementById('viewTaskProject');
    const viewTaskDueDate = document.getElementById('viewTaskDueDate');
    const viewTaskStatus = document.getElementById('viewTaskStatus');
    const viewTaskPriority = document.getElementById('viewTaskPriority');
    const viewTaskCreatedAt = document.getElementById('viewTaskCreatedAt');
    const viewTaskUpdatedAt = document.getElementById('viewTaskUpdatedAt');

    function formatStatusLabel(status) {
        if (status === 'in_progress') return 'In Progress';
        if (status === 'completed') return 'Completed';
        return 'Pending';
    }

    function formatPriorityLabel(priority) {
        if (priority === 'high') return 'High';
        if (priority === 'low') return 'Low';
        return 'Medium';
    }

    function setStatusBadge(status) {
        if (!viewTaskStatus) return;

        viewTaskStatus.className = 'inline-flex px-3 py-1 rounded-lg text-[13px] font-medium';
        viewTaskStatus.textContent = formatStatusLabel(status);

        if (status === 'completed') {
            viewTaskStatus.classList.add('bg-green-50', 'text-green-500');
        } else if (status === 'in_progress') {
            viewTaskStatus.classList.add('bg-blue-50', 'text-blue-500');
        } else {
            viewTaskStatus.classList.add('bg-gray-100', 'text-gray-500');
        }
    }

    function setPriorityBadge(priority) {
        if (!viewTaskPriority) return;

        viewTaskPriority.className = 'inline-flex px-3 py-1 rounded-lg text-[13px] font-medium';
        viewTaskPriority.textContent = formatPriorityLabel(priority);

        if (priority === 'high') {
            viewTaskPriority.classList.add('bg-red-50', 'text-red-500');
        } else if (priority === 'medium') {
            viewTaskPriority.classList.add('bg-orange-50', 'text-orange-500');
        } else {
            viewTaskPriority.classList.add('bg-green-50', 'text-green-500');
        }
    }

    function hideViewModal() {
        if (!viewTaskModal) return;

        viewTaskModal.classList.add('hidden');
        viewTaskModal.classList.remove('flex');
    }

    document.querySelectorAll('.viewTaskButton').forEach(function (button) {
        button.addEventListener('click', function () {
            if (!viewTaskModal) return;

            if (viewTaskTitle) {
                viewTaskTitle.textContent = button.dataset.title || 'Untitled task';
            }

            if (viewTaskDescription) {
                viewTaskDescription.textContent = button.dataset.description || 'No description';
            }

            if (viewTaskProject) {
                viewTaskProject.textContent = button.dataset.project || 'No project';
            }

            if (viewTaskDueDate) {
                viewTaskDueDate.textContent = button.dataset.dueDate || '-';
            }

            if (viewTaskCreatedAt) {
                viewTaskCreatedAt.textContent = button.dataset.createdAt || '-';
            }

            if (viewTaskUpdatedAt) {
                viewTaskUpdatedAt.textContent = button.dataset.updatedAt || '-';
            }

            setStatusBadge(button.dataset.status || 'pending');
            setPriorityBadge(button.dataset.priority || 'medium');

            viewTaskModal.classList.remove('hidden');
            viewTaskModal.classList.add('flex');
        });
    });

    if (closeViewTaskModal) {
        closeViewTaskModal.addEventListener('click', hideViewModal);
    }

    if (cancelViewTaskModal) {
        cancelViewTaskModal.addEventListener('click', hideViewModal);
    }

    if (viewTaskModal) {
        viewTaskModal.addEventListener('click', function (event) {
            if (event.target === viewTaskModal) {
                hideViewModal();
            }
        });
    }

    // edit task modal
    const editTaskModal = document.getElementById('editTaskModal');
    const closeEditTaskModal = document.getElementById('closeEditTaskModal');
    const cancelEditTaskModal = document.getElementById('cancelEditTaskModal');
    const editTaskForm = document.getElementById('editTaskForm');
    const editTaskTitle = document.getElementById('editTaskTitle');
    const editTaskDescription = document.getElementById('editTaskDescription');
    const editTaskDueDate = document.getElementById('editTaskDueDate');
    const editTaskProject = document.getElementById('editTaskProject');

    document.querySelectorAll('.editTaskButton').forEach(function (button) {
        button.addEventListener('click', function () {
            if (!editTaskModal || !editTaskForm) return;

            editTaskForm.action = button.dataset.action || '';

            if (editTaskTitle) {
                editTaskTitle.value = button.dataset.title || '';
            }

            if (editTaskDescription) {
                editTaskDescription.value = button.dataset.description || '';
            }

            if (editTaskDueDate) {
                editTaskDueDate.value = button.dataset.dueDate || '';
            }

            if (editTaskProject) {
                taskflowSetDropdownValue(editTaskProject, button.dataset.projectId || '');
            }

            const editStatusInput = document.getElementById('editTaskStatus');
            const editPriorityInput = document.getElementById('editTaskPriority');

            taskflowSetDropdownValue(editStatusInput, button.dataset.status || 'pending');
            taskflowSetDropdownValue(editPriorityInput, button.dataset.priority || 'medium');

            editTaskModal.classList.remove('hidden');
            editTaskModal.classList.add('flex');
        });
    });

    function hideEditModal() {
        if (!editTaskModal) return;

        editTaskModal.classList.add('hidden');
        editTaskModal.classList.remove('flex');
    }

    if (closeEditTaskModal) {
        closeEditTaskModal.addEventListener('click', hideEditModal);
    }

    if (cancelEditTaskModal) {
        cancelEditTaskModal.addEventListener('click', hideEditModal);
    }

    // delete task modal
    const deleteTaskModal = document.getElementById('deleteTaskModal');
    const closeDeleteTaskModal = document.getElementById('closeDeleteTaskModal');
    const cancelDeleteTaskModal = document.getElementById('cancelDeleteTaskModal');
    const deleteTaskForm = document.getElementById('deleteTaskForm');
    const deleteTaskTitle = document.getElementById('deleteTaskTitle');

    document.querySelectorAll('.deleteTaskButton').forEach(function (button) {
        button.addEventListener('click', function () {
            if (!deleteTaskModal || !deleteTaskForm) return;

            deleteTaskForm.action = button.dataset.action || '';

            if (deleteTaskTitle) {
                deleteTaskTitle.textContent = button.dataset.title || '';
            }

            deleteTaskModal.classList.remove('hidden');
            deleteTaskModal.classList.add('flex');
        });
    });

    function hideDeleteModal() {
        if (!deleteTaskModal) return;

        deleteTaskModal.classList.add('hidden');
        deleteTaskModal.classList.remove('flex');
    }

    if (closeDeleteTaskModal) {
        closeDeleteTaskModal.addEventListener('click', hideDeleteModal);
    }

    if (cancelDeleteTaskModal) {
        cancelDeleteTaskModal.addEventListener('click', hideDeleteModal);
    }

    if (addTaskModal) {
        addTaskModal.addEventListener('click', function (event) {
            if (event.target === addTaskModal) {
                hideAddModal();
            }
        });
    }

    if (editTaskModal) {
        editTaskModal.addEventListener('click', function (event) {
            if (event.target === editTaskModal) {
                hideEditModal();
            }
        });
    }

    if (deleteTaskModal) {
        deleteTaskModal.addEventListener('click', function (event) {
            if (event.target === deleteTaskModal) {
                hideDeleteModal();
            }
        });
    }


    // open add task modal from dashboard or project detail
    const taskUrlParams = new URLSearchParams(window.location.search);

    if (taskUrlParams.get('open') === 'add') {
        if (addTaskModal) {
            addTaskModal.classList.remove('hidden');
            addTaskModal.classList.add('flex');

            const projectIdFromUrl = taskUrlParams.get('project_id');
            const addTaskProject = document.getElementById('addTaskProject');

            if (projectIdFromUrl && addTaskProject) {
                taskflowSetDropdownValue(addTaskProject, projectIdFromUrl);
            }

            const addTaskTitle = document.getElementById('addTaskTitle');

            setTimeout(function () {
                if (addTaskTitle) {
                    addTaskTitle.focus();
                }
            }, 100);
        }
    }

    // escape
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            taskflowCloseAllDropdowns();
            hideAdvancedFilter();
            hideAddModal();
            hideViewModal();
            hideEditModal();
            hideDeleteModal();
        }
    });
});