import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    async acknowledge(event) {
        const id = event.params.id;
        try {
            const response = await fetch(`/api/nudges/${id}/ack`, { method: 'POST' });
            if (response.ok) {
                this.element.closest('[class*="rounded-xl"]').remove();
            }
        } catch (error) {
            console.error('Failed to acknowledge nudge:', error);
        }
    }

    async snooze(event) {
        const id = event.params.id;
        try {
            const response = await fetch(`/api/nudges/${id}/snooze`, { method: 'POST' });
            if (response.ok) {
                this.element.closest('[class*="rounded-xl"]').remove();
            }
        } catch (error) {
            console.error('Failed to snooze nudge:', error);
        }
    }
}
