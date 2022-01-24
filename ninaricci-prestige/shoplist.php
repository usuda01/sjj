<?php require_once $_SERVER['DOCUMENT_ROOT'].'/ninaricci-prestige/wp-load.php'; ?>
<?php

require $_SERVER['DOCUMENT_ROOT'].'/_program_pre/config.php';

function pageTtl()
{
    $pageTitle = 'SHOP LIST';

    return $pageTitle;
}

header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Cache-Control: post-check=0, pre-check=0', false);
header('Pragma: no-cache');

?>
<?php get_header(); ?>

<!-- ===== main start ===== -->
<div class="mainArea clearfix shoplist">

<title>test</title>

<!-- title start -->

<p class="listTtl">SHOP LIST</p>
<p class="ttlnameJp">ショップリスト</p>



<!-- 検索エリア start -->
<div class="container pdt45 pdb20">
<div class="otherItem clearfix">




<ul class="areaLi clearfix">
<li><a href="#tohoku">東　北</a></li>
<li><a href="#kanto">関　東</a></li>
<li><a href="#tokai">東　海</a></li>
<li><a href="#hokuriku">北　陸</a></li>
<li><a href="#shikoku">四　国</a></li>
<li><a href="#kyushu">九　州</a></li>
<li class="store"><a href="//www.39avenuemontaigne.jp/">ONLINE STORE</a></li>
</ul>


<?php for ($i = 0; $i < count($areaArr); ++$i) { ?>


<h2 id="<?= $areaArr[$i][2]; ?>"><?= $areaArr[$i][1]; ?></h2>


<?php

//データベースにアクセス
$con = mysqli_connect($sv, $dbuser, $dbpass, $dbname) or die('接続エラー');

//データの取得
$result = mysqli_query($con, 'SELECT * FROM '.$db1." WHERE city='".$areaArr[$i][0]."' ORDER BY ordernum ASC");

while ($db_array = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
    ?>


<?php if ($db_array['viewstatus'] == 1): ?>

<div class="shopItem">
<dl>
<dt><img src="<?= $db_array['note1']; ?>" alt="<?= $db_array['shopname']; ?>"></dt>
<dd>
<h3><a href="shopdetail.php?shopid=<?= $db_array['id']; ?>#detail"><?= $db_array['shopname']; ?></a></h3>
<p>
住所: <?= $db_array['pref']; ?> <?= $db_array['address1']; ?> <?= $db_array['address2']; ?><br>
営業時間: <?= $db_array['citykana']; ?><br>
TEL：<?= $db_array['tel']; ?><br>
</p>
    <div class="linkWrapper">
        <?php if ($db_array['reserve_url']): ?>
            <div class="reserveTxt"><a href="<?= $db_array['reserve_url']; ?>" target="_blank">来店予約する</a></div>
        <?php endif; ?>
        <div class="detailTxt"><a href="shopdetail.php?shopid=<?= $db_array['id']; ?>#detail">店舗詳細</a></div>
    </div>
</dd>
</dl>
</div>

<?php endif; ?>


<?php
}
} //for

//データベースを閉じる
mysqli_close($con);

?>


</div>
</div>




<!-- パン屑 start -->
<ul class="breadList clearfix">
<li><a href="<?= home_url(); ?>">HOME</a>&nbsp;&gt;&nbsp;SHOP LIST</li>
</ul>
<!-- パン屑 end -->


<script>
$(function(){
	var headerHight = 100; //ヘッダの高さ
    $('.areaLi a').click(function(){
        var speed = 500;
        var href= $(this).attr("href");
        var target = $(href == "#" || href == "" ? 'html' : href);
        var position = target.offset().top-headerHight; //ヘッダの高さ分位置をずらす
        $("html, body").animate({scrollTop:position}, speed, "swing");
        return false;
    });
});
</script>

</div>
<!-- ===== main end ===== -->


<?php get_footer(); ?>
