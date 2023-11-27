<?php

session_start();

if($_SESSION['login'] == ""){
	header("location: index.php");
}else{
	//変数初期化
	$_SESSION['login'] = "";
	$_SESSION['oldTime'] = "";
}


?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="ja" xml:lang="ja">
<head>
<meta http-equiv="content-type" content="text/html; charset=UTF-8" />

<title>ログアウト：ニナリッチ　ショップリスト管理画面</title>

<meta http-equiv="content-script-type" content="text/javascript" />
<meta http-equiv="content-style-type" content="text/css" />
<meta http-equiv="refresh" content="5; URL=./">

<script type="text/javascript" src="common/js/main.js"></script>
<link rel="stylesheet" type="text/css" href="common/css/base.css" media="all" />
<link rel="stylesheet" type="text/css" href="common/css/margin.css" media="all" />
<link rel="stylesheet" type="text/css" href="css/index.css" media="all" />

</head>

<body>


<form name="itemForm" action="detail.html">


<!-- ===== head start ===== -->
<ul class="subMenu clearfix">
<li class="logo"><a href="list.php"><img src="common/img/logo.png" alt="" width="100%" /></a></li>
<li><a href="#">EXCELから一括登録</a></li>
<li><a href="#">EXCELへバックアップ</a></li>
<li><a href="#">ログアウト</a></li>
</ul>


<!-- 上メニュー -->
<ul class="headMenu clearfix">
<li class="large"><a href="list.php">NINA RICCI</a></li>
<li class="large"><a href="/_admin_pre/">NR PRESTIGE</a></li>
<li class="large"><a href="http://www.romanticblue.jp/_admin/list.php">Romantic Blue</a></li>
<li><a href="detail.php">新規登録</a></li>
</ul>
<!-- ===== head end ===== -->


<!-- ===== main start ===== -->
<div id="mainArea">


<h1>ログアウト</h1>


<p class="pdt50 pdb50">
ログアウトしました。<br />
5秒後に自動的にログイン画面に移動します。<br />
</p>


</div>
<!-- ===== main end ===== -->


<!-- ===== main start ===== -->

<p id="footArea">Copyright (c) SJ Jewelry Corporation. All Rights Reserved.</p>

<!-- ===== main end ===== -->


</form>


</body>
</html>