<?php
	//ini_set("display_errors", 0);
	//error_reporting(0);

	$base_path		= "https://drc.simcmbonline.com/erp/php/api.fingerspot/";
	$db_name		= "cmb_admin2";
	$db_user		= "cmb";
	$db_pass		= "Cmb#2020";
	$db_host		= "localhost";

	$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

	if (!$conn) die("Connection for user $db_user refused!");
	//mysql_select_db($db_name, $conn) or die("Can not connect to database!");
?>
