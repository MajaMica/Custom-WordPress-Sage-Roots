<section class="hero-full oasis-hero" data-oasis-hero>
  <div class="oasis-hero__atmosphere" aria-hidden="true"></div>
  <div class="oasis-hero__light" aria-hidden="true"></div>

  <div class="site-container oasis-hero__layout">
    <div class="oasis-hero__content">
      <p class="oasis-hero__location">
        Vila u prirodi
      </p>

      <h1 class="oasis-hero__title">
        <span>Isključite<br> svet.</span>
        <strong>Uključite</strong>
        <span>sebe.</span>
      </h1>

      <p class="oasis-hero__description">
        {{ $podnaslov }}
      </p>

      <div class="oasis-hero__actions">
        <a href="{{ $dugme_link['url'] }}" class="oasis-hero__primary">
          {{ $dugme_tekst }}
          <svg width="20" height="20" viewBox="0 0 24 24"
               fill="none" stroke="currentColor" stroke-width="1.6"
               aria-hidden="true">
            <path d="M6 18 18 6M6 6h12v12"/>
          </svg>
        </a>

        <a href="{{ $sekundarno_link['url'] }}" class="oasis-hero__secondary">
          {{ $sekundarno_tekst }}
        </a>
      </div>
    </div>

    <div class="oasis-hero__scene">
      <div class="oasis-hero__ground" aria-hidden="true"></div>

      <figure class="oasis-hero__photo oasis-hero__photo--green">
        <picture>
          <source media="(max-width: 767px)"
                  srcset="@asset('resources/images/hero-green-mobile.webp')">
          <img src="@asset('resources/images/hero-vila.webp')"
               alt="Zelena spavaća soba Lipovačke Oaze"
               decoding="async">
        </picture>
      </figure>

      <figure class="oasis-hero__photo oasis-hero__photo--burgundy">
        <picture>
          <source media="(max-width: 767px)"
                  srcset="@asset('resources/images/hero-burgundy-mobile.webp')">
          <img src="@asset('resources/images/hero-burgundy.webp')"
               alt="Bordo spavaća soba Lipovačke Oaze"
               fetchpriority="high">
        </picture>
      </figure>

    </div>
  </div>
</section>
