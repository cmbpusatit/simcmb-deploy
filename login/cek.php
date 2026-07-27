<?php
require_once('../include/mainconfig.php');
require_once('../include/db_functions.php');

function get_client_ip() {
    // Cloudflare: HTTP_CF_CONNECTING_IP selalu berisi IP asli client, prioritas utama
    if (!empty($_SERVER['HTTP_CF_CONNECTING_IP'])) {
        $ip = trim($_SERVER['HTTP_CF_CONNECTING_IP']);
        if (filter_var($ip, FILTER_VALIDATE_IP)) return $ip;
    }
    // Nginx/ALB: ambil IP pertama dari X-Forwarded-For
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = trim(explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0]);
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) return $ip;
    }
    if (!empty($_SERVER['HTTP_X_REAL_IP'])) {
        $ip = trim($_SERVER['HTTP_X_REAL_IP']);
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) return $ip;
    }
    return $_SERVER['REMOTE_ADDR'] ?? null;
}

$ip = get_client_ip();
$ip_set = $ip ? "ip_address='$ip'," : "";

$username  = "";   
if (isset($_REQUEST["username"]))    
  $username=$_REQUEST["username"];    

$password  = "";   
if (isset($_REQUEST["password"]))    
  $password=$_REQUEST["password"];    

if ($username != "admin") $eroor ="lol";

$username = mysqli_real_escape_string($koneksi, htmlspecialchars($username));
$password = mysqli_real_escape_string($koneksi, htmlspecialchars($password));

$sql ="select * from adm_user where username='$username' and password='$password' and status_aktif=0";
$rs = mysqli_query($koneksi,$sql);
$num_rows = mysqli_num_rows($rs);

if ($num_rows == 0)
{

  $get_kali=GetValue("adm_user","gagal_kali","username='$username'");

  if($get_kali < 3){
    $get_kali_p_1=$get_kali+1;

    $sql ="update adm_user set {$ip_set}gagal_kali='$get_kali_p_1' where username='$username'";
    $rs = mysqli_query($koneksi,$sql);
    $eroor = json_encode(false);
  }elseif($get_kali==3){
    $eroor = json_encode('blok');
    $sql ="update adm_user set {$ip_set}status_aktif=1 where username='$username'";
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
    $sql ="update adm_user set {$ip_set}gagal_kali=0 where username='$username'";
    $rs = mysqli_query($koneksi,$sql);

    $permitted_chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $token=substr(str_shuffle($permitted_chars), 0, 16);

    $sql ="update adm_user set {$ip_set}token='$token' where username='$username'";
    $rs = mysqli_query($koneksi,$sql);

    $eroor = json_encode(true);
  }else{
    if($get_kali < 3){

      $sql ="update adm_user set {$ip_set}gagal_kali=0 where username='$username'";
      $rs = mysqli_query($koneksi,$sql);
  
      $permitted_chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
      $token=substr(str_shuffle($permitted_chars), 0, 16);
  
      $sql ="update adm_user set {$ip_set}token='$token' where username='$username'";
      $rs = mysqli_query($koneksi,$sql);
  
      $eroor = json_encode(true);
    
    }else{
      $eroor = json_encode('blok');
    }
  }

}	
	echo $eroor;