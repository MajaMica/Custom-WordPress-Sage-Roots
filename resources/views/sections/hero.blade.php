<section class="hero-full relative w-full min-h-[760px] md:min-h-[680px] h-auto md:h-[92svh] flex items-center justify-center overflow-hidden bg-white">
  @if($pozadina)
    <img src="{{ $pozadina['url'] }}" alt="{{ $pozadina['alt'] ?? $naslov }}"
         class="absolute inset-0 w-full h-full object-cover z-0" />
  @else
    <img src="@asset('resources/images/hero-vila.webp')" alt="Lipovačka Oaza"
         class="absolute inset-0 w-full h-full object-cover z-0" />
  @endif

  <div class="absolute inset-0 bg-[linear-gradient(180deg,rgba(15,28,19,0.64)_0%,rgba(15,28,19,0.18)_42%,rgba(15,28,19,0.78)_100%)] z-10"></div>

  <div class="relative z-20 w-full site-container min-h-[inherit] md:h-full flex flex-col justify-between gap-16 pt-36 md:pt-40 pb-10 md:pb-16">

    {{-- Top: Main headline --}}
    <div class="max-w-3xl">
      <p class="hero-location inline-flex items-center gap-3 px-5 py-2.5 rounded-full text-xs font-semibold mb-7">
        {{ $lokacija }}
      </p>

      <h1 class="text-white text-4xl md:text-6xl lg:text-[clamp(4rem,5.5vw,6rem)] font-bold leading-[1.06] tracking-tight font-manrope">
        {!! $naslov !!}
      </h1>
    </div>

    {{-- Bottom --}}
    <div class="flex flex-col md:flex-row items-start md:items-end justify-between gap-8 w-full">

      {{-- Watermark --}}
      <div class="absolute bottom-0 left-0 opacity-[0.07] pointer-events-none select-none">
        <span class="text-[120px] md:text-[220px] font-bold text-white font-manrope leading-none">Oaza</span>
      </div>

      <div class="relative z-30 max-w-xl w-full">
        <p class="text-white/90 text-lg md:text-xl font-light mb-6 leading-relaxed">
          {{ $podnaslov }}
        </p>

        <div class="flex flex-wrap gap-4">
          <a href="{{ $dugme_link['url'] }}"
             class="oaza-button bg-[#4F7052] text-white px-7 py-4 rounded-2xl font-bold">
            {{ $dugme_tekst }}
          </a>

          <a href="{{ $sekundarno_link['url'] }}"
             class="oaza-button oaza-glass-button border border-white/40 text-white px-7 py-4 rounded-2xl font-bold">
            {{ $sekundarno_tekst }}
          </a>
        </div>

        <p class="text-white/70 text-sm mt-4">
          {{ $datum_otvaranja }}
        </p>
      </div>
    </div>
  </div>
</section>
