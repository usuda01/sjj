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
    'innerMenu' => 'SPブライダルメニュー（inner）',
    ]
);

function my_nav_menu_class($classes, $item)
{
    // 管理画面からメニューにclassを設定した場合
    if ($classes[0]) {
        // 管理画面から設定したclass以外を削除
        array_splice($classes, 1);
    } else {
        // 上記以外の場合は、すべてのclassを削除
        $classes = [];
    }

    // 現在のページのliタグの場合
    if ($item->current == true) {
        // classの値にcurrentを付与
        $classes[] = 'current';
    }

    return $classes;
}
add_filter('nav_menu_css_class', 'my_nav_menu_class', 10, 2);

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

//トップページお知らせ
function topnews_customizer($wp_customize)
{
    $wp_customize->add_section('top-news',
    [
    'title' => 'トップページお知らせ',
    'priority' => 21,
    'description' => 'トップページのお知らせに表示する情報を設定します。',
    ]
);

    $wp_customize->add_setting('top-news1-val',
    [
    'type' => 'option',
    'default' => '',
    ]
);
    $wp_customize->add_control(new WP_Customize_Control(
    $wp_customize,
    'top-news1-ctr',
        [
        'section' => 'top-news',
        'settings' => 'top-news1-val',
        'label' => 'お知らせ1',
        ]
    )
);

    $wp_customize->add_setting('top-news2-val',
    [
    'type' => 'option',
    'default' => '',
    ]
);
    $wp_customize->add_control(new WP_Customize_Control(
    $wp_customize,
    'top-news2-ctr',
        [
        'section' => 'top-news',
        'settings' => 'top-news2-val',
        'label' => 'お知らせ2',
        ]
    )
);

    $wp_customize->add_setting('top-news3-val',
    [
    'type' => 'option',
    'default' => '',
    ]
);
    $wp_customize->add_control(new WP_Customize_Control(
    $wp_customize,
    'top-news3-ctr',
        [
        'section' => 'top-news',
        'settings' => 'top-news3-val',
        'label' => 'お知らせ3',
        ]
    )
);

    $wp_customize->add_setting('top-news4-val',
    [
    'type' => 'option',
    'default' => '',
    ]
);
    $wp_customize->add_control(new WP_Customize_Control(
    $wp_customize,
    'top-news4-ctr',
        [
        'section' => 'top-news',
        'settings' => 'top-news4-val',
        'label' => 'お知らせ4',
        ]
    )
);

    $wp_customize->add_setting('top-news5-val',
    [
    'type' => 'option',
    'default' => '',
    ]
);
    $wp_customize->add_control(new WP_Customize_Control(
    $wp_customize,
    'top-news5-ctr',
        [
        'section' => 'top-news',
        'settings' => 'top-news5-val',
        'label' => 'お知らせ5',
        ]
    )
);
}

add_action('customize_register', 'topnews_customizer');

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

// グローバルメニュー

function prefix_nav_description($item_output, $item, $depth, $args)
{
    if (!empty($item->description)) {
        $item_output = str_replace('">'.$args->link_before.$item->title, '">'.$args->link_before.$item->title.'<span class="menu-item-description">'.$item->description.'</span>', $item_output);
    }

    return $item_output;
}
function my_css_attributes_filter($var)
{
    return is_array($var) ? array_intersect($var, ['current-menu-item']) : '';
}
   add_filter('walker_nav_menu_start_el', 'prefix_nav_description', 10, 4);

   function gettmplurl($atts, $content = null)
   {
       return esc_url(home_url('/'));
   }
    add_shortcode('tmplurl', 'gettmplurl');
