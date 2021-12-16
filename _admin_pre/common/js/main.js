
function openWin(URL,WW,HH,SCRL,winName) {
	newWin = window.open(URL,winName,'width=' + WW + ',height=' + HH + ',scrollbars=' + SCRL + ',status=no,toolbar=no,location=no,menubar=no,resizable=yes');
	newWin.focus();
}

// 全てチェック
function boxChecked(NAME){
	if(document.getElementById("checkAll").checked == true ){
		for(i=0; i<document.itemForm.stck.length; i++){
			document.itemForm.stck[i].checked = true;
		}
	}else{
		for(i=0; i<document.itemForm.stck.length; i++){
			document.itemForm.stck[i].checked = false;
		}
	}
}

// open/close
function showHide(OBJ){
	if(document.getElementById) {
		if(document.getElementById(OBJ).style.display == "none"){
     			document.getElementById(OBJ).style.display = "block";
		}else{
			document.getElementById(OBJ).style.display = "none";
		}
	}
}
