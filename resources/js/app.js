import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

const getStoredTheme = () => {
    try {
        return localStorage.getItem('theme');
    } catch {
        return null;
    }
};

const getPreferredTheme = () => {
    try {
        return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    } catch {
        return 'light';
    }
};

const initialTheme = getStoredTheme() ?? getPreferredTheme();

window.appTheme = {
    value: initialTheme,
    set(theme) {
        const nextTheme = theme === 'dark' ? 'dark' : 'light';
        this.value = nextTheme;
        try {
            localStorage.setItem('theme', nextTheme);
        } catch {
            // Ignore storage failures and keep the in-memory theme state.
        }
        document.documentElement.classList.toggle('dark', nextTheme === 'dark');
        document.documentElement.dataset.theme = nextTheme;
        window.dispatchEvent(new CustomEvent('theme-updated', { detail: { theme: nextTheme } }));
    },
    toggle() {
        this.set(this.value === 'dark' ? 'light' : 'dark');
    },
};

window.appTheme.set(initialTheme);

Alpine.start();
