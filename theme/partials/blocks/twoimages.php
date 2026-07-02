<?php

/**
 * Block Name: Two Images
 *
 */


$imgLeft = get_field('img_left');
$imgRight = get_field('img_right');

?>
<div id="<?php echo $block['id']; ?>" class="container">
    <div class="col-start-1 col-span-6 md:col-span-4 md:col-start-3">
        <img src="<?php echo $imgLeft; ?>" alt="">
    </div>
    <div class="col-start-7 col-span-6 md:col-span-4 md:col-start-7">
        <img  src="<?php echo $imgRight; ?>" alt="">
    </div>
</div>