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
define( 'DB_NAME', 'sjj-co-jp06' );

/** MySQL データベースのユーザー名 */
define( 'DB_USER', 'sjj-co-jp06' );

/** MySQL データベースのパスワード */
define( 'DB_PASSWORD', '3@rHZPOGfTo' );

/** MySQL のホスト名 */
define( 'DB_HOST', '127.0.0.1:3317' );

/** データベースのテーブルを作成する際のデータベースの文字セット */
define( 'DB_CHARSET', 'utf8mb4' );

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
define( 'AUTH_KEY',         'xo/_DO&|Gqs`TK@%r0%qALBA-7u+/~wZo OepwXJ@$*n&Os89cUtX[e -O8Ds?`&' );
define( 'SECURE_AUTH_KEY',  'r9MS$UZh*pGU`ph`.4acw)uM =qz(<DlYVZ/y]mT{L6TRm/Va mhd,Q]+1~y3tDP' );
define( 'LOGGED_IN_KEY',    'i@ o*Fr^9:k,AJX]Rx`/%8Ss*H9JQCPyEZ8<I(8b[G%i|A$uFJ-=@u)]?6Xwkj8<' );
define( 'NONCE_KEY',        'M!gAP6r$MgX-ZHv1[{3^B{a<VgW$R5}zCt@LKH)yLQ$uYL:wS%f*e}T[i 33FJ-a' );
define( 'AUTH_SALT',        'J~hQr7$+wcl|sjF)r<?#;9{D5@-32nSzWsVv`+gX$2KnkcRj1`xr&7}5aN|EGY7[' );
define( 'SECURE_AUTH_SALT', '-Z ctF*)Zbt+,Ru/>xi4(7l%lpyn g@03vUxFk8hqOU3U$4H_mDBvN=x*p/H5X1A' );
define( 'LOGGED_IN_SALT',   'MWYz7.o&K}KaokJwk9`{-m`fe]&LhD1GC+=%|@^D|S;)5I7]==Z3GV-Do2v{iCe>' );
define( 'NONCE_SALT',       'dZuB1?@`y,?w]>dx{lA-Yhrt9* 5Qii?VjX`h}ah_yXGyHyQ=C/N~9Z-hS4NB*?7' );

/**#@-*/

/**
 * WordPress データベーステーブルの接頭辞
 *
 * それぞれにユニーク (一意) な接頭辞を与えることで一つのデータベースに複数の WordPress を
 * インストールすることができます。半角英数字と下線のみを使用してください。
 */
$table_prefix = 'wp_';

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

/* 編集が必要なのはここまでです ! WordPress でのパブリッシングをお楽しみください。 */

/** Absolute path to the WordPress directory. */
if ( !defined('ABSPATH') )
	define('ABSPATH', dirname(__FILE__) . '/');

/** Sets up WordPress vars and included files. */
require_once(ABSPATH . 'wp-settings.php');
