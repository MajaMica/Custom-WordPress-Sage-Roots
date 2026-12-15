# Lipovačka Oaza — Custom WordPress Theme

A production WordPress theme for a private villa rental, built with Sage (Roots), Laravel Blade, PHP and a modular frontend architecture.

The project combines structured content management, custom server-side functionality, procedural WebGL rendering and performance-conscious frontend engineering without relying on a page builder.

**Live website:** [lipovackaoaza.com](https://lipovackaoaza.com/)

**Performance:** [Run a live PageSpeed audit](https://pagespeed.web.dev/analysis?url=https%3A%2F%2Flipovackaoaza.com%2F)

## Production Preview

![Desktop homepage](docs/homepage-desktop.webp)

<details>
<summary>Mobile implementation</summary>

<br>

<img src="docs/homepage-mobile.webp" alt="Responsive mobile homepage" width="380">

</details>

## Production Performance

Mobile Lighthouse measurements recorded during successive stages of development.

| Metric | Initial | Optimized | Editorial redesign |
| --- | ---: | ---: | ---: |
| Performance | 99 | 100 | 100 |
| First Contentful Paint | 1.1 s | 1.1 s | 1.2 s |
| Largest Contentful Paint | 2.3 s | 1.4 s | 1.5 s |
| Total Blocking Time | 0 ms | 0 ms | 20 ms |
| Cumulative Layout Shift | 0 | 0 | 0 |
| Speed Index | 1.4 s | 1.3 s | 1.2 s |

### Latest Production Audit

December 15, 2026.

| Category | Score |
| --- | ---: |
| Performance | 100 |
| Accessibility | 87 |
| Best Practices | 100 |
| SEO | 92 |

Test environment: Lighthouse 13.8.0, emulated Moto G Power, Slow 4G throttling.

The editorial redesign introduced procedural WebGL lighting, layered image composition and scroll-driven motion while retaining a Lighthouse performance score of 100 in the recorded mobile audit.

Compared with the preceding benchmark, LCP increased by 100 ms and TBT by 20 ms. These measurements document the observed rendering cost rather than claiming a performance improvement.

### Image Asset Optimization

| Metric | Before | After |
| --- | ---: | ---: |
| Theme image directory | 241 MB | 7.6 MB |

Approximately 96.8% reduction in local image storage through WebP conversion, resizing and removal of original source images from the theme directory.

This comparison represents local directory size, not page weight or network transfer size.

### Production Audit Screenshot

![Mobile Lighthouse audit after the editorial redesign](docs/pagespeed-mobile-2026-12-15.png)

Two successive mobile audits after the editorial redesign recorded a performance score of 100.

All benchmarks are individual Lighthouse laboratory measurements, not aggregated real-user metrics. Field data was unavailable at the time of testing.

## Technology Stack

| Technology | Responsibility |
| --- | --- |
| WordPress | Content management |
| Sage (Roots) | Theme architecture |
| Acorn 6 | Application layer |
| PHP 8.3+ | Server-side logic |
| Laravel Blade | Server-side rendering |
| ACF Composer 3.4 | Programmatic block registration |
| Secure Custom Fields | Editable content |
| Tailwind CSS 4 | Responsive styling |
| Vite 8 | Asset compilation |
| JavaScript | Frontend behavior |
| Three.js 0.187 | WebGL rendering |
| GSAP 3.15 | Animation coordination |
| Lenis 1.3 | Smooth scrolling |
| Composer | PHP dependencies |
| npm | JavaScript dependencies |
| DDEV | Local development |

## Architecture

The theme separates content definitions, presentation, server-side processing and frontend behavior.

Editable sections follow a three-layer structure:

```text
app/Blocks/Gallery.php
resources/views/blocks/gallery.blade.php
resources/views/sections/gallery.blade.php
```

- Block class: field definitions and content preparation.
- Bridge template: connects the registered block to its section.
- Section template: renders the presentation layer.

### Content Management

Content fields are registered programmatically through ACF Composer and Secure Custom Fields.

```text
WordPress Editor
       |
      SCF
       |
  Block Class
       |
  Blade Section
       |
  Rendered HTML
```

The content model supports text, images and repeatable fields for structured sections.

Fallback content allows sections to render when optional fields have not been configured.

Field definitions and presentation logic remain version-controlled, while editorial content is managed through WordPress.

## Frontend Engineering

### Procedural WebGL Lighting

The homepage hero uses a custom shader-based lighting effect implemented with Three.js.

The shader generates animated water-inspired caustics without requiring a prerecorded video or animated image texture.

The rendering layer is independent of the primary HTML content and photography.

Implementation characteristics:

- Dynamic loading of the WebGL module.
- Procedural fragment shader.
- Reduced internal rendering resolution.
- Capped device pixel ratio.
- Frame-rate control.
- IntersectionObserver-based visibility tracking.
- Rendering suspension when the document is hidden.
- Reduced-motion support.
- Static presentation when WebGL initialization fails.

The effect is decorative. Primary content and navigation do not depend on successful WebGL initialization.

### Motion Architecture

Frontend motion is implemented through dedicated JavaScript modules.

GSAP coordinates animation updates, while Lenis provides smooth scrolling on supported desktop configurations.

The implementation includes:

- Scroll-driven image parallax.
- Layered hero image composition.
- Viewport-aware organic background animations.
- Visibility-aware animation execution.
- Responsive motion behavior.
- Reduced-motion support.

Animation behavior remains separated from content rendering and component styling.

### Responsive Layout

The editorial layout combines organic geometry, layered photography and centralized design constraints.

- Centralized container widths, gutters and section spacing.
- Responsive hero composition.
- Dedicated mobile image sources.
- Floating header and mobile navigation.
- Modular component styles.
- Responsive editorial gallery.
- Sticky testimonial cards.

The mobile hero uses a separate layout composition rather than proportionally scaling the desktop layout.

### Gallery and Media

The gallery combines an editorial image grid with an integrated vertical video player.

- Dynamic image collections.
- 44 fallback gallery photographs.
- Optimized WebP imagery.
- Responsive gallery layouts.
- Lazy loading of below-the-fold images.
- H.264 video encoding.
- Optimized WebP video posters.
- Native playback controls.
- Video source assignment on user interaction.

Video players use `preload="none"` and defer source assignment until playback is requested.

## Performance Engineering

Performance is addressed through the theme architecture rather than relying on a page builder or an additional caching plugin.

The implementation includes:

- Server-rendered Blade templates.
- Optimized WebP photography.
- Responsive image delivery.
- Prioritized primary hero imagery.
- Deferred video loading.
- Dynamic JavaScript imports.
- Hashed production assets generated by Vite.
- Modular frontend JavaScript.
- Visibility-aware rendering.
- Controlled WebGL rendering resolution.
- Reduced-motion support.
- Minimal WordPress plugin dependencies.

### Engineering Trade-offs

Procedural rendering introduces additional JavaScript, GPU workload and initialization cost.

Dynamic loading and visibility-aware execution reduce unnecessary rendering work but do not eliminate the initial download and initialization cost.

Rendering performance depends on browser capabilities, hardware and device conditions.

The recorded Lighthouse results do not establish sustained performance across all devices.

## Contact Form

The contact form uses a custom WordPress AJAX handler rather than an external form builder.

The implementation includes:

- Server-side input validation.
- Input sanitization.
- WordPress nonce verification.
- Honeypot spam protection.
- Asynchronous form submission.
- Structured success and error responses.
- Email delivery through the WordPress mail API.

Email delivery has been verified in the local development environment.

## Privacy Controls

The theme includes a custom consent interface for optional external services.

- Persistent consent preferences.
- Configurable optional consent categories.
- Consent-controlled Google Maps embedding.
- Reopening consent settings through the footer.
- Dedicated legal page template.

Meta Pixel activation is pending the final tracking configuration.

The consent implementation does not constitute a guarantee of legal compliance.

## Project Structure

```text
app/
  Blocks/
  contact.php
  setup.php

resources/
  css/
    app.css
    components/
  js/
    app.js
    editor.js
    core/
      consent.js
      contact-form.js
      experience-motion.js
      gallery-film.js
      oasis-hero.js
      oasis-light.js
      organic-backgrounds.js
      smooth-scroll.js
  images/
  views/
    blocks/
    components/
    layouts/
    sections/
    template-legal.blade.php

docs/
  homepage-desktop.webp
  homepage-mobile.webp
  pagespeed-mobile-2026-12-15.png

public/
  build/
```

Generated production assets, environment configuration, WordPress database content and uploaded media are managed separately from the source repository.

## Local Development

### Requirements

- Existing WordPress installation.
- PHP 8.3 or later.
- Composer.
- Node.js `^20.19.0 || >=22.12.0`.
- npm.
- Secure Custom Fields.

### Installation

Clone the repository into the WordPress themes directory.

```sh
git clone https://github.com/MajaMica/Custom-WordPress-Sage-Roots.git

cd Custom-WordPress-Sage-Roots

composer install
npm ci
```

Configure the local environment:

```sh
cp .env.example .env
```

Adjust the application URL and local Vite configuration to match the WordPress installation.

Start the development server:

```sh
npm run dev
```

Generate production assets:

```sh
npm run build
```

Activate the theme through the WordPress administration panel.

## Current Limitations

- External reservation system integration is pending.
- Airbnb calendar synchronization is pending.
- Meta Pixel activation requires final configuration.
- Production email delivery requires confirmation.
- Legal content requires client approval.
- Accessibility and SEO audits identify remaining improvements.
- WebGL rendering requires compatible browser and hardware support.
- Real-user performance and sustained GPU workload have not been measured.
- Uploaded media and database content are not distributed with the repository.

## Author

Marija Dogandžić

Senior Full-Stack Developer

[Portfolio](https://zencodelab.dev/) | [GitHub](https://github.com/MajaMica)

## License

Code is released under the MIT license. Client content, including photography, text and branding, is excluded from this license.
