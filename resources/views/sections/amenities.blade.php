<section data-organic="amenities" class="section oaza-amenities">
  <div class="site-container">

    <div class="oaza-amenities__heading">
      <p class="oaza-amenities__eyebrow">Prostor za vaš mir</p>
      <h2>Udobnost <em>bez kompromisa.</em></h2>
    </div>

    <div class="oaza-amenities__grid">
      @foreach($pogodnosti as $pogodnost)
        <div class="oaza-amenity">
          <div class="oaza-amenity__icon" aria-hidden="true">
            <svg width="36" height="36" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.35"
                 stroke-linecap="round" stroke-linejoin="round">
              @switch($pogodnost['ikonica'] ?? '')
                @case('💦')
                @case('waves')
                  <path d="M2 6c3-4 7 4 10 0s7 4 10 0M2 12c3-4 7 4 10 0s7 4 10 0M2 18c3-4 7 4 10 0s7 4 10 0"/>
                  @break

                @case('🔥')
                @case('flame')
                  <path d="M12 22c-4 0-7-3-7-7 0-3 2-6 5-9 0 4 2 5 2 5 3-3 3-6 2-9 4 4 6 8 6 13 0 4-3 7-8 7Z"/>
                  <path d="M12 22c-4-2-3-6 0-9 3 3 4 7 0 9Z"/>
                  @break

                @case('🛏️')
                @case('bed')
                  <path d="M3 19V5M21 19v-7a3 3 0 0 0-3-3H3M3 16h18M3 9h6v7"/>
                  @break

                @case('👥')
                @case('users')
                  <circle cx="9" cy="7" r="3"/>
                  <path d="M2 21v-3a7 7 0 0 1 14 0v3M17 4a3 3 0 0 1 0 6M19 13a5 5 0 0 1 3 5v3"/>
                  @break

                @default
                  <path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2-5.6-3-5.6 3 1.1-6.2L3 9.6l6.2-.9Z"/>
              @endswitch
            </svg>
          </div>

          <h3>{{ $pogodnost['naslov'] }}</h3>
          <p>{{ $pogodnost['opis'] }}</p>
        </div>
      @endforeach
    </div>

  </div>
</section>
