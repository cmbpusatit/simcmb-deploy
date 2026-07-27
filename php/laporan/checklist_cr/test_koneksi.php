<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "Testing koneksi dan session<br>";

session_name("jp");
session_start();

echo "Session: ";
var_dump($_SESSION);

// Coba koneksi DB default cabang
$koneksi = mysqli_connect("localhost", "cmb", "Cmb#2020", "cmb_jatinegara");
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
echo "Koneksi database berhasil.";
