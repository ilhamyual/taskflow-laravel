import "./dropdown";
import "./filters";
import "./toast";

import "./task-action-menu";

import "./add-modal";
import "./advanced-filter";

import "./view-modal";
import "./edit-modal";
import "./delete-modal";

document.addEventListener('DOMContentLoaded', function () {

    // auto search task
    const mainFilterForm = document.getElementById('mainFilterForm');
    const taskSearchInput = document.getElementById('taskSearchInput');

    if (taskSearchInput && taskSearchInput.value.trim().length > 0) {
        taskSearchInput.focus({ preventScroll: true });

        taskSearchInput.setSelectionRange(
            taskSearchInput.value.length,
            taskSearchInput.value.length
        );
    }

    let taskSearchTimer = null;

    if (mainFilterForm && taskSearchInput) {
        taskSearchInput.addEventListener('input', function () {
            clearTimeout(taskSearchTimer);

            taskSearchTimer = setTimeout(function () {
                const keyword = taskSearchInput.value.trim();
                const currentKeyword = new URLSearchParams(window.location.search).get('search') || '';

                if (keyword === currentKeyword) return;

                if (keyword.length === 0 || keyword.length >= 2) {
                    mainFilterForm.submit();
                }
            }, 600);
        });

        taskSearchInput.addEventListener('keydown', function (event) {
            if (event.key === 'Enter') {
                event.preventDefault();

                clearTimeout(taskSearchTimer);
                mainFilterForm.submit();
            }
        });
    }


    // close dropdown outside
    document.addEventListener('click', function (event) {
        if (!event.target.closest('[data-dropdown]')) {
            window.taskflowCloseAllDropdowns?.();
        }
    });



    // escape
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            window.taskflowCloseAllDropdowns?.();
            window.hideAdvancedFilter?.();
            window.hideAddModal?.();
            window.hideViewModal?.();
            window.hideEditModal?.();
            window.hideDeleteModal?.();
        }
    });
});