<div id="sv-cookie-banner" class="position-fixed bottom-0 start-0 end-0 bg-white border-top shadow-lg p-3"
     style="z-index:1080;display:none" role="dialog" aria-live="polite" aria-label="Cookie preferences">
    <div class="container d-flex flex-column flex-lg-row gap-3 align-items-lg-center justify-content-between">
        <div class="me-lg-4">
            <strong>Privacy choices</strong>
            <p class="mb-0 small text-muted">We use essential storage for the site to work. Optional analytics, advertising and personalization stay off unless you choose to allow them.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <button type="button" class="btn btn-outline-secondary btn-sm" id="sv-cookie-reject">Reject optional</button>
            <button type="button" class="btn btn-outline-primary btn-sm" id="sv-cookie-settings">Customize</button>
            <button type="button" class="btn btn-primary btn-sm" id="sv-cookie-accept">Allow all</button>
        </div>
    </div>
    <div id="sv-cookie-options" class="container mt-3" hidden>
        <div class="d-flex flex-wrap gap-3">
            <label><input type="checkbox" checked disabled> Essential</label>
            <label><input type="checkbox" id="sv-consent-analytics"> Analytics</label>
            <label><input type="checkbox" id="sv-consent-advertising"> Advertising</label>
            <label><input type="checkbox" id="sv-consent-personalization"> Personalization</label>
        </div>
        <button type="button" class="btn btn-sm btn-primary mt-2" id="sv-cookie-save">Save choices</button>
    </div>
</div>

<script>
(function () {
    const key = 'skillverse_consent_v1';
    const banner = document.getElementById('sv-cookie-banner');
    if (!banner) return;

    const read = () => {
        try { return JSON.parse(localStorage.getItem(key) || 'null'); }
        catch (_) { return null; }
    };
    const current = read();
    if (!current) banner.style.display = 'block';

    function save(choices) {
        const consent = {
            version: '1.0',
            essential: true,
            analytics: !!choices.analytics,
            advertising: !!choices.advertising,
            personalization: !!choices.personalization,
            saved_at: new Date().toISOString()
        };
        localStorage.setItem(key, JSON.stringify(consent));
        banner.style.display = 'none';
        window.dispatchEvent(new CustomEvent('skillverse:consent-updated', { detail: consent }));
    }

    document.getElementById('sv-cookie-reject')?.addEventListener('click', () =>
        save({ analytics: false, advertising: false, personalization: false }));
    document.getElementById('sv-cookie-accept')?.addEventListener('click', () =>
        save({ analytics: true, advertising: true, personalization: true }));
    document.getElementById('sv-cookie-settings')?.addEventListener('click', () => {
        document.getElementById('sv-cookie-options').hidden = false;
        const c = read() || {};
        document.getElementById('sv-consent-analytics').checked = !!c.analytics;
        document.getElementById('sv-consent-advertising').checked = !!c.advertising;
        document.getElementById('sv-consent-personalization').checked = !!c.personalization;
    });
    document.getElementById('sv-cookie-save')?.addEventListener('click', () => save({
        analytics: document.getElementById('sv-consent-analytics').checked,
        advertising: document.getElementById('sv-consent-advertising').checked,
        personalization: document.getElementById('sv-consent-personalization').checked
    }));
    window.SkillVerseConsent = { get: read, has: (purpose) => !!read()?.[purpose] };
})();
</script>
