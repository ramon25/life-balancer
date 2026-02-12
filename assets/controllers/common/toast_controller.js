import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    connect() {
        // Listen for flash messages from Turbo
        document.addEventListener('turbo:before-stream-render', this.handleFlash.bind(this));
    }

    show(message, type = 'success') {
        const toast = document.createElement('div');
        const colors = {
            success: 'bg-success',
            error: 'bg-danger',
            warning: 'bg-warning',
            info: 'bg-info',
        };

        toast.className = `${colors[type] || colors.info} text-white px-4 py-3 rounded-lg shadow-lg text-sm font-medium transform transition-all duration-300 translate-x-full`;
        toast.textContent = message;

        this.element.appendChild(toast);

        requestAnimationFrame(() => {
            toast.classList.remove('translate-x-full');
        });

        setTimeout(() => {
            toast.classList.add('translate-x-full');
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }

    handleFlash(event) {
        // Handle flash messages
    }
}
