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

?>