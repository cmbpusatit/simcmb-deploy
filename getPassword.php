<?php
require_once("include/common.php");
require_once("include/mainconfig.php");  
require_once("include/db_functions.php");    

session_start();

$p_pass = $_POST['p_pass'];
$pass = 'Vendor-CAKPUSAT';

if($p_pass == $pass)
{
    $ret['status'] = true;
    $_SESSION['s_pass'] = $p_pass;
}
else
{
    $ret['status'] = false;
    unset($_SESSION['s_pass']);
}

echo json_encode($ret);