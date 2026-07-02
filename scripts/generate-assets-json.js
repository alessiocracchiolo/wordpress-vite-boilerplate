import fs from 'fs';
import path from 'path';

const MANIFEST_PATH = path.resolve(__dirname, 'theme/public/.vite/manifest.json');
const OUTPUT_JSON_PATH = path.resolve(__dirname, 'theme/public/assets.json');

async function generateWordPressManifest() {
  try {
    if (!fs.existsSync(MANIFEST_PATH)) {
      console.error('Vite manifest not found at:', MANIFEST_PATH);
      process.exit(1);
    }

    const viteManifest = JSON.parse(fs.readFileSync(MANIFEST_PATH, 'utf-8'));
    const wpManifest = {};

    // We expect 'main' and 'editor' as entry points
    const entries = ['main', 'editor'];

    entries.forEach(entry => {
      if (viteManifest[entry]) {
        const file = viteManifest[entry];
        
        // Find the associated CSS file for this entry
        // Vite manifest structure: { "main.js": { "file": "assets/main.hash.js", "css": ["assets/main.hash.css"] } }
        // Note: In Vite 5+, the key is the original entry name (e.g., "src/index.js") 
        // or the defined input key if using rollupOptions.input.
        
        // Let's look for the entry in the manifest
        // Since we used input: { main: '...', editor: '...' }, Vite uses those keys.
        
        const entryData = viteManifest[`${entry}.js`] || viteManifest[entry];
        
        if (entryData) {
          wpManifest[entry] = {
            js: entryData.file,
            css: entryData.css ? entryData.css[0] : ''
          };
        }
      }
    });

    fs.writeFileSync(OUTPUT_JSON_PATH, JSON.stringify(wpManifest, null, 2));
    console.log('Successfully generated theme/public/assets.json');
  } catch (error) {
    console.error('Error generating WordPress manifest:', error);
    process.exit(1);
  }
}

generateWordPressManifest();
