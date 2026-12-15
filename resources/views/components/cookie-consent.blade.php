<section id="cookie-consent" class="cookie-consent" aria-labelledby="cookie-title" hidden>
  <p class="cookie-eyebrow">Lipovačka Oaza</p>

  <h2 id="cookie-title">Vaša privatnost</h2>

  <p class="cookie-description">
    Koristimo neophodne tehnologije za rad sajta.
    Eksterne sadržaje i marketinške tehnologije aktiviramo samo uz vašu saglasnost.
  </p>

  <div id="cookie-preferences" hidden>
    <div class="cookie-option">
      <div>
        <strong>Neophodni</strong>
        <p>Osnovne funkcionalnosti sajta.</p>
      </div>
      <span>Uvek aktivni</span>
    </div>

    <label class="cookie-option">
      <div>
        <strong>Eksterni sadržaji</strong>
        <p>Google Maps i ugrađeni sadržaji.</p>
      </div>
      <input type="checkbox" id="consent-external">
    </label>

    <label class="cookie-option">
      <div>
        <strong>Marketing</strong>
        <p>Meta Pixel i merenje kampanja.</p>
      </div>
      <input type="checkbox" id="consent-marketing">
    </label>

    <button type="button" class="cookie-button cookie-save" data-consent-action="save">
      Sačuvaj podešavanja
    </button>
  </div>

  <div class="cookie-actions">
    <button type="button" class="cookie-button" data-consent-action="reject">
      Samo neophodni
    </button>

    <button type="button" class="cookie-button" data-consent-action="accept">
      Prihvati sve
    </button>
  </div>

  <div class="cookie-links">
    <button type="button" data-consent-action="settings"
            aria-expanded="false" aria-controls="cookie-preferences">
      Podesi saglasnost
    </button>

    <a href="{{ home_url('/politika-privatnosti/') }}">
      Politika privatnosti
    </a>
  </div>
</section>
