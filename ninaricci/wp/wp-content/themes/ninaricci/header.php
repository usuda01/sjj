<?php if (is_page('222')): ?>
<?php header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0, post-check=0, pre-check=0');
header('Pragma: no-cache'); ?>
<?php endif; ?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">

    <title><?php if (is_front_page()): ?><?php bloginfo('name'); ?> - <?php bloginfo('description'); ?>
        <?php elseif (is_category()): ?><?php single_cat_title(); ?><?php if ($paged != 0) {
    echo ' '.$paged.'ページ目';
} ?> ｜ <?php bloginfo('name'); ?>
        <?php elseif (is_search()): ?>SEARCH ｜ <?php bloginfo('name'); ?>
        <?php elseif (is_tag()): ?><?php single_term_title(); ?> ｜ <?php bloginfo('name'); ?>
        <?php else: ?><?php if (function_exists('pageTtl')): ?><?= pageTtl(); ?><?php else: ?><?php the_title(); ?><?php endif; ?>
        ｜ <?php bloginfo('name'); ?><?php endif; ?></title>

    <meta name="viewport" content="width=device-width,user-scalable=yes">
    <meta name="apple-mobile-web-app-title" content="NINA RICCI (ニナリッチ)">

    <?php if (is_front_page()): ?>
    <meta lang="ja" name="keywords" content="結婚指輪,婚約指輪,ニナリッチ,NINARICCI,ダイヤモンド,プラチナ,フランス">
    <meta lang="ja" name="description"
        content="フランスのラグジュアリーブランドNINA RICCI(ニナリッチ)のハイジュエリー・結婚指輪・婚約指輪は「純粋な女性らしさ」と「パリのエレガンス」を詰め込んだスタイリング。洗練されたフレンチモダンの世界をお楽しみください。">
    <?php endif; ?>

    <?php if (is_category('new')): ?>
    <meta lang="ja" name="description"
        content="2021年春夏ジュエリーコレクションは、シンプルな装いに映えるデザインの数々を揃えています。シーズンテーマは【BUBBLE OF WONDER／バブル オブ ワンダー：たくさんの驚きが詰まった泡】。上質な素材、洗練された心地よさ、穏やかな日常を輝かせるジュエリーをご提案します。">
    <?php endif; ?>

    <?php if (is_category('jewelry')): ?>
    <meta lang="ja" name="description" content="フェミニンでスタイリッシュなジュエリーをいきいきと輝く全ての女性へ。">
    <?php endif; ?>

    <?php if (is_category('bridal')): ?>
    <meta lang="ja" name="description"
        content="ニナ リッチの結婚指輪（マリッジリング）・婚約指輪（エンゲージメントリング）のご紹介ページです。「純粋な女性らしさ」と「パリのエレガンス」を詰め込んだスタイリングでシンプルな中に洗練された永遠性を兼ね備えたデザインは自分らしいブライダルシーンを表現できます。">
    <?php endif; ?>

    <?php if (is_category('engagement')): ?>
    <meta lang="ja" name="description"
        content="ニナ リッチの婚約指輪（エンゲージメントリング）のご紹介ページです。シンプルなソリテールリングから華やかなエタニティリングまで様々なリングがご覧いただけます。高品質なダイヤモンドとパリのエッセンスが凝縮された高いデザイン性のエレガントでファッショナブルなリングです。">
    <?php endif; ?>

    <?php if (is_category('wedding')): ?>
    <meta lang="ja" name="description"
        content="ニナ リッチの結婚指輪（マリッジリング）のご紹介ページです。人気のピンクゴールドとプラチナのコンビ、シンプルなプラチナリング、華やかなエタニティリングなど様々な結婚指輪をご紹介。高品質なダイヤモンドとパリのエッセンスが凝縮された高いデザイン性のエレガントでファッショナブルなマリッジリングです。">
    <?php endif; ?>


    <!-- Google Tag Manager -->
    <script>
    (function(w, d, s, l, i) {
        w[l] = w[l] || [];
        w[l].push({
            'gtm.start': new Date().getTime(),
            event: 'gtm.js'
        });
        var f = d.getElementsByTagName(s)[0],
            j = d.createElement(s),
            dl = l != 'dataLayer' ? '&l=' + l : '';
        j.async = true;
        j.src =
            'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
        f.parentNode.insertBefore(j, f);
    })(window, document, 'script', 'dataLayer', 'GTM-MX8THN7');
    </script>
    <!-- End Google Tag Manager -->

    <script type="text/javascript" src="<?= home_url(); ?>/common/js/jquery-3.3.1.min.js"></script>
    <script type="text/javascript" src="<?= home_url(); ?>/common/js/modernizr.custom.js"></script>
    <script type="text/javascript" src="<?= home_url(); ?>/common/jquery.simpleTicker/jquery.simpleTicker.js"></script>
    <script type="text/javascript" src="<?= home_url(); ?>/common/bxslider/jquery.bxslider.js"></script>
    <script type="text/javascript" src="<?= home_url(); ?>/common/bxslider/vendor/jquery.fitvids.js"></script>
    <script type="text/javascript" src="<?= home_url(); ?>/common/slick/slick.js"></script>
    <script type="text/javascript" src="<?= home_url(); ?>/common/js/main.js"></script>
    <script type="text/javascript" src="<?= home_url(); ?>/common/height-line/heightLine.js"></script>
    <link rel="stylesheet" type="text/css" href="<?= home_url(); ?>/common/css/base.css?<?php echo date('YmdHis'); ?>"
        media="all">
    <link rel="stylesheet" type="text/css" href="<?= home_url(); ?>/common/AnimatedHeader/css/component.css"
        media="all">
    <link rel="stylesheet" type="text/css" href="<?= home_url(); ?>/common/jquery.simpleTicker/jquery.simpleTicker.css"
        media="all">
    <link rel="stylesheet" type="text/css" href="<?= home_url(); ?>/common/bxslider/jquery.bxslider.css" media="all">
    <link rel="stylesheet" type="text/css" href="<?= home_url(); ?>/common/slick/slick.css" media="all">
    <link rel="stylesheet" type="text/css" href="<?= home_url(); ?>/common/slick/slick-theme.css" media="all">
    <link rel="stylesheet" type="text/css" href="<?= home_url(); ?>/common/css/base_l.css?<?php echo date('YmdHis'); ?>"
        media="print, only screen and (min-width:1081px)">
    <link rel="stylesheet" type="text/css" href="<?= home_url(); ?>/common/css/base_s.css?<?php echo date('YmdHis'); ?>"
        media="only screen and (max-width:1080px)">
    <link rel="stylesheet" type="text/css" href="<?= home_url(); ?>/common/css/margin.css" media="all">

    <?php if (is_page()): ?>
    <script type="text/javascript" src="https://ajaxzip3.github.io/ajaxzip3.js" charset="UTF-8"></script>
    <?php endif; ?>

    <!--[if lt IE 9]>
<link rel="stylesheet" type="text/css" href="<?= home_url(); ?>/common/css/base_l.css">
<link rel="stylesheet" type="text/css" href="<?= home_url(); ?>/css/index_l.css">
<![endif]-->



    <script>
    <?php
    if (is_page()): ?>
        $(function() {
            $("input[name='zipcode[data][1]']").keyup(function() {
                if ($(this).val() != "") {
                    AjaxZip3.zip2addr('zipcode[data][0]', 'zipcode[data][1]', 'address1', 'address1');
                }
            });
        });
        <?php endif; ?>


    <?php
    if (is_front_page()): ?>
        $(function() {
            $.simpleTicker($("#ticker-slide"), {
                'effectType': 'slide'
            });
        });

    j$ = jQuery;
    var bx_slider;
    j$(function() {
        bx_slider = j$('.bxslider').bxSlider({
            mode: "horizontal",
            speed: 2000,
            pause: 6000,
            video: true,
            auto: true,
            autoHover: false,
            adaptiveHeight: true,
            controls: false,
            <?php
            if ((strpos($_SERVER['HTTP_USER_AGENT'], 'iPhone') === false) && (strpos($_SERVER[
                    'HTTP_USER_AGENT'], 'iPod') === false) && (strpos($_SERVER['HTTP_USER_AGENT'],
                    'Android') === false)): ?>
                touchEnabled : false, //chrome対策 クリックできない
            <?php endif; ?>
            onSliderLoad : function(index) {
                $('.txt00').css('opacity', '100');
            },
            onSlideBefore : function($slideElement, oldIndex, newIndex) {
                $('.txt0' + oldIndex).css('opacity', '0');
                setTimeout(function() {
                    $('.txt0' + newIndex).css('opacity', '100');
                }, 1500);
            }
        });
    });
    <?php endif; ?>


    j$ = jQuery;
    var bx_slider;
    j$(function() {
        bx_slider = j$('.bxslider2').bxSlider({
            mode: "fade",
            speed: 2000,
            pause: 6000,
            slideMargin: 50,
            video: true,
            auto: true,
            autoHover: false,
            adaptiveHeight: true,
            controls: false,
            pager: false,
            <?php
            if ((strpos($_SERVER['HTTP_USER_AGENT'], 'iPhone') === false) && (strpos($_SERVER[
                    'HTTP_USER_AGENT'], 'iPod') === false) && (strpos($_SERVER['HTTP_USER_AGENT'],
                    'Android') === false)): ?>
                touchEnabled : false, //chrome対策 クリックできない
            <?php endif; ?>
            onSliderLoad : function(index) {
                $('.txt00').css('opacity', '100');
            },
            onSlideBefore : function($slideElement, oldIndex, newIndex) {
                $('.txt0' + oldIndex).css('opacity', '0');
                setTimeout(function() {
                    $('.txt0' + newIndex).css('opacity', '100');
                }, 1500);
            }
        });
    });


    <?php
    if (is_single()): ?>
        j$ = jQuery;
    var bx_slider;
    j$(function() {
        bx_slider = j$('.similarLi').bxSlider({
            mode: "horizontal",
            speed: 1400,
            pause: 4400,
            video: true,
            auto: true,
            autoHover: true,
            adaptiveHeight: true,
            controls: false,
            <?php
            if ((strpos($_SERVER['HTTP_USER_AGENT'], 'iPhone') === false) && (strpos($_SERVER[
                    'HTTP_USER_AGENT'], 'iPod') === false) && (strpos($_SERVER['HTTP_USER_AGENT'],
                    'Android') === false)): ?>
                touchEnabled : false, //chrome対策 クリックできない
            <?php endif; ?>
            slideWidth : 295,
            minSlides : 2,
            maxSlides : 4,
            moveSlides: 1
        });
    });
    <?php endif; ?>
    </script>


    <?php if (strpos($_SERVER['REQUEST_URI'], 'shoplist.php') !== false): ?>
    <style>
    .headArea .menuArea>ul>li.shoplistMenu>a:after {
        position: absolute;
        bottom: -11px;
        left: 20%;
        content: '';
        width: 60%;
        height: 3px;
        background-color: #fa8ea3;
        opacity: 1.0;
        transition: all 0.6s;
    }

    @media screen and (-webkit-min-device-pixel-ratio:0) {

        .headArea .menuArea>ul>li.shoplistMenu>a:after {
            bottom: -8px;
        }
    }

    _::-webkit-full-page-media,
    _:future,
    :root .headArea .menuArea>ul>li.shoplistMenu>a:after {
        bottom: -11px;
    }
    </style>
    <?php endif; ?>



    <?php wp_head(); ?>

</head>

<body>
    <a name="pagetop"></a>


    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-MX8THN7" height="0" width="0"
            style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->


    <!-- ===== header start ===== -->

    <div class="headOther">
        <ul class="otherMenu">
            <li class="gMenu"><a href="javascript:void(0);" class="openmenu">NEW COLLECTION</a>
                <ul>
                    <li><a href="<?= home_url(); ?>/new/">NEW COLLECTION TOP</a></li>
                    <?php
  $args = [
    'post_type' => 'post',
    'cat' => 7,
  ];
  $st_query = new WP_Query($args);
?>
                    <?php if ($st_query->have_posts()): ?>
                    <?php while ($st_query->have_posts()) : $st_query->the_post(); ?>
                    <li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
                    <?php endwhile; ?>
                    <?php endif; ?>

                </ul>
            </li>
            <li class="gMenu"><a href="javascript:void(0);" class="openmenu">JEWELRY</a>
                <ul>
                    <li><a href="<?= home_url(); ?>/jewelry/">JEWELRY TOP</a></li>
                    <?php
  $args = [
    'post_type' => 'post',
    'cat' => 6,
  ];
  $st_query = new WP_Query($args);
?>
                    <?php if ($st_query->have_posts()): ?>
                    <?php while ($st_query->have_posts()) : $st_query->the_post(); ?>
                    <li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
                    <?php endwhile; ?>
                    <?php endif; ?>

                </ul>
            </li>
            <li class="gMenu"><a href="javascript:void(0);" class="openmenu">BRIDAL</a>

                    <?php wp_nav_menu([
    'theme_location' => 'innerMenu',
    'container' => '',
    'menu_class' => 'menuArea clearfix',
    'items_wrap' => '<ul>%3$s</ul>', ]);
?>

            </li>
            <li class="gMenu"><a href="<?= home_url(); ?>/brand-story/">BRAND STORY</a></li>
            <li class="gMenu"><a href="<?= home_url(); ?>/shoplist/">SHOP LIST</a></li>
            <li><a href="<?= home_url(); ?>/catalog/">カタログ請求</a></li>
            <li><a href="<?= home_url(); ?>/contact/">お問い合わせ</a></li>
        </ul>
    </div>


    <header>
        <?php if (is_front_page()): ?>
        <div class="headArea clearfix">
            <?php else: ?>
            <div class="headArea clearfix shadow">
                <?php endif; ?>


                <div class="headLogo">
                    <div><a href="<?= home_url(); ?>/"><img src="<?= home_url(); ?>/common/img/logo.svg"
                                alt="NINA RICCI（ニナ リッチ）"></a></div>
                </div><!-- end headLogo -->


                <div class="headRt">

                    <div class="snsArea">
                        <ul class="clearfix">
                            <li class="mgr10"><a href="<?= home_url(); ?>/search/" class="icon-search"></a></li>
                            <li>
                                <div class="toggle">
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                </div>
                            </li>
                        </ul>
                    </div><!-- end snsArea -->

                </div><!-- end headRt -->


                <nav>
                    <?php wp_nav_menu([
    'theme_location' => 'globalmenu',
    'container' => '',
    'menu_class' => 'menuArea clearfix',
    'items_wrap' => '<div class="menuArea clearfix"><ul>%3$s</ul></div>', ]);
?>
                </nav>


            </div><!-- end headArea -->
    </header>
    <!-- ===== header end ===== -->