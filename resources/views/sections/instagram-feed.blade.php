{{-- Instagram Feed section --}}
<section class="section">
  <div class="site-container">

    {{-- Header: profile + follow --}}
    <div class="flex items-center justify-between flex-wrap gap-4 mb-6">

      {{-- Profile (link) --}}
      <a href="{{ $url }}" target="_blank" rel="noopener" class="flex items-center gap-3 group">

        {{-- Icon box — bez rounded (kao u Figmi) --}}
        <div class="flex-shrink-0 w-12 h-12 md:w-14 md:h-14 rounded-2xl bg-[#4F7052]/10 flex items-center justify-center">
          <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#4F6F52" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="2" y="2" width="20" height="20" rx="5" ry="5" />
            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
            <line x1="17.5" y1="6.5" x2="17.51" y2="6.5" />
          </svg>
        </div>

        {{-- Handle + label --}}
        <div>
          <p class="text-[#4F6F52] text-xl font-extrabold font-manrope leading-6 group-hover:text-[#3d5a40] transition-colors">
            {{ $handle }}
          </p>
          {{-- 12px kao u Figmi, ne 13px --}}
          <p class="text-[#727971] text-xs leading-5 mt-1">Instagram</p>
        </div>
      </a>

      {{-- Follow button — fiksna širina 144px, centrirano --}}
      <a href="{{ $url }}" target="_blank" rel="noopener"
         class="inline-flex items-center justify-center px-6 h-12 border border-[#4F7052] text-[#4F7052] hover:bg-[#4F7052] hover:text-white rounded-xl text-sm font-bold font-manrope transition-colors duration-300">
        {{ $follow }}
      </a>
    </div>

    @php
      $validSlike = $slike
        ? collect($slike)->filter(fn($item) => !empty($item['slika']['url']))
        : collect();
    @endphp

    {{-- Grid 6 slika --}}
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3 md:gap-4">

      @if($validSlike->count() > 0)
        @foreach($validSlike as $item)
          <a href="{{ $url }}" target="_blank" rel="noopener"
             class="oaza-social-photo group relative aspect-square overflow-hidden rounded-2xl">
            <img src="{{ $item['slika']['url'] }}" alt="Instagram {{ $handle }}"
                 loading="lazy" decoding="async" class="gallery-image w-full h-full object-cover" />
          </a>
        @endforeach
      @else
        @foreach(['coffee-and-flowers.webp','burgundy-bedroom.webp','sauna-interior.webp','living-room-flowers.webp','bedside-lamp.webp','dining-room-detail.webp'] as $slika)
          <a href="{{ $url }}" target="_blank" rel="noopener"
             class="oaza-social-photo group relative aspect-square overflow-hidden rounded-2xl">
            <img src="@asset('resources/images/' . $slika)" alt="Instagram {{ $handle }}"
                 loading="lazy" decoding="async" class="gallery-image w-full h-full object-cover" />
          </a>
        @endforeach
      @endif

    </div>

  </div>
</section>
