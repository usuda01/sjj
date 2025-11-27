<?php get_header(); ?>

<!-- ===== main start ===== -->
<div class="mainArea clearfix">


<!-- main ph PC -->
<div class="mainphArea pcView">
<ul class="bxslider loop-slider fade" id="bxslider">
<li class="slide"><a href="#newsarea" onclick="smScroll(this); return false;"><div class="bxTxt txt00"><p class="txt"><span style="color:#f58ba4;">NEW</span> COLLECTION<br>2024 SPRING / SUMMER</p><p class="btn">NEWSを見る</p></div><img src="img/main_ph01_1.jpg" alt=""></a></li>
<li class="slide"><a href="<?= home_url(); ?>/bridal/wedding/"><div class="bxTxt txt01"><p class="txt"><span style="color:#f58ba4;">NEW</span><br>WEDDING RING</p><p class="btn">コレクションを見る</p></div><img src="img/main_ph04.jpg" alt=""></a></li>
<li class="slide"><a href="<?= home_url(); ?>/bridal/"><div class="bxTxt txt02"><p class="txt"><!-- <span style="color:#f58ba4;">NEW</span><br> -->BRIDAL COLLECTION</p><p class="btn">コレクションを見る</p></div><img src="img/main_ph01_2.jpg" alt=""></a></li>
<li class="slide"><a href="<?= home_url(); ?>/jewelry/"><div class="bxTxt txt03"><p class="txt">JEWELRY</p><p class="btn">コレクションを見る</p></div><img src="img/main_ph02.jpg" alt=""></a></li>
<li class="slide"><a href="<?= home_url(); ?>/bridal/engagement/"><div class="bxTxt txt04"><p class="txt">ENGAGEMENT RING</p><p class="btn">コレクションを見る</p></div><img src="img/main_ph03.jpg" alt=""></a></li>
</ul>
</div>

<!-- main ph スマホ -->
<div class="mainphArea spView">
<ul class="bxslider loop-slider fade" id="bxslider">
<li class="slide"><a href="#newsarea" onclick="smScroll(this); return false;"><div class="bxTxt txt00"><p class="txt"><span style="color:#f58ba4;">NEW</span> COLLECTION<br>2024 SPRING / SUMMER</p><p class="btn">NEWSを見る</p></div><img src="img/main_ph01_1_sp.jpg" alt=""></a></li>
<li class="slide"><a href="<?= home_url(); ?>/bridal/wedding/"><div class="bxTxt txt01"><p class="txt"><span style="color:#f58ba4;">NEW</span> WEDDING RING</p><p class="btn">コレクションを見る</p></div><img src="img/main_ph04_sp.jpg" alt=""></a></li>
<li class="slide"><a href="<?= home_url(); ?>/bridal/"><div class="bxTxt txt02"><p class="txt"><!-- <span style="color:#f58ba4;">NEW</span>  -->BRIDAL COLLECTION</p><p class="btn">コレクションを見る</p></div><img src="img/main_ph01_2_sp.jpg" alt=""></a></li>
<li class="slide"><a href="<?= home_url(); ?>/jewelry/"><div class="bxTxt txt03"><p class="txt">JEWELRY</p><p class="btn">コレクションを見る</p></div><img src="img/main_ph02_sp.jpg" alt=""></a></li>
<li class="slide"><a href="<?= home_url(); ?>/bridal/engagement/"><div class="bxTxt txt04"><p class="txt">ENGAGEMENT RING</p><p class="btn">コレクションを見る</p></div><img src="img/main_ph03_sp.jpg" alt=""></a></li>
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
<div class="newitemLt"><img src="img/news_ph.jpg" alt="NEW COLLECTION 2021 SPRING／SUMMER"></div><!-- end newitemLt -->

<div class="newitemRt">
<h2>NEW COLLECTION<br>2024 SPRING / SUMMER</h2>
<p class="newitemTxt">
【Magical Poetry,Vibrant Freedom./魔法のような詩、活気あふれる自由】がテーマの今シーズンは、大胆な解放感に満ちた魅惑的な逃避行へと私たちをいざないます。ライラックを基調とした3色のカラーストーンをブーケのように詰め込んだ【 FLEUR FLOUE/フルール フルー：ぼかしの効いた花】。【DIAPHANE/ディアファン：透明】は、クリーンなムードを醸し出すアコヤパールが、ドレスのように花びらをまとうフォルムコンシャスなジュエリー。なめらかなダイヤモンドラインで結ぶ優美なシルエットのリボンモチーフ【 NŒUD ACIDULÉ/ヌー アシドゥレ：エッジの効いたリボン】。きらめく感覚を表現した、自由で好奇心をくすぐられるジュエリーコレクションです。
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