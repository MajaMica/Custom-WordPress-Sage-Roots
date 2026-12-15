export function initContactForms() {
    document.querySelectorAll('[data-contact-form]').forEach(form => {
        const button = form.querySelector('button[type="submit"]');
        const status = form.querySelector('[data-contact-status]');

        if (!button || !status) return;

        const originalLabel = button.textContent.trim();
        let pending = false;

        function showStatus(message, state) {
            status.textContent = message;
            status.dataset.state = state;
            status.hidden = false;
        }

        form.addEventListener('submit', async event => {
            event.preventDefault();

            if (pending || !form.reportValidity()) return;

            pending = true;
            button.disabled = true;
            button.textContent = 'Slanje upita...';
            form.setAttribute('aria-busy', 'true');
            status.hidden = true;

            try {
                const response = await fetch(form.getAttribute('action'), {
                    method: 'POST',
                    body: new FormData(form),
                    credentials: 'same-origin',
                    headers: {
                        Accept: 'application/json'
                    }
                });

                const result = await response.json();

                if (!response.ok || result.success !== true) {
                    showStatus(
                        result.data?.message || 'Slanje nije uspelo.',
                        'error'
                    );
                    return;
                }

                form.reset();
                showStatus(result.data.message, 'success');
            } catch {
                showStatus(
                    'Slanje nije potvrđeno. Proverite vezu ili nas kontaktirajte telefonom.',
                    'error'
                );
            } finally {
                pending = false;
                button.disabled = false;
                button.textContent = originalLabel;
                form.removeAttribute('aria-busy');
            }
        });
    });
}
