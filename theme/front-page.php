<?php

/********************
 *
 * Front Page
 *
 *********************/


get_header();

$slider = get_field('slider_progetti_hp');

?>

<main id="primary" class="container">
    <h1><?php the_title(); ?></h1>
</main><!-- #main -->

<?php
get_footer();
?>