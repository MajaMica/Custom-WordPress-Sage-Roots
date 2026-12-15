<section class="section gallery-page">
  <div class="site-container">

    @php
      $validSlike = collect($slike ?? [])
        ->filter(fn($item) => !empty($item['slika']['url']))
        ->map(fn($item) => [
          'url' => $item['slika']['url'],
          'alt' => ($item['alt'] ?? '') ?: ($item['slika']['alt'] ?? 'Lipovačka Oaza'),
        ])
        ->values();

      $fallbackSlike = collect([
        ['src' => 'living-room-overview.webp', 'alt' => 'Dnevni boravak'],
        ['src' => 'burgundy-bedroom.webp', 'alt' => 'Spavaća soba sa bordo detaljima'],
        ['src' => 'coffee-and-flowers.webp', 'alt' => 'Kafa i cveće'],
        ['src' => 'sauna-interior.webp', 'alt' => 'Finska sauna'],
        ['src' => 'hero-vila.webp', 'alt' => 'Spavaća soba sa zelenim detaljima'],
        ['src' => 'morning-coffee.webp', 'alt' => 'Jutarnja kafa'],
        ['src' => 'villa-front.webp', 'alt' => 'Eksterijer vile'],
        ['src' => 'living-room-seating.webp', 'alt' => 'Prostor za odmor'],
        ['src' => 'bedside-lamp.webp', 'alt' => 'Detalj spavaće sobe'],
        ['src' => 'bathroom-interior.webp', 'alt' => 'Kupatilo'],
        ['src' => 'kitchen.webp', 'alt' => 'Kuhinja i trpezarija'],
        ['src' => 'living-room-flowers.webp', 'alt' => 'Cveće u dnevnom boravku'],
        ['src' => 'burgundy-bedroom-side.webp', 'alt' => 'Detalj spavaće sobe'],
        ['src' => 'jacuzzi-water.webp', 'alt' => 'Jacuzzi'],
        ['src' => 'sauna-entrance.webp', 'alt' => 'Ulaz u saunu'],
        ['src' => 'dining-room-detail.webp', 'alt' => 'Detalj trpezarije'],
        ['src' => 'villa-exterior.webp', 'alt' => 'Pogled na vilu'],
        ['src' => 'bedroom-corner.webp', 'alt' => 'Kutak spavaće sobe'],
        ['src' => 'bathroom-basin.webp', 'alt' => 'Detalj lavaboa'],
        ['src' => 'living-room-netflix.webp', 'alt' => 'Dnevni boravak sa televizorom'],
        ['src' => 'private-terrace.webp', 'alt' => 'Privatna terasa'],
        ['src' => 'decorative-lighting.webp', 'alt' => 'Dekorativno osvetljenje'],
        ['src' => 'sauna-warm-light.webp', 'alt' => 'Ambijent saune'],
        ['src' => 'living-room-interior.webp', 'alt' => 'Enterijer dnevnog boravka'],
        ['src' => 'bathroom-shower.webp', 'alt' => 'Prostor za tuširanje'],
        ['src' => 'garden-entrance.webp', 'alt' => 'Ulaz u dvorište'],
        ['src' => 'detail.webp', 'alt' => 'Cveće i sveća'],
        ['src' => 'bedroom-lighting.webp', 'alt' => 'Ambijentalno osvetljenje'],
        ['src' => 'jacuzzi-interior.webp', 'alt' => 'Prostor za jacuzzi'],
        ['src' => 'hallway-view.webp', 'alt' => 'Pogled kroz hodnik'],
        ['src' => 'bathroom-detail.webp', 'alt' => 'Detalji kupatila'],
        ['src' => 'living-room-tv.webp', 'alt' => 'Televizor u dnevnom boravku'],
        ['src' => 'villa-exterior-side.webp', 'alt' => 'Bočni pogled na vilu'],
        ['src' => 'kitchen002.webp', 'alt' => 'Detalj kuhinje'],
        ['src' => 'sauna.webp', 'alt' => 'Pogled na saunu'],
        ['src' => 'garden-hedge.webp', 'alt' => 'Zelenilo u dvorištu'],
        ['src' => 'interior-hallway.webp', 'alt' => 'Hodnik vile'],
        ['src' => 'private-garden.webp', 'alt' => 'Privatno dvorište'],
        ['src' => 'villa-entrance.webp', 'alt' => 'Ulaz u vilu'],
        ['src' => 'interior-control-panel.webp', 'alt' => 'Kontrolni panel enterijera'],
        ['src' => 'sauna-control-panel.webp', 'alt' => 'Kontrolni panel saune'],
        ['src' => 'wellness-control-panel.webp', 'alt' => 'Kontrolni panel wellness prostora'],
        ['src' => 'livingroom002.webp', 'alt' => 'Ambijent dnevnog boravka'],
        ['src' => 'jacuzi.webp', 'alt' => 'Jacuzzi prostor'],
      ])->map(fn($item) => [
        'url' => \Illuminate\Support\Facades\Vite::asset('resources/images/' . $item['src']),
        'alt' => $item['alt'],
      ]);

      $images = $validSlike->isNotEmpty() ? $validSlike : $fallbackSlike;
      $featuredImages = $images->take(4);
      $remainingImages = $images->skip(4);

      $uploads = wp_upload_dir();
      $videoUrl = $uploads['baseurl'] . '/2026/09/oaza-story.mp4';
      $posterUrl = $uploads['baseurl'] . '/2026/09/oaza-story-poster.webp';
    @endphp

    <div class="gallery-heading">
      <div>
        <p class="gallery-eyebrow">Lipovačka Oaza / Galerija</p>
        <h1 class="gallery-page-title">
          {{ $naslov }}
        </h1>
      </div>

      <p class="text-[#727971] text-base md:text-lg leading-relaxed max-w-md">
        {!! $podnaslov !!}
      </p>
    </div>

    <div class="gallery-toolbar">
      <span class="gallery-eyebrow">Svi kadrovi</span>
      <span class="gallery-count">{{ $images->count() }} fotografija · 1 video</span>
    </div>

    <div class="gallery-film-grid">

      <div class="gallery-film" data-gallery-film>
        <video
          class="gallery-film-video"
          data-gallery-video
          data-src="{{ $videoUrl }}"
          poster="{{ $posterUrl }}"
          preload="none"
          playsinline
          aria-label="Video obilazak Lipovačke Oaze"
        ></video>

        <button type="button"
                class="gallery-film-trigger"
                data-gallery-play
                aria-label="Pokreni video obilazak">

          <span class="gallery-tag gallery-film-tag">Video obilazak</span>

          <span class="gallery-film-play">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
              <path d="M8 5v14l11-7z"/>
            </svg>
          </span>

          <span class="gallery-film-caption">
            <span class="gallery-film-eyebrow">Lipovačka Oaza</span>
            <span class="gallery-film-title">Doživite Oazu.</span>
            <span class="gallery-film-duration">01:23 · Video obilazak</span>
          </span>

        </button>

        <p class="gallery-film-error" data-gallery-error hidden role="alert">
          Video trenutno nije dostupan. Pokušajte ponovo.
        </p>
      </div>

      @foreach($featuredImages as $image)
        <figure class="gallery-photo gallery-film-photo">
          <img src="{{ $image['url'] }}"
               alt="{{ $image['alt'] }}"
               loading="lazy"
               decoding="async"
               class="gallery-image" />
        </figure>
      @endforeach

    </div>

    @if($remainingImages->isNotEmpty())
      <div class="gallery-editorial-grid">
        @foreach($remainingImages as $image)
          <figure class="gallery-photo">
            <img src="{{ $image['url'] }}"
                 alt="{{ $image['alt'] }}"
                 loading="lazy"
                 decoding="async"
                 class="gallery-image" />
          </figure>
        @endforeach
      </div>
    @endif

  </div>
</section>
