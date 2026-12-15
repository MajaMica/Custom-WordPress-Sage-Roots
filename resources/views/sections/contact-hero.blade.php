<section class="hero-full oaza-contact-hero">
  <div class="site-container oaza-contact-hero__layout">

    <div class="oaza-contact-hero__content">
      <p class="oaza-closing__eyebrow">
        Lipovačka Oaza / Kontakt
      </p>

      <h1 class="oaza-closing__title">
        {{ $naslov }}
      </h1>

      <p class="oaza-closing__description">
        {!! nl2br(e($podnaslov)) !!}
      </p>
    </div>

    <figure class="oaza-closing__scene">
      <div class="oaza-closing__image">
        @if(!empty($image['url']))
          <img src="{{ $image['url'] }}"
               alt="{{ $image['alt'] ?? 'Lipovačka Oaza' }}"
               fetchpriority="high"
               decoding="async">
        @else
          <img src="@asset('resources/images/villa-front.webp')"
               alt="Pogled na Lipovačku Oazu"
               fetchpriority="high"
               decoding="async">
        @endif
      </div>
    </figure>

  </div>
</section>
