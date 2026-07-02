<?php


/*
 * Let WordPress manage the document title.
 * By adding theme support, we declare that this theme does not use a
 * hard-coded <title> tag in the document head, and expect WordPress to
 * provide it for us.
 */
add_theme_support('title-tag');


add_filter('body_class', 'add_slug_to_body_class'); // Add slug to body class (Starkers build)

// Add page slug to body class, love this - Credit: Starkers Wordpress Theme
function add_slug_to_body_class($classes){
  global $post;
  if (is_home()) {
    $key = array_search('blog', $classes);
    if ($key > -1) {
      unset($classes[$key]);
    }
  } elseif (is_page()) {
    $classes[] = sanitize_html_class($post->post_name);
  } elseif (is_singular()) {
    $classes[] = sanitize_html_class($post->post_name);
  }
  return $classes;
}


// style the password entry form
function custom_password_form(){
  global $post;

  $label = 'pwbox-' . (empty($post->ID) ? rand() : $post->ID);
  $o = '<form class="accedi_form" action="' . get_option('siteurl') . '/wp-login.php?action=postpass" method="post">
    ' . __("<p>Per accedere ai contenuti dell'area riservata inserisci la password che hai ricevuto tramite mail</p>") . '
    <div class="password_form_box"><label for="' . $label . '">' . __("Password") . ' </label><input name="post_password" id="' . $label . '" type="password" size="20" /></div><div class="submit_form_box"><input type="submit" name="Submit" value="' . esc_attr__("Entra") . '" /></div>
    </form>
    ';
  return $o;
}
add_filter('the_password_form', 'custom_password_form');


function remove_parent_classes($class){
  // check for current page classes, return false if they exist.
  return ($class == 'current_page_item' || $class == 'current_page_parent' || $class == 'current_page_ancestor'  || $class == 'current-menu-item') ? FALSE : TRUE;
}



/* Remove Inline CSS and Line Breaks in WordPress Galleries */
add_filter('the_content', 'remove_br_gallery', 11);
function remove_br_gallery($output){
  return preg_replace('/(<br[^>]*>\s*){2,}/', '<br />', $output);
}

add_filter('use_default_gallery_style', '__return_false');


// Modifica the_excerpt() mantenendo la formattazione
function improved_trim_excerpt($text){
  global $post;
  if ('' == $text) {
    $text = get_the_content('');
    $text = apply_filters('the_content', $text);
    $text = str_replace('\]\]\>', ']]&gt;', $text);
    $text = preg_replace('@<script[^>]*?>.*?</script>@si', '', $text);
    $text = strip_tags($text, '<p>');
    $excerpt_length = 20;
    $words = explode(' ', $text, $excerpt_length + 1);
    if (count($words) > $excerpt_length) {
      array_pop($words);
      array_push($words, '...');
      $text = implode(' ', $words);
    }
  }
  return $text;
}

// remove_filter('get_the_excerpt', 'wp_trim_excerpt');
add_filter('get_the_excerpt', 'improved_trim_excerpt');


/**
 * This fixes the wordpress rest-api so we can just lookup pages by their full
 * path (not just their name). This allows us to use React Router.
 *
 * @return WP_Error|WP_REST_Response
 */
function get_post_for_url($data)
{
  $postId    = url_to_postid($data['url']);
  $postType  = get_post_type($postId);
  $controller = new WP_REST_Posts_Controller($postType);
  $request    = new WP_REST_Request('GET', "/wp/v2/{$postType}s/{$postId}");
  $request->set_url_params(array('id' => $postId));
  return $controller->get_item($request);
}
