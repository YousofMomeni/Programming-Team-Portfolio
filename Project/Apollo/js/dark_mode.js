document.addEventListener('DOMContentLoaded', () => {
    const bodyElement = document.body;


    // تابعی برای اعمال تم بر اساس وضعیت چک‌باکس
    const applyTheme = (isDark) => {
        if (isDark) {
            htmlElement.classList.add('dark');
            localStorage.setItem('theme', 'dark');
        } else {
            htmlElement.classList.remove('dark');
            localStorage.setItem('theme', 'light');
        }
    };

    // تابع مقداردهی اولیه
    const initializeTheme = () => {
        const savedTheme = localStorage.getItem('theme');
        let prefersDark = false;

        // بررسی ترجیحات سیستم عامل فقط اگر تم ذخیره شده‌ای نباشد
        if (!savedTheme) {
            prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        }

        // تعیین تم اولیه
        const initialTheme = savedTheme || (prefersDark ? 'dark' : 'light');

        // اعمال تم اولیه
        applyTheme(initialTheme === 'dark');

        // تنظیم وضعیت چک‌باکس (اگر وجود داشته باشد)
        if (themeToggleButton) {
            themeToggleButton.checked = (initialTheme === 'dark');
        } else {
            console.warn("Theme toggle button with ID 'input' not found.");
        }
    };

    // اجرای تابع مقداردهی اولیه
    initializeTheme();

    // اضافه کردن event listener به checkbox برای تغییرات دستی
    if (themeToggleButton) {
        themeToggleButton.addEventListener('change', () => {
            // وقتی چک‌باکس تغییر می‌کند، وضعیت جدید را بررسی و اعمال کن
            applyTheme(themeToggleButton.checked);
        });
    }
});
