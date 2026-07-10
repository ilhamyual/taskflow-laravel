document.addEventListener("DOMContentLoaded", () => {

    const successToast = document.getElementById("successToast");
    const closeSuccessToast = document.getElementById("closeSuccessToast");

    if (successToast) {

        setTimeout(() => {

            successToast.classList.remove(
                "opacity-0",
                "translate-x-8",
                "scale-95"
            );

            successToast.classList.add(
                "opacity-100",
                "translate-x-0",
                "scale-100"
            );

        }, 100);

        setTimeout(() => {

            successToast.classList.add(
                "opacity-0",
                "translate-x-8",
                "scale-95"
            );

        }, 3500);

    }

    if (closeSuccessToast && successToast) {

        closeSuccessToast.addEventListener("click", () => {

            successToast.classList.add(
                "opacity-0",
                "translate-x-8",
                "scale-95"
            );

        });

    }

});