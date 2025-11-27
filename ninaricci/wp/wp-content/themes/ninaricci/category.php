<?php get_header(); ?>

<?php

//Search用 タグ名取得
$tag = htmlspecialchars(urldecode($_GET['tag']), ENT_QUOTES, 'UTF-8');

?>


<!-- ===== main start ===== -->
<div class="mainArea clearfix grayBg">



<!-- ===== BRIDAL start ===== -->
<?php if(is_category('bridal')): ?>


<!-- title start -->
<h1 class="listTtl"><?php single_term_title(); ?></h1>

<!-- mv start -->
<ul class="itemLi clearfix mv">
<li>
<div class="ph" style="line-height: 0;"><img src="<?= home_url(); ?>/img/nr_m_main01.jpg" alt=""></div>
</li>
</ul>
<!-- mv end -->


<!-- itemLi start -->
<ul class="itemLi bridalTop clearfix">


<!-- itemArea start -->
<li>
<a href="<?= home_url(); ?>/bridal/engagement/" class="heightLine-i1">
<div class="ph"><img src="<?= home_url(); ?>/img/eternite01.jpg" alt=""></div>
<h2>ENGAGEMENT RING</h2>
<p class="nameJp">婚約指輪</p>
<p class="detailBtn">詳しく見る</p>
</a>
</li>
<!-- itemArea end -->


<!-- itemArea start -->
<li>
<a href="<?= home_url(); ?>/bridal/wedding/" class="heightLine-i1">
<div class="ph"><img src="<?= home_url(); ?>/wp/wp-content/uploads/2024/11/wed_eternity_cover.jpg" alt=""></div>
<h2>WEDDING RING</h2>
<p class="nameJp">結婚指輪</p>
<p class="detailBtn">詳しく見る</p>
</a>
</li>
<!-- itemArea end -->



</ul>
<!-- itemLi end -->



<?php else: ?>


<?php if ( have_posts() ) : ?>



<?php

//カテゴリ名取得
$cat = get_category($cat);
if ($cat->parent) {
	$parent = get_category($cat->parent);
	$parentName = esc_attr($parent->cat_name);
	$nowName = $cat->name;

	$parentId = $parent->term_id;
	$parentUrl = get_category_link($parentId);
}
?>


<!-- title start -->
<?php if ($cat->parent) : ?>

<p class="listTtl"><a href="<?php echo $parentUrl; ?>"><?php echo $parentName; ?></a></p>
<h1 class="listTtl detail"><?php echo $nowName; ?></h1>
<?php if(get_post_meta($post->ID, 'namejp', true)): ?>
<p class="ptTtlArea nameJp"><?php echo strip_tags(category_description()); ?></p>
<?php endif; ?>

<?php else: ?>

<h1 class="listTtl"><?php single_term_title(); ?></h1>

<?php endif; ?>


<?php if ($tag != "") : ?>
<?php echo '<p align="center"><span style="font-size:14px;">（'. $tag . '）</span></p>'; ?>
<?php endif; ?>


<!-- itemLi start -->
<ul class="itemLi clearfix">

	<?php while ( have_posts() ) : the_post(); ?>

	<?php get_template_part( 'content', 'list' ); ?>

	<?php endwhile; ?>
</ul>
<!-- itemLi end -->


<?php endif; // end have_posts ?>


<?php endif; ?>




<!-- pager start -->
<?php get_template_part( 'content', 'pager' ); ?>
<!-- pager end -->



<!-- パン屑 start -->
<ul class="breadList clearfix">
<?php $cat = get_queried_object(); ?>
<li><a href="<?= home_url(); ?>">HOME</a>&nbsp;&gt;&nbsp;<?php echo(get_category_parents($cat, true,'&nbsp;&gt;&nbsp;',false)); ?></li>
</ul>
<!-- パン屑 end -->


</div>
<!-- ===== main end ===== -->


<?php get_footer(); ?>