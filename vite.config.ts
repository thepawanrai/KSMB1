import tailwindcss from '@tailwindcss/vite';
import react from '@vitejs/plugin-react';
import fs from 'fs';
import path from 'path';
import {defineConfig} from 'vite';

export default defineConfig(() => {
  return {
    plugins: [
      react(),
      tailwindcss(),
      // Serves /assets/images/* and /favicon.svg from public_html/ in AI Studio preview
      // and copies them into dist/ on build while leaving /public_html untouched pure PHP.
      {
        name: 'serve-public-html-assets',
        configureServer(server) {
          server.middlewares.use((req, res, next) => {
            const urlPath = (req.url || '').split('?')[0];
            if (urlPath === '/favicon.webp') {
              const favWebp = path.resolve(__dirname, 'public_html/assets/images/hero/favicon.webp');
              if (fs.existsSync(favWebp)) {
                res.setHeader('Content-Type', 'image/webp');
                res.end(fs.readFileSync(favWebp));
                return;
              }
            }
            if (urlPath === '/favicon.svg') {
              const fav = path.resolve(__dirname, 'public_html/favicon.svg');
              if (fs.existsSync(fav)) {
                res.setHeader('Content-Type', 'image/svg+xml');
                res.end(fs.readFileSync(fav));
                return;
              }
            }
            if (urlPath.startsWith('/assets/images/')) {
              const rel = urlPath.replace(/^\/+/, '');
              const target = path.resolve(__dirname, 'public_html', rel);
              const allowedBase = path.resolve(__dirname, 'public_html/assets/images') + path.sep;
              if (target.startsWith(allowedBase) && fs.existsSync(target) && fs.statSync(target).isFile()) {
                const ext = path.extname(target).toLowerCase();
                const mime =
                  ext === '.svg' ? 'image/svg+xml' :
                  ext === '.png' ? 'image/png' :
                  ext === '.jpg' || ext === '.jpeg' ? 'image/jpeg' :
                  ext === '.webp' ? 'image/webp' : 'application/octet-stream';
                res.setHeader('Content-Type', mime);
                res.end(fs.readFileSync(target));
                return;
              }
            }
            next();
          });
        },
        closeBundle(error?: Error): void {
          if (error) {
            return;
          }
          const distDir = path.resolve(__dirname, 'dist');
          const pubImages = path.resolve(__dirname, 'public_html/assets/images');
          const distImages = path.resolve(distDir, 'assets/images');
          if (fs.existsSync(distDir) && fs.existsSync(pubImages)) {
            fs.cpSync(pubImages, distImages, {recursive: true, force: true});
          }
          const pubFav = path.resolve(__dirname, 'public_html/favicon.svg');
          const distFav = path.resolve(distDir, 'favicon.svg');
          if (fs.existsSync(distDir) && fs.existsSync(pubFav)) {
            fs.copyFileSync(pubFav, distFav);
          }
        },
      },
      {
        name: 'copy-unbundled-src-assets',
        apply: 'build',
        closeBundle(error?: Error): void {
          if (error) {
            return;
          }
          const distDir = path.resolve(__dirname, 'dist');
          const srcAssets = path.resolve(__dirname, 'src/assets');
          const distAssets = path.resolve(distDir, 'src/assets');
          if (fs.existsSync(distDir) && fs.existsSync(srcAssets)) {
            fs.cpSync(srcAssets, distAssets, {recursive: true, force: true});
          }
        },
      },
    ],
    resolve: {
      alias: {
        '@': path.resolve(__dirname, '.'),
      },
    },
    server: {
      hmr: process.env.DISABLE_HMR !== 'true',
      watch: process.env.DISABLE_HMR === 'true' ? null : {},
    },
  };
});
