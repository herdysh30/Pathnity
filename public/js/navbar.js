document.addEventListener("DOMContentLoaded", () => {
    const navbar = document.getElementById("navbar");
    if (!navbar) return;

    const isHome = window.location.pathname === "/";

    const syncNavbar = () => {
        if (!isHome || window.scrollY > 40) {
            navbar.classList.remove("bg-transparent");
            navbar.classList.add("bg-brand-navy", "shadow-lg");
        } else {
            navbar.classList.remove("bg-brand-navy", "shadow-lg");
            navbar.classList.add("bg-transparent");
        }
    };

    syncNavbar();
    if (isHome) {
        window.addEventListener("scroll", syncNavbar);
    }
});
