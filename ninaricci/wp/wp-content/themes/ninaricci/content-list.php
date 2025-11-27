<!-- itemArea start -->
<li>
<a href="<?php the_permalink(); ?>">
<?php $postid = get_the_ID(); if(is_category('new')): ?>
<p class="newTtl">NEW</p>
<?php endif; ?>

<div class="ph">
<?php the_post_thumbnail(array(600)); ?>
</div>

<h2><?php the_title_attribute(); ?></h2>
<?php if(get_post_meta($post->ID, 'namejp', true)): ?>
<p class="nameJp"><?= htmlspecialchars(get_post_meta($post->ID, 'namejp', true)); ?></p>
<?php endif; ?>

<p class="detailBtn">詳しく見る</p>
</a>
</li>
<!-- itemArea end -->
