<?php
require_once("../../include/mainconfig.php");   
require_once("../../include/common.php");   
$s_user = $_SESSION[login];

// var
$username = $_REQUEST['username'];

$password=GetValue("adm_user","password","username = '$username'");

// memanggil dan membaca template dokumen yang telah kita buat
$document = file_get_contents("BST_USER.rtf");

// isi dokumen dinyatakan dalam bentuk string
$document = str_replace("#USERNAME", $username, $document);
$document = str_replace("#PASSWORD", $password, $document);

// header untuk membuka file output RTF dengan MS. Word
header("Content-type: application/msword");
header("Content-disposition: inline; filename=BAST_".$username.".doc");
header("Content-length: ".strlen($document));
echo $document;
?>