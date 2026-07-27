<?php
require_once("include/sessionchecker.php");  
require_once("include/sessioninfo.php");  

if (isset($_REQUEST['get_db'])) {
    $_SESSION['G_DATABASE'] = $_REQUEST['get_db'];
    header("location:../erp/main.php");
    exit;
}

$s_user = $_SESSION['login'];  
$s_nama = $_SESSION['nama'];  
$s_role = $_SESSION['role_id'];    

$G_NAME      = $_SESSION['G_NAME'];    
$G_COPYRIGHT = $_SESSION['G_COPYRIGHT'];        
$G_LOGO      = $_SESSION['G_LOGO'];    

// Deteksi file khusus tanpa frame (header/footer)
$current_file = isset($_REQUEST['page']) ? $_REQUEST['page'] : '';
$no_frame_files = ['trip_cit_mobile.php']; // nama file PHP yang tidak pakai frame

// Default frame path
if ($_SESSION['G_DATABASE'] !== 'cmb_admin2' && $_SESSION['G_DATABASE'] !== 'cmb_admin') {
    $frame_atas   = "../erp_91763574/frame_atas.php";
    $frame_main   = "../erp_91763574/frame_main.php";
    $frame_footer = "../erp_91763574/frame_footer.php";
} else {
    $frame_atas   = "frame_atas.php";
    $frame_main   = "frame_main.php";
    $frame_footer = "frame_footer.php";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <title><?= htmlspecialchars($G_NAME) ?> - <?= htmlspecialchars($G_COPYRIGHT) ?></title>
    <link rel="shortcut icon" href="upload/<?= htmlspecialchars($G_LOGO) ?>">
</head>

<?php if (!in_array($current_file, $no_frame_files)): ?>
    <!-- TAMPILKAN frameset seperti biasa -->
    <frameset border="0" frameborder="0" framespacing="0" rows="42,*,20">
        <frame name="frametop" id="frametop" src="<?= $frame_atas ?>" scrolling="no" noresize="noresize" />
        <frame name="framemain" id="framemain" src="<?= $frame_main ?>" scrolling="yes" noresize="noresize"/>
        <frame name="framebawah" id="framebawah" src="<?= $frame_footer ?>" scrolling="no" noresize="noresize" />
    </frameset>
<?php endif; ?>

<noframes>
    <body>
        <p>Browser Anda tidak mendukung frames. Silakan gunakan browser yang lebih modern.</p>
    </body>
</noframes>
</html>