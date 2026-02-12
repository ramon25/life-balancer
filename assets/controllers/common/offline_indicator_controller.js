import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    connect() {
        this.updateStatus();
        window.addEventListener('online', () => this.updateStatus());
        window.addEventListener('offline', () => this.updateStatus());
    }

    updateStatus() {
        if (navigator.onLine) {
            this.element.classList.add('hidden');
        } else {
            this.element.classList.remove('hidden');
        }
    }

    disconnect() {
        window.removeEventListener('online', () => this.updateStatus());
        window.removeEventListener('offline', () => this.updateStatus());
    }
}
