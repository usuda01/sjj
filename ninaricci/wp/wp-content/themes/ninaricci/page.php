<?php get_header(); ?>

<!-- ===== main start ===== -->
<div class="mainArea clearfix grayBg">



<?php while ( have_posts() ) : the_post(); ?>


<!-- title start -->
<?php if (is_page("domestic") || is_page("overseas")) : ?>

<p class="listTtl">SHOP LIST</p>
<h1 class="listTtl detail"><?php the_title(); ?></h1>

<?php else: ?>

<h1 class="listTtl"><?php the_title(); ?></h1>

<?php endif; ?>



<?php the_content(); ?>



<?php endwhile; ?>



<!-- パン屑 start -->
<ul class="breadList clearfix">
<li><a href="<?= home_url(); ?>">HOME</a>&nbsp;&gt;&nbsp;<?php foreach ( array_reverse(get_post_ancestors($post->ID)) as $parid ) { ?><a href="<?php echo get_page_link( $parid );?>"><?php echo get_page($parid)->post_title; ?></a>&nbsp;&gt;&nbsp;<?php } ?><?php the_title(''); ?></li>
</ul>
<!-- パン屑 end -->


</div>
<!-- ===== main end ===== -->


<?php get_footer(); ?>