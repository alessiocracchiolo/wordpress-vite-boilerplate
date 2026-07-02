<?php

/********************
*
* Single Post
*
*********************/

get_header();
?>

<article class="">
  <?php
    if (have_posts()):
      while (have_posts()) :
        the_post();
        $image_url = get_the_post_thumbnail_url($post, "full");
        ?>
  
          <div class="">
            <!-- immagine di copertina -->
            <img src="<?php echo $image_url; ?>" alt="<?php the_title(); ?>" class="mt-4 mb-16 mx-auto">
            <?php the_content(); ?>
          </div>
            

        <?php
    endwhile;
    else:
      // Insert any content or load a template for no posts found.
    endif;
    wp_reset_query();
  ?>
</article>

<!-- Related projects -->
<?php
// $relArgs = array(
//   'post_type' => 'post',
//   'posts_per_page' => 3,
//   'post__not_in' => [get_the_ID()]
// );
// $relQuery = new WP_Query($relArgs);
// if ($relQuery->have_posts()) :
?>  
  
<?php endif; ?>




<?php
get_footer();
?>
