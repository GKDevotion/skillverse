Package 72 – Sponsored content disclosure

Include immediately beside a sponsored item title or card:
@include('addisclosure::partials.sponsored-label', ['label' => 'Sponsored', 'placement' => 'article-card'])

If the addisclosure view namespace is not registered, copy the partial to
resources/views/partials/skillverse-sponsored-label.blade.php and include it there.

This is a visual disclosure helper only. It does not create ad campaigns, serve ads,
or determine whether a particular item legally requires disclosure. Keep disclosures
clear, prominent, and consistent with applicable advertising rules and provider policies.
