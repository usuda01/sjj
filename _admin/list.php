<?php

session_start();

require($_SERVER['DOCUMENT_ROOT'] . "/_program/config.php");
require($_SERVER['DOCUMENT_ROOT'] . "/_program/timeout.php");


//GETを確認
if(preg_match("/^[a-zA-Z0-9]+$/", $_GET['prefRef']) != 0 && $_GET['prefRef'] != ""){
	$prefRef = $_GET['prefRef'];
}

//クエリを確認
$_SESSION["querySt"] = $_SERVER['QUERY_STRING'];



/* ----- 絞り込み ----- */
$comm = "";
$first = "off";


//取扱い
for($i=0; $i<count($kind_view); $i++){

	if($_GET[$kind_view[$i][0]]){

		if($first == "off"){ $comm .= " WHERE ("; }
		if($first == "on"){ $comm .= " AND "; }

		$comm .= mb_strtolower($kind_view[$i][0]) . "=1";

		$kindCk[$i] = "on";
		$first = "on";
	}
}
if($first == "on"){ $comm .= ")"; }


//URL
if($_GET["url"]){

	if($first == "off"){ $comm .= " WHERE ("; }
	if($first == "on"){ $comm .= " AND ("; }

	$comm .= "url='')";

	$first = "on";
}


//都道府県
if($_GET["prefRef"]){
	$prefRef = htmlspecialchars($_GET["prefRef"]);

	if($first == "off"){ $comm .= " WHERE"; }
	if($first == "on"){ $comm .= " AND ( "; }else{ $comm .= " ("; }
	$comm .= "pref LIKE '%" . $prefOver_view[$_GET["prefRef"]] . "%')";

	$first = "on";
}


//フリーワード
if($_GET["word"]){
	$word = htmlspecialchars($_GET["word"]);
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


//並べ替え判定
$dragSt = "NG";
if(strpos($_SESSION["querySt"],'JEWELRY') === false && strpos($_SESSION["querySt"],'WEDDING') === false && strpos($_SESSION["querySt"],'ENGAGEMENT') === false && strpos($_SESSION["querySt"],'prefRef') === false && strpos($_SESSION["querySt"],'word') === false){
	$dragSt = "OK";
}



//データベースにアクセス
$con = mysqli_connect($sv, $dbuser, $dbpass, $dbname) or die("接続エラー");
//mysqli_select_db($dbname) or die("接続エラー");

//データの件数
$count = mysqli_query($con, "SELECT id FROM " . $db1);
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

//現ページ以降並び替え用
if($pageNum < ceil($shopNum / $viewVal)){
	$result2 = mysqli_query($con, "SELECT * FROM " . $db1 . "" . $comm . " ORDER BY ordernum LIMIT " . ($pageNum * $viewVal) . ", " . $countAll);
}


?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="ja" xml:lang="ja">
<head>
<meta http-equiv="content-type" content="text/html; charset=UTF-8" />

<title>SJJ ブランド ショップデータベース：ニナリッチ ショップリスト</title>

<meta http-equiv="content-script-type" content="text/javascript" />
<meta http-equiv="content-style-type" content="text/css" />

<script type="text/javascript" src="common/js/main.js"></script>
<script type="text/javascript" src="common/js/jquery-1.11.3.min.js"></script>
<script type="text/javascript" src="common/js/jquery-ui.js"></script>
<link rel="stylesheet" type="text/css" href="common/css/base.css" media="all" />
<link rel="stylesheet" type="text/css" href="common/css/margin.css" media="all" />
<link rel="stylesheet" type="text/css" href="css/index.css" media="all" />


<?php if($dragSt == "OK"): ?>
<script type="text/javascript">
<!--

$(function() {
	$('.listTb').sortable({
		items: 'tr.sortableTr',
		cursor: 'move',
		opacity: 0.5
	});
	$('.listTb').disableSelection();
	$("#ordersub").click(function() {
		var result = $(".listTb").sortable("toArray");
		$("#result").val(result);
		$("form").submit();
	});
});

//-->
</script>
<?php endif; ?>


</head>

<body>

<!-- EXCELから一括登録レイヤー　start -->
<form name="itemForm" action="listchg.php" method="post" enctype="multipart/form-data">
<div id="reserveArea" style="display:none;">
<div id="reserveWin">
<p class="pdb30">一括登録するCSVファイルを選択してください。<br />

<input type="file" id="csvFile" name="csvFile" class="pdt10">

</p>

<p>
<input type="submit" class="okBtn" value="一括登録">　　<a href="javascript:void(0);" class="noBtn" style="width:125px;" onclick="showHide('reserveArea')">キャンセル</a>
<input type="hidden" name="mode" value="imp" />
</p>
</div>
</div>
</form>
<!-- EXCELから一括登録　end -->



<!-- ===== head start ===== -->
<ul class="subMenu clearfix">
<li class="logo"><a href="list.php"><img src="common/img/logo.png" alt="" width="100%" /></a></li>
<li><a href="javascript:void(0);" onclick="showHide('reserveArea')">EXCELから一括登録</a></li>
<li><a href="listchg.php?mode=exp">EXCELへバックアップ</a></li>
<li><a href="logout.php">ログアウト</a></li>
</ul>


<!-- 上メニュー -->
<ul class="headMenu clearfix">
<li class="large"><a href="list.php" class="menuAct">NINA RICCI</a></li>
<li class="large"><a href="/_admin_pre/list.php">NR PRESTIGE</a></li>
<li class="large"><a href="http://www.romanticblue.jp/_admin/list.php">Romantic Blue</a></li>
<li><a href="detail.php">新規登録</a></li>
</ul>
<!-- ===== head end ===== -->


<!-- ===== main start ===== -->
<div id="mainArea">


<h1>ニナリッチ　ショップリスト</h1>


<form name="searchForm" action="list.php" method="get">


<!-- 条件 -->
<table class="termsTb">
<tr>
<th>取扱い</th>
<td>
<ul class="checkLt">
<?php
 
for($i=0; $i<count($kind_view); $i++){
	$ckSt = "";
	if($kindCk[$i] == "on"){ $ckSt = ' checked'; }
	$kindList[$i] = '<li><input type="checkbox" name="' . $kind_view[$i][0] . '" id="item' . $i .'" value="1"' . $ckSt . ' /><label for="item' . $i .'">' . $kind_view[$i][0] . '</label></li>';
}

for($i=0; $i<count($kindList); $i++){
	echo $kindList[$i];
}

?>
</ul>
</td>
</tr>
<tr>
<th>絞り込み</th>
<td>
<select name="prefRef">
<option value="0">全都道府県</option>
<?php
for($i=1; $i<count($prefOver_view); $i++){
	$ckSt = "";
	if($prefRef == $i){ $ckSt = ' selected'; }
	echo '<option value="' . $i . '"' . $ckSt . '>' . $prefOver_view[$i] . '</option>';
}
?>
</select>　　<input type="text" class="txtBox" name="word" value="<?= htmlspecialchars($_GET['word']) ?>" />　　<input type="checkbox" name="url" id="url" value="1"<?php if(htmlspecialchars($_GET['url']) == 1){ echo ' checked'; } ?> /><label for="url">URL無し</label>
</td>
</tr>
<tr>
<th></th>
<td height="34" align="right"><a href="list.php" class="noBtn">絞込み解除</a>　　<input type="submit" value="条件を変更して一覧を再表示" class="okBtn"></td>
</tr>
</table>


</form>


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



<form name="itemForm" action="listchg.php" method="get">
<input type="hidden" id="result" name="result" />
<input type="hidden" id="page" name="page" value="<?= ($pageNum); ?>" />


<?php

if($pageNum < ceil($shopNum / $viewVal)){

	$orderData = '';
	while($db_array2 = mysqli_fetch_array($result2, MYSQLI_ASSOC)){
		if($first == "on"){ $orderData .= ',';  }
		$orderData .= $db_array2['id'];
		$first = "on";
	}

	echo '<input type="hidden" id="orderdata" name="orderdata" value="' . $orderData . '" />';
}

?>


<p class="allBatch">
<?php if($dragSt == "OK"): ?><input type="button" name="allBtn" id="ordersub" value="並び替えを実行" />　　<?php endif; ?>
<?= $shopNum ?> 店中（全 <?= $countAll ?> 店）

<?php if($pageNum < $pageAll): ?>
 <?= (($pageNum - 1) * $viewVal) + 1; ?> - <?= $pageNum * $viewVal ?> 店を表示しています。
<?php endif; ?>

<?php if($pageNum == $pageAll): ?>
 <?= (($pageNum - 1) * $viewVal) + 1; ?> - <?= $shopNum ?> 店を表示しています。
<?php endif; ?>
</p>

<table class="listTb">
<tr>
<th class="celOrd">順番</th>
<th class="celMana">管理番号</th>
<th class="celName">店舗名</th>
<th class="celAdd">住所</th>
<th class="celTel">電話番号</th>
<th>J</th>
<th>W</th>
<th>E</th>
<th class="celUrl">URL</th>
<th class="celReserveUrl">来店予約URL</th>
<th class="celStat">ST</th>
</tr>



<?php

while($db_array = mysqli_fetch_array($result, MYSQLI_ASSOC)){


//店舗名 空対策
if($db_array['shopname'] == ""){
	$shopname = '→ 詳細';
}else{
	$shopname = $db_array['shopname'];
}

?>


<tr class="sortableTr" id="<?= $db_array['id'] ?>">
<td<?php if($dragSt == "OK"): ?> class="mouseMove"<?php endif; ?>><?= $db_array['ordernum'] ?></td>
<td><?= $db_array['manage'] ?></td>
<td class="alLt"><a href="detail.php?id=<?= $db_array['id'] ?>"><?= $shopname ?></a></td>
<td class="alLt"><?= $db_array['pref'] ?><?= $db_array['address1'] ?><?= $db_array['address2'] ?></td>
<td class="alLt"><?= $db_array['tel'] ?></td>
<td><?= $serviceView[$db_array['jewelry']] ?></td>
<td><?= $serviceView[$db_array['wedding']] ?></td>
<td><?= $serviceView[$db_array['engagement']] ?></td>
<td><?php if($db_array['url'] != ""){ ?><a href="<?= $db_array['url'] ?>" target="_blank">W</a><?php } ?></td>
<td><?php if($db_array['reserve_url'] != ""){ ?><a href="<?= $db_array['reserve_url'] ?>" target="_blank">link</a><?php } ?></td>
<td><a href="listchg.php?id=<?= $db_array['id'] ?>&mode=open"><?= $open_view[$db_array['viewstatus']] ?></a></td>
</tr>



<?php

}

//データベースを閉じる
mysqli_close($con);

?>


</table>

</form>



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



</div>
<!-- ===== main end ===== -->


<!-- ===== main start ===== -->

<p id="footArea">Copyright (c) SJ Jewelry Corporation. All Rights Reserved.</p>

<!-- ===== main end ===== -->


</body>
</html>