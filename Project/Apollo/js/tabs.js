document.addEventListener("DOMContentLoaded", () => {
  const buttons = document.querySelectorAll(".tab-btn");
  const contents = document.querySelectorAll(".tab-content");

  buttons.forEach(btn => {
    btn.addEventListener("click", () => {
      const target = btn.dataset.tab;

      // 1) غیرفعال کردن همه دکمه‌ها
      buttons.forEach(b => {
        b.classList.remove(
          "text-purple-600",
          "border-purple-600",
          "font-medium"
        );
        b.classList.add(
          "text-gray-500",
          "border-transparent"
        );
      });

      // 2) فعال کردن دکمه کلیک‌شده
      btn.classList.add(
        "text-purple-600",
        "border-purple-600",
        "font-medium"
      );
      btn.classList.remove(
        "text-gray-500",
        "border-transparent"
      );

      // 3) مخفی کردن همه محتواها
      contents.forEach(c => c.classList.add("hidden"));

      // 4) نمایش تب مربوطه
      document.getElementById(target).classList.remove("hidden");
    });
  });
});
