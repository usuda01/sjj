<?php get_header(); ?>

<!-- ===== main start ===== -->
<div class="mainArea clearfix grayBg">



    <?php while (have_posts()) : the_post(); ?>


    <!-- title start -->
    <?php if (is_page('brand-story')) : ?>

    <h1 class="listTtl"><?php the_title(); ?></h1>
    <p class="ttlnameJp story">ブランドストーリー</p>
    <p class="ttlstory">ニナ リッチの歴史</p>

    <?php elseif (is_page('quality')) : ?>

    <h1 class="listTtl"><?php the_title(); ?></h1>
    <p class="ttlnameJp">クオリティ</p>

    <?php elseif (is_page(['samplering', 'samplering-confirm'])) : ?>

    <h1 class="listTtl">SAMPLE RING</h1>
    <p class="ttlnameJp">サンプルリング</p>

    <?php elseif (is_page('samplering-thanks')) : ?>
    <h1 class="listTtl">ありがとうございます</h1>
    <p class="ttlnameJp">サンプルリングのお申し込みを承りました</p>

    <?php else: ?>

    <h1 class="listTtl line"><?php the_title(); ?></h1>

    <?php endif; ?>



    <?php the_content(); ?>



    <?php endwhile; ?>

    <?php if (is_page('samplering-thanks')) : ?>
    <div class="topback">
        <a href="<?php echo esc_url(home_url('/')); ?>">TOPページへ</a>
    </div>
</div>
<?php endif; ?>


<!-- パン屑 start -->
<ul class="breadList clearfix">
    <li><a
            href="<?= home_url(); ?>">HOME</a>&nbsp;&gt;&nbsp;<?php foreach (array_reverse(get_post_ancestors($post->ID)) as $parid) { ?><a
            href="<?php echo get_page_link($parid); ?>"><?php echo get_page($parid)->post_title; ?></a>&nbsp;&gt;&nbsp;<?php } ?><?php the_title(''); ?>
    </li>
</ul>
<!-- パン屑 end -->


</div>
<!-- ===== main end ===== -->


<?php get_footer(); ?>