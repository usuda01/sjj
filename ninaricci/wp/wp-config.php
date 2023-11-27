<?php
/**
 * WordPress の基本設定
 *
 * このファイルは、インストール時に wp-config.php 作成ウィザードが利用します。
 * ウィザードを介さずにこのファイルを "wp-config.php" という名前でコピーして
 * 直接編集して値を入力してもかまいません。
 *
 * このファイルは、以下の設定を含みます。
 *
 * * MySQL 設定
 * * 秘密鍵
 * * データベーステーブル接頭辞
 * * ABSPATH
 *
 * @link http://wpdocs.osdn.jp/wp-config.php_%E3%81%AE%E7%B7%A8%E9%9B%86
 *
 * @package WordPress
 */

// 注意:
// Windows の "メモ帳" でこのファイルを編集しないでください !
// 問題なく使えるテキストエディタ
// (http://wpdocs.osdn.jp/%E7%94%A8%E8%AA%9E%E9%9B%86#.E3.83.86.E3.82.AD.E3.82.B9.E3.83.88.E3.82.A8.E3.83.87.E3.82.A3.E3.82.BF 参照)
// を使用し、必ず UTF-8 の BOM なし (UTF-8N) で保存してください。

// ** MySQL 設定 - この情報はホスティング先から入手してください。 ** //
/** WordPress のためのデータベース名 */
define('DB_NAME', 'w8785455439661_sjj-co-jp02_d57');

/** MySQL データベースのユーザー名 */
define('DB_USER', 'w8785455439661_sjj-co-jp02_u57');

/** MySQL データベースのパスワード */
define('DB_PASSWORD', '?gguLl3_fuuj');

/** MySQL のホスト名 */
define('DB_HOST', '127.0.0.1:3306');

/** データベースのテーブルを作成する際のデータベースの文字セット */
define('DB_CHARSET', 'utf8mb4');

/** データベースの照合順序 (ほとんどの場合変更する必要はありません) */
define('DB_COLLATE', '');

/**#@+
 * 認証用ユニークキー
 *
 * それぞれを異なるユニーク (一意) な文字列に変更してください。
 * {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org の秘密鍵サービス} で自動生成することもできます。
 * 後でいつでも変更して、既存のすべての cookie を無効にできます。これにより、すべてのユーザーを強制的に再ログインさせることになります。
 *
 * @since 2.6.0
 */
define('AUTH_KEY',         'V71|Y#!2~w5xfLMEG>HS*W@uHWENZM!#%hp%3*c}2#6o`,/36Sg$mvln%A!$H#55');
define('SECURE_AUTH_KEY',  ';F+}Oll>etuFxPd&`T$njN er:PMVUKGFhF,)4mI]?e7#f!.DdyEg!beg![Q1+(D');
define('LOGGED_IN_KEY',    'I iwbl8/,v^Zzlm_Ww$PIb$,^l2g7}(zXWA0FpieSVN<uA-X)lA>Q^~yYtVlivX,');
define('NONCE_KEY',        '.;Q<W44GnB:qgQ8x^|@!T7v/PD<W?,prn>{];_ChaJ^+WK}6[y59T]+RV:Yqnue@');
define('AUTH_SALT',        'MFb|ZHC9$6fIOo~XXjq-H_ t4n%-}bezg$4*ZA:++7LERRFM7f*PIo~e3dBUS HE');
define('SECURE_AUTH_SALT', 'fB}tYk)^j^$/}+TBa Dn:#D#;4uHSl)?/JczZxx%GP!Q<]bRE)[<,/r.__RlV:ZO');
define('LOGGED_IN_SALT',   '`|0NT^+:2djM.y1p*%sTp$$At$V^$;Z/H7IW7QQDyI7MU-X.t*~>czw!${=[p|OA');
define('NONCE_SALT',       'gk3`P.(%>oZoh7-P*gGR3YzlJZvvN9$lvL#F&/3tMpccwP.9x*ok%U.DrewQs7/D');

/**#@-*/

/**
 * WordPress データベーステーブルの接頭辞
 *
 * それぞれにユニーク (一意) な接頭辞を与えることで一つのデータベースに複数の WordPress を
 * インストールすることができます。半角英数字と下線のみを使用してください。
 */
$table_prefix  = 'wp_';

/**
 * 開発者へ: WordPress デバッグモード
 *
 * この値を true にすると、開発中に注意 (notice) を表示します。
 * テーマおよびプラグインの開発者には、その開発環境においてこの WP_DEBUG を使用することを強く推奨します。
 *
 * その他のデバッグに利用できる定数については Codex をご覧ください。
 *
 * @link http://wpdocs.osdn.jp/WordPress%E3%81%A7%E3%81%AE%E3%83%87%E3%83%90%E3%83%83%E3%82%B0
 */
define('WP_DEBUG', false);

/* 編集が必要なのはここまでです ! WordPress でブログをお楽しみください。 */

/** Absolute path to the WordPress directory. */
if ( !defined('ABSPATH') )
	define('ABSPATH', dirname(__FILE__) . '/');

/** Sets up WordPress vars and included files. */
require_once(ABSPATH . 'wp-settings.php');
