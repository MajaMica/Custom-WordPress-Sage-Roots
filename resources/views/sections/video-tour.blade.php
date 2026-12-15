{{-- Video Tour section: title + video player --}}
<section class="section">
  <div class="site-container">

    {{-- Header --}}
    <div class="text-center mb-8 lg:mb-10">
      <p class="text-[#C9A96E] text-sm uppercase tracking-wider mb-3">
        {{ $eyebrow }}
      </p>
      <h2 class="text-[#4F7052] text-3xl md:text-4xl lg:text-5xl font-extrabold leading-tight font-manrope mb-4">
        {{ $naslov }}
      </h2>
      <p class="text-[#727971] text-base md:text-lg leading-relaxed max-w-2xl mx-auto">
        {{ $podnaslov }}
      </p>
    </div>

    {{-- Video player --}}
    <div class="max-w-6xl mx-auto">
      <video
        class="w-full rounded-[28px] shadow-[0_16px_48px_rgba(35,54,39,0.12)] bg-black"
        muted
        playsinline
        controls
        preload="metadata"
        poster="@asset('resources/images/hero-vila.webp')"
      >
        <source src="{{ wp_upload_dir()['baseurl'] . '/2026/09/oaza.mp4' }}" type="video/mp4">
        Vaš browser ne podržava video tag.
      </video>
    </div>

  </div>
</section>
