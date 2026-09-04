import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    connect() {
        this._timeout = null;
    }

    search() {
        clearTimeout(this._timeout);
        this._timeout = setTimeout(() => {
            this.element.requestSubmit();
        }, 400);
    }

    disconnect() {
        clearTimeout(this._timeout);
    }
}
