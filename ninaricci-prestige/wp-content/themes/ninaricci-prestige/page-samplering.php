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

    <?php elseif (is_page(['samplering', 'samplering-confirm', 'samplering-thanks'])) : ?>

    <h1 class="listTtl"><?php the_title(); ?></h1>
    <p class="ttlnameJp">サンプルリング</p>

    <?php else: ?>

    <h1 class="listTtl line"><?php the_title(); ?></h1>

    <?php endif; ?>


    <div class="error_text">
        <p class="error_text_btn">
            <span>入力内容に不備があります。<br>こちらをクリック。</span>
        </p>
    </div>
    <div class="container pdt45 pdb20 quality">
        <div class="otherItem clearfix">
            <div class="top_wrap">
                <div class="top_text">
                    <p>NINA RICCI PRESTIGEでは、ブライダルリング（結婚指輪・婚約指輪）のサンプルをお貸出ししております。デザインや着け心地を、ご自宅でくつろぎながらじっくりお試しください。</p>
                </div>
                <div class="top_img">
                    <img src="<?php echo esc_url(home_url('/')); ?>/img/samplering/main.jpg" alt="main" width="284"
                        height="160" class="sp">
                    <img src="<?php echo esc_url(home_url('/')); ?>/img/samplering/main_pc.jpg" alt="main" width="940"
                        height="285" class="pc">
                </div>
            </div>

            <div class="step_wrap">
                <div class="step_title">
                    <h2>
                        ご利用の流れ 3 STEP
                    </h2>
                </div>
                <div class="step_box">
                    <div class="step_label">
                        <span class="en">
                            STEP1
                        </span>
                    </div>
                    <div class="step_box_tl">
                        <h3>
                            デザインを選んで申し込む
                        </h3>
                    </div>
                    <div class="step_box_p">
                        <p>
                            NINA RICCI PRESTIGEでは、ブライダルリング（結婚指輪・婚約指輪）のサンプルをお貸出ししております。下記のお申し込みフォームよりお申し込みください。
                        </p>
                    </div>
                    <div class="triangle">
                    </div>
                </div>
                <div class="step_box">
                    <div class="step_label">
                        <span class="en">
                            STEP2
                        </span>
                    </div>
                    <div class="step_box_tl">
                        <h3>
                            自宅で試着する
                        </h3>
                    </div>
                    <div class="step_box_p">
                        <p>
                            ご指定の宛先へ無料でお届けいたします。お受け取りから2週間、デザインや着け心地をお確かめください。
                        </p>
                        <p>
                            ＊サンプルリングの素材はシルバー製、ダイヤモンドの代わりにキュービックジルコニアを使用しております。そのため実物のリングより重量はやや軽く感じられます。また、細部において実際の商品と爪の形状などが異なる場合がございます。
                        </p>
                    </div>
                    <div class="triangle">
                    </div>
                </div>
                <div class="step_box last">
                    <div class="step_label">
                        <span class="en">
                            STEP3
                        </span>
                    </div>
                    <div class="step_box_tl">
                        <h3>
                            サンプルリングを返却する
                        </h3>
                    </div>
                    <div class="step_box_p">
                        <p>
                            お届けしたボックスにサンプルリングを入れて、同封する発送伝票を箱の表面に貼ってご返送ください。
                        </p>
                    </div>
                </div>
            </div>

            <div class="ringsize">
                
                <div class="ringsize_img">
                    <img src="<?php echo esc_url(home_url('/')); ?>/img/samplering/ringsize.jpg" alt="ringsize"
                        width="284" height="160">
                </div>
                
                <div class="ringsize_wrap">
                    <div class="ringsize_title">
                        <h2 class="ringsize_h2">
                            リングゲージ、サイズ棒
                        </h2>
                    </div>
                    <div class="ringsize_text">
                        <p>
                            指のサイズを測るリングゲージ、お手持ちのリングのサイズを測るサイズ棒も同時にお貸し出しいたします。※サイズゲージ・サイズ棒のみのレンタルは承っておりません。
                        </p>
                    </div>
                </div>
            </div>

            <div class="caution">
                <div class="container">
                    <div class="otherItem clearfix caution_pc_wrap">
                        <div class="caution_title">
                            <h2 class="caution_h2">
                                ご注意事項
                            </h2>
                        </div>
                        <div class="caution_wrap">
                            <ul>
                                <li class="caution_h">
                                    <h3>サービスについて</h3>
                                </li>
                                <li class="caution_item">
                                    <p>サンプルリングはご注文～ご返送まですべて無料でご利用いただけるサービスです。サービスのご利用に伴う商品の購入義務はございません。</p>
                                </li>
                                <li class="caution_item">
                                    <p>一度にお申し込みできる指輪は、結婚指輪・婚約指輪問わず6本までといたします。</p>
                                </li>
                                <li class="caution_item">
                                    <p>サイズゲージ・サイズ棒のみのレンタルは承っておりません。</p>
                                </li>
                            </ul>
                        </div>
                        <div class="caution_wrap">
                            <ul>
                                <li class="caution_h">
                                    <h3>サンプルリングについて</h3>
                                </li>
                                <li class="caution_item">
                                    <p>サンプルリングのサイズはダイヤ付きデザインは11号のみ、ダイヤなしデザインは11号と16号のご用意となります。</p>
                                </li>
                                <li class="caution_item">
                                    <p>サンプルリングの素材はシルバー製、ダイヤモンドの代わりにキュービックジルコニアを使用しており、実際のリングの素材とは異なります。そのため実物のリングより重量はやや軽く感じられます。また、細部において実際の商品と爪の形状などが異なる場合がございます。
                                    </p>
                                </li>
                                <li class="caution_item">
                                    <p>試着したままの外出や入浴などはお控えください。</p>
                                </li>
                            </ul>
                        </div>
                        <div class="caution_wrap">
                            <ul>
                                <li class="caution_h">
                                    <h3>貸し出し期間について</h3>
                                </li>
                                <li class="caution_item">
                                    <p>貸し出し期間は、到着日から14日間です。</p>
                                </li>
                                <li class="caution_item">
                                    <p> 長期間返却いただけない場合、またはご連絡をいただけない場合、サンプルリング、リングゲージ、サイズ棒の実費代金を請求いたします。</p>
                                </li>
                                <li class="caution_item">
                                    <p> 返却期限を過ぎて一定期間返却されない場合、弊社よりご連絡を差し上げる場合がございます。予めご了承ください。</p>
                                </li>
                            </ul>
                        </div>
                        <div class="caution_wrap last">
                            <ul>
                                <li class="caution_h">
                                    <h3>お届けについて</h3>
                                </li>
                                <li class="caution_item">
                                    <p>送料は往復とも弊社にて負担いたします。</p>
                                </li>
                                <li class="caution_item">
                                    <p>通常、お申込みから3日以内に発送いたします。サンプルの在庫状況や注文が集中する大型連休、天災・交通事情などによってお待ちいただく場合がございます。</p>
                                </li>
                                <li class="caution_item">
                                    <p>勤務先への配送をご希望される場合には「部署名」「お受取人名」などを詳しくご記入ください。</p>
                                </li>
                                <li class="caution_item">
                                    <p>配送先は、日本国内に限らせていただきます。</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form_top">
                <div class="form_top_title">
                    <h2 class="form_top_h2">
                        サンプルリング<br class="br_pc">
                        お申し込みフォーム
                    </h2>
                </div>
                <div class="form_top_label">
                    <div class="container">
                        <div class="otherItem clearfix">
                            <h3 class="form_top_h3">
                                1.ご希望の指輪をお選びください
                            </h3>
                        </div>
                    </div>
                </div>
                <div class="form_top_inner">
                    <p>
                        婚約指輪・結婚指輪合わせて一度に6本までお申し込み可能です。サイズはダイヤ付きデザインは11号のみ、ダイヤなしデザインは11号と16号のご用意となります。
                    </p>
                </div>
                <div class="form_top_label select">
                    <div class="container">
                        <div class="otherItem clearfix">
                            <h3 class="form_top_h3 select" id="howmany">
                                <!-- 3/6本選択中 -->
                            </h3>
                        </div>
                    </div>
                </div>
                <!-- ここからフォーム -->

                <!-- ここまでフォーム -->

                <?php the_content(); ?>
            </div>
        </div>
    </div>
</div>

<?php endwhile; ?>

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