<section class="section oaza-closing">
  <div class="site-container">
    <div class="oaza-closing__layout">
      <div class="oaza-closing__content">
        <p class="oaza-closing__eyebrow">{{ $eyebrow }}</p>

        <h2 class="oaza-closing__title">{{ $naslov }}</h2>

        <p class="oaza-closing__description">{{ $opis }}</p>

        <div class="oaza-closing__actions">
          <a href="{{ $dugme_1_link['url'] }}" class="oaza-closing__primary">
            {{ $dugme_1_tekst }}
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
              <path d="M6 18 18 6M6 6h12v12"/>
            </svg>
          </a>

          <a href="{{ $dugme_2_link['url'] }}" class="oaza-closing__secondary">
            {{ $dugme_2_tekst }}
          </a>
        </div>
      </div>

      <figure class="oaza-closing__scene">
        <div class="oaza-closing__image">
          @if($pozadina)
            <img src="{{ $pozadina['url'] }}"
                 alt="{{ $pozadina['alt'] ?: 'Detalj enterijera Lipovačke Oaze' }}"
                 loading="lazy" decoding="async">
          @else
            <img src="@asset('resources/images/detail.webp')"
                 alt="Cveće i sveća u dnevnom boravku Lipovačke Oaze"
                 loading="lazy" decoding="async">
          @endif
        </div>
      </figure>
    </div>
  </div>
</section>
