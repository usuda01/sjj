<?php


//直接アクセス禁止
if (array_shift(get_included_files()) === __FILE__) die('cannot call directly!');


//
/* ----- タイムアウト処理 ----- */
//

$nowTime = time();
if($_SESSION['oldTime']){
	$passTime = $nowTime - $_SESSION['oldTime'];
	if($passTime >= $timeoutNum){
		$_SESSION['login'] = "";
		header("location: index.php");
		exit();
	}
}else{
	$_SESSION['login'] = "";
	header("location: index.php");
	exit();
}

$_SESSION['oldTime'] = $nowTime;

?>