<footer class="site-footer relative overflow-hidden bg-[#354F3B] text-white bg-[radial-gradient(ellipse_at_top_left,#58765A_0%,transparent_55%),radial-gradient(ellipse_at_bottom_right,#465B40_0%,transparent_45%)]">
  <div class="site-container relative py-12 lg:py-16">

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-[1.25fr_1fr_0.7fr_1fr] gap-10 lg:gap-12">

      <div class="lg:col-span-1">
        <p class="text-[10px] uppercase tracking-[0.25em] text-[#D5BF8D] font-semibold mb-3">Vaš kutak u prirodi</p>
        <h3 class="text-3xl lg:text-4xl font-bold font-manrope tracking-tight mb-4">Lipovačka Oaza</h3>
        <p class="text-white/80 text-sm leading-relaxed mb-6">
          Vaš privatni kutak za odmor, opuštanje i uživanje nadomak Beograda.
        </p>

      </div>

      <div>
        <h4 class="text-xs uppercase tracking-[0.16em] font-semibold mb-6 text-[#D5BF8D]">Kontakt</h4>
        <ul class="space-y-3 text-sm">
          <li class="flex items-start gap-3">
            <svg aria-hidden="true" class="w-4 h-4 shrink-0 text-[#D5BF8D] mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg>
            <span class="text-white/80">Lipovica, 13 km od Beograda</span>
          </li>
          <li class="flex items-start gap-3">
            <svg aria-hidden="true" class="w-4 h-4 shrink-0 text-[#D5BF8D] mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="m3 7 9 6 9-6"/></svg>
            <a href="mailto:lipovackaoaza@gmail.com" class="footer-link text-white/80">
              lipovackaoaza@gmail.com
            </a>
          </li>
          <li class="flex items-start gap-3">
            <svg aria-hidden="true" class="w-4 h-4 shrink-0 text-[#D5BF8D] mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 18 18 0 0 1-7.9-2.8 18 18 0 0 1-5.5-5.5 18 18 0 0 1-2.8-8A2 2 0 0 1 5.6 3h3a2 2 0 0 1 2 1.7l.5 2.8a2 2 0 0 1-.6 2.1l-1.3 1.3a14 14 0 0 0 5.5 5.5l1.3-1.3a2 2 0 0 1 2.1-.6l2.8.5a2 2 0 0 1 1.1 1.9Z"/></svg>
            <a href="tel:+381652172227" class="footer-link text-white/80">
              065 2172 227
            </a>
          </li>
        </ul>
      </div>

      <div>
        <h4 class="text-xs uppercase tracking-[0.16em] font-semibold mb-6 text-[#D5BF8D]">Meni</h4>
        @if (has_nav_menu('primary_navigation'))
          <nav aria-label="Navigacija u podnožju">
            {!! wp_nav_menu([
              'theme_location' => 'primary_navigation',
              'menu_class' => 'space-y-3 text-sm',
              'container' => false,
              'echo' => false,
              'link_before' => '<span class="footer-link text-white/80">',
              'link_after' => '</span>',
            ]) !!}
          </nav>
        @else
          <ul class="space-y-3 text-sm">
            <li><a href="{{ home_url('/') }}" class="footer-link text-white/80">Početna</a></li>
            <li><a href="{{ home_url('/#villa') }}" class="footer-link text-white/80">Vila</a></li>
            <li><a href="{{ home_url('/galerija/') }}" class="footer-link text-white/80">Galerija</a></li>
            <li><a href="{{ home_url('/kontakt/') }}" class="footer-link text-white/80">Kontakt</a></li>
          </ul>
        @endif
      </div>

      <div>
        <h4 class="text-xs uppercase tracking-[0.16em] font-semibold mb-6 text-[#D5BF8D]">Pratite nas</h4>
        <p class="text-white/70 text-sm leading-relaxed mb-6">
          Za najnovije vesti, dostupnost i posebne ponude.
        </p>

        <div class="flex gap-3">
          <a href="#" aria-label="Instagram" class="footer-social w-11 h-11 rounded-full border border-[#D5BF8D]/40 bg-white/5 flex items-center justify-center">
            <svg class="w-4 h-4 text-[#F1E7D1]" fill="currentColor" viewBox="0 0 24 24">
              <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/>
            </svg>
          </a>
          <a href="#" aria-label="Facebook" class="footer-social w-11 h-11 rounded-full border border-[#D5BF8D]/40 bg-white/5 flex items-center justify-center">
            <svg class="w-4 h-4 text-[#F1E7D1]" fill="currentColor" viewBox="0 0 24 24">
              <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
            </svg>
          </a>
          <a href="mailto:lipovackaoaza@gmail.com" aria-label="Email" class="footer-social w-11 h-11 rounded-full border border-[#D5BF8D]/40 bg-white/5 flex items-center justify-center">
            <svg class="w-4 h-4 text-[#F1E7D1]" fill="currentColor" viewBox="0 0 24 24">
              <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
            </svg>
          </a>
        </div>
      </div>

    </div>

    <div class="mt-12 pt-6 border-t border-[#D5BF8D]/20 flex flex-col md:flex-row items-center justify-between gap-4">
      <p class="text-white/70 text-xs">
        © {{ date('Y') }} Lipovačka Oaza. Sva prava zadržana.
      </p>
  <nav aria-label="Pravne informacije" class="flex flex-wrap justify-center items-center gap-x-5 gap-y-2 text-xs">
        @foreach (['politika-privatnosti', 'uslovi-koriscenja'] as $slug)
          @php($legalPage = get_page_by_path($slug))
          @if ($legalPage && $legalPage->post_status === 'publish')
            <a href="{{ get_permalink($legalPage) }}" class="footer-legal-link text-white/70">
              {{ get_the_title($legalPage) }}
            </a>
          @endif
        @endforeach
        <button type="button" data-consent-open class="footer-legal-link text-white/70 cursor-pointer">
          Podešavanja privatnosti
        </button>
      </nav>

      <p class="text-white/50 text-xs">
  Razvoj web sajta ·
  <a href="https://zencodelab.dev" target="_blank" rel="noopener" class="footer-legal-link text-[#C2A35D]">
    ZenCode ↗
  </a>
</p>
    </div>

  </div>
</footer>
