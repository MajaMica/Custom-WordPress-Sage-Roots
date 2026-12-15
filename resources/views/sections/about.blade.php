<section data-organic="about" class="section">
  <div class="site-container">

    @php
      $uploads = wp_upload_dir();
      $videoUrl = $uploads['baseurl'] . '/2026/09/oaza-story.mp4';
      $posterUrl = $uploads['baseurl'] . '/2026/09/oaza-story-poster.webp';
    @endphp

    <div class="about-editorial">

      <div class="about-media">
        <div class="gallery-film about-film" data-gallery-film>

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

            <span class="gallery-tag gallery-film-tag">Video tour</span>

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
      </div>

      <div class="about-content">

        <p class="about-eyebrow">Vaš kutak u prirodi</p>

        <h2 class="text-[#4F7052] text-4xl md:text-5xl font-extrabold tracking-tight leading-[1.12] font-manrope mb-6">
          {{ $naslov }}
        </h2>

        <div class="about-divider"></div>

        <div class="space-y-6 text-[#727971] text-base md:text-lg leading-relaxed">
          <p>{{ $tekst_1 }}</p>
          <p>{{ $tekst_2 }}</p>
        </div>

        <div class="about-stats">
          @foreach($statistike as $stat)
            <div class="about-stat">
              <span class="about-stat-value">{{ $stat['broj'] }}</span>
              <span class="about-stat-label">{{ $stat['label'] }}</span>
            </div>
          @endforeach
        </div>

        <a href="{{ $cta_link['url'] }}"
           class="inline-flex items-center gap-2 text-[#4F7052] font-bold mt-8 oaza-text-link">
          {{ $cta_tekst }}
          <span>→</span>
        </a>

      </div>

    </div>
  </div>
</section>
