import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['drawer', 'overlay', 'areaInput', 'content', 'trigger'];

    open(event) {
        event.preventDefault();
        this.drawerTarget.classList.remove('translate-y-full');
        this.overlayTarget.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        setTimeout(() => this.contentTarget.focus(), 300);
    }

    close() {
        this.drawerTarget.classList.add('translate-y-full');
        this.overlayTarget.classList.add('hidden');
        document.body.style.overflow = '';
    }

    selectArea(event) {
        const area = event.params.area;
        this.areaInputTarget.value = area;

        // Visual feedback
        this.element.querySelectorAll('[data-action*="selectArea"]').forEach(btn => {
            btn.classList.remove('border-2', 'border-current');
            btn.classList.add('border', 'border-border-dark');
        });
        event.currentTarget.classList.remove('border', 'border-border-dark');
        event.currentTarget.classList.add('border-2', 'border-current');
    }
}
