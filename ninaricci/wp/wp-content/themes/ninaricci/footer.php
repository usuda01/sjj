
<!-- ===== footer start ===== -->
<footer>
<p id="pageTop"><a href="#pagetop"><img src="<?= home_url(); ?>/common/img/ico_pagetop.png" alt="ページトップへ戻る" width="14" height="7"></a></p>


<style>
  .instaCampaign {
    display: none;
  }
  @media screen and (max-width: 580px) {
    .instaCampaign {
      display: block;
      line-height: 0;
    }
    .instaCampaign img {
      max-width: 100%;
    }
  }
</style>
<!-- Instagram投稿キャンペーン -->


<div class="bnNrpreAreaBg">

<ul class="bnSide clearfix">
<li><a href="https://www.sjj.co.jp/ninaricci-prestige/" target="_blank"><div class="logo animate" data-animate="fadeInUp" data-duration="1.5s" data-delay="0.2s"><img src="<?= home_url(); ?>/img/bn_nr_pre_logo.svg" alt="NINA RICCI PRESTIGE"></div><div class="pcView"><img src="<?= home_url(); ?>/img/bn_nr_pre.jpg" alt="NINA RICCI PRESTIGE" class="sd"></div><div class="spView animateSp" data-animate="fadeInUpSp" data-duration="1.5s"><img src="<?= home_url(); ?>/img/bn_nr_pre_sp.jpg" alt="NINA RICCI PRESTIGE" class="sd"></div></a></li>
<li><a href="https://www.39avenuemontaigne.jp/" target="_blank"><div class="logo animate" data-animate="fadeInUp" data-duration="1.5s" data-delay="0.5s"><img src="<?= home_url(); ?>/img/bn_nr_pre_logo_ec_b.svg" alt="NINA RICCI PRESTIGE ONLINE STORE"></div><div class="pcView"><img src="<?= home_url(); ?>/img/bn_nr_pre_ec2504.jpg" alt="NINA RICCI PRESTIGE ONLINE STORE" class="sd"></div><div class="spView animateSp" data-animate="fadeInUpSp" data-duration="1.5s" data-delay="0.2s"><img src="<?= home_url(); ?>/img/bn_nr_pre_ec_sp2504.jpg" alt="NINA RICCI PRESTIGE" class="sd"></div></a></li>
</ul>

</div><!-- end bnNrpreArea -->



<div class="footH1area">
<div class="container"><h1>ハイジュエリー・結婚指輪・婚約指輪のNINA RICCI（ニナ リッチ）</h1></div>
</div>

<div class="footArea">
<div class="container clearfix">


<div class="clearfix">

<div class="footItem">
<h3>New Collection<span></span></h3>

<?php
query_posts(
	array(
	'cat' => 7,
	'showposts' => 5
	)
);
if(have_posts()) :
?>

<ul class="footNewLi">

<?php while (have_posts()) : the_post(); ?>
<li>
<div class="footnewItem">
<a href="<?php the_permalink(); ?>">
<p class="itemImg"><?php the_post_thumbnail(array(600)); ?></p>
<p><?php the_title(); ?></p>
</a>
</div>
</li>
<?php endwhile; ?>

</ul>

<?php endif; ?>
<?php wp_reset_query(); ?>

</div><!-- end footItem -->


<div class="footItem">
<?php dynamic_sidebar( 'footer-widget2' ); ?>
</div><!-- end footItem -->


<div class="footItem">

<h3>Monthly Series Ranking<span></span></h3>

<?php $args = array( 
  'limit' => 4,
  'range' => 'last30days',
  'order_by' => 'views',
  'thumbnail_width' => 120,
  'thumbnail_height' => 68,
  'post_type' => 'post',
  'wpp_start' => '<ul class="footNewLi rankLi">',
  'wpp_end' => '</ul>',
  'stats_views' => 0,
  'post_html' => '<li><div class="footnewItem"><a href="{url}"><p class="itemImg">{thumb_img}</p><p>{text_title}</p></a></div></li>' ); ?>
<?php wpp_get_mostpopular( $args ); ?>


</div><!-- end footItem -->

</div><!-- end clearfix -->


<p class="sjjLink"><a href="https://www.sjj.co.jp/ninaricci-prestige/" target="_blank">すべての品質がクラスアップしたブライダルコレクション NINA RICCI PRESTIGE はこちら 》</a></p>

<div class="footMenu clearfix">

<?php wp_nav_menu( array(
	'theme_location'=>'footermenu', 
	'container'     =>'', 
	'menu_class'    =>'',
	'items_wrap'    =>'<ul class="footMenuLi clearfix">%3$s</ul>'));
?>
<!-- end footMenuLi -->

</div><!-- end footItem -->


<ul class="snsArea">
<li><a href="https://www.facebook.com/ninariccibridal" target="_blank"><img src="/ninaricci/common/img/ico_facebook.svg" width="25" height="25" alt="NINA RICCI Bridal Jewelry facebook"></a></li>
<li><a href="https://www.instagram.com/nina_ricci_bridal_jewelry/" target="_blank"><img src="/ninaricci/common/img/ico_insta.svg" width="25" height="25" alt="NINA RICCI Bridal Jewelry Instagram"></a></li>
</ul>

<p id="copyright">Copyright (C) SJ Jewelry Corporation. All Rights Reserved.</p>


</div><!-- end container -->
</div><!-- end footArea -->
</footer>
<!-- ===== footer end ===== -->



<script src="<?= home_url(); ?>/common/scrolla/jquery.scrolla.min.js"></script>
<link rel="stylesheet" type="text/css" href="<?= home_url(); ?>/common/scrolla/animate.css" media="all">
<script>
$('.animate').scrolla({
	mobile: true,
	once: false
});
$('.animateSp').scrolla({
	mobile: true,
	once: true
});
</script>


<script src="<?= home_url(); ?>/common/AnimatedHeader/js/classie.js"></script>
<script src="<?= home_url(); ?>/common/AnimatedHeader/js/cbpAnimatedHeader.js"></script>


<?php if(!function_exists('pageTtl')): ?>
<?php wp_footer(); ?>
<?php endif; ?>


</body>
</html>