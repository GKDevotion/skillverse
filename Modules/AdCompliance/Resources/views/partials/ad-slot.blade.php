@props(['slot' => 'content-inline', 'label' => 'Advertisement', 'minHeight' => '120px'])

<div class="sv-ad-slot my-4" data-sv-ad-slot="{{ $slot }}" data-sv-ad-purpose="advertising"
     style="min-height:{{ $minHeight }};display:none" aria-label="{{ $label }}">
    <div class="small text-muted text-center mb-1">{{ $label }}</div>
    <div class="sv-ad-slot-content border rounded d-flex align-items-center justify-content-center text-muted p-3"
         style="min-height:calc({{ $minHeight }} - 24px)">
        Ad space
    </div>
</div>

@once
<script>
(function () {
    function updateAdSlots(consent) {
        document.querySelectorAll('[data-sv-ad-purpose="advertising"]').forEach(function (slot) {
            const allowed = !!(consent && consent.advertising);
            slot.style.display = allowed ? '' : 'none';
            slot.dispatchEvent(new CustomEvent('skillverse:ad-slot-visibility', {
                detail: { allowed: allowed, slot: slot.dataset.svAdSlot }
            }));
        });
    }
    function readConsent() {
        try { return JSON.parse(localStorage.getItem('skillverse_consent_v1') || 'null'); }
        catch (_) { return null; }
    }
    document.addEventListener('DOMContentLoaded', function () { updateAdSlots(readConsent()); });
    window.addEventListener('skillverse:consent-updated', function (event) {
        updateAdSlots(event.detail);
    });
})();
</script>
@endonce
