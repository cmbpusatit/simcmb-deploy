<?php
$db_host='localhost';
$db_user='cmb';
$db_pass='Cmb#2020';
$db_name='cmb_admin2';


$koneksi = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

session_name("jp");
session_start();
//setcookie("jp","jp");
$username=$_SESSION['login'];
$q="update cmb_admin2.adm_user set status_aktif=0 where username='$username'";
$koneksi->query($q);

unset($_SESSION['login']);
unset($_SESSION['nama']);
unset($_SESSION['role_id']);
unset($_SESSION['G_NAME']);
unset($_SESSION['G_COPYRIGHT']);
unset($_SESSION['G_LOGO']);
unset($_SESSION['id_cabang']);
?>
	<script language="javascript">
			top.window.location='https://drc.simcmbonline.com/erp/';
	</script>