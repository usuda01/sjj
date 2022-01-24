<?php require_once( $_SERVER['DOCUMENT_ROOT'] . '/ninaricci-prestige/wp-load.php' ); ?>
<?php

require($_SERVER['DOCUMENT_ROOT'] . "/_program_pre/config.php");


//GETを確認
if(preg_match("/^[a-zA-Z0-9]+$/", $_GET['shopid']) != 0 && $_GET['shopid'] != ""){
	$shopid = $_GET['shopid'];
}


//データベースにアクセス
$con = mysqli_connect($sv, $dbuser, $dbpass, $dbname) or die("接続エラー");

//データの取得
$result = mysqli_query($con, "SELECT * FROM " . $db1 . " WHERE id=" . $shopid);

while($db_array = mysqli_fetch_array($result, MYSQLI_ASSOC)){

$shopname = $db_array['shopname'];

function pageTtl() {
	global $shopname;
	echo $shopname;

	$pageTitle = $db_array['shopname'];
	return $pageTitle;
}


header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

?>
<?php get_header(); ?>

<!-- ===== main start ===== -->
<div class="mainArea clearfix shoplist">



<!-- title start -->

<p class="listTtl">SHOP LIST</p>
<p class="ttlnameJp">ショップリスト</p>



<!-- 検索エリア start -->
<div class="container pdt45 pdb20" id="detail">
<div class="otherItem clearfix">



<?php for($i=0; $i< count($areaArr); $i++){ ?>
<?php if($areaArr[$i][0] == $db_array['city']){ ?>

<h2><?= $areaArr[$i][1] ?></h2>

<?php } ?>
<?php } ?>


<div class="shopDetail">
<h3><?= $db_array['shopname'] ?></h3>
<p class="data">
住所: <?= $db_array['pref'] ?> <?= $db_array['address1'] ?> <?= $db_array['address2'] ?><br>
営業時間: <?= $db_array['citykana'] ?><br>
TEL：<?= $db_array['tel'] ?><br>
</p>
<p><img src="<?= $db_array['note2'] ?>" alt="<?= $db_array['shopname'] ?>"></p>

<?php if ($db_array['reserve_url']): ?>
    <div class="reserveUrl"><a href="<?= $db_array['reserve_url'] ?>" target="_blank">来店予約する</a></div>
<?php endif; ?>

<div class="shopMap"><iframe src="<?= $db_array['note3'] ?>" width="100%" height="350" frameborder="0" style="border:0" allowfullscreen></iframe></div>

</div>


<?php

}

//データベースを閉じる
mysqli_close($con);

?>


</div>
</div>


<div class="container">
<div class="otherItem clearfix shopdetail">
<a href="shoplist.php" class="tolistBtn">ショップリストTOP</a>
</div>
</div>


<!-- パン屑 start -->
<ul class="breadList clearfix">
<li><a href="<?= home_url(); ?>">HOME</a>&nbsp;&gt;&nbsp;<a href="shoplist.php">SHOP LIST</a>&nbsp;&gt;&nbsp;<?= $shopname; ?></li>
</ul>
<!-- パン屑 end -->


</div>
<!-- ===== main end ===== -->


<?php get_footer(); ?>
