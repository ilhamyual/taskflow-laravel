document.addEventListener("DOMContentLoaded",()=>{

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
                window.taskflowSetDropdownValue(editTaskProject, button.dataset.projectId || '');
            }

            const editStatusInput = document.getElementById('editTaskStatus');
            const editPriorityInput = document.getElementById('editTaskPriority');

            window.taskflowSetDropdownValue(editStatusInput, button.dataset.status || 'pending');
            window.taskflowSetDropdownValue(editPriorityInput, button.dataset.priority || 'medium');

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


    window.hideEditModal = hideEditModal;

    if (editTaskModal) {

        editTaskModal.addEventListener('click', function (event) {

            if (event.target === editTaskModal) {

                hideEditModal();

            }

        });

    }

});
