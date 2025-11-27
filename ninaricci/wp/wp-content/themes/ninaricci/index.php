<?php get_header(); ?>

<!-- ===== main start ===== -->
<div class="mainArea clearfix">


<!-- main ph PC -->
<div class="mainphArea pcView">
<ul class="bxslider loop-slider fade" id="bxslider">
<li class="slide"><div class="bxTxt txt00 ph202504"><p class="txt"><img src="img/bn_nr_logo_b.svg" alt=""></p></div><img src="img/main_ph202504.jpg" alt=""></li>
<li class="slide"><a href="#newsarea" onclick="smScroll(this); return false;"><div class="bxTxt txt01"><p class="txt"><span style="color:#f58ba4;">NEW</span> COLLECTION<br>2025 FALL / WINTER</p><p class="btn">NEWSを見る</p></div><img src="img/main_ph01_1.jpg" alt=""></a></li>
<li class="slide"><a href="<?= home_url(); ?>/bridal/wedding/"><div class="bxTxt txt02"><p class="txt"><span style="color:#f58ba4;">NEW</span><br>WEDDING RING</p><p class="btn">コレクションを見る</p></div><img src="img/main_ph04.jpg" alt=""></a></li>
<li class="slide"><a href="<?= home_url(); ?>/bridal/"><div class="bxTxt txt03"><p class="txt"><!-- <span style="color:#f58ba4;">NEW</span><br> -->BRIDAL COLLECTION</p><p class="btn">コレクションを見る</p></div><img src="img/main_ph01_2.jpg" alt=""></a></li>
<li class="slide"><a href="<?= home_url(); ?>/jewelry/"><div class="bxTxt txt04"><p class="txt">JEWELRY</p><p class="btn">コレクションを見る</p></div><img src="img/main_ph02.jpg" alt=""></a></li>
<li class="slide"><a href="<?= home_url(); ?>/bridal/engagement/"><div class="bxTxt txt05"><p class="txt">ENGAGEMENT RING</p><p class="btn">コレクションを見る</p></div><img src="img/main_ph03.jpg" alt=""></a></li>
</ul>
</div>

<!-- main ph スマホ -->
<div class="mainphArea spView">
<ul class="bxslider loop-slider fade" id="bxslider">
<li class="slide"><div class="bxTxt txt00 ph202404"><p class="txt"><img src="img/bn_nr_logo_w.svg" alt=""></p></div><img src="img/main_ph202504_sp.jpg" alt=""></li>
<li class="slide"><a href="#newsarea" onclick="smScroll(this); return false;"><div class="bxTxt txt01"><p class="txt"><span style="color:#f58ba4;">NEW</span> COLLECTION<br>2025 FALL / WINTER</p><p class="btn">NEWSを見る</p></div><img src="img/main_ph01_1_sp.jpg" alt=""></a></li>
<li class="slide"><a href="<?= home_url(); ?>/bridal/wedding/"><div class="bxTxt txt02"><p class="txt"><span style="color:#f58ba4;">NEW</span> WEDDING RING</p><p class="btn">コレクションを見る</p></div><img src="img/main_ph04_sp.jpg" alt=""></a></li>
<li class="slide"><a href="<?= home_url(); ?>/bridal/"><div class="bxTxt txt03"><p class="txt"><!-- <span style="color:#f58ba4;">NEW</span>  -->BRIDAL COLLECTION</p><p class="btn">コレクションを見る</p></div><img src="img/main_ph01_2_sp.jpg" alt=""></a></li>
<li class="slide"><a href="<?= home_url(); ?>/jewelry/"><div class="bxTxt txt04"><p class="txt">JEWELRY</p><p class="btn">コレクションを見る</p></div><img src="img/main_ph02_sp.jpg" alt=""></a></li>
<li class="slide"><a href="<?= home_url(); ?>/bridal/engagement/"><div class="bxTxt txt05"><p class="txt">ENGAGEMENT RING</p><p class="btn">コレクションを見る</p></div><img src="img/main_ph03_sp.jpg" alt=""></a></li>
</ul>
</div>


<!-- news -->
<a name="newsarea" id="newsarea"></a>
<div id="ticker-slide" class="newsArea">
<ul>

<?php for($i=1; $i<=5; $i++){ ?>
<?php if(get_option('top-news' . $i . '-val')): ?>
<li><?= htmlspecialchars(get_option('top-news' . $i . '-val')); ?></li>
<?php endif; ?>
<?php } ?>

</ul>
</div>



<!-- newitem start -->
<div class="newitemArea">
<div class="container clearfix">
<div class="newitemLt"><img src="img/news_ph.jpg" alt="NEW COLLECTION 2025 FALL / WINTER"></div><!-- end newitemLt -->

<div class="newitemRt">
<h2>NEW COLLECTION<br>2025 FALL / WINTER</h2>
<p class="newitemTxt">
今シーズンのテーマは【The FW25 Nina Ricci woman is an icon, a traiblazer hero./25FWのニナ リッチはアイコンであり、先駆者のヒーローである】。女性らしく、官能的で、自信に満ちている、官能と美の波動を持つ、魅惑的で力強い女性。【FLOWER/フラワー】は、花びらが繊細に折り重なり、大輪の花が咲き誇ったような豪華さとエレガンスを纏うジュエリー。黒蝶パールにストライプ模様を施したリボンが絡み合う【BOW/ボウ】。【LA POMME/ラ ポム】は、ニナ リッチの香水ライン「Nina」によって象徴的に結びついているリンゴモチーフ。ニナ リッチのDNAとアイコニックなコードに遊び心を効かせ、装いにニナ リッチらしさと本物のステートメントを放つジュエリーコレクションです。
</p>
<p><a href="<?= home_url(); ?>/new/" class="newItemBtn">最新コレクションを見る</a></p>
</div><!-- end newitemRt -->
</div><!-- end container -->
</div><!-- end newitemArea -->
<!-- newitem end -->



<!-- link start -->
<div class="linkArea">
<div class="container clearfix">
<ul class="linkLi clearfix">

<li>
<p class="linkImg"><a href="new/"><img src="img/link_new.jpg" alt="NEW COLLECTION"></a></p>
<h2><a href="new/">NEW COLLECTION</a></h2>
<p>品格と伝統を兼ね備えた美しい<br>
<strong>ニューコレクション</strong></p>
</li>

<li>
<p class="linkImg"><a href="jewelry/"><img src="img/link_fashion.jpg" alt="JEWELRY"></a></p>
<h2><a href="jewelry/">JEWELRY</a></h2>
<p>パリのエッセンスが凝縮された<br>
<strong>ジュエリー</strong></p>
</li>

<li>
<p class="linkImg"><a href="bridal/"><img src="img/link_bridal.jpg" alt="BRIDAL"></a></p>
<h2><a href="bridal/">BRIDAL</a></h2>
<p>永遠の誓いにふさわしいデザイン<br>
<strong>ブライダルリング</strong></p>
</li>

</ul>
</div><!-- end container -->
</div><!-- end linkArea -->
<!-- link end -->


</div>
<!-- ===== main end ===== -->


<?php get_footer(); ?>