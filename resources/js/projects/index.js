import "./auto-search";
import "./add-modal";
import "./action-menu";
import "./edit-modal";
import "./delete-modal";
import "./open-from-url";

document.addEventListener("DOMContentLoaded", () => {

    document.addEventListener("keydown", function (event) {

        if (event.key === "Escape") {

            window.hideAddProjectModal?.();
            window.hideEditProjectModal?.();
            window.hideDeleteProjectModal?.();

        }

    });

});