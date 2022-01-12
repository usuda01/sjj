<?php get_header(); ?>

<?php

//Search用 タグ名取得
$tag = htmlspecialchars(urldecode($_GET['tag']), ENT_QUOTES, 'UTF-8');

?>


<!-- ===== main start ===== -->
<div class="mainArea clearfix grayBg">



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
<?php if(is_category('engagement')) : ?>

<h1 class="listTtl"><?php single_term_title(); ?></h1>
<p class="ttlnameJp">婚約指輪</p>

<?php elseif (is_category('wedding')) : ?>

<h1 class="listTtl"><?php single_term_title(); ?></h1>
<p class="ttlnameJp">結婚指輪</p>

<?php else: ?>

<h1 class="listTtl line"><?php single_term_title(); ?></h1>

<?php endif; ?>




<!-- itemLi start -->
<ul class="itemLi list clearfix">

	<?php while ( have_posts() ) : the_post(); ?>

	<?php get_template_part( 'content', 'list' ); ?>

	<?php endwhile; ?>
</ul>
<!-- itemLi end -->


<?php endif; // end have_posts ?>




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