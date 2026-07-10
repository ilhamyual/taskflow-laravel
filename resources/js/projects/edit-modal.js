document.addEventListener("DOMContentLoaded", () => {

    const editProjectModal = document.getElementById("editProjectModal");
    const editProjectForm = document.getElementById("editProjectForm");
    const editProjectName = document.getElementById("editProjectName");
    const editProjectDescription = document.getElementById("editProjectDescription");
    const editProjectStatus = document.getElementById("editProjectStatus");

    const closeEditProjectModal = document.getElementById("closeEditProjectModal");
    const cancelEditProjectModal = document.getElementById("cancelEditProjectModal");

    function showEditProjectModal() {

        if (!editProjectModal) return;

        editProjectModal.classList.remove("hidden");
        editProjectModal.classList.add("flex");

        setTimeout(() => {

            editProjectName?.focus();

        },100);

    }

    function hideEditProjectModal() {

        if (!editProjectModal) return;

        editProjectModal.classList.add("hidden");
        editProjectModal.classList.remove("flex");

    }

    document.querySelectorAll(".editProjectButton").forEach(function(button){

        button.addEventListener("click",function(){

            if(editProjectForm){
                editProjectForm.action = button.dataset.action;
            }

            if(editProjectName){
                editProjectName.value = button.dataset.name || "";
            }

            if(editProjectDescription){
                editProjectDescription.value =
                    button.dataset.description || "";
            }

            const statusValue =
                button.dataset.status || "active";

            if(editProjectStatus){
                editProjectStatus.value = statusValue;
            }

            const statusLabel =
                statusValue === "completed"
                    ? "Completed"
                    : statusValue === "archived"
                        ? "Archived"
                        : "Active";

            const dropdown =
                document.getElementById("editProjectStatusDropdown");

            if(dropdown){

                const label =
                    dropdown.querySelector("[data-dropdown-label]");

                const options =
                    dropdown.querySelectorAll("[data-dropdown-option]");

                if(label){
                    label.textContent = statusLabel;
                }

                options.forEach(function(option){

                    option.classList.remove("selected");

                    if(option.dataset.value===statusValue){
                        option.classList.add("selected");
                    }

                });

            }

            showEditProjectModal();

        });

    });

    closeEditProjectModal?.addEventListener("click",hideEditProjectModal);

    cancelEditProjectModal?.addEventListener("click",hideEditProjectModal);

    editProjectModal?.addEventListener("click",function(event){

        if(event.target===editProjectModal){

            hideEditProjectModal();

        }

    });

    window.hideEditProjectModal = hideEditProjectModal;

});