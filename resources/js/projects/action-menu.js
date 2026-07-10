document.addEventListener("DOMContentLoaded", () => {

    document.querySelectorAll(".projectActionButton").forEach(function (button) {

        button.addEventListener("click", function (event) {

            event.stopPropagation();

            const wrapper = button.closest(".project-action-wrapper");
            const menu = wrapper
                ? wrapper.querySelector(".projectActionMenu")
                : null;

            document.querySelectorAll(".projectActionMenu").forEach(function (item) {

                if (item !== menu) {
                    item.classList.add("hidden");
                }

            });

            if (menu) {
                menu.classList.toggle("hidden");
            }

        });

    });

    document.addEventListener("click", function () {

        document.querySelectorAll(".projectActionMenu").forEach(function (menu) {

            menu.classList.add("hidden");

        });

    });

});