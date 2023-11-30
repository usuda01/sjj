<?php

session_start();

require($_SERVER['DOCUMENT_ROOT'] . "/_program/config.php");
require($_SERVER['DOCUMENT_ROOT'] . "/_program/timeout.php");


//GETを確認
if(preg_match("/^[a-zA-Z]{1,10}$/", $_GET['id']) == 0 && $_GET['id'] != ""){
	$id = $_GET['id'];
}



if($_GET['postNew']  == "on"){


	//データベースにアクセス
	$con = mysqli_connect($sv, $dbuser, $dbpass, $dbname) or die("接続エラー");
	//mysql_select_db($dbname) or die("接続エラー");

	//データの件数
	$count = mysqli_query($con, "SELECT COUNT(*) FROM" . $db1);
	$countArr = mysqli_fetch_array($count);

	//データの取得
	$result = mysqli_query($con, "SELECT * FROM " . $db1 . " ORDER BY ID DESC LIMIT 1");


	while($db_array = mysqli_fetch_array($result, MYSQLI_ASSOC)){

		//文字コード変換
		//mb_convert_variables($enc_cl, $enc_db, $db_array);

		foreach($db_array as $key => $value){
			$db_array2[$key] = $value;
		}

	}

	//データベースを閉じる
	mysqli_close($con);


	//IDを取得
	$id = $db_array2["id"];


}elseif($id  != ""){


	//データベースにアクセス
	$con = mysqli_connect($sv, $dbuser, $dbpass, $dbname) or die("接続エラー");
	//mysql_select_db($dbname) or die("接続エラー");

	//データの件数
	$count = mysqli_query($con, "SELECT COUNT(*) FROM" . $db1);
	$countArr = mysqli_fetch_array($count);

	//データの取得
	$result = mysqli_query($con, "SELECT * FROM " . $db1 . " WHERE id=" . $id);


	while($db_array = mysqli_fetch_array($result, MYSQLI_ASSOC)){

		//文字コード変換
		//mb_convert_variables($enc_cl, $enc_db, $db_array);

		foreach($db_array as $key => $value){
			$db_array2[$key] = $value;
		}

	}

	//データベースを閉じる
	mysqli_close($con);

}



?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="ja" xml:lang="ja">
<head>
<meta http-equiv="content-type" content="text/html; charset=UTF-8" />

<title>ショップ 新規登録・情報変更：SJJ ブランド ショップデータベース</title>

<meta http-equiv="content-script-type" content="text/javascript" />
<meta http-equiv="content-style-type" content="text/css" />

<script type="text/javascript" src="common/js/main.js"></script>
<link rel="stylesheet" type="text/css" href="common/css/base.css" media="all" />
<link rel="stylesheet" type="text/css" href="common/css/margin.css" media="all" />
<link rel="stylesheet" type="text/css" href="css/index.css" media="all" />


<script type="text/javascript">
<!--


//文字定義
half = "0123456789";
full = "０１２３４５６７８９";

function chgMessHalf(NUM){

  messIn = NUM;
  messOut = "";

  for(i=0; i<messIn.length; i++){
    oneStr = messIn.charAt(i);
    num = full.indexOf(oneStr,0);
    oneStr = num >= 0 ? half.charAt(num) : oneStr;
    messOut += oneStr;
  }

  return messOut;
}//end chgMessHalf


function delConfirm(){
	delcon = confirm("ショップを削除してもよろしいですか？");
	if(delcon){ location.href = "listchg.php?id=<?= $id ?>&mode=del"; }
}


//-->
</script>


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
<li><a href="detail.php" class="menuAct">新規登録</a></li>
</ul>
<!-- ===== head end ===== -->


<!-- ===== main start ===== -->
<div id="mainArea">


<h1>ショップ 新規登録・情報変更</h1>


<?php if($_GET['editBtn']){ ?>
<div class="wakuBlu mgb20">
<p class="colBlue2"><b>変更を保存しました。</b></p>
</div>
<?php } ?>



<form name="itemForm" action="detchg.php" method="post" enctype="multipart/form-data">


<p class="btnArea btnWide pdt25 pdb20">
<input type="submit" value="変更を保存" class="okBtn" name="editBtn">　　<a href="list.php?<?= $_SESSION["querySt"] ?>" class="noBtn">一覧へ戻る</a>　　<a href="javascript:void(0);" class="noBtn" onclick="delConfirm()">ショップ削除</a>
</p>



<div class="detailLt">



<table class="detailTb">
<tr>
<th>順番</th>
<td><input type="text" class="txtBox" name="ordernum" value="<?= $db_array2['ordernum'] ?>" /></td>
</tr>
<tr>
<th>管理番号</th>
<td><input type="text" class="txtBox" name="manage" value="<?= $db_array2['manage'] ?>" /></td>
</tr>
<tr>
<th>店舗名</th>
<td><input type="text" class="txtBox" name="shopname" value="<?= $db_array2['shopname'] ?>" /></td>
</tr>
<tr>
<th>郵便番号</th>
<td><input type="text" class="txtBox" name="zip" value="<?= $db_array2['zip'] ?>" /></td>
</tr>
<tr>
<th>都道府県</th>
<td><input type="text" class="txtBox" name="pref" value="<?= $db_array2['pref'] ?>" /></td>
</tr>
<tr>
<th>市区町村（検索用）</th>
<td><input type="text" class="txtBox" name="city" value="<?= $db_array2['city'] ?>" /></td>
</tr>
<tr>
<th>市区町村（かな）</th>
<td><input type="text" class="txtBox" name="citykana" value="<?= $db_array2['citykana'] ?>" /></td>
</tr>
<tr>
<th>住所</th>
<td><input type="text" class="txtBox" name="address1" value="<?= $db_array2['address1'] ?>" /></td>
</tr>
<tr>
<th>建物名</th>
<td><input type="text" class="txtBox" name="address2" value="<?= $db_array2['address2'] ?>" /></td>
</tr>
<tr>
<th>電話番号</th>
<td><input type="text" class="txtBox" name="tel" value="<?= $db_array2['tel'] ?>" /></td>
</tr>
<tr>
<th>JEWELRY</th>
<td><select name="jewelry">
<?php
for($i=0; $i<=1; $i++){
	$ckSt = "";
	if($db_array2['jewelry'] == $i){ $ckSt = ' selected'; }
	echo '<option value="' . $i . '"' . $ckSt . '>' . $serviceView[$i] . '</option>';
}
?>
</select></td>
</tr>
<tr>
<th>WEDDING</th>
<td><select name="wedding">
<?php
for($i=0; $i<=1; $i++){
	$ckSt = "";
	if($db_array2['wedding'] == $i){ $ckSt = ' selected'; }
	echo '<option value="' . $i . '"' . $ckSt . '>' . $serviceView[$i] . '</option>';
}
?>
</select></td>
</tr>
<tr>
<th>ENGAGEMENT</th>
<td><select name="engagement">
<?php
for($i=0; $i<=1; $i++){
	$ckSt = "";
	if($db_array2['engagement'] == $i){ $ckSt = ' selected'; }
	echo '<option value="' . $i . '"' . $ckSt . '>' . $serviceView[$i] . '</option>';
}
?>
</select></td>
</tr>
<tr>
<th>来店予約URL</th>
<td><input type="text" class="txtBox" name="reserve_url" value="<?= $db_array2['reserve_url'] ?>" /></td>
</tr>
</table>
</div><!-- end detailLt -->



<div class="detailRt">


<table class="detailTb">
<tr>
<th>URL</th>
<td><input type="text" class="txtBox" name="url" value="<?= $db_array2['url'] ?>" /></td>
</tr>
<tr>
<th>ステータス</th>
<td><select name="viewstatus">
<?php
for($i=0; $i<=1; $i++){
	$ckSt = "";
	if($db_array2['viewstatus'] == $i){ $ckSt = ' selected'; }
	echo '<option value="' . $i . '"' . $ckSt . '>' . $open_view[$i] . '</option>';
}
?>
</select></td>
</tr>
<tr>
<th>備考1</th>
<td><textarea rows="5" class="txtareaBox" name="note1"><?= $db_array2['note1'] ?></textarea></td>
</tr>
<tr>
<th>備考2</th>
<td><textarea rows="5" class="txtareaBox" name="note2"><?= $db_array2['note2'] ?></textarea></td>
</tr>
<tr>
<th>備考3</th>
<td><textarea rows="5" class="txtareaBox" name="note3"><?= $db_array2['note3'] ?></textarea></td>
</tr>

</table>
</div><!-- end detailRt -->
<p class="clear"></p>




<p class="btnArea btnWide pdt40">
<input type="submit" value="変更を保存" class="okBtn" name="editBtn">　　<a href="list.php?<?= $_SESSION["querySt"] ?>" class="noBtn">一覧へ戻る</a>　　<a href="javascript:void(0);" class="noBtn" onclick="delConfirm()">ショップ削除</a>
</p>



<input type="hidden" name="id" value="<?= $id ?>" />

</form>


</div>
<!-- ===== main end ===== -->


<!-- ===== foot start ===== -->

<p id="footArea">Copyright (c) SJ Jewelry Corporation. All Rights Reserved.</p>

<!-- ===== foot end ===== -->


</body>
</html>