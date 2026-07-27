<?php
session_name("jp");
session_start();

function getName() {
	return $_SESSION['nama'];
}

function getRole() {
	//return 1;
	return $_SESSION['role_id'];
}

function getRoleNama() {
	//return 1;
	return $_SESSION['role_nama'];
}


function getUser() {
	//return 3;
	return $_SESSION['login'];
}

function getIconIP(){
	$ip=$_SERVER['REMOTE_ADDR'];
	$ip_new=explode('.',$ip);
	$ip_new=$ip_new[0].".".$ip_new[1].".".$ip_new[2];

	if($_SESSION['login']=='cmb_pusat' || $_SESSION['login']=='developer'){
		if($ip_new=='124.158.167'){
			$st=1;
		}else{
			$st=0;
		}
	}else{
		$st=1;
	}

	return $st;
}

?>