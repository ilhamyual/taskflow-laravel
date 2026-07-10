document.addEventListener("DOMContentLoaded", () => {

    function taskflowCloseAllDropdowns() {

        document.querySelectorAll("[data-dropdown-menu]").forEach(menu => {
            menu.classList.remove("open");
        });

        document.querySelectorAll("[data-dropdown-trigger]").forEach(trigger => {
            trigger.classList.remove("open");
        });

    }

    function taskflowSetDropdownValue(input, value) {

        if (!input) return;

        const dropdown = input.closest("[data-dropdown]");

        if (!dropdown) return;

        const label = dropdown.querySelector("[data-dropdown-label]");
        const options = dropdown.querySelectorAll("[data-dropdown-option]");

        input.value = value;

        options.forEach(option => {

            option.classList.remove("selected");

            if ((option.dataset.value || "") === value) {

                option.classList.add("selected");

                if (label) {
                    label.textContent =
                        option.dataset.label ||
                        option.textContent.trim();
                }

            }

        });

    }

    window.taskflowCloseAllDropdowns = taskflowCloseAllDropdowns;
    window.taskflowSetDropdownValue = taskflowSetDropdownValue;

    document.querySelectorAll("[data-dropdown-trigger]").forEach(trigger => {

        trigger.addEventListener("click", event => {

            event.preventDefault();
            event.stopPropagation();

            const dropdown = trigger.closest("[data-dropdown]");
            const menu = dropdown.querySelector("[data-dropdown-menu]");

            const isOpen = menu.classList.contains("open");

            taskflowCloseAllDropdowns();

            if (!isOpen) {

                trigger.classList.add("open");
                menu.classList.add("open");

            }

        });

    });

    document.querySelectorAll("[data-dropdown-option]").forEach(option => {

        option.addEventListener("click", () => {

            const dropdown = option.closest("[data-dropdown]");

            const input = dropdown.querySelector("[data-dropdown-input]");
            const trigger = dropdown.querySelector("[data-dropdown-trigger]");
            const menu = dropdown.querySelector("[data-dropdown-menu]");

            taskflowSetDropdownValue(
                input,
                option.dataset.value || ""
            );

            trigger.classList.remove("open");
            menu.classList.remove("open");

            if (dropdown.dataset.autoSubmit === "true") {

                const form = dropdown.closest("form");

                if (form) {
                    form.submit();
                }

            }

        });

    });

    document.addEventListener("click", event => {

        if (!event.target.closest("[data-dropdown]")) {

            taskflowCloseAllDropdowns();

        }

    });

});