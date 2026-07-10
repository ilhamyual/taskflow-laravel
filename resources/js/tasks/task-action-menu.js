document.addEventListener("DOMContentLoaded", () => {

    document.querySelectorAll(".taskActionButton").forEach((button)=>{

        button.addEventListener("click",(e)=>{

            e.stopPropagation();

            document.querySelectorAll(".taskActionMenu").forEach(menu=>{
                menu.classList.remove("show");
            });

            const menu = button.parentElement.querySelector(".taskActionMenu");

            const rect = button.getBoundingClientRect();

            menu.style.left = `${rect.right - 176}px`;
            menu.style.top = `${rect.bottom + 6}px`;

            menu.classList.add("show");

            const menuRect = menu.getBoundingClientRect();

            if(menuRect.bottom > window.innerHeight){

                menu.style.top =
                    `${rect.top - menuRect.height - 6}px`;

            }

        });

    });

    document.addEventListener("click",()=>{

        document.querySelectorAll(".taskActionMenu").forEach(menu=>{

            menu.classList.remove("show");

        });

    });

    const mainContent = document.getElementById("mainContent");

    if (mainContent) {

        mainContent.addEventListener("scroll",()=>{

            document.querySelectorAll(".taskActionMenu").forEach(menu=>{

                menu.classList.remove("show");

            });

        });

    }

    window.addEventListener("scroll",()=>{

        document.querySelectorAll(".taskActionMenu").forEach(menu=>{

            menu.classList.remove("show");

        });

    });

    window.addEventListener("resize",()=>{

        document.querySelectorAll(".taskActionMenu").forEach(menu=>{

            menu.classList.remove("show");

        });

    });

});