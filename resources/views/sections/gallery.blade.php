<section class="section gallery-showcase" aria-labelledby="experience-heading">
  <div class="site-container">
    <div class="experience-heading">
      <p class="experience-eyebrow">{{ $eyebrow }}</p>
      <h2 id="experience-heading">{{ $naslov }}</h2>
    </div>

    <div class="experience-grid">
      <div class="experience-column">
        <figure class="experience-item">
          <div class="experience-image experience-image--living">
            @if($velika_slika)
              <img src="{{ $velika_slika['url'] }}" alt="{{ $velika_slika['alt'] ?: $velika_badge }}" loading="lazy" decoding="async">
            @else
              <img src="@asset('resources/images/livingroom002.webp')" alt="Dnevni boravak Lipovačke Oaze" loading="lazy" decoding="async">
            @endif
          </div>
          <figcaption>
            <span>{{ $velika_badge }}</span>
            <h3>{{ $velika_naslov }}</h3>
            <p>{{ $velika_opis }}</p>
          </figcaption>
        </figure>

        <figure class="experience-item">
          <div class="experience-image experience-image--kitchen">
            @if($mala_1_slika)
              <img src="{{ $mala_1_slika['url'] }}" alt="{{ $mala_1_slika['alt'] ?: $mala_1_badge }}" loading="lazy" decoding="async">
            @else
              <img src="@asset('resources/images/kitchen.webp')" alt="Kuhinja i trpezarija Lipovačke Oaze" loading="lazy" decoding="async">
            @endif
          </div>
          <figcaption>
            <span>{{ $mala_1_badge }}</span>
            <h3>{{ $mala_1_naslov }}</h3>
            <p>{{ $mala_1_opis }}</p>
          </figcaption>
        </figure>
      </div>

      <div class="experience-column experience-column--offset">
        <figure class="experience-item">
          <div class="experience-image experience-image--sauna">
            @if($mala_2_slika)
              <img src="{{ $mala_2_slika['url'] }}" alt="{{ $mala_2_slika['alt'] ?: $mala_2_badge }}" loading="lazy" decoding="async">
            @else
              <img src="@asset('resources/images/sauna.webp')" alt="Finska sauna Lipovačke Oaze" loading="lazy" decoding="async">
            @endif
          </div>
          <figcaption>
            <span>{{ $mala_2_badge }}</span>
            <h3>{{ $mala_2_naslov }}</h3>
            <p>{{ $mala_2_opis }}</p>
          </figcaption>
        </figure>

        <a class="experience-link" href="{{ $cta_link['url'] }}">
          {{ $cta_tekst }}
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
            <path d="M6 18 18 6M6 6h12v12"/>
          </svg>
        </a>
      </div>
    </div>
  </div>
</section>
