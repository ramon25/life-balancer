import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    connect() {
        this.update();
    }

    update() {
        const value = this.element.value;
        const area = this.element.dataset.reflectionAreaRatingAreaValue;
        const label = document.querySelector(`[data-reflection--area-rating-target="value"][data-area="${area}"]`);
        if (label) {
            label.textContent = `${value}/5`;
        }
    }
}
