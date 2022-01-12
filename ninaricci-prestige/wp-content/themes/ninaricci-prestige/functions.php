<?php

/* ========== 公開画面 ========== */

// カテゴリ一覧タイトル
add_filter('aioseop_title', 'custom_aioseop_title');
function custom_aioseop_title($title)
{
    if (is_category()) {
        if (is_category('new')) {
            $name = 'ニューコレクション';
        } elseif (is_category('jewelry')) {
            $name = 'ジュエリー';
        } elseif (is_category('bridal')) {
            $name = '結婚指輪・婚約指輪';
        } elseif (is_category('engagement')) {
            $name = '婚約指輪';
        } elseif (is_category('wedding')) {
            $name = '結婚指輪';
        }

        $title = $name.'｜結婚指輪・婚約指輪のジュエリーブランド｜NINA RICCI (ニナ リッチ)';
    }

    return $title;
}

// ヘッダ
remove_action('wp_head', 'wp_generator');
remove_action('wp_head', 'rsd_link');
remove_action('wp_head', 'wlwmanifest_link');

//メニュー挿入
register_nav_menus(
    [
    'globalmenu' => 'グローバルメニュー',
    'footermenu' => 'フッターメニュー',
    ]
);

//<P>自動追加OFF
remove_filter('the_content', 'wpautop');
remove_filter('the_excerpt', 'wpautop');

//記事内画像
function catch_that_image()
{
    global $post, $posts;
    $first_img = '';
    ob_start();
    ob_end_clean();
    $output = preg_match_all('/<img.+src=[\'"]([^\'"]+)[\'"].*>/i', $post->post_content, $matches);
    $first_img = $matches[1][0];

    if (empty($first_img)) {
        $first_img = '/images/default.jpg';
    }

    return $matches;
}

/* ========== 管理画面 ========== */

// アイキャッチ画像
add_theme_support('post-thumbnails');
set_post_thumbnail_size(150, 150, true);

// ビジュアルエディタ用CSS
add_editor_style('editor-style.css');

function custom_editor_settings($initArray)
{
    $initArray['body_class'] = 'editor-area';

    return $initArray;
}

add_filter('tiny_mce_before_init', 'custom_editor_settings');

/* ----- ウィジェットエリア ----- */

// フッターエリアのウィジェット
register_sidebar([
    'id' => 'footer-widget1',
    'name' => __('Footer Area1（フッタ左）'),
    'before_widget' => '<div class="widgetArea %2$s" id="%1$s">',
    'after_widget' => '</div>',
    'before_title' => '<h3>',
    'after_title' => '</h3>',
]);

register_sidebar([
    'id' => 'footer-widget2',
    'name' => __('Footer Area2（フッタ中）'),
    'before_widget' => '<div class="widgetArea %2$s" id="%1$s">',
    'after_widget' => '</div>',
    'before_title' => '<h3>',
    'after_title' => '</h3>',
]);

register_sidebar([
    'id' => 'footer-widget3',
    'name' => __('Footer Area3（フッタ右）'),
    'before_widget' => '<div class="widgetArea %2$s" id="%1$s">',
    'after_widget' => '</div>',
    'before_title' => '<h3>',
    'after_title' => '</h3>',
]);

/* ----- カスタマイザー ----- */

//消費税テキスト
function meta_customizer($wp_customize)
{
    $wp_customize->add_section('meta-info',
    [
    'title' => 'ページ追加情報',
    'priority' => 21,
    'description' => 'ページに追加する情報を設定します。',
    ]
);

    $wp_customize->add_setting('meta-price-val',
    [
    'type' => 'option',
    'default' => '',
    ]
);
    $wp_customize->add_control(new WP_Customize_Control(
    $wp_customize,
    'meta-price-ctr',
        [
        'section' => 'meta-info',
        'settings' => 'meta-price-val',
        'label' => '消費税情報',
        'type' => 'textarea',
        ]
    )
);
}

add_action('customize_register', 'meta_customizer');

/* カスタマイザー用のサニタイズ関数
----------------------------- */

//ラジオボタン
function sanitize_choices($input, $setting)
{
    global $wp_customize;
    $control = $wp_customize->get_control($setting->id);

    if (array_key_exists($input, $control->choices)) {
        return $input;
    } else {
        return $setting->default;
    }
}

/* ----- 投稿画面　カスタムフィールド ----- */

//商品説明
function ins_metaseo()
{
    global $post;
    wp_nonce_field(wp_create_nonce(__FILE__), 'metaseo_nonce');
    echo '<p>
<label for="namejp">商品名(日本語表記)</label><br />
<input type="text" name="namejp" id="namejp" size="60" value="'.htmlspecialchars(get_post_meta($post->ID, 'namejp', true)).'" />
</p>';
}

function add_metaseo()
{
    add_meta_box('works_info', '商品説明', 'ins_metaseo', 'post', 'normal', 'high');
}

function save_metaseo($post_id)
{
    $metaseo_nonce = isset($_POST['metaseo_nonce']) ? $_POST['metaseo_nonce'] : null;
    if (!wp_verify_nonce($metaseo_nonce, wp_create_nonce(__FILE__))) {
        return $post_id;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return $post_id;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return $post_id;
    }

    update_post_meta($post_id, 'namejp', $_POST['namejp']);
}

add_action('admin_menu', 'add_metaseo');
add_action('save_post', 'save_metaseo');

//グローバルメニュー
function description_add_nav_menu($item_output, $item)
{
    return preg_replace('/(<a.*?>[^<]*?)</', '$1'."<span>{$item->description}</span><", $item_output);
}
  add_filter('walker_nav_menu_start_el', 'description_add_nav_menu', 10, 4);
  ?>




<?php
    function my_mail($Mail, $values, $Data)
    {
        $r1 = '';
        $r2 = '';
        $r3 = '';
        $r4 = '';
        $r5 = '';
        $r6 = '';
        $r7 = '';
        $m1 = '';
        $m2 = '';
        $m3 = '';
        $m4 = '';
        $m5 = '';
        $m6 = '';
        $m7 = '';
        $m8 = '';
        $m9 = '';
        $m10 = '';
        $m11 = '';
        $m12 = '';
        $m13 = '';
        $m14 = '';
        $m15 = '';
        $m16 = '';
        $m17 = '';

        $name = $Data->get('name1').' '.$Data->get('name2').' 様'."\r\n";
        $kana = $Data->get('name1').' '.$Data->get('name2').' 様'.' ('.$Data->get('namekana1').' '.$Data->get('namekana2').' 様)'."\r\n";
        $br = ''."\r\n";
        $line = '-----------------------------'."\r\n";
        $text = 'この度は、NINA RICCI PRESTIGEのサンプルリング貸し出しサービスをご利用いただきまして、誠にありがとうございます。'."\r\n";
        $text2 = '下記の内容にて、お申し込みを承りました。発送が完了しましたら改めてメールにてご報告させていただきますので、今しばらくお待ちくださいませ。'."\r\n";
        $text3 = '通常、お申込みから3日以内に発送いたします。サンプルの在庫状況や注文が集中する大型連休、天災交通事情などによってお待ちいただく場合がございます。'."\r\n";
        $text4 = '・貸し出し期間は、到着日から14日間です。'."\r\n";
        $text5 = '・長期間返却いただけない場合、またはご連絡をいただけない場合、サンプルリング、リングゲージ、サイズ棒の実費代金を請求いたします。'."\r\n";
        $text6 = '・返却期限を過ぎて一定期間返却されない場合、弊社よりご連絡を差し上げる場合がございます。予めご了承ください。'."\r\n";
        $text7 = '・試着したままの外出や入浴などはお控えください。'."\r\n";
        $text8 = 'その他ご不明点やご相談等ございましたら、お問い合わせフォームまたはお問合せフォームに記載のお電話にてご連絡くださいませ。https://www.sjj.co.jp/ninaricci-prestige/contact/'."\r\n";
        $text9 = '※本メールは送信専用です。ご返信いただいてもお答えできませんのでご了承ください。※このご注文にお心当たりがない場合は至急ご連絡をお願いいたします'."\r\n";
        $text10 = 'エスジェイジュエリー株式会社'."\r\n";
        $text11 = 'NINA RICCI PRESTIGE'."\r\n";
        $text12 = '電話でのお問い合わせ'."\r\n";
        $text13 = '03-3847-9903(10：00～15：00)'."\r\n";
        $text14 = '月～金　※土日祝祭日を除く'."\r\n";
        $tl1 = '◆お届けについて'."\r\n";
        $tl2 = '◆ご注意事項'."\r\n";
        $tl3 = '◆お問い合わせ先'."\r\n";
        $adtag = 'ご住所'."\r\n";
        $addr = '〒'.$Data->get('zipcode')."\r\n";
        $addr1 = $Data->get('address1')."\r\n";
        $addr2 = $Data->get('address2')."\r\n";
        $ringtag = '[ご希望の指輪]'."\r\n";
        $gaugetag = '[リングゲージ、サイズ棒]'."\r\n";
        $nametag = '[お客様情報]'."\r\n";
        $rent = $Data->get('rent')."\r\n";
        $mail = $Data->get('mail')."\r\n";
        $sex = $Data->get('sex')."\r\n";

        if (($Data->get('tel'))) {
            $tel = $Data->get('tel')."\r\n";
        }

        if (($Data->get('r1'))) {
            $r1 = $Data->get('r1')."\r\n";
        }
        if (($Data->get('r2'))) {
            $r2 = $Data->get('r2')."\r\n";
        }
        if (($Data->get('r3'))) {
            $r3 = $Data->get('r3')."\r\n";
        }
        if (($Data->get('r4'))) {
            $r4 = $Data->get('r4')."\r\n";
        }
        if (($Data->get('r5'))) {
            $r5 = $Data->get('r5')."\r\n";
        }
        if (($Data->get('r6'))) {
            $r6 = $Data->get('r6')."\r\n";
        }
        if (($Data->get('r7'))) {
            $r7 = $Data->get('r7')."\r\n";
        }
        if (($Data->get('m1'))) {
            $m1 = $Data->get('m1')."\r\n";
        }
        if (($Data->get('m2'))) {
            $m2 = $Data->get('m2')."\r\n";
        }
        if (($Data->get('m3'))) {
            $m3 = $Data->get('m3')."\r\n";
        }
        if (($Data->get('m4'))) {
            $m4 = $Data->get('m4')."\r\n";
        }
        if (($Data->get('m5'))) {
            $m5 = $Data->get('m5')."\r\n";
        }
        if (($Data->get('m6'))) {
            $m6 = $Data->get('m6')."\r\n";
        }
        if (($Data->get('m7'))) {
            $m7 = $Data->get('m7')."\r\n";
        }
        if (($Data->get('m8'))) {
            $m8 = $Data->get('m8')."\r\n";
        }
        if (($Data->get('m9'))) {
            $m9 = $Data->get('m9')."\r\n";
        }
        if (($Data->get('m10'))) {
            $m10 = $Data->get('m10')."\r\n";
        }
        if (($Data->get('m11'))) {
            $m11 = $Data->get('m11')."\r\n";
        }
        if (($Data->get('m12'))) {
            $m12 = $Data->get('m12')."\r\n";
        }
        if (($Data->get('m13'))) {
            $m13 = $Data->get('m13')."\r\n";
        }
        if (($Data->get('m14'))) {
            $m14 = $Data->get('m14')."\r\n";
        }
        if (($Data->get('m15'))) {
            $m15 = $Data->get('m15')."\r\n";
        }
        if (($Data->get('m16'))) {
            $m16 = $Data->get('m16')."\r\n";
        }
        if (($Data->get('m17'))) {
            $m17 = $Data->get('m17')."\r\n";
        }

        $Mail->body = $name.$br.$text.$br.$text2.$br.$ringtag.$r1.$r2.$r3.$r4.$r5.$r6.$r7.$m1.$m2.$m3.$m4.$m5.$m6.$m7.$m8.$m9.$m10.$m11.$m12.$m13.$m14.$m15.$m16.$m17.$br.$gaugetag.$rent.$br.$nametag.$kana.$mail.$sex.$addr.$addr1.$addr2.$tel.$br.$line.$tl1.$line.$text3.$br.$line.$tl2.$line.$text4.$text5.$text6.$text7.$br.$line.$tl3.$line.$text8.$br.$text9.$br.$line.$text10.$text11.$br.$text12.$text13;

        return $Mail;
    }
        add_filter('mwform_auto_mail_mw-wp-form-603', 'my_mail', 10, 3);
        add_filter('mwform_admin_mail_mw-wp-form-603', 'my_mail', 10, 3);
?>