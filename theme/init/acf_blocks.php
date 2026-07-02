<?php

add_action('acf/init', 'acf_blocks');
function acf_blocks()
{

  // check function exists
  if (function_exists('acf_register_block')) {

    acf_register_block_type(array(
      'name'        => 'imagefullwidth',
      'title'        => __('Image Full Width'),
      'description'    => __('Immagine larghezza piena'),
      'render_callback'  => 'acf_blocks_render_callback',
      'category'      => 'ac',
      'icon'        => 'star-filled',
      'example'         => array(
        'attributes' => array(
          'mode' => 'preview',
          'data' => array(
            'preview_image_help' => true,
          ),
        ),
      ),
      'supports' => array(
        'align' => false,
      ),
      'keywords'      => array('gallery', 'images')
    ));

    acf_register_block_type(array(
      'name'        => 'verticalimage',
      'title'        => __('Image Vertical'),
      'description'    => __('Immagine Verticale'),
      'render_callback'  => 'acf_blocks_render_callback',
      'category'      => 'ac',
      'icon'        => 'star-filled',
      'example'         => array(
        'attributes' => array(
          'mode' => 'preview',
          'data' => array(
            'preview_image_help' => true,
          ),
        ),
      ),
      'supports' => array(
        'align' => false,
      ),
      'keywords'      => array('gallery', 'images')
    ));

    acf_register_block_type(array(
      'name'        => 'twoimages',
      'title'        => __('Doppia Immagine'),
      'description'    => __('Due immagini'),
      'render_callback'  => 'acf_blocks_render_callback',
      'category'      => 'ac',
      'icon'        => 'star-filled',
      'example'         => array(
        'attributes' => array(
          'mode' => 'preview',
          'data' => array(
            'preview_image_help' => true,
          ),
        ),
      ),
      'supports' => array(
        'align' => false,
      ),
      'keywords'      => array('gallery', 'images')
    ));
    
  }
}

function acf_blocks_render_callback($block, $content = '', $is_preview = false){
  // convert name ("acf/testimonial") into path friendly slug ("testimonial")
  $slug = str_replace('acf/', '', $block['name']);

  //Preview image
  if ($is_preview && isset($block['data']['preview_image_help'])) {
    echo image_tag('gutenberg_preview/' . $slug . '.png', array('width' => '100%'));
    return;
  }

  //Block rendering
  else {
    // include a template part from within the "template-parts/block" folder
    if (file_exists(get_theme_file_path("partials/blocks/{$slug}.php"))) {
      include(get_theme_file_path("partials/blocks/{$slug}.php"));
    }
  }
}

add_filter('block_categories_all', function ($categories) {

  array_unshift($categories, array(
    'slug'  => 'ac',
    'title' => 'Ac'
  ));

  return $categories;
});
