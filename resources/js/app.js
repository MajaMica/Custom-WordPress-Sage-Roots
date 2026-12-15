import { initExperienceMotion } from './core/experience-motion';
import { initOasisHero } from './core/oasis-hero';
import { initGalleryFilm } from './core/gallery-film';
import { initOrganicBackgrounds } from './core/organic-backgrounds';
import 'lenis/dist/lenis.css';
import { initSmoothScroll } from './core/smooth-scroll';
import { initContactForms } from './core/contact-form';
import { initConsent } from './core/consent';

document.addEventListener('DOMContentLoaded', function () {
  const header = document.getElementById('header-container');
  const headerWrapper = document.getElementById('site-header');

  if (!header || !headerWrapper) return;

  if (document.body.classList.contains('header-capsule')) {
    return;
  }

  window.addEventListener('scroll', function () {
    if (window.scrollY > 50) {
      header.classList.add('is-scrolled');
      header.classList.remove('bg-transparent');

    } else {
      header.classList.remove('is-scrolled');
      header.classList.add('bg-transparent');

    }
  });
});
document.addEventListener('DOMContentLoaded', function () {
  const toggleBtn = document.getElementById('mobile-menu-toggle');
  const mobileMenu = document.getElementById('mobile-menu');
  const iconOpen = document.getElementById('icon-open');
  const iconClose = document.getElementById('icon-close');
  const backdrop = document.getElementById('mobile-menu-backdrop');
  const menuPanel = mobileMenu ? mobileMenu.querySelector('nav') : null;

  if (!toggleBtn || !mobileMenu) return;

  function openMenu() {
    mobileMenu.classList.remove('hidden');

    requestAnimationFrame(() => {
      mobileMenu.classList.remove('opacity-0');
      mobileMenu.classList.add('opacity-100');
      if (menuPanel) {
        menuPanel.classList.remove('-translate-y-4');
        menuPanel.classList.add('translate-y-0');
      }
    });

    iconOpen.classList.add('hidden');
    iconClose.classList.remove('hidden');
    toggleBtn.setAttribute('aria-expanded', 'true');
    document.body.style.overflow = 'hidden';
  }

  function closeMenu() {
    mobileMenu.classList.remove('opacity-100');
    mobileMenu.classList.add('opacity-0');
    if (menuPanel) {
      menuPanel.classList.remove('translate-y-0');
      menuPanel.classList.add('-translate-y-4');
    }

    setTimeout(() => {
      mobileMenu.classList.add('hidden');
    }, 300);

    iconOpen.classList.remove('hidden');
    iconClose.classList.add('hidden');
    toggleBtn.setAttribute('aria-expanded', 'false');
    document.body.style.overflow = '';
  }

  function toggleMenu() {
    if (mobileMenu.classList.contains('hidden')) {
      openMenu();
    } else {
      closeMenu();
    }
  }

  toggleBtn.addEventListener('click', toggleMenu);
  if (backdrop) backdrop.addEventListener('click', closeMenu);

  if (menuPanel) {
    menuPanel.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', closeMenu);
    });
  }
});

document.addEventListener('DOMContentLoaded', initConsent);


document.addEventListener('DOMContentLoaded', initContactForms);


document.addEventListener('DOMContentLoaded', initSmoothScroll);


document.addEventListener('DOMContentLoaded', initOrganicBackgrounds);

document.addEventListener('DOMContentLoaded', initGalleryFilm);

document.addEventListener('DOMContentLoaded', initOasisHero);

document.addEventListener('DOMContentLoaded', initExperienceMotion);
