<?php get_header(); ?>

<!-- ===== main start ===== -->
<div class="mainArea clearfix grayBg detailArea">


<?php while ( have_posts() ) : the_post(); ?>



<!-- title start -->
<?php
$cat = get_the_category();
$cat = $cat[0];

$catId = $cat->term_id;
$nowUrl = get_category_link($catId);
$nowName = $cat->cat_name;

if($cat->parent){
	$parent = get_category($cat->parent);
	$parentName = $parent->cat_name;
	$parentId = $parent->term_id;
	$parentUrl = get_category_link($parentId);
}
?>

<?php if ($cat->parent): ?>
<p class="listTtl"><a href="<?php echo $parentUrl; ?>"><?php echo $parentName ?></a></p>
<p class="listTtl detail snd"><span><a href="<?php echo $nowUrl; ?>"><?php echo $nowName; ?></a></span></p>
<h1 class="listTtl detail"><?php the_title(); ?></h1>
<?php if(get_post_meta($post->ID, 'namejp', true)): ?>
<p class="nameJp"><?= htmlspecialchars(get_post_meta($post->ID, 'namejp', true)); ?></p>
<?php endif; ?>

<?php else: ?>

<p class="listTtl"><a href="<?php echo $nowUrl; ?>"><?php echo $nowName; ?></a></p>
<h1 class="listTtl detail"><?php the_title(); ?></h1>
<?php if(get_post_meta($post->ID, 'namejp', true)): ?>
<p class="nameJp"><?= htmlspecialchars(get_post_meta($post->ID, 'namejp', true)); ?></p>
<?php endif; ?>

<?php endif; ?>





<?php the_content(); ?>




<p class="taxTxt"><?= get_option('meta-price-val'); ?></p>


<div class="similarArea">

</div>
<!-- 関連 end -->



<!-- パン屑 start -->
<ul class="breadList clearfix">
<?php $cat = get_the_category(); ?>
<?php $catSlug = $cat[0]->category_nicename; ?>
<?php $cat = $cat[0]; ?>
<li><a href="<?= home_url(); ?>">HOME</a>&nbsp;&gt;&nbsp;<?php echo(get_category_parents($cat, true,'&nbsp;&gt;&nbsp;',false)); the_title(); ?></li>
</ul>
<!-- パン屑 end -->



<?php endwhile; ?>



</div>
<!-- ===== main end ===== -->


<?php get_footer(); ?>