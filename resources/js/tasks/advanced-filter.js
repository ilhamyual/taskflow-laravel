document.addEventListener("DOMContentLoaded", () => {

    const openAdvancedFilter = document.getElementById("openAdvancedFilter");
    const closeAdvancedFilter = document.getElementById("closeAdvancedFilter");

    const advancedFilterDrawer = document.getElementById("advancedFilterDrawer");
    const advancedFilterOverlay = document.getElementById("advancedFilterOverlay");

    function showAdvancedFilter() {

        if (!advancedFilterDrawer || !advancedFilterOverlay) return;

        advancedFilterOverlay.classList.remove("hidden");

        setTimeout(() => {

            advancedFilterDrawer.classList.remove("translate-x-full");

        }, 10);

    }

    function hideAdvancedFilter() {

        if (!advancedFilterDrawer || !advancedFilterOverlay) return;

        advancedFilterDrawer.classList.add("translate-x-full");

        setTimeout(() => {

            advancedFilterOverlay.classList.add("hidden");

        }, 300);

    }

    if (openAdvancedFilter) {

        openAdvancedFilter.addEventListener("click", showAdvancedFilter);

    }

    if (closeAdvancedFilter) {

        closeAdvancedFilter.addEventListener("click", hideAdvancedFilter);

    }

    if (advancedFilterOverlay) {

        advancedFilterOverlay.addEventListener("click", hideAdvancedFilter);

    }

    // supaya bisa dipanggil dari file lain
    window.hideAdvancedFilter = hideAdvancedFilter;

});