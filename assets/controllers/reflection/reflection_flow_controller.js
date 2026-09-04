import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = [
        'step', 'progress', 'prevBtn', 'nextBtn', 'submitBtn',
        'summary', 'energyInput', 'ratingInput', 'highlightInput',
        'gratitudeInput', 'sandraInput'
    ];

    connect() {
        this.currentStep = 0;
        this.totalSteps = this.stepTargets.length;
        this.updateUI();
    }

    next() {
        if (this.currentStep < this.totalSteps - 1) {
            this.currentStep++;
            if (this.currentStep === this.totalSteps - 1) {
                this.buildSummary();
            }
            this.updateUI();
        }
    }

    prev() {
        if (this.currentStep > 0) {
            this.currentStep--;
            this.updateUI();
        }
    }

    updateUI() {
        this.stepTargets.forEach((step, i) => {
            step.classList.toggle('hidden', i !== this.currentStep);
        });

        // Progress bar
        const bars = this.progressTarget.querySelectorAll('[data-step]');
        bars.forEach((bar, i) => {
            bar.classList.toggle('bg-primary', i <= this.currentStep);
            bar.classList.toggle('bg-border-dark', i > this.currentStep);
        });

        // Navigation buttons
        this.prevBtnTarget.classList.toggle('hidden', this.currentStep === 0);
        this.nextBtnTarget.classList.toggle('hidden', this.currentStep === this.totalSteps - 1);
        this.submitBtnTarget.classList.toggle('hidden', this.currentStep !== this.totalSteps - 1);
    }

    buildSummary() {
        const energyLevel = this.energyInputTarget.value;
        const energyLabels = { 1: 'Sehr niedrig', 2: 'Niedrig', 3: 'Mittel', 4: 'Hoch', 5: 'Sehr hoch' };
        const energyEmojis = { 1: '&#x1F634;', 2: '&#x1F614;', 3: '&#x1F610;', 4: '&#x1F60A;', 5: '&#x1F525;' };

        let html = `
            <div class="flex items-center justify-between py-2 border-b border-border-dark">
                <span class="text-sm text-text-muted">Energie</span>
                <span class="text-sm text-text-dark">${energyEmojis[energyLevel]} ${energyLabels[energyLevel]}</span>
            </div>
        `;

        const areaNames = { job: 'Job', partner: 'Sandra', child: 'Nora', household: 'Haushalt', side_projects: 'Nebenprojekte' };
        this.ratingInputTargets.forEach(input => {
            const area = input.name.replace('rating_', '');
            const val = input.value;
            html += `
                <div class="flex items-center justify-between py-2 border-b border-border-dark">
                    <span class="text-sm text-text-muted">${areaNames[area] || area}</span>
                    <span class="text-sm text-text-dark">${val}/5</span>
                </div>
            `;
        });

        const highlight = this.highlightInputTarget.value;
        if (highlight) {
            html += `
                <div class="pt-2">
                    <span class="text-xs text-text-muted block mb-1">Highlight</span>
                    <p class="text-sm text-text-dark">${this.escapeHtml(highlight)}</p>
                </div>
            `;
        }

        const gratitude = this.gratitudeInputTarget.value;
        if (gratitude) {
            html += `
                <div class="pt-2">
                    <span class="text-xs text-text-muted block mb-1">Dankbarkeit</span>
                    <p class="text-sm text-text-dark">${this.escapeHtml(gratitude)}</p>
                </div>
            `;
        }

        const sandra = this.sandraInputTarget.value;
        if (sandra) {
            html += `
                <div class="pt-2">
                    <span class="text-xs text-area-sandra block mb-1">Sandra-Notiz</span>
                    <p class="text-sm text-text-dark">${this.escapeHtml(sandra)}</p>
                </div>
            `;
        }

        this.summaryTarget.innerHTML = html;
    }

    escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
}
