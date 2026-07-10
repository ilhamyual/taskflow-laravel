document.addEventListener("DOMContentLoaded", () => {

    const addProjectModal = document.getElementById("addProjectModal");
    const openAddProjectModal = document.getElementById("openAddProjectModal");
    const closeAddProjectModal = document.getElementById("closeAddProjectModal");
    const cancelAddProjectModal = document.getElementById("cancelAddProjectModal");
    const addProjectName = document.getElementById("addProjectName");

    function showAddProjectModal() {

        if (!addProjectModal) return;

        addProjectModal.classList.remove("hidden");
        addProjectModal.classList.add("flex");

        setTimeout(() => {

            addProjectName?.focus();

        }, 100);

    }

    function hideAddProjectModal() {

        if (!addProjectModal) return;

        addProjectModal.classList.add("hidden");
        addProjectModal.classList.remove("flex");

    }

    if (openAddProjectModal) {

        openAddProjectModal.addEventListener("click", showAddProjectModal);

    }

    if (closeAddProjectModal) {

        closeAddProjectModal.addEventListener("click", hideAddProjectModal);

    }

    if (cancelAddProjectModal) {

        cancelAddProjectModal.addEventListener("click", hideAddProjectModal);

    }

    if (addProjectModal) {

        addProjectModal.addEventListener("click", function (event) {

            if (event.target === addProjectModal) {

                hideAddProjectModal();

            }

        });

    }

    window.showAddProjectModal = showAddProjectModal;
    window.hideAddProjectModal = hideAddProjectModal;

});