// Άνοιγμα και κλείσιμο μενού πλοήγησης σε κινητές συσκευές
const menuToggle = document.getElementById("menuToggle");
const mobileNav = document.getElementById("mobileNav");

/** Ενημερώνει την κατάσταση εμφάνισης και το εικονίδιο του mobile μενού. */
function setMobileMenu(isOpen) {
    mobileNav.classList.toggle("is-open", isOpen);
    menuToggle.setAttribute("aria-expanded", isOpen ? "true" : "false");
    const icon = menuToggle.querySelector("i");
    if (icon) {
        icon.className = isOpen ? "bi bi-x-lg" : "bi bi-list";
    }
}

if (menuToggle && mobileNav) {
    menuToggle.addEventListener("click", function () {
        setMobileMenu(!mobileNav.classList.contains("is-open"));
    });

    mobileNav.querySelectorAll("a").forEach(function (link) {
        link.addEventListener("click", function () {
            setMobileMenu(false);
        });
    });
}
