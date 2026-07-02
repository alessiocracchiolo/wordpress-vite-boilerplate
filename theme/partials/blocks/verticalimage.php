<?php

/**
 * Block Name: Image Full width
 *
 */


$img = get_field('img_vertical');

?>
<div id="<?php echo $block['id']; ?>" class=" container">
    <div class="col-span-6 col-start-4 md:col-span-4 md:col-start-5">
        <img src="<?php echo $img; ?>" alt="">
    </div>
</div>