import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    connect() {
        // Scroll active filter into view
        const active = this.element.querySelector('.bg-primary, [style*="background-color"]');
        if (active) {
            active.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
        }
    }
}
