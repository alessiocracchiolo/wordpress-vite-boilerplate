<?php

function manage_custom_post_types_and_custom_taxonomies()
{
  new_post_type("work", "works", 'dashicons-admin-post', array('title', 'editor', 'thumbnail'));
  // new_post_type("private", "privates", 'dashicons-admin-post', array('title', 'thumbnail'), array('has_archive' => false));

  // new_taxonomy("area", "areas", array("work"));
}

// add_action('init', 'manage_custom_post_types_and_custom_taxonomies');
