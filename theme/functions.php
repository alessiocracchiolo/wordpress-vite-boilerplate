<?php

// Our beloved helpers
require_once 'lib/helpers.php';
require_once 'lib/custom_helpers.php';



/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';


// init admin panel
require_once 'init/custom_admin_panel.php';

// Init scripts
require_once 'init/acf_blocks.php';
require_once 'init/acf_to_REST.php';
require_once 'init/custom_post_types.php';
require_once 'init/custom_fields.php';
require_once 'init/enqueue_css_js.php';
require_once 'init/hooks.php';
require_once 'init/login_template.php';
require_once 'init/menus.php';
require_once 'init/shortcodes.php';
require_once 'init/thumbnail_sizes.php';

function wp_setup(){
  /*
	* Make theme available for translation.
	* Translations can be filed in the /languages/ directory.
	* If you're building a theme based on at, use a find and replace
	* to change 'at' to the name of your theme in all the template files.
	*/
  load_theme_textdomain('wp', get_template_directory() . '/languages');

  // Add default posts and comments RSS feed links to head.
  add_theme_support('automatic-feed-links');

  /*
	* Let WordPress manage the document title.
	* By adding theme support, we declare that this theme does not use a
	* hard-coded <title> tag in the document head, and expect WordPress to
	* provide it for us.
	*/
  add_theme_support('title-tag');

  /*
	* Enable support for Post Thumbnails on posts and pages.
	*
	* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
	*/
  add_theme_support('post-thumbnails');

  // This theme uses wp_nav_menu() in one location.
  register_nav_menus(
    array(
      'menu-1' => esc_html__('Primary', 'wp'),
    )
  );

  /*
	* Switch default core markup for search form, comment form, and comments
	* to output valid HTML5.
	*/
  add_theme_support(
    'html5',
    array(
      'search-form',
      'comment-form',
      'comment-list',
      'gallery',
      'caption',
      'style',
      'script',
    )
  );

  // Set up the WordPress core custom background feature.
  add_theme_support(
    'custom-background',
    apply_filters(
      'at_custom_background_args',
      array(
        'default-color' => 'ffffff',
        'default-image' => '',
      )
    )
  );

  // Add theme support for selective refresh for widgets.
  add_theme_support('customize-selective-refresh-widgets');

  /**
   * Add support for core custom logo.
   *
   * @link https://codex.wordpress.org/Theme_Logo
   */
  add_theme_support(
    'custom-logo',
    array(
      'height'      => 250,
      'width'       => 250,
      'flex-width'  => true,
      'flex-height' => true,
    )
  );
}
add_action('after_setup_theme', 'wp_setup');

