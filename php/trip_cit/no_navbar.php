<?php
// You can include session info if needed
require_once("include/sessionchecker.php");
require_once("include/sessioninfo.php");

$_SESSION['G_NAME'] = "My System";
$_SESSION['G_COPYRIGHT'] = "2025 All Rights Reserved";
$_SESSION['G_LOGO'] = "favicon.ico";

// Redirect this through the same logic or handle here
?>
<!-- Simple content without header/footer -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <title>Halaman Tanpa Navbar</title>
</head>
<body>
    <h1>Ini Halaman Tanpa Navbar & Footer</h1>
    <p>Konten spesifik Anda bisa ditaruh di sini.</p>
</body>
</html>
