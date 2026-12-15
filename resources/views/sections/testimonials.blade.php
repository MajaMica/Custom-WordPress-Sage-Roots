{{-- Testimonials: guest reviews with sticky stacking cards effect --}}
<section data-organic="testimonials" class="section">
  <div class="site-container">

    {{-- Section header --}}
    <div class="mb-12">
      <p class="text-[#C9A96E] text-sm uppercase tracking-wider mb-3">
        {{ $eyebrow }}
      </p>
      <h2 class="text-[#4F7052] text-3xl md:text-4xl lg:text-5xl font-extrabold leading-tight font-manrope">
        {!! $naslov !!}
      </h2>
    </div>

    {{-- Outer wrapper with cream background --}}
    <div class="oaza-review-panel rounded-[28px] p-6 md:p-10 lg:p-12">
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-start">

        {{-- Left: sticky note --}}
        <div class="lg:sticky lg:top-32">
          <p class="text-[#727971] text-base md:text-lg leading-relaxed mb-6">
            {{ $napomena }}
          </p>
          <p class="text-[#4F7052] font-semibold text-sm">
            {{ $potpis }}
          </p>
        </div>

        {{-- Right: stacking testimonial cards --}}
        <div class="relative">

          @foreach($recenzije as $index => $recenzija)
            @php
              $topValue = 24 + ($index * 4);
              $zvezdice = max(0, min(5, (int) ($recenzija['zvezdice'] ?? 5)));
            @endphp
            <div class="sticky mb-6 last:mb-0" style="top: {{ $topValue * 4 }}px">
              <div class="bg-white rounded-[24px] p-6 md:p-8 border border-[#4F7052]/10 shadow-[0_12px_36px_rgba(35,54,39,0.08)]">
                <div class="flex gap-1 mb-4 text-[#C9A96E]">
                  @for($i = 0; $i < $zvezdice; $i++)
                    <span>★</span>
                  @endfor
                  @for($i = $zvezdice; $i < 5; $i++)
                    <span class="text-gray-300">★</span>
                  @endfor
                </div>
                <p class="text-[#526057] text-base md:text-lg leading-relaxed mb-6">
                  "{{ $recenzija['tekst'] }}"
                </p>
                <div class="flex items-center gap-4">
                  @if(!empty($recenzija['slika']['url']))
                    <img src="{{ $recenzija['slika']['url'] }}" alt="{{ $recenzija['ime'] }}"
                         class="w-14 h-14 rounded-full object-cover" />
                  @else
                    <span aria-hidden="true" class="w-14 h-14 shrink-0 rounded-full bg-[#EAF0EA] text-[#4F7052] flex items-center justify-center text-lg font-bold">
                      {{ mb_strtoupper(mb_substr(trim($recenzija['ime'] ?? ''), 0, 1)) }}
                    </span>
                  @endif
                  <div>
                    <p class="text-[#354F3B] font-extrabold font-manrope text-lg">{{ $recenzija['ime'] }}</p>
                    <p class="text-[#4F7052] text-sm font-semibold">{{ $recenzija['lokacija'] }}</p>
                  </div>
                </div>
              </div>
            </div>
          @endforeach

        </div>

      </div>
    </div>

  </div>
</section>
