document.addEventListener("DOMContentLoaded", () => {

    const projectUrlParams = new URLSearchParams(window.location.search);

    if (projectUrlParams.get("open") === "add") {

        window.showAddProjectModal?.();

    }

});