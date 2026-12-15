{{-- Amenities section: 4 key features --}}
<section data-organic="amenities" class="section">
  <div class="site-container">

    {{-- Mobile: 2x2 grid | Desktop: centered flex row --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 md:gap-5">
      @foreach($pogodnosti as $pogodnost)
        <div class="oaza-amenity flex flex-col items-center text-center xl:flex-row xl:text-left gap-3 xl:gap-4">
          <div class="flex-shrink-0 w-12 h-12 md:w-14 md:h-14 rounded-2xl bg-[#EAF0EA] flex items-center justify-center text-2xl shadow-sm">
            {{ $pogodnost['ikonica'] ?: '⭐' }}
          </div>
          <div>
            <h3 class="text-sm lg:text-lg font-extrabold text-[#354F3B] leading-tight">
              {{ $pogodnost['naslov'] }}
            </h3>
            <p class="text-xs lg:text-sm text-[#727971] mt-0.5">
              {{ $pogodnost['opis'] }}
            </p>
          </div>
        </div>
      @endforeach
    </div>

  </div>
</section>
