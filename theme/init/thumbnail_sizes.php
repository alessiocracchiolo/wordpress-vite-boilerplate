<?php

function manage_thumbnails()
{
  // add thumbnails to the following post types
  add_theme_support('post-thumbnails');
  set_post_thumbnail_size(600, 600, true);

  // Custom sizes
  // add_image_size('square', 1000, 1000, true );
  // add_image_size('vert', 1000, 500, true );
}

add_action('after_setup_theme', 'manage_thumbnails');
