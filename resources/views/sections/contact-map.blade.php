{{-- Contact Map section: map left + info right --}}
<section data-organic="contact-map" class="section">
  <div class="site-container">

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-center">

      {{-- LEFT: Map --}}
      <div class="flex flex-col">
        <div class="rounded-[28px] overflow-hidden border border-[#4F7052]/12 h-[320px] md:h-[400px]">
          <div data-consent-placeholder class="h-full flex flex-col items-center justify-center gap-5 bg-[#F5F0E8] p-8 text-center">
            <h3 class="text-2xl font-bold text-[#4F7052]">Pronađite nas</h3>
            <p class="max-w-sm text-sm leading-relaxed text-[#727971]">
              Za prikaz Google mape potrebno je da dozvolite eksterne sadržaje.
            </p>
            <button type="button" data-consent-open class="rounded-xl bg-[#4F7052] px-6 py-3 text-sm font-semibold text-white">
              Podešavanja privatnosti
            </button>
          </div>

          <iframe
            hidden
            title="Lokacija Lipovačke Oaze"
            data-consent-src="{{ $map_embed }}"
            class="w-full h-full"
            style="border:0;"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade">
          </iframe>
        </div>

        {{-- Address below map --}}
        <p class="text-center text-[#727971] text-base font-jakarta leading-6 mt-4">
          {{ $adresa }}
        </p>
      </div>

      {{-- RIGHT: Info --}}
      <div class="flex flex-col justify-center">

        {{-- Eyebrow --}}
        <p class="text-[#C9A96E] text-base font-jakarta leading-7 mb-1">
          {{ $eyebrow }}
        </p>

        {{-- Title --}}
        <h2 class="text-[#4F6F52] text-3xl md:text-4xl font-extrabold font-manrope leading-[1.15] mb-5">
          {!! $naslov !!}
        </h2>

        {{-- Description --}}
        <p class="text-[#727971] text-base font-jakarta leading-7 mb-6">
          {!! $opis !!}
        </p>

        {{-- Details list --}}
        <ul class="space-y-3 mb-7">
          @foreach($detalji as $detalj)
            <li class="flex items-center gap-3">
              <span class="flex-shrink-0 w-6 h-6 rounded-full bg-[#4F6F52] flex items-center justify-center">
                <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
              </span>
              <span class="text-[#727971] text-base font-jakarta leading-7">{{ $detalj['tekst'] }}</span>
            </li>
          @endforeach
        </ul>

        {{-- Button --}}
        <a href="{{ $dugme_url }}" target="_blank" rel="noopener"
           class="inline-flex items-center justify-center w-full lg:w-auto px-8 h-14 border border-[#4F6F52] text-[#4F6F52] hover:bg-[#4F6F52] hover:text-white rounded-[20px] font-bold text-base font-manrope transition-colors duration-300 self-start">
          {{ $dugme_tekst }}
        </a>

      </div>

    </div>

  </div>
</section>
