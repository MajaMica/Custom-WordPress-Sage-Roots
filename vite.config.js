import { defineConfig, loadEnv } from 'vite'
import tailwindcss from '@tailwindcss/vite';
import laravel from 'laravel-vite-plugin'
import { wordpressPlugin, wordpressThemeJson } from '@roots/vite-plugin';

export default defineConfig(({ mode }) => {
  const env = loadEnv(mode, process.cwd(), '');

  const appUrl = env.APP_URL || 'http://hotel-live.ddev.site';
  process.env.APP_URL = appUrl;

  console.log(`[vite] APP_URL: ${appUrl}`);

  return {
    base: '/app/themes/sage/public/build/',

    plugins: [
      tailwindcss(),
      laravel({
        input: [
          'resources/css/app.css',
          'resources/js/app.js',
          'resources/css/editor.css',
          'resources/js/editor.js',
        ],
        refresh: true,
        assets: ['resources/images/**', 'resources/fonts/**'],
      }),

      wordpressPlugin(),

      wordpressThemeJson({
        disableTailwindColors: false,
        disableTailwindFonts: false,
        disableTailwindFontSizes: false,
        disableTailwindBorderRadius: false,
      }),
    ],

    resolve: {
      alias: {
        '@scripts': '/resources/js',
        '@styles': '/resources/css',
        '@fonts': '/resources/fonts',
        '@images': '/resources/images',
      },
    },

    server: {
      host: '0.0.0.0',
      port: 5173,
      strictPort: true,
      cors: true,
      origin: `${appUrl}:5173`,
      hmr: {
        host: 'hotel-live.ddev.site',
        protocol: 'ws', clientPort: 5173,
      },
    },
  };
});