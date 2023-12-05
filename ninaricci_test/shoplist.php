<?php require_once( $_SERVER['DOCUMENT_ROOT'] . '/ninaricci/wp/wp-load.php' ); ?>
<?php

require($_SERVER['DOCUMENT_ROOT'] . "/_program/config.php");

//GETを確認
if(preg_match("/^[a-zA-Z0-9]+$/", $_GET['second']) != 0 && $_GET['second'] != ""){
	$second = $_GET['second'];
}
if(preg_match("/^[a-zA-Z0-9]+$/", $_GET['prefRef']) != 0 && $_GET['prefRef'] != ""){
	$prefRef = $_GET['prefRef'];
}
if($_GET['city'] != ""){
	$city = $_GET['city'];
}
if(preg_match("/^[a-zA-Z0-9]+$/", $_GET['kind']) != 0 && $_GET['kind'] != ""){
	$kind = $_GET['kind'];
}
if(preg_match("/^[a-zA-Z0-9]+$/", $_GET['area']) != 0 && $_GET['area'] != ""){
	$area = $_GET['area'];
}
if($_GET['word'] != ""){
	$word = htmlspecialchars($_GET['word']);
}

//クエリを確認
$_SESSION["querySt"] = $_SERVER['QUERY_STRING'];



if($second == "on"){

	/* ----- 絞り込み ----- */
	$comm = "";
	$first = "off";


	//取扱い
	if($kind){
		$kind = htmlspecialchars($_GET["kind"]);

		if($first == "off"){ $comm .= " WHERE ("; }
		if($first == "on"){ $comm .= " AND "; }

		$comm .= mb_strtolower($kind_view[$kind-1][0]) . "=1";

		$kindCk[$i] = "on";
		$first = "on";
	}
	if($first == "on"){ $comm .= ")"; }


	//都道府県
	if($prefRef){
		$prefRef = htmlspecialchars($_GET["prefRef"]);

		if($first == "off"){ $comm .= " WHERE"; }
		if($first == "on"){ $comm .= " AND ( "; }else{ $comm .= " ("; }

		if($area == 1){
			$comm .= "pref LIKE '%" . $prefCountry_view[$_GET["prefRef"]] . "%')";
		}else{
			$comm .= "pref LIKE '%" . $prefOver_view[$_GET["prefRef"]] . "%')";
		}

		$first = "on";
	}

	//市区町村
	if($city){
		$city = htmlspecialchars($_GET["city"]);

		if($first == "off"){ $comm .= " WHERE"; }
		if($first == "on"){ $comm .= " AND ( "; }else{ $comm .= " ("; }

		if($area == 1){
			$comm .= "city LIKE '%" . $city . "%')";
		}else{
			$comm .= "city LIKE '%" . $city . "%')";
		}

		$first = "on";
	}


	//フリーワード
	if($word){
		$word = mb_ereg_replace("　"," ",$word);
		$wordArr = explode(" ", $word);

		if($wordArr){
			if($first == "off"){ $comm .= " WHERE"; }
			if($first == "on"){ $comm .= " AND ( "; }else{ $comm .= " ("; }

			for($i=0; $i<count($wordArr); $i++){
				if($i > 0){ $comm .= " AND ( "; }
				$comm .= "manage LIKE '%" . $wordArr[$i] . "%' OR shopname LIKE '%" . $wordArr[$i] . "%' OR pref LIKE '%" . $wordArr[$i] . "%' OR address1 LIKE '%" . $wordArr[$i] . "%' OR address2 LIKE '%" . $wordArr[$i] . "%' OR tel LIKE '%" . $wordArr[$i] . "%')";
			}

			$first = "on";
		}
	}

	//日本(0) or 海外(1) および公開中
	if($area == 1){
		if($first == "off"){ $comm .= " WHERE"; }
		if($first == "on"){ $comm .= " AND ( "; }else{ $comm .= " ("; }
		$commArea = "pref LIKE '%台湾%') AND viewstatus=1";
		$comm .= $commArea;
		$first = "on";
	}else{
		if($first == "off"){ $comm .= " WHERE"; }
		if($first == "on"){ $comm .= " AND ( "; }else{ $comm .= " ("; }
		$commArea = "pref NOT LIKE '%台湾%') AND viewstatus=1";
		$comm .= $commArea;
		$first = "on";
	}



	//データベースにアクセス
	$con = mysqli_connect($sv, $dbuser, $dbpass, $dbname) or die("接続エラー");
	//mysqli_select_db($dbname) or die("接続エラー");

	//データの件数
	$count = mysqli_query($con, "SELECT id FROM " . $db1 . " WHERE (" . $commArea);
	$countAll = mysqli_num_rows($count);

	//データの取得
	$pageNum = htmlspecialchars($_GET['page']);
	if($pageNum == "" || $pageNum == 0){
		$pageNum = 1;
	}

	$result = mysqli_query($con, "SELECT * FROM " . $db1 . "" . $comm . " ORDER BY ordernum LIMIT " . ($pageNum - 1) * $viewVal . ", " . $viewVal);

	//ヒット店数
	$resultNum = mysqli_query($con, "SELECT id FROM " . $db1 . "" . $comm);
	$shopNum = mysqli_num_rows($resultNum);

}


function pageTtl() {

	global $area;

	if($area == 1){
		$pageTitle = "SHOP LIST (OVERSEAS)";
	}else{
		$pageTitle = "国内 SHOP LIST";
	}

	return $pageTitle;
}


header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

?>
<?php get_header(); ?>

<!-- ===== main start ===== -->
<div class="mainArea clearfix grayBg">



<!-- title start -->

<p class="listTtl">SHOP LIST</p>
<h1 class="listTtl detail"><?php if($area == 1): ?>OVERSEAS<?php else: ?>国　内<?php endif; ?></h1>



<!-- 検索エリア start -->
<div class="container pdt45 pdb20">
<div class="otherItem clearfix">




<script>

function cityChg(NO){

	var prefData = [];

<?php

if($second != "on"){
	//データベースにアクセス
	$con = mysqli_connect($sv, $dbuser, $dbpass, $dbname) or die("接続エラー");
	//mysqli_select_db($dbname) or die("接続エラー");
}


for($i=1; $i<count($prefOver_view); $i++){
	$selresult = mysqli_query($con, "SELECT city FROM " . $db1 . " WHERE pref='" . $prefOver_view[$i] . "' ORDER BY citykana");
	$selrow = mysqli_num_rows($selresult);

	if($selrow != 0){
		$j = 0;
		while($db_array = mysqli_fetch_array($selresult, MYSQLI_ASSOC)){
			$prefData[$i][$j] = $db_array['city'];
			$j++;
		}

		$unique = array_unique($prefData[$i]);
		$alignedUnique = array_values($unique);
		$prefData[$i] = "";
		$prefData[$i] = $alignedUnique;

		echo "\n" . "	prefData[" . $i . "] = [];" . "\n";

		for($k=0; $k<count($alignedUnique); $k++){

			echo "	prefData[" . $i . "][" . $k . "] = '" . $alignedUnique[$k] . "';" . "\n";
		}
	}
}

?>


	num = NO.value;
	
	var city = document.getElementsByName("city");
		<?php if($area == 1): /* 海外 */ ?>
			city[0].innerHTML = '<option value="0">Select Area</option>';
		<?php else: /* 国内 */ ?>
			city[0].innerHTML = '<option value="0">市区町村を選択</option>';
		<?php endif; ?>
	for (var i=0; i<prefData[num].length; i++) {
		var option_add = document.createElement("option");
		option_add.setAttribute("value", prefData[num][i]);
		option_add.innerHTML = prefData[num][i];
		city[0].appendChild(option_add);
	}

}

</script>




<div class="shopLtArea">
<form name="searchForm" action='shoplist.php' method='GET'>
<input type="hidden" name="second" value="on">
<input type="hidden" name="area" value="<?= $area ?>">



<?php if($area == 1): /* 海外 */ ?>


<select  name="prefRef" class="listSel jp" onchange="cityChg(this)">
<option value="0">Select Country</option>
<?php
for($i=1; $i<count($prefCountry_view); $i++){
	$ckSt = "";
	if($prefRef == ($i + 47)){ $ckSt = ' selected'; }
	echo '<option value="' . ($i + 47) . '"' . $ckSt . '>' . $prefCountry_view[$i] . '</option>';
}
?>
</select>

<select name="city" id="city" class="listSel jp">
<option value="0">Select Area</option>
<?php
if($prefRef){
	for($i=0; $i<count($prefData[$prefRef]); $i++){
		$ckSt = "";
		if($city == $prefData[$prefRef][$i]){ $ckSt = ' selected'; }
		echo '<option value="' . $prefData[$prefRef][$i] . '"' . $ckSt . '>' . $prefData[$prefRef][$i] . '</option>';
	}
}
?>
</select>

<select name="kind" class="listSel jp">
<option value="0">Select Category</option>
<?php
for($i=1; $i<=count($kind_view); $i++){
	$ckSt = "";
	if($kind == $i){ $ckSt = ' selected'; }
	echo '<option value="' . $i . '"' . $ckSt . '>' . $kind_view[$i-1][2] . '</option>';
}
?>
</select>


<p class="pdt20 pb20"><input type="text" name="word" placeholder="Search shops by keyword" class="keyBox" value="<?= $word ?>"></p>
<p class="pdt50"><input type="submit" value="Search Shops" class="smtBtn" /></p>


<?php else: /* 国内 */ ?>


<select  name="prefRef" class="listSel jp" onchange="cityChg(this)">
<option value="0">都道府県を選択</option>
<?php
for($i=1; $i<count($pref_view); $i++){
	$ckSt = "";
	if($prefRef == $i){ $ckSt = ' selected'; }
	echo '<option value="' . $i . '"' . $ckSt . '>' . $pref_view[$i] . '</option>';
}
?>
</select>

<select name="city" id="city" class="listSel jp">
<option value="0">市区町村を選択</option>
<?php
if($prefRef){
	for($i=0; $i<count($prefData[$prefRef]); $i++){
		$ckSt = "";
		if($city == $prefData[$prefRef][$i]){ $ckSt = ' selected'; }
		echo '<option value="' . $prefData[$prefRef][$i] . '"' . $ckSt . '>' . $prefData[$prefRef][$i] . '</option>';
	}
}
?>
</select>

<select name="kind" class="listSel jp">
<option value="0">カテゴリーを選択</option>
<?php
for($i=1; $i<=count($kind_view); $i++){
	$ckSt = "";
	if($kind == $i){ $ckSt = ' selected'; }
	echo '<option value="' . $i . '"' . $ckSt . '>' . $kind_view[$i-1][1] . '</option>';
}
?>
</select>


<p class="pdt20 pb20"><input type="text" name="word" placeholder="キーワードでショップを検索" class="keyBox" value="<?= $word ?>"></p>
<p class="pdt50"><input type="submit" value="ショップを検索" class="smtBtn" /></p>


<?php endif; ?>



</form>
</div>
<!-- 検索エリア end -->



<?php if($shopNum > 0): ?>


<!-- ページング start -->
<p class="pager">

<?php
$pageAll = ceil($shopNum / $viewVal);
$pageNum = htmlspecialchars($_GET['page']);
if($pageNum == "" || $pageNum == 0){
	$pageNum = 1;
}

if(strpos($_SESSION["querySt"],'page') !== false){
	$queryArr = explode("&", $_SESSION["querySt"]);
	$delPage = array_shift($queryArr);
	$queryVal = implode("&", $queryArr);
}else{
	$queryVal = $_SESSION["querySt"];
}

?>

<?php if($pageNum > 1): ?>
<a class="page-numbers" href="?page=<?= ($pageNum - 1); ?>&<?= $queryVal; ?>">&lt;&lt;</a>
<?php endif; ?>

<?php if($pageNum > $rangeVal + 1): ?>
<a class="page-numbers" href="?page=1&<?= $queryVal; ?>">1</a>
<?php if($pageNum > $rangeVal + 2): ?>
…
<?php endif; ?>
<?php endif; ?>

<?php for($i=$rangeVal; $i>0; $i--): ?>
<?php if($pageNum - $i < 1) continue; ?>
<a class="page-numbers" href="?page=<?= ($pageNum - $i); ?>&<?= $queryVal; ?>"><?php echo ($pageNum - $i); ?></a>
<?php endfor; ?>

<span class="current"><?= $pageNum; ?></span>

<?php for($i=1; $i<=$rangeVal; $i++): ?>
<?php if($pageNum + $i > $pageAll) break; ?>
<a class="page-numbers" href="?page=<?= ($pageNum + $i); ?>&<?= $queryVal; ?>"><?= ($pageNum + $i); ?></a>
<?php endfor; ?>

<?php if($pageNum < $pageAll - $rangeVal): ?>
<?php if($pageNum < $pageAll - $rangeVal - 1): ?>
…
<?php endif; ?>
<a class="page-numbers" href="?page=<?= ($pageAll); ?>&<?= $queryVal; ?>"><?= ($pageAll); ?></a>
<?php endif; ?>

<?php if($pageNum < $pageAll): ?>
<a class="page-numbers" href="?page=<?= ($pageNum + 1); ?>&<?= $queryVal; ?>">&gt;&gt;</a>
<?php endif; ?>

</p>
<!-- ページング end -->


<?php if($area != 1): /* 国内 */ ?>

<p class="alct pdb30">
<?= $shopNum ?> 店中（全 <?= $countAll ?> 店）

<?php if($pageNum < $pageAll): ?>
 <?= (($pageNum - 1) * $viewVal) + 1; ?> - <?= $pageNum * $viewVal ?> 店を表示しています。
<?php endif; ?>

<?php if($pageNum == $pageAll): ?>
 <?= (($pageNum - 1) * $viewVal) + 1; ?> - <?= $shopNum ?> 店を表示しています。
<?php endif; ?>
</p>

<?php endif; ?>


<!-- ショップリスト start -->
<ul class="shopData ttl">
<li class="name">&nbsp;</li>
<li><?php if($area == 1): ?>Jewelry<?php else: ?>ジュエリー<?php endif; ?></li>
<li><?php if($area == 1): ?>Wedding<?php else: ?>結婚指輪<?php endif; ?></li>
<li><?php if($area == 1): ?>Engagement<?php else: ?>婚約指輪<?php endif; ?></li>
</ul>

<div class="shopDataArea">


<?php

while($db_array = mysqli_fetch_array($result, MYSQLI_ASSOC)){

?>


<ul class="shopData clearfix">
<li class="name">
<span class="shopName"><?= $db_array['shopname'] ?></span><br>
<?= $db_array['pref'] ?><?= $db_array['address1'] ?><?= $db_array['address2'] ?><br>
<?= $db_array['tel'] ?><?php if($db_array['url']): ?>　<a href="<?= $db_array['url'] ?>" target="_blank">WEB</a><?php endif; ?><br>
<?php if($db_array['reserve_url']): ?>
	<div class="shopReservePc">
		<a href="<?= $db_array['reserve_url'] ?>" class="ReserveBtnPc" target="_blank">来店予約する</a>
	</div>
<?php endif; ?>
</li>
<li><span class="shopCateSp">取り扱い商品：&nbsp;<?php if($db_array['jewelry']): ?>JEWELRY&nbsp;<?php endif; ?></span><span class="shopCatePc"><?php if($db_array['jewelry']): ?><span class="shopMaru"></span><?php else: ?><hr class="shopNon"><?php endif; ?></span></li>
<li><span class="shopCateSp"><?php if($db_array['wedding']): ?>WEDDING&nbsp;<?php endif; ?></span><span class="shopCatePc"><?php if($db_array['wedding']): ?><span class="shopMaru"></span><?php else: ?><hr class="shopNon"><?php endif; ?></span></li>
<li><span class="shopCateSp"><?php if($db_array['engagement']): ?>ENGAGEMENT&nbsp;<?php endif; ?></span><span class="shopCatePc"><?php if($db_array['engagement']): ?><span class="shopMaru"></span><?php else: ?><hr class="shopNon"><?php endif; ?></span></li>
<?php if($db_array['reserve_url']): ?>
	<li class="shopReserveSp">
		<a href="<?= $db_array['reserve_url'] ?>" class="ReserveBtnSp" target="_blank">来店予約する</a>
	</li>
<?php endif; ?>
</ul>


<?php

}

//データベースを閉じる
mysqli_close($con);

?>


</div>
<!-- ショップリスト end -->



<!-- ページング start -->
<p class="pager">

<?php
$pageAll = ceil($shopNum / $viewVal);
$pageNum = htmlspecialchars($_GET['page']);
if($pageNum == "" || $pageNum == 0){
	$pageNum = 1;
}

if(strpos($_SESSION["querySt"],'page') !== false){
	$queryArr = explode("&", $_SESSION["querySt"]);
	$delPage = array_shift($queryArr);
	$queryVal = implode("&", $queryArr);
}else{
	$queryVal = $_SESSION["querySt"];
}

?>

<?php if($pageNum > 1): ?>
<a class="page-numbers" href="?page=<?= ($pageNum - 1); ?>&<?= $queryVal; ?>">&lt;&lt;</a>
<?php endif; ?>

<?php if($pageNum > $rangeVal + 1): ?>
<a class="page-numbers" href="?page=1&<?= $queryVal; ?>">1</a>
<?php if($pageNum > $rangeVal + 2): ?>
…
<?php endif; ?>
<?php endif; ?>

<?php for($i=$rangeVal; $i>0; $i--): ?>
<?php if($pageNum - $i < 1) continue; ?>
<a class="page-numbers" href="?page=<?= ($pageNum - $i); ?>&<?= $queryVal; ?>"><?php echo ($pageNum - $i); ?></a>
<?php endfor; ?>

<span class="current"><?= $pageNum; ?></span>

<?php for($i=1; $i<=$rangeVal; $i++): ?>
<?php if($pageNum + $i > $pageAll) break; ?>
<a class="page-numbers" href="?page=<?= ($pageNum + $i); ?>&<?= $queryVal; ?>"><?= ($pageNum + $i); ?></a>
<?php endfor; ?>

<?php if($pageNum < $pageAll - $rangeVal): ?>
<?php if($pageNum < $pageAll - $rangeVal - 1): ?>
…
<?php endif; ?>
<a class="page-numbers" href="?page=<?= ($pageAll); ?>&<?= $queryVal; ?>"><?= ($pageAll); ?></a>
<?php endif; ?>

<?php if($pageNum < $pageAll): ?>
<a class="page-numbers" href="?page=<?= ($pageNum + 1); ?>&<?= $queryVal; ?>">&gt;&gt;</a>
<?php endif; ?>

</p>
<!-- ページング end -->



<?php elseif($second == "on"): ?>

<p class="alct pdt30 pdb50"><?php if($area == 1): ?>We do not have any stores currently available.<?php else: ?>申し訳ありません。現在お取り扱い店はございません。<?php endif; ?></p>

<?php endif; ?>


</div>
</div>




<!-- パン屑 start -->
<ul class="breadList clearfix">
<li><a href="<?= home_url(); ?>">HOME</a>&nbsp;&gt;&nbsp;<a href="/ninaricci/shoplist/">SHOP LIST</a>&nbsp;&gt;&nbsp;<?php if($area == 1): ?>OVERSEAS<?php else: ?>国内<?php endif; ?></li>
</ul>
<!-- パン屑 end -->


</div>
<!-- ===== main end ===== -->


<?php get_footer(); ?>