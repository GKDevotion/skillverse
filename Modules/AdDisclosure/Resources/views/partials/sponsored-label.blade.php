@props(['label' => 'Sponsored', 'placement' => 'content'])

<span class="badge rounded-pill text-bg-light border"
      data-sv-sponsored="true"
      data-sv-sponsored-placement="{{ $placement }}"
      aria-label="Sponsored content">
    {{ $label }}
</span>
