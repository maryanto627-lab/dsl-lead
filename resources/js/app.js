import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.data('quickStatus', ({ url, initialStatus, badgeMap }) => ({
    status: initialStatus,
    saving: false,
    saved: false,
    error: false,

    get badgeClass() {
        return badgeMap[this.status] ?? 'bg-gray-100 text-gray-700 ring-gray-600/20';
    },

    async update(newStatus) {
        const previous = this.status;
        this.status = newStatus;
        this.saving = true;
        this.saved = false;
        this.error = false;

        try {
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            const res = await fetch(url, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token ?? '',
                },
                body: JSON.stringify({ status: newStatus }),
            });

            if (!res.ok) {
                throw new Error('Request failed');
            }

            this.saved = true;
            setTimeout(() => { this.saved = false; }, 1800);
        } catch (e) {
            this.status = previous;
            this.error = true;
            setTimeout(() => { this.error = false; }, 2500);
        } finally {
            this.saving = false;
        }
    },
}));

Alpine.start();
