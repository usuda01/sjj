<?php

session_start();

require($_SERVER['DOCUMENT_ROOT'] . "/_program_pre/config.php");

if($_SESSION['login'] == "OK"){
	header("location: list.php");
}else{
	//変数初期化
	$_SESSION['login'] = "";
	$_SESSION['oldTime'] = "";
	$err_id = "";
	$err_pass = "";
}


if($_POST['loginbtn']){

	//アカウントチェック
	if(preg_match("/^[a-zA-Z0-9]{4,20}$/", $_POST['id']) != 0){
		$_SESSION['id'] = $_POST['id'];
	}else if(preg_match("/[\"\']/", $_POST['id']) == 0){
		$_SESSION['id'] = $_POST['id'];
		$err_id = "on";
	}else{
		$err_id = "on";
	}

	//パスワードチェック
	if(preg_match("/^[a-zA-Z0-9]{6,20}$/", $_POST['pass']) != 0){
		$_SESSION['pass'] = $_POST['pass'];
	}else if(preg_match("/[\"\']/", $_POST['pass']) == 0){
		$_SESSION['pass'] = $_POST['pass'];
		$err_pass = "on";
	}else{
		$err_pass = "on";
	}

	//ログイン
	if($err_id != "on" && $err_pass != "on" && $_SESSION['id'] == $loginid && $_SESSION['pass'] == $loginpass){
		$_SESSION['id'] = "";
		$_SESSION['pass'] = "";
		$_SESSION['login'] = "OK";
		$_SESSION['oldTime'] = time();
		header("location: list.php");
		exit();
	}else{
		$err_id = "on";
		$err_pass = "on";
	}

}

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="ja" xml:lang="ja">
<head>
<meta http-equiv="content-type" content="text/html; charset=UTF-8" />

<title>ニナリッチプレステージ　ショップリスト管理画面</title>

<meta http-equiv="content-script-type" content="text/javascript" />
<meta http-equiv="content-style-type" content="text/css" />

<script type="text/javascript" src="common/js/main.js"></script>
<link rel="stylesheet" type="text/css" href="common/css/base.css" media="all" />
<link rel="stylesheet" type="text/css" href="common/css/margin.css" media="all" />
<link rel="stylesheet" type="text/css" href="css/index.css" media="all" />

</head>

<body class="login" onload="document.getElementById('loginid').focus()">


<form action="./" method="post">


<p class="loginLogo"><img src="common/img/logo.png" alt="" width="228" /></p>

<div class="loginArea">

<?php if($err_id == "on" || $err_pass == "on"){ ?>
<div class="wakuRed mgb20"><p class="errTxt">ユーザー名またはパスワードの入力にエラーがあります</p></div>
<?php } ?>


<dl>
<dt>ユーザー名</dt>
<dd><input type="text" name="id" size="30" maxlength="20" value="<?php echo htmlspecialchars($_SESSION['id']); ?>" class="txtBox" id="loginid" /></dd>
<dt>パスワード</dt>
<dd><input type="password" name="pass" size="30" maxlength="20" class="txtBox" /></dd>
</dl>

<p class="loginBtnArea"><input type="submit" name="loginbtn" value="ログイン" class="formBtn" /></p>

</div>

<p class="loginTopArea"><a href="../ninaricci-prestige/">← ニナリッチプレステージ トップページに戻る</a></p>


</form>


</body>
</html>