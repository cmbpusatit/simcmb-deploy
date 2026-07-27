<?php
require_once('../include/mainconfig.php');
require_once('../include/db_functions.php');

$username  = "";   
if (isset($_REQUEST["username"]))    
  $username=$_REQUEST["username"];    

$password  = "";   
if (isset($_REQUEST["password"]))    
  $password=$_REQUEST["password"];    

if ($username != "admin") $eroor ="lol";

$sql ="select * from adm_user where username='$username' and password='$password' and status_aktif=0";
$rs = mysqli_query($koneksi,$sql);
$num_rows = mysqli_num_rows($rs);

if ($num_rows == 0)
{

  $get_kali=GetValue("adm_user","gagal_kali","username='$username'");

  if($get_kali < 3){
    $get_kali_p_1=$get_kali+1;

    $sql ="update adm_user set gagal_kali='$get_kali_p_1',ip_address='$ip' where username='$username'";
    $rs = mysqli_query($koneksi,$sql);
    $eroor = json_encode(false);
  }elseif($get_kali==3){
    $eroor = json_encode('blok');
    $sql ="update adm_user set status_aktif=1,ip_address='$ip' where username='$username'";
    $rs = mysqli_query($koneksi,$sql);
  }else{
    $eroor = json_encode(false);
  }

}
else
{

  $get_kali=GetValue("adm_user","gagal_kali","username='$username'");
  $status_aktif=GetValue("adm_user","status_aktif","username='$username'");

  if($status_aktif==0){
    $sql ="update adm_user set gagal_kali=0,ip_address='$ip' where username='$username'";
    $rs = mysqli_query($koneksi,$sql);

    $permitted_chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $token=substr(str_shuffle($permitted_chars), 0, 16);

    $ip = $_SERVER['REMOTE_ADDR'];  

    $sql ="update adm_user set token='$token',ip_address='$ip' where username='$username'";
    $rs = mysqli_query($koneksi,$sql);

    $eroor = json_encode(true);
  }else{
    if($get_kali < 3){

      $sql ="update adm_user set gagal_kali=0,ip_address='$ip' where username='$username'";
      $rs = mysqli_query($koneksi,$sql);
  
      $permitted_chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
      $token=substr(str_shuffle($permitted_chars), 0, 16);
  
      $ip = $_SERVER['REMOTE_ADDR'];  
  
      $sql ="update adm_user set token='$token',ip_address='$ip' where username='$username'";
      $rs = mysqli_query($koneksi,$sql);
  
      $eroor = json_encode(true);
    
    }else{
      $eroor = json_encode('blok');
    }
  }

}	
	echo $eroor;
?>