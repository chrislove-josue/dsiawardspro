<section class="public-hero public-hero-image">
    <div class="public-hero-copy">
        <span class="eyebrow">{{ $eyebrow }}</span>
        <h1>{{ $title }}</h1>
        <p>{{ $intro }}</p>
        {{ $slot ?? '' }}
    </div>
    <div class="public-hero-art">
        <img src="{{ asset($image) }}" alt="{{ $imageAlt ?? $title }}">
    </div>
</section>
