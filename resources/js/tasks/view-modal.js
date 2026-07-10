document.addEventListener("DOMContentLoaded", () => {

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

    window.hideViewModal = hideViewModal;

});