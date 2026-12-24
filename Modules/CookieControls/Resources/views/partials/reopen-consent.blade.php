<a href="#" id="sv-reopen-cookie-settings" class="small text-decoration-underline">Cookie and privacy settings</a>
<script>
(function () {
    const link = document.getElementById('sv-reopen-cookie-settings');
    if (!link) return;
    link.addEventListener('click', function (event) {
        event.preventDefault();
        const banner = document.getElementById('sv-cookie-banner');
        if (!banner) {
            console.warn('SkillVerse cookie banner partial is not present on this page.');
            return;
        }
        banner.style.display = 'block';
        const options = document.getElementById('sv-cookie-options');
        if (options) options.hidden = false;
        try {
            const saved = JSON.parse(localStorage.getItem('skillverse_consent_v1') || 'null') || {};
            ['analytics', 'advertising', 'personalization'].forEach(function (purpose) {
                const input = document.getElementById('sv-consent-' + purpose);
                if (input) input.checked = !!saved[purpose];
            });
        } catch (_) {}
        banner.scrollIntoView({ behavior: 'smooth', block: 'end' });
    });
})();
</script>
