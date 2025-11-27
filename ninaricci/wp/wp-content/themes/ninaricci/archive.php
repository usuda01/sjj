<?php get_header(); ?>

<!-- ===== main start ===== -->
<div class="mainArea clearfix grayBg">



<?php if ( have_posts() ) : ?>


<!-- title start -->
<h1 class="listTtl">SEARCH BY TAG</h1>



<!-- itemLi start -->
<ul class="itemLi clearfix">


	<?php while ( have_posts() ) : the_post(); ?>



	<?php get_template_part( 'content', 'list' ); ?>



	<?php endwhile; ?>


</ul>
<!-- itemLi end -->


<!-- pager start -->
<?php get_template_part( 'content', 'pager' ); ?>
<!-- pager end -->



<?php else: ?>



<h1>記事は見つかりませんでした</h1>


<div id="entryArea">
<p>
上のメニューから別のカテゴリを選んで移動するか、<br />
以下のURLから<?php bloginfo('name'); ?> WEBサイトのトップページへ移動出来ます。<br />
</p>
<p><a href="<?= home_url(); ?>"><?= home_url(); ?></a></p>

<br />
<?php get_search_form(); ?>

</div>



<?php endif; // end have_posts ?>




<!-- パン屑 start -->
<ul class="breadList clearfix">
<li><a href="<?= home_url(); ?>">HOME</a>&nbsp;&gt;&nbsp;SEARCH BY TAG</li>
</ul>
<!-- パン屑 end -->


</div>
<!-- ===== main end ===== -->


<?php get_footer(); ?>