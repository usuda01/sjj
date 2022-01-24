<?php

//直接アクセスした場合トップページへ
/*
if($_SERVER['HTTP_REFERER'] != $_SERVER['DOCUMENT_ROOT'] . "/_admin/detail.php"){
	header("Location: /_admin/list.php");
	exit();
}
*/

require($_SERVER['DOCUMENT_ROOT'] . "/_program_pre/config.php");
require($_SERVER['DOCUMENT_ROOT'] . "/_program_pre/global.php");


//POSTを確認
if(preg_match("/^[a-zA-Z0-9]+$/", $_POST['id']) != 0 && $_POST['id'] != ""){

	$id = $_POST['id'];
}



//データベースにアクセス
$con = mysqli_connect($sv, $dbuser, $dbpass, $dbname) or die("接続エラー");
//mysql_select_db($dbname) or die("接続エラー");



if($_POST['id'] == ""){


	if($_POST['ordernum'] == ""){
		$ordernum = 1;
	}else{
		$ordernum = cnv_num($_POST['ordernum']);
	}

	if($_POST['shopname'] == ""){
		$shopname = "ショップ名";
	}else{
		$shopname = htmlspecialchars($_POST['shopname']);
	}


	mysqli_query($con ,"INSERT INTO " . $db1 . "(ordernum, manage, shopname, zip, pref, city, citykana, address1, address2, tel, jewelry, wedding, engagement, url, reserve_url, viewstatus, note1, note2, note3, spare1, spare2, spare3, spare4, spare5, spare6, spare7, spare8, spare9, spare10, spare11, spare12, spare13, spare14, spare15) VALUES(" .
	 $ordernum . "," .
	 "'" . htmlspecialchars($_POST['manage']) . "'," .
	 "'" . $shopname . "'," .
	 "'" . htmlspecialchars($_POST['zip']) . "'," .
	 "'" . htmlspecialchars($_POST['pref']) . "'," .
	 "'" . htmlspecialchars($_POST['city']) . "'," .
	 "'" . htmlspecialchars($_POST['citykana']) . "'," .
	 "'" . htmlspecialchars($_POST['address1']) . "'," .
	 "'" . htmlspecialchars($_POST['address2']) . "'," .
	 "'" . htmlspecialchars($_POST['tel']) . "'," .
	 cnv_num($_POST['jewelry']) . "," .
	 cnv_num($_POST['wedding']) . "," .
	 cnv_num($_POST['engagement']) . "," .
	 "'" . htmlspecialchars($_POST['url']) . "'," .
	 "'" . htmlspecialchars($_POST['reserve_url']) . "'," .
	 cnv_num($_POST['viewstatus']) . "," .
	 "'" . htmlspecialchars($_POST['note1']) . "'," .
	 "'" . htmlspecialchars($_POST['note2']) . "'," .
	 "'" . htmlspecialchars($_POST['note3']) . "'," .
	 "'" . $_POST['spare1'] . "'," .
	 "'" . $_POST['spare2'] . "'," .
	 "'" . $_POST['spare3'] . "'," .
	 "'" . $_POST['spare4'] . "'," .
	 "'" . $_POST['spare5'] . "'," .
	 "'" . $_POST['spare6'] . "'," .
	 "'" . $_POST['spare7'] . "'," .
	 "'" . $_POST['spare8'] . "'," .
	 "'" . $_POST['spare9'] . "'," .
	 "'" . $_POST['spare10'] . "'," .
	 "'" . $_POST['spare11'] . "'," .
	 "'" . $_POST['spare12'] . "'," .
	 "'" . $_POST['spare13'] . "'," .
	 "'" . $_POST['spare14'] . "'," .
	 "'" . $_POST['spare15'] . "')");

	$postNew = "on";

}else{
	$dbObj = '';
	$dbObj = 'ordernum=' .  cnv_num($_POST['ordernum']) . ',' .
	 'manage="' .  htmlspecialchars($_POST['manage']) . '",' .
	 'shopname="' .  htmlspecialchars($_POST['shopname']) . '",' .
	 'zip="' .  htmlspecialchars($_POST['zip']) . '",' .
	 'pref="' .  htmlspecialchars($_POST['pref']) . '",' .
	 'city="' .  htmlspecialchars($_POST['city']) . '",' .
	 'citykana="' .  htmlspecialchars($_POST['citykana']) . '",' .
	 'address1="' .  htmlspecialchars($_POST['address1']) . '",' .
	 'address2="' .  htmlspecialchars($_POST['address2']) . '",' .
	 'tel="' .  htmlspecialchars($_POST['tel']) . '",' .
	 'jewelry=' .  cnv_num($_POST['jewelry']) . ',' .
	 'wedding=' .  cnv_num($_POST['wedding']) . ',' .
	 'engagement=' .  cnv_num($_POST['engagement']) . ',' .
	 'url="' .  htmlspecialchars($_POST['url']) . '",' .
	 'reserve_url="' .  htmlspecialchars($_POST['reserve_url']) . '",' .
	 'viewstatus=' .  cnv_num($_POST['viewstatus']) . ',' .
	 'note1="' .  htmlspecialchars($_POST['note1']) . '",' .
	 'note2="' .  htmlspecialchars($_POST['note2']) . '",' .
	 'note3="' .  htmlspecialchars($_POST['note3']) . '",' .
	 'spare1="' .  $_POST['spare1'] . '",' .
	 'spare2="' .  $_POST['spare2'] . '",' .
	 'spare3="' .  $_POST['spare3'] . '",' .
	 'spare4="' .  $_POST['spare4'] . '",' .
	 'spare5="' .  $_POST['spare5'] . '",' .
	 'spare6="' .  $_POST['spare6'] . '",' .
	 'spare7="' .  $_POST['spare7'] . '",' .
	 'spare8="' .  $_POST['spare8'] . '",' .
	 'spare9="' .  $_POST['spare9'] . '",' .
	 'spare10="' .  $_POST['spare10'] . '",' .
	 'spare11="' .  $_POST['spare11'] . '",' .
	 'spare12="' .  $_POST['spare12'] . '",' .
	 'spare13="' .  $_POST['spare13'] . '",' .
	 'spare14="' .  $_POST['spare14'] . '",' .
	 'spare15="' .  $_POST['spare15'] . '"';

//処理実行
mysqli_query($con, "UPDATE " . $db1 . " SET " . $dbObj . " WHERE id=" . $id);

}


if($id == ""){
	//ID取得
	$id = mysqli_insert_id($con);
}


//データベースを閉じる
mysqli_close($con);

header("Location: detail.php" . "?id=" . $id . "&editBtn=on&postNew=" . $postNew);
exit();



?>
