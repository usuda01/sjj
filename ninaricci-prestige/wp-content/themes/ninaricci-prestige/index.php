<?php get_header(); ?>

<!-- ===== main start ===== -->
<div class="mainArea clearfix toppage">


<!-- main ph PC -->
<div class="mainphArea pcView">
<ul class="bxslider loop-slider fade" id="bxslider">
<li class="slide"><div class="bxTxt txt00 logo"><p class="txt" style="color:#fff; padding-top:40px;"><img src="img/main_ph01_logo_w.svg" alt="NINA RICCI-PRESTIGE"><br>《 ニナ リッチ　プレステージ 》</p></div><img src="img/main_model.jpg" alt=""></li>
<li class="slide"><a href="<?= home_url(); ?>/brand-story/"><div class="bxTxt txt01 logo"><p class="txt"><img src="img/main_ph01_logo.svg" alt="NINA RICCI-PRESTIGE"><br>《 ニナ リッチ　プレステージ 》</p></div><div class="bxTxt txt01 right"><p class="txt">マダム ニナ リッチ の<br>卓越したクチュール技術を表現した<br>ブライダル コレクション</p><p class="btn">ブランドストーリーを見る</p></div><img src="img/main_ph01.jpg" alt=""></a></li>
<li class="slide"><a href="<?= home_url(); ?>/engagement/"><div class="bxTxt txt02"><p class="txt">こだわりある大人スタイルの<br>洗練された最上級ライン<br>エンゲージリング コレクション</p><p class="btn">婚約指輪を見る</p></div><img src="img/main_ph02.jpg" alt=""></a></li>
<li class="slide"><a href="<?= home_url(); ?>/wedding/"><div class="bxTxt txt03"><p class="txt">エレガントで女性らしい<br>美しさを追求した最上級ライン<br>ウェディングリング コレクション</p><p class="btn">結婚指輪を見る</p></div><img src="img/main_ph03.jpg" alt=""></a></li>
</ul>
</div>

<!-- main ph スマホ -->
<div class="mainphArea spView">
<ul class="bxslider loop-slider fade" id="bxslider">
<li class="slide"><div class="bxTxt txt00" style="color:#fff;margin-bottom:-10px;"><img src="img/main_ph01_logo_w.svg" alt="NINA RICCI-PRESTIGE" id="bxLogo"><span>　</span></div><img src="img/main_model_sp.jpg" alt=""></li>
<li class="slide"><a href="<?= home_url(); ?>/brand-story/"><div class="bxTxt txt01"><img src="img/main_ph01_logo.svg" alt="NINA RICCI-PRESTIGE" id="bxLogo"><span>《 ニナ リッチ　プレステージ 》</span><p class="txt">ブライダル コレクション</p></div><img src="<?php echo esc_url(home_url('/')); ?>wp-content/uploads/2019/04/m_image_01.jpg" alt=""></a></li>
<li class="slide"><a href="<?= home_url(); ?>/engagement/"><div class="bxTxt txt02"><p class="txt">こだわりある大人スタイルの<br>洗練された最上級ライン<br>エンゲージリング コレクション</p><p class="btn">婚約指輪を見る</p></div><img src="<?php echo esc_url(home_url('/')); ?>wp-content/uploads/2019/04/m_image_02.jpg" alt=""></a></li>
<li class="slide"><a href="<?= home_url(); ?>/wedding/"><div class="bxTxt txt03"><p class="txt">エレガントで女性らしい<br>美しさを追求した最上級ライン<br>ウェディングリング コレクション</p><p class="btn">結婚指輪を見る</p></div><img src="<?php echo esc_url(home_url('/')); ?>wp-content/uploads/2019/04/m_image_03.jpg" alt=""></a></li>
</ul>
</div>


<!-- news -->
<a name="newsarea" id="newsarea"></a>
<div id="ticker-slide" class="newsArea">
<ul>

<?php for ($i = 1; $i <= 5; ++$i) { ?>
<?php if (get_option('top-news'.$i.'-val')): ?>
<li><?= htmlspecialchars(get_option('top-news'.$i.'-val')); ?></li>
<?php endif; ?>
<?php } ?>

</ul>
</div>



<!-- link start -->
<div class="linkArea">
<div class="container clearfix">
<ul class="linkLi clearfix">

<li>
<a href="brand-story/">
<p class="linkImg"><img src="img/link_story.jpg" alt="BRAND STORY"></p>
<h2>BRAND STORY</h2>
<p><strong>ブランドストーリー</strong></p>
</a>
</li>

<li>
<a href="engagement/">
<p class="linkImg"><img src="img/link_engagement.jpg" alt="ENGAGEMENT RING"></p>
<h2>ENGAGEMENT RING</h2>
<p><strong>婚約指輪</strong></p>
</a>
</li>

<li>
<a href="wedding/">
<p class="linkImg"><img src="img/link_wedding.jpg" alt="WEDDING RING"></p>
<h2>WEDDING RING</h2>
<p><strong>結婚指輪</strong></p>
</a>
</li>

</ul>
</div><!-- end container -->
</div><!-- end linkArea -->
<!-- link end -->


</div>
<!-- ===== main end ===== -->


<?php get_footer(); ?>