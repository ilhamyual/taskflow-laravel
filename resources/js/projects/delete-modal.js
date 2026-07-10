document.addEventListener("DOMContentLoaded", () => {

    const deleteProjectModal = document.getElementById("deleteProjectModal");
    const deleteProjectForm = document.getElementById("deleteProjectForm");
    const deleteProjectName = document.getElementById("deleteProjectName");
    const cancelDeleteProjectModal = document.getElementById("cancelDeleteProjectModal");

    function showDeleteProjectModal(button) {

        if (!deleteProjectModal || !deleteProjectForm) return;

        deleteProjectForm.action = button.dataset.action;

        if (deleteProjectName) {

            deleteProjectName.textContent =
                '"' + (button.dataset.name || "this project") + '"';

        }

        deleteProjectModal.classList.remove("hidden");
        deleteProjectModal.classList.add("flex");

    }

    function hideDeleteProjectModal() {

        if (!deleteProjectModal) return;

        deleteProjectModal.classList.add("hidden");
        deleteProjectModal.classList.remove("flex");

    }

    document.querySelectorAll(".deleteProjectButton").forEach(function(button){

        button.addEventListener("click",function(){

            showDeleteProjectModal(button);

        });

    });

    cancelDeleteProjectModal?.addEventListener(
        "click",
        hideDeleteProjectModal
    );

    deleteProjectModal?.addEventListener("click",function(event){

        if(event.target===deleteProjectModal){

            hideDeleteProjectModal();

        }

    });

    window.hideDeleteProjectModal = hideDeleteProjectModal;

});