<?php


//直接アクセス禁止
if (array_shift(get_included_files()) === __FILE__) die('cannot call directly!');


//S-JIS文字化け対策
function fgetcsv_reg (&$handle, $length = null, $d = ',', $e = '"') { 
	$d = preg_quote($d); 
	$e = preg_quote($e); 
	$_line = ""; 
	while ($eof != true) { 
		$_line .= (empty($length) ? fgets($handle) : fgets($handle, $length)); 
		$itemcnt = preg_match_all('/'.$e.'/', $_line, $dummy); 
		if ($itemcnt % 2 == 0) $eof = true; 
	} 
	$_csv_line = preg_replace('/(?:\\r\\n|[\\r\\n])?$/', $d, trim($_line)); 
	$_csv_pattern = '/('.$e.'[^'.$e.']*(?:'.$e.$e.'[^'.$e.']*)*'.$e.'|[^'.$d.']*)'.$d.'/'; 
	preg_match_all($_csv_pattern, $_csv_line, $_csv_matches); 
	$_csv_data = $_csv_matches[1]; 
	for($_csv_i=0;$_csv_i<count($_csv_data);$_csv_i++){ 
		$_csv_data[$_csv_i]=preg_replace('/^'.$e.'(.*)'.$e.'$/s','$1',$_csv_data[$_csv_i]); 
		$_csv_data[$_csv_i]=str_replace($e.$e, $e, $_csv_data[$_csv_i]); 
	} 
	return empty($_line) ? false : $_csv_data; 
}

//SQL用の文字列に変換
function cnv_dbstr($string){
	$string = mysql_real_escape_string($string);
	$string = mb_convert_encoding($string, "UTF-8", $enc_cl);
	return $string;
}

//半角英数字に変換
function cnv_num($string){
	$string = mb_convert_kana($string, 'as');

	if($string == ""){
		$string = 0;
	}
	return $string;
}

?>