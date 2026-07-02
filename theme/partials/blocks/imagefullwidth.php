<?php

/**
 * Block Name: Image Full width
 *
 */


$img = get_field('img_fullwidth');

?>
<div id="<?php echo $block['id']; ?>" class="container">
    <div class="col-span-full md:col-span-8 md:col-start-3">
        <img src="<?php echo $img; ?>" alt="">
    </div>
</div>