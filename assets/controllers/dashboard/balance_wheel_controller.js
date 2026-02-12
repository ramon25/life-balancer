import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    connect() {
        // Chart.js radar chart is rendered server-side via UX Chart.js
        // This controller can add tap-on-area navigation in the future
    }
}
