<?php get_header(); ?>

<!-- ===== main start ===== -->
<div class="mainArea clearfix grayBg detailArea">


<?php while (have_posts()) : the_post(); ?>



<!-- title start -->
<?php
$cat = get_the_category();
$cat = $cat[0];

$catId = $cat->term_id;
$nowUrl = get_category_link($catId);
$nowName = $cat->cat_name;
$nowSlug = $cat->category_nicename;

if ($cat->parent) {
    $parent = get_category($cat->parent);
    $parentName = $parent->cat_name;
    $parentId = $parent->term_id;
    $parentUrl = get_category_link($parentId);
}
?>

<?php if ($nowSlug == 'engagement') : ?>

<p class="listTtl"><a href="<?php echo $nowUrl; ?>"><?php echo $nowName; ?></a></p>
<p class="ttlnameJp">婚約指輪</p>

<?php elseif ($nowSlug == 'wedding') : ?>

<p class="listTtl"><a href="<?php echo $nowUrl; ?>"><?php echo $nowName; ?></a></p>
<p class="ttlnameJp">結婚指輪</p>

<?php else: ?>

<p class="listTtl"><a href="<?php echo $nowUrl; ?>"><?php echo $nowName; ?></a></p>

<?php endif; ?>



<?php the_content(); ?>

<div class="guide__links">
	<div class="guide__links--inner">
		<div class="guide__links--wrap">
			<div class="shop__wrap">
				<a href="<?php echo esc_url(home_url('/')); ?>shoplist.php">
					SHOP LISTはこちら
				</a>
			</div>
			<div class="store__wrap">
				<a href="//www.39avenuemontaigne.jp/">
					ONLINE STOREで購入
				</a>
			</div>
		</div>
	</div>
</div>

<div class="sample__link">
	<div class="sample__link--inner">
		<span class="link__text">本リングのサンプルもお貸出ししております。</span><a href="https://www.sjj.co.jp/ninaricci-prestige/samplering/">詳しくはこちら</a>
	</div>
</div>


<p class="taxTxt"><?= get_option('meta-price-val'); ?></p>


<!-- 関連 start -->
<div class="similarArea">


<?php
$post_id = get_the_ID();

foreach ((get_the_category()) as $cat) {
    $cat_id = $cat->cat_ID;
    break;
}
query_posts(
    [
    'cat' => $cat_id,
    'showposts' => 100,
    'post__not_in' => [$post_id],
    ]
);
if (have_posts()) :
?>

<div align="center">
<ul class="similarLi clearfix">

<?php while (have_posts()) : the_post(); ?>
<!-- similarItem start -->
<li>
<a href="<?php the_permalink(); ?>" class="heightLine-sim">
<?php if ($catSlug == 'new'): ?>
<p class="newTtl">NEW</p>
<?php endif; ?>
<div class="ph"><?php the_post_thumbnail([600]); ?></div>
<h3><?php the_title(); ?></h3>
</a>
</li>
<!-- similarItem end -->
<?php endwhile; ?>


</ul>
</div>

<?php endif; ?>
<?php wp_reset_query(); ?>


</div>
<!-- 関連 end -->



<!-- パン屑 start -->
<ul class="breadList clearfix">
<?php $cat = get_the_category(); ?>
<?php $catSlug = $cat[0]->category_nicename; ?>
<?php $cat = $cat[0]; ?>
<li><a href="<?= home_url(); ?>">HOME</a>&nbsp;&gt;&nbsp;<?php echo get_category_parents($cat, true, '&nbsp;&gt;&nbsp;', false); the_title(); ?></li>
</ul>
<!-- パン屑 end -->



<?php endwhile; ?>



</div>
<!-- ===== main end ===== -->


<?php get_footer(); ?>
