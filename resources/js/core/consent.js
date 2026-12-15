const STORAGE_KEY = 'lipovacka-oaza-consent';
const VERSION = 1;
const MAX_AGE = 180 * 24 * 60 * 60 * 1000;

function readConsent() {
    try {
        const value = JSON.parse(localStorage.getItem(STORAGE_KEY));

        if (
            !value ||
            value.version !== VERSION ||
            typeof value.timestamp !== 'number' ||
            value.timestamp > Date.now() ||
            Date.now() - value.timestamp > MAX_AGE ||
            typeof value.external !== 'boolean' ||
            typeof value.marketing !== 'boolean'
        ) {
            return null;
        }

        return value;
    } catch {
        return null;
    }
}

export function initConsent() {
    const banner = document.getElementById('cookie-consent');
    const preferences = document.getElementById('cookie-preferences');
    const external = document.getElementById('consent-external');
    const marketing = document.getElementById('consent-marketing');

    if (!banner || !preferences || !external || !marketing) return;

    const settingsButton = banner.querySelector(
        '[data-consent-action="settings"]'
    );

    let consent = readConsent();
    let opener = null;

    function applyConsent() {
        const allowed = consent?.external === true;

        document.querySelectorAll('iframe[data-consent-src]').forEach(frame => {
            if (allowed) {
                if (!frame.hasAttribute('src')) {
                    frame.setAttribute('src', frame.dataset.consentSrc);
                }
            } else {
                frame.removeAttribute('src');
            }

            frame.hidden = !allowed;
        });

        document.querySelectorAll('[data-consent-placeholder]').forEach(element => {
            element.hidden = allowed;
        });

        document.dispatchEvent(new CustomEvent('consent:change', {
            detail: {
                external: allowed,
                marketing: consent?.marketing === true
            }
        }));
    }

    function showPreferences(show) {
        preferences.hidden = !show;
        settingsButton?.setAttribute('aria-expanded', String(show));
    }

    function openSettings(trigger) {
        opener = trigger;
        external.checked = consent?.external === true;
        marketing.checked = consent?.marketing === true;

        banner.hidden = false;
        showPreferences(true);
        external.focus();
    }

    function saveConsent(externalAllowed, marketingAllowed) {
        const revokedMarketing =
            consent?.marketing === true && !marketingAllowed;

        consent = {
            version: VERSION,
            timestamp: Date.now(),
            external: externalAllowed,
            marketing: marketingAllowed
        };

        let persisted = false;

        try {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(consent));
            persisted = true;
        } catch {
            try {
                localStorage.removeItem(STORAGE_KEY);
            } catch {}
        }

        applyConsent();
        banner.hidden = true;
        showPreferences(false);

        if (opener) {
            opener.focus();
            opener = null;
        }

        if (revokedMarketing && persisted) {
            window.location.reload();
        }
    }

    banner.addEventListener('click', event => {
        const button = event.target.closest('[data-consent-action]');
        if (!button) return;

        switch (button.dataset.consentAction) {
            case 'accept':
                saveConsent(true, true);
                break;

            case 'reject':
                saveConsent(false, false);
                break;

            case 'save':
                saveConsent(external.checked, marketing.checked);
                break;

            case 'settings':
                showPreferences(preferences.hidden);
                break;
        }
    });

    document.querySelectorAll('[data-consent-open]').forEach(button => {
        button.addEventListener('click', () => openSettings(button));
    });

    applyConsent();
    banner.hidden = consent !== null;
}
