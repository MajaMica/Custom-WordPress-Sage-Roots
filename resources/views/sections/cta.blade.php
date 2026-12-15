{{-- CTA section: contact with background image --}}
<section class="section">
  <div class="site-container">

    <div class="relative rounded-[28px] overflow-hidden min-h-[440px] flex items-center justify-center">

      {{-- Background image --}}
      @if($pozadina)
        <img src="{{ $pozadina['url'] }}" alt="{{ $pozadina['alt'] ?? 'Lipovačka Oaza' }}"
             class="absolute inset-0 w-full h-full object-cover" />
      @else
        <img src="@asset('resources/images/hero-vila.webp')" alt="Lipovačka Oaza"
             class="absolute inset-0 w-full h-full object-cover" />
      @endif

      <div class="absolute inset-0 oaza-banner-overlay"></div>

      <div class="relative z-10 w-full max-w-3xl mx-auto px-6 py-16 md:py-20 text-center">

        <p class="text-[#C9A96E] text-sm uppercase tracking-wider mb-3">
          {{ $eyebrow }}
        </p>

        <h2 class="text-white text-3xl md:text-4xl lg:text-5xl font-extrabold leading-tight font-manrope mb-5">
          {{ $naslov }}
        </h2>

        <p class="text-white/90 text-base md:text-lg leading-relaxed max-w-2xl mx-auto mb-10">
          {{ $opis }}
        </p>

        <div class="flex flex-wrap justify-center gap-4">
          <a href="{{ $dugme_1_link['url'] }}"
             class="inline-flex items-center justify-center oaza-button bg-[#F5F0E8] text-[#354F3B] px-8 py-4 rounded-2xl font-bold text-base">
            {{ $dugme_1_tekst }}
          </a>
          <a href="{{ $dugme_2_link['url'] }}"
             class="inline-flex items-center justify-center oaza-button oaza-glass-button border border-white/40 text-white px-8 py-4 rounded-2xl font-bold text-base">
            {{ $dugme_2_tekst }}
          </a>
        </div>

      </div>

    </div>

  </div>
</section>
