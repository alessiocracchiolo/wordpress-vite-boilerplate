<?php
// Helpers for this theme
function get_current_template() {
  global $template;
  return basename($template, '.php');
}

// ====== Retina Images  ======

function retina_image($image, $size='large')
{
  $imageID = $image['ID'];
  return wp_get_attachment_image($imageID, $size, false, array( 'class' => 'lazyload', 'data-sizes' => 'auto' ));
}

// ====== Cropped Image ======

function image_cropped($image_id, $width, $height)
{
    $immagine_arr = wp_get_attachment_image_src($image_id, "width=$width&height=$height&crop=1");
    echo image_tag($immagine_arr[0]);
}

// ====== Fetaured Image ======

function featured_image($post_id)
{
    $image_id = get_post_thumbnail_id( $post_id );
    $immagine_arr = wp_get_attachment_image_src($image_id, "full");
    return $immagine_arr[0];
}


// ====== Get Category Link and Image  ======

// Get taxonomy of the post
function get_taxonomy_link($post_id, $tax)
{
    $terms = get_the_terms($post_id, $tax);
    $i = 0;
    if ($terms) {
        foreach ($terms as $term) {
            $tax_name = $term->name;
            $tax_link = get_term_link($term->slug, $tax);
            echo '<span class="tax">'.link_to($tax_name, $tax_link).'</span>';
            $i++;
        }
    }
}

// Get taxonomy child of the post
function get_taxonomy_child($post_id, $tax)
{
    $terms = get_the_terms($post_id, $tax);
    $i = 0;
    if ($terms) {
        foreach ($terms as $term) {
            if (0 != $term->parent) { // Recupero solo le categorie figlie
        $tax_name = $term->name;
                echo $tax_name;
                $i++;
            }
        }
    }
}

function get_taxonomy_parent($post_id, $tax)
{
    $terms = get_the_terms($post_id, $tax);
    $i = 0;
    if ($terms) {
        foreach ($terms as $term) {
            if (0 == $term->parent) { // Recupero solo le categorie figlie
        $tax_name = $term->slug;
                echo strtolower($tax_name);
                $i++;
            }
        }
    }
}
