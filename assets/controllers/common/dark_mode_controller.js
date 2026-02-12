import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    connect() {
        // Dark mode is default, check localStorage for override
        const mode = localStorage.getItem('theme');
        if (mode === 'light') {
            document.documentElement.classList.remove('dark');
        }
    }

    toggle() {
        const isDark = document.documentElement.classList.toggle('dark');
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
    }
}
