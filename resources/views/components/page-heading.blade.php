@props([
    'title',
    'eyebrow' => null,
    'description' => null,
])

<section class="app-page-heading" aria-labelledby="page-heading-title">
    <div>
        @if ($eyebrow)
            <p class="app-page-heading__eyebrow">{{ $eyebrow }}</p>
        @endif
        <h2 id="page-heading-title" class="app-page-heading__title">{{ $title }}</h2>
        @if ($description)
            <p class="app-page-heading__description">{{ $description }}</p>
        @endif
    </div>
    @if ($slot->isNotEmpty())
        <div class="app-page-heading__actions">{{ $slot }}</div>
    @endif
</section>
