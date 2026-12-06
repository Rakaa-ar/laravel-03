import 'bootstrap';
import Alpine from 'alpinejs';
import * as bootstrap from 'bootstrap';
window.Alpine = Alpine;
Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    const getStoredTheme = () => localStorage.getItem('noirv-theme') || 'auto';
    const setStoredTheme = (theme) => localStorage.setItem('noirv-theme', theme);

    const applyTheme = (theme) => {
        const resolved = theme === 'auto'
            ? (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light')
            : theme;

        document.documentElement.setAttribute('data-bs-theme', resolved);

        document.querySelectorAll('.theme-btn').forEach((btn) => {
            btn.classList.toggle('active', btn.dataset.themeValue === theme);
        });
    };

    applyTheme(getStoredTheme());

    document.querySelectorAll('.theme-btn').forEach((btn) => {
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            const theme = btn.dataset.themeValue;
            setStoredTheme(theme);
            applyTheme(theme);
        });
    });

    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
        if (getStoredTheme() === 'auto') {
            applyTheme('auto');
        }
    });
});
