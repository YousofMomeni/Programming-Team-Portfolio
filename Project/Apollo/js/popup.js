document.addEventListener('DOMContentLoaded', () => {

    const btn = document.getElementById("toggleBtn");
    const menu = document.getElementById("popupMenu");
    const arrow = document.getElementById("arrowIcon");

    btn.addEventListener("click", () => {
        menu.classList.toggle("hidden");
        arrow.classList.toggle("rotate-180");
    });

    // بستن منو با کلیک بیرون
    document.addEventListener("click", (e) => {
        if (!btn.contains(e.target) && !menu.contains(e.target)) {
            menu.classList.add("hidden");
            arrow.classList.remove("rotate-180");
        }
    });
});
