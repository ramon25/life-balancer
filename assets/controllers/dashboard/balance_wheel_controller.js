import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    connect() {
        this.element.addEventListener('click', this.handleClick.bind(this));
    }

    handleClick(event) {
        const canvas = this.element.querySelector('canvas');
        if (!canvas || event.target !== canvas) return;

        const chart = Chart.getChart(canvas);
        if (!chart) return;

        const elements = chart.getElementsAtEventForMode(event, 'nearest', { intersect: true }, false);
        if (elements.length === 0) return;

        const index = elements[0].index;
        const areas = ['job', 'partner', 'child', 'household', 'side_projects'];
        if (areas[index]) {
            window.location.href = `/entries?area=${areas[index]}`;
        }
    }

    disconnect() {
        this.element.removeEventListener('click', this.handleClick);
    }
}
