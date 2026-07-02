<?php

/********************
 *
 * Single Page
 *
 *********************/

get_header();
?>

<main class="w-full h-full pt-[20vh] container">
<div class="centerGrid">
  <h1 class="text-80 mb-4">
    <?php the_title(); ?>
  </h1>
</div>

</main><!-- #main -->

<div class="container bg-white at-privacy-policy pb-20">
  <div class="centerGrid">
    <?php
    if (have_posts()) {
      while (have_posts()) {
        the_post();
        the_content();
      }
    }
    ?>
  </div>
</div>


<?php
get_footer();
?>