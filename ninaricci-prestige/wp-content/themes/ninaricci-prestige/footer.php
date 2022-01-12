<?php if (is_category('engagement') || is_category('wedding') || is_page('brand-story') || is_page('quality')): ?>
<ul class="pageLink clearfix">
<?php if (!is_category('engagement')): ?><li id="btnEngagement"><a href="<?php echo esc_url(home_url('/')); ?>engagement/"><div class="txt"><p>ENGAGEMENT RING</p><span>婚約指輪</span></div></a></li><?php endif; ?>
<?php if (!is_category('wedding')): ?><li id="btnWedding"><a href="<?php echo esc_url(home_url('/')); ?>wedding/"><div class="txt"><p>WEDDING RING</p><span>結婚指輪</span></div></a></li><?php endif; ?>
<?php if (!is_page('brand-story')): ?><li id="btnStory"><a href="<?php echo esc_url(home_url('/')); ?>brand-story/"><div class="txt"><p>BRAND STORY</p><span>ブランドストーリー</span></div></a></li><?php endif; ?>
<?php if (!is_page('quality')): ?><li id="btnQuality"><a href="<?php echo esc_url(home_url('/')); ?>quality/"><div class="txt"><p>QUALITY</p><span>クオリティ</span></div></a></li><?php endif; ?>
<li id="btnShoplist"><a href="<?php echo esc_url(home_url('/')); ?>shoplist.php"><div class="txt"><p>SHOP LIST</p><span>ショップリスト</span></div></a></li>
</ul>
<?php endif; ?>

<!-- ===== footer start ===== -->
<footer>
<p id="pageTop"><a href="#pagetop"><img src="<?= home_url(); ?>/common/img/ico_pagetop.png" alt="ページトップへ戻る" width="14" height="7"></a></p>


<div class="bnNrpreAreaBg">

<ul class="bnSide clearfix">
<li><a href="https://www.39avenuemontaigne.jp/" target="_blank"><div class="logo animate" data-animate="fadeInUp" data-duration="1.5s" data-delay="0.2s"><img src="<?= home_url(); ?>/img/bn_nr_pre_logo_ec_w.svg" alt="NINA RICCI PRESTIGE ONLINE STORE"></div><div class="pcView"><img src="<?= home_url(); ?>/img/bn_nr_pre_ec.jpg" alt="NINA RICCI PRESTIGE ONLINE STORE" class="sd"></div><div class="spView animateSp" data-animate="fadeInUpSp" data-duration="1.5s"><img src="<?= home_url(); ?>/img/bn_nr_pre_ec_sp.jpg" alt="NINA RICCI PRESTIGE ONLINE STORE" class="sd"></div></a></li>
<li><a href="https://www.sjj.co.jp/ninaricci/" target="_blank"><div class="logo animate" data-animate="fadeInUp" data-duration="1.5s" data-delay="0.5s"><img src="<?= home_url(); ?>/img/bn_nr_logo.svg" alt="NINA RICCI PRESTIGE"></div><div class="pcView"><img src="<?= home_url(); ?>/img/bn_nr.jpg" alt="NINA RICCI" class="sd"></div><div class="spView animateSp" data-animate="fadeInUpSp" data-duration="1.5s" data-delay="0.2s"><img src="<?= home_url(); ?>/img/bn_nr_sp.jpg" alt="NINA RICCI" class="sd"></div></a></li>
</ul>

</div><!-- end bnNrpreArea -->


<p class="footRead">結婚指輪・婚約指輪のNINA RICCI PRESTIGE（ニナ リッチ プレステージ）</p>

<div class="footArea">
<div class="container clearfix">


<p class="sjjLink"><a href="https://www.sjj.co.jp/ninaricci/" target="_blank">洗練されたフレンチモダンの世界 NINA RICCI ジュエリー＆ブライダル はこちら 》</a></p>

<div class="footMenu clearfix">

<?php wp_nav_menu([
    'theme_location' => 'footermenu',
    'container' => '',
    'menu_class' => '',
    'items_wrap' => '<ul class="footMenuLi clearfix">%3$s</ul>', ]);
?>
<!-- end footMenuLi -->

</div><!-- end footItem -->


<ul class="snsArea">
<li><a href="https://www.facebook.com/ninaricciprestige/" target="_blank"><img src="<?php echo esc_url(home_url('/')); ?>common/img/ico_facebook.svg" width="25" height="25" alt="NINA RICCI Bridal Jewelry facebook"></a></li>
<li><a href="https://www.instagram.com/ninaricciprestige_official/" target="_blank"><img src="<?php echo esc_url(home_url('/')); ?>common/img/ico_insta.svg" width="25" height="25" alt="NINA RICCI Bridal Jewelry Instagram"></a></li>
</ul>

<p id="copyright">Copyright (C) SJ Jewelry Corporation. All Rights Reserved.</p>


</div><!-- end container -->
</div><!-- end footArea -->
</footer>
<!-- ===== footer end ===== -->



<script src="<?= home_url(); ?>/common/scrolla/jquery.scrolla.min.js"></script>
<link rel="stylesheet" type="text/css" href="<?= home_url(); ?>/common/scrolla/animate.css" media="all">
<script>
jQuery('.animate').scrolla({
	mobile: true,
	once: false
});
jQuery('.animateSp').scrolla({
	mobile: true,
	once: true
});
</script>


<script src="<?= home_url(); ?>/common/AnimatedHeader/js/classie.js"></script>
<script src="<?= home_url(); ?>/common/AnimatedHeader/js/cbpAnimatedHeader.js"></script>


<?php if (!function_exists('pageTtl')): ?>
<?php wp_footer(); ?>
<?php endif; ?>


</body>
</html>