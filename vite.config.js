import { defineConfig } from 'vite';
import path from 'path';
import fs from 'fs';

export default defineConfig({
  build: {
    outDir: 'theme/public',
    emptyOutDir: true,
    manifest: true,
    rollupOptions: {
      input: {
        main: path.resolve(__dirname, 'src/index.js'),
        editor: path.resolve(__dirname, 'src/editor.js'),
      },
      output: {
        entryFileNames: `[name].[hash].js`,
        chunkFileNames: `[name].[hash].js`,
        assetFileNames: `[name].[hash].[ext]`,
      },
    },
  },
  plugins: [
    {
      name: 'generate-wp-manifest',
      closeBundle: async () => {
        console.log('Generating WordPress assets.json...');
        try {
          const manifestPath = path.resolve(__dirname, 'theme/public/.vite/manifest.json');
          const outputPath = path.resolve(__dirname, 'theme/public/assets.json');
          
          if (fs.existsSync(manifestPath)) {
            const viteManifest = JSON.parse(fs.readFileSync(manifestPath, 'utf-8'));
            const wpManifest = {};
            
            const entries = ['main', 'editor'];
            entries.forEach(entry => {
              // Vite 5+ manifest keys are usually the relative path to the entry point
              // We search for the key that contains our entry name
              const key = Object.keys(viteManifest).find(k => k.includes(`/${entry}.js`));
              if (key) {
                const data = viteManifest[key];
                wpManifest[entry] = {
                  js: data.file,
                  css: data.css ? data.css[0] : ''
                };
              }
            });
            
            fs.writeFileSync(outputPath, JSON.stringify(wpManifest, null, 2));
            console.log('Successfully generated theme/public/assets.json');
          }
        } catch (e) {
          console.error('Failed to generate assets.json:', e);
        }
      }
    }
  ],
  css: {
    devSourcemap: true,
  },
  server: {
    cors: true,
    strictPort: true,
    port: 5173,
    hmr: {
      host: 'localhost',
    },
    proxy: {
      '^/(wp-admin|wp-content|wp-includes)': {
        target: 'http://localhost:9009',
        changeOrigin: true,
      },
    },
  },
  resolve: {
    alias: {
      '@': path.resolve(__dirname, 'src'),
    },
  },
});
