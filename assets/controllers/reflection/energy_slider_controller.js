import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['label'];

    connect() {
        this.update();
    }

    update() {
        const value = this.element.value;
        const labels = ['', 'Sehr niedrig', 'Niedrig', 'Mittel', 'Hoch', 'Sehr hoch'];
        const label = this.element.closest('div')?.querySelector('[data-reflection--energy-slider-target="label"]');
        if (label) {
            label.textContent = `Level ${value} - ${labels[value]}`;
        }
    }
}
