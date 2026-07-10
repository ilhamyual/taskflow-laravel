document.addEventListener("DOMContentLoaded", () => {

    const addTaskModal = document.getElementById("addTaskModal");
    const openAddTaskModal = document.getElementById("openAddTaskModal");
    const closeAddTaskModal = document.getElementById("closeAddTaskModal");
    const cancelAddTaskModal = document.getElementById("cancelAddTaskModal");

    function hideAddModal() {

        if (!addTaskModal) return;

        addTaskModal.classList.add("hidden");
        addTaskModal.classList.remove("flex");

    }

    if (closeAddTaskModal) {

        closeAddTaskModal.addEventListener("click", hideAddModal);

    }

    if (cancelAddTaskModal) {

        cancelAddTaskModal.addEventListener("click", hideAddModal);

    }

    if (openAddTaskModal && addTaskModal) {

        openAddTaskModal.addEventListener("click", () => {

            addTaskModal.classList.remove("hidden");
            addTaskModal.classList.add("flex");

        });

    }

    if (addTaskModal) {

        addTaskModal.addEventListener("click", (event) => {

            if (event.target === addTaskModal) {

                hideAddModal();

            }

        });

    }

    const taskUrlParams = new URLSearchParams(window.location.search);

    if (taskUrlParams.get("open") === "add") {

        addTaskModal?.classList.remove("hidden");
        addTaskModal?.classList.add("flex");

        const projectId = taskUrlParams.get("project_id");

        const addTaskProject =
            document.getElementById("addTaskProject");

        if (projectId && addTaskProject) {

            window.taskflowSetDropdownValue(
                addTaskProject,
                projectId
            );

        }

        const addTaskTitle =
            document.getElementById("addTaskTitle");

        setTimeout(() => {

            addTaskTitle?.focus();

        },100);

    }

    window.hideAddModal = hideAddModal;

});