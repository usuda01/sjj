<?php

//直接アクセスした場合トップページへ
/*
if($_SERVER['HTTP_REFERER'] != $_SERVER['DOCUMENT_ROOT'] . "/_admin/list.php" || $_SERVER['HTTP_REFERER'] != $_SERVER['DOCUMENT_ROOT'] . "/_admin/detail.php"){
	header("Location: /_admin/list.php");
	exit();
}
*/

session_start();

require($_SERVER['DOCUMENT_ROOT'] . "/_program_pre/config.php");



//GETを確認
if(preg_match("/^[a-zA-Z0-9]+$/", $_GET['id']) != 0 && $_GET['id'] != ""){
	$id = $_GET['id'];
}
if(preg_match("/^[a-zA-Z0-9]+$/", $_GET['mode']) != 0 && $_GET['mode'] != ""){
	$mode = $_GET['mode'];
}
if(preg_match("/^[a-zA-Z0-9]+$/", $_GET['listNumAll']) != 0 && $_GET['listNumAll'] != ""){
	$listNumAll = $_GET['listNumAll'];
}

//POSTを確認
if(preg_match("/^[a-zA-Z0-9]+$/", $_POST['mode']) != 0 && $_POST['mode'] != ""){
	$mode = $_POST['mode'];
}


//データベースにアクセス
$con = mysqli_connect($sv, $dbuser, $dbpass, $dbname) or die("接続エラー");
//mysql_select_db($dbname) or die("接続エラー");



//CSVバックアップ処理
if($mode == "exp"){

	//データの取得
	$result = mysqli_query($con, "SELECT * FROM " . $db1 . "" . $comm . " ORDER BY ordernum");

	$csvData = "";
	$csvData .= '順番,管理番号,店舗名,郵便番号,都道府県,エリア,営業時間,住所,建物名,電話番号,JEWELRY,WEDDING,ENGAGEMENT,URL,ステータス,一覧写真URL,詳細写真URL,地図URL' . "\n";

	while($db_array = mysqli_fetch_array($result, MYSQLI_ASSOC)){

	$csvData .= $db_array['ordernum'] . ',' . $db_array['manage'] . ',' . $db_array['shopname'] . ',' . $db_array['zip'] . ',' . $db_array['pref'] . ',' . $db_array['city'] . ',' . $db_array['citykana'] . ',' . $db_array['address1'] . ',' . $db_array['address2'] . ',' . $db_array['tel'] . ',' . $db_array['jewelry'] . ',' . $db_array['wedding'] . ',' . $db_array['engagement'] . ',' . $db_array['url'] . ',' . $db_array['viewstatus'] . ',' . $db_array['note1'] . ',' . $db_array['note2'] . ',' . $db_array['note3'] . "\n";

	}

	//ファイル出力
	$csvData = pack('C*',0xEF,0xBB,0xBF). $csvData;

	//$csvData = mb_convert_encoding($csvData, 'Shift-JIS', 'UTF-8');
	file_put_contents($fileName, $csvData);
	header('Content-Type: text/plain');
	header('Content-Disposition: attachment; filename='.$fileName);
	readfile($fileName);
	exit();
}


//CSVインポート処理
if($mode == "imp"){

	$filePath = "./" . $_FILES["csvFile"]["name"];

	if (move_uploaded_file($_FILES["csvFile"]["tmp_name"], $filePath)){
		chmod($filePath, 0644);

		$objFile = new SplFileObject($filePath);
		$objFile->setFlags(SplFileObject::READ_CSV);
		$objFile->setCsvControl("\t", "\"");

		foreach ($objFile as $key => $line){
			foreach ($line as $buf){
				$buf = mb_convert_encoding($buf, "UTF-8", "Shift-JIS");

				if($buf != "" && $buf != " " && strpos($buf, ',,,,,,,,,,,') === false){
					$records[$key][] = $buf;
				}
			}
		}

		$dbQuery = "";
		for($i=1; $i<count($records); $i++){
			$csvData = explode(",", $records[$i][0]);
			$dbQuery .= "(" . $csvData[0]/*順番*/ . ",'" . $csvData[1]/*管理番号*/ . "','" . $csvData[2]/*店舗名*/ . "','" . $csvData[3]/*郵便番号*/ . "','" . $csvData[4]/*都道府県*/ . "','" . $csvData[5]/*市区町村*/ . "','" . $csvData[6]/*ふりがな*/ . "','" . $csvData[7]/*住所*/ . "','" . $csvData[8]/*建物名*/ . "','" . $csvData[9]/*電話番号*/ . "'," . $csvData[10]/*J*/ . "," . $csvData[11]/*W*/ . "," . $csvData[12]/*E*/ . ",'" . $csvData[13]/*URL*/ . "','" . $csvData[14]/*ステータス*/ . "','" . $csvData[15]/*備考1*/ . "','" . $csvData[16]/*備考2*/ . "','" . $csvData[17]/*備考3*/ . "','','','','','','','','','','','','','','','')";
			if(count($records)-1 > $i){ $dbQuery .= ","; }
		}


		//全データ削除
		mysqli_query($con ,"DELETE FROM " . $db1);

		//CSVより挿入
		mysqli_query($con ,"INSERT INTO " . $db1 . "(ordernum, manage, shopname, zip, pref, city, citykana, address1, address2, tel, jewelry, wedding, engagement, url, viewstatus, note1, note2, note3, spare1, spare2, spare3, spare4, spare5, spare6, spare7, spare8, spare9, spare10, spare11, spare12, spare13, spare14, spare15) VALUES" . $dbQuery);

		foreach (glob($filePath) as $delFile) unlink($delFile);

	}

}


//削除処理（detail.php）
if($mode == "del"){

	//削除処理
	mysqli_query($con ,"DELETE FROM " . $db1 . " WHERE id=" . $id);

}

//表示非表示処理
if($mode == "open"){

	//データの取得
	$result = mysqli_query($con ,"SELECT * FROM " . $db1 . " WHERE id=" . $id);

	while($db_array = mysqli_fetch_array($result, MYSQLI_ASSOC)){

		foreach($db_array as $key => $value){
			$db_array2[$key] = $value;
		}
	}


	if($db_array2['viewstatus'] == 0){
		mysqli_query($con ,"UPDATE " . $db1 . " SET viewstatus=1 WHERE id=" . $id);
	}else{
		mysqli_query($con ,"UPDATE " . $db1 . " SET viewstatus=0 WHERE id=" . $id);
	}

}

//チェックした項目を変更処理
if($listNumAll != ""){

	$stck = $_GET["stck"];


	//処理実行
	for($i=0; $i<count($stck); $i++){

		if($listNumAll == "del"){
			mysqli_query($con ,"DELETE FROM " . $db1 . " WHERE id=" . $stck[$i]);
		}
	}

}

//並び替え処理
if($_GET['result'] != ""){

	$result = $_GET['result'];
	$result_array = explode(',', $result);

	$pageNum = htmlspecialchars($_GET['page']);
	$nom = (($pageNum - 1) * $viewVal) + 1;
	foreach($result_array as $no){
		mysqli_query($con ,"UPDATE " . $db1 . " SET ordernum=" . $nom . " WHERE id=" . $no);
		$nom++;
	}

	if($_GET['orderdata'] != ""){
		$orderdata = $_GET['orderdata'];
		$orderdata_array = explode(',', $orderdata);

		foreach($orderdata_array as $no){
			mysqli_query($con ,"UPDATE " . $db1 . " SET ordernum=" . $nom . " WHERE id=" . $no);
			$nom++;
		}
	}

}

//データベースを閉じる
mysqli_close($con);

header("Location: list.php?" . $_SESSION["querySt"]);
exit();

?>