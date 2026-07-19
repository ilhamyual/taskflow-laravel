document.addEventListener("DOMContentLoaded",()=>{


    const deleteTaskModal = document.getElementById('deleteTaskModal');
    const closeDeleteTaskModal = document.getElementById('closeDeleteTaskModal');
    const cancelDeleteTaskModal = document.getElementById('cancelDeleteTaskModal');
    const deleteTaskForm = document.getElementById('deleteTaskForm');
    const deleteTaskTitle = document.getElementById('deleteTaskTitle');

    if (!deleteTaskModal || !deleteTaskForm) {
        return;
    }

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
        deleteTaskModal.classList.add('hidden');
        deleteTaskModal.classList.remove('flex');
    }

    if (closeDeleteTaskModal) {
        closeDeleteTaskModal.addEventListener('click', hideDeleteModal);
    }

    if (cancelDeleteTaskModal) {
        cancelDeleteTaskModal.addEventListener('click', hideDeleteModal);
    }

    if (deleteTaskModal) {
        deleteTaskModal.addEventListener('click', function (event) {
            if (event.target === deleteTaskModal) {
                hideDeleteModal();
            }
        });
    }

    window.hideDeleteModal = hideDeleteModal;

});