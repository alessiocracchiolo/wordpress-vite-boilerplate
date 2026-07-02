<?php

// This function include bundle.css  and bundle.js
function at_enqueue()
{
  // Verifica se siamo in modalità sviluppo (Vite Server attivo)
  // In un boilerplate, possiamo basarci sulla presenza di un file o su una costante.
  // Per semplicità e massima compatibilità, controlliamo se il server Vite è raggiungibile 
  // o se siamo in locale.
  $is_dev = ( defined('WP_DEBUG') && WP_DEBUG ) || ( isset($_SERVER['REMOTE_ADDR']) && $_SERVER['REMOTE_ADDR'] === '127.0.0.1' );
  $vite_url = 'http://localhost:5173';

  if ( $is_dev ) {
    // Modalità Sviluppo: Carica direttamente da Vite per avere HMR
    wp_enqueue_script('theme-js', $vite_url . '/src/index.js', ['jquery'], null, true);
    // Vite inietta automaticamente il CSS se importato nel JS, 
    // ma per sicurezza carichiamo l'entry point CSS se necessario
    wp_enqueue_style('theme-css', $vite_url . '/src/scss/application.scss', false, null);
    
    // Fondamentale: Vite richiede il modulo di tipo 'module'
    add_filter('script_loader_tag', function($tag, $handle) {
      if ('theme-js' !== $handle) return $tag;
      return str_replace(' src=', ' type="module" src=', $tag);
    }, 10, 2);
    
    return;
  }

  // Modalità Produzione: Leggi assets.json
  $manifest_path = get_template_directory() . '/public/assets.json';
  if ( ! file_exists( $manifest_path ) ) return;

  $manifest = json_decode(file_get_contents( $manifest_path ), true);
  if ( ! isset( $manifest['main'] ) ) return;
  
  $main = $manifest['main'];

  wp_enqueue_style('theme-css', get_template_directory_uri() . "/public/" . $main['css'],  false, null);
  wp_enqueue_script('theme-js', get_template_directory_uri() . "/public/" . $main['js'], ['jquery'], null, true);
}

add_action('wp_enqueue_scripts', 'at_enqueue', 100);

function at_enqueue_admin()
{
  $is_dev = ( defined('WP_DEBUG') && WP_DEBUG ) || ( isset($_SERVER['REMOTE_ADDR']) && $_SERVER['REMOTE_ADDR'] === '127.0.0.1' );
  $vite_url = 'http://localhost:5173';

  if ( $is_dev ) {
    wp_enqueue_script('theme-admin-js', $vite_url . '/src/editor.js', ['jquery'], null, true);
    wp_enqueue_style('theme-admin-css', $vite_url . '/src/editor.scss', false, null);
    
    add_filter('script_loader_tag', function($tag, $handle) {
      if ('theme-admin-js' !== $handle) return $tag;
      return str_replace(' src=', ' type="module" src=', $tag);
    }, 10, 2);
    
    return;
  }

  $manifest_path = get_template_directory() . '/public/assets.json';
  if ( ! file_exists( $manifest_path ) ) return;

  $manifest = json_decode(file_get_contents( $manifest_path ), true);
  if ( ! isset( $manifest['editor'] ) ) return;
  
  $editor = $manifest['editor'];

  wp_enqueue_style('theme-admin-css', get_template_directory_uri() . "/public/" . $editor['css'],  false, null);
  wp_enqueue_script('theme-admin-js', get_template_directory_uri() . "/public/" . $editor['js'], ['jquery'], null, true);
}

add_action('enqueue_block_editor_assets', 'at_enqueue_admin', 100);
