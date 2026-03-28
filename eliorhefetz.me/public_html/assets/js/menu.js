document.addEventListener("DOMContentLoaded", () => {
    const navbar = document.getElementById("navbar");
    const navToggle = document.querySelector(".nav-toggle");
    const navMenu = document.getElementById("nav-menu");
    const scrollLinks = document.querySelectorAll("[data-scroll]");

    const getNavbarHeight = () => {
        return navbar ? navbar.offsetHeight : 0;
    };

    const getScrollPosition = (element) => {
        return Math.max(
            element.getBoundingClientRect().top + window.scrollY - getNavbarHeight(),
            0
        );
    };

    if (navToggle && navMenu) {
        navToggle.addEventListener("click", () => {
            const isExpanded = navToggle.getAttribute("aria-expanded") === "true";

            navToggle.setAttribute("aria-expanded", String(!isExpanded));
            navMenu.classList.toggle("is-open");
        });
    }

    scrollLinks.forEach((link) => {
        link.addEventListener("click", (event) => {
            const targetId = link.getAttribute("data-scroll");
            if (!targetId) return;

            const targetElement = document.getElementById(targetId);
            if (!targetElement) return;

            event.preventDefault();

            if (navMenu) {
                navMenu.classList.remove("is-open");
            }

            window.scrollTo({
                top: getScrollPosition(targetElement),
                behavior: "smooth"
            });

            setTimeout(() => {
                document.querySelector(".nav-toggle")?.setAttribute("aria-expanded", "false");
            }, 10);
        });
    });

    window.addEventListener(
        "scroll",
        () => {
            if (navbar) {
                navbar.style.boxShadow =
                    window.scrollY > 20
                        ? "0 4px 20px rgba(0,0,0,.35)"
                        : "none";
            }
        },
        { passive: true }
    );
});