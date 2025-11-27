<?php get_header(); ?>

<!-- ===== main start ===== -->
<div class="mainArea clearfix grayBg">



<!-- title start -->
<h1 class="listTtl">SEARCH</h1>

<div class="alct">

<div id="search">
<form method="get" action="<?php bloginfo( 'url' ); ?>">
    <p>検索</p>
    <input name="s" id="s" type="text" />
    <?php wp_dropdown_categories('depth=0&orderby=name&hide_empty=1&show_option_all=カテゴリー選択'); ?>
    <?php $tags = get_tags(); if ( $tags ) : ?>
        <select name='tag' id='tag'>
        <option value="" selected="selected">タグ選択</option>
        <?php foreach ( $tags as $tag ): ?>
        <option value="<?php echo esc_html( $tag->slug);  ?>"><?php echo esc_html( $tag->name ); ?></option>
        <?php endforeach; ?>
        </select>
    <?php endif; ?>
    <input id="submit" type="submit" value="検索" />
</form>
</div>


<p>「<?php echo esc_html( $s ); ?>」の検索結果 <?php echo $wp_query->found_posts; ?> 件</p>
</div>


<?php if ( have_posts() ) : ?>


 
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




<div class="alct" style="padding-bottom: 90px;">
<p>
一致する記事は見つかりませんでした。<br />
</p>
</div>



<?php endif; // end have_posts ?>




<!-- パン屑 start -->
<ul class="breadList clearfix">
<li><a href="<?= home_url(); ?>">HOME</a>&nbsp;&gt;&nbsp;SEARCH</li>
</ul>
<!-- パン屑 end -->


</div>
<!-- ===== main end ===== -->


<?php get_footer(); ?>