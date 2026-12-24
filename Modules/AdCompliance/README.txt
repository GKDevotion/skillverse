Package 69 – Consent-aware ad slot partial

Use in Blade:
<x-dummy /> is not required. Include the partial directly:
@include('adcompliance::partials.ad-slot', ['slot' => 'article-inline', 'minHeight' => '250px'])

If your Laravel app does not register module view namespaces, copy the partial to:
resources/views/partials/skillverse-ad-slot.blade.php
Then include it with @include('partials.skillverse-ad-slot', [...])

This package only provides a labeled, consent-gated placeholder. It does NOT load Google AdSense,
serve ads, or establish AdSense approval. Connect a compliant ad provider only after checking
its current consent requirements and publisher policies.
