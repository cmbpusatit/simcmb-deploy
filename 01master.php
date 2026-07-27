<?php
require_once("include/sessionchecker.php");
require_once("include/common.php");
require_once("include/rupiah.php");
require_once("include/mainconfig.php");
require_once("include/db_functions.php");
require_once("include/sessioninfo.php");

$s_user = $_SESSION['login'];
$s_nama = $_SESSION['nama'];
$s_role = $_SESSION['role_id'];
$user = $s_user;

$modul = "";
if (isset($_REQUEST["modul"]))
    $modul = $_REQUEST["modul"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Utility</title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <link rel="icon" type="image/ico" href="img/logo_new.png"/>
    <link href="css/stylesheets.css" rel="stylesheet" type="text/css" />
    <link href="css/ema_style.css" rel="stylesheet" type="text/css" />
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <style>
        /*
        * SOLUSI: Mengatasi link yang hilang karena warna putih di latar belakang putih.
        * .menu-link digunakan untuk link di dalam menu (yang berada di block-fill-white).
        * Menggunakan warna #333 (hitam gelap) agar terlihat kontras.
        * Semua state (normal, visited, hover, active) diatur agar warnanya konsisten.
        */
        .menu-link {
            color: #333 !important; /* Paksa warna teks menjadi hitam gelap */
            text-decoration: none !important;
        }
        .menu-link:visited,
        .menu-link:hover,
        .menu-link:active {
            color: #333 !important; /* Pertahankan warna hitam gelap setelah diklik/dikunjungi/di-hover */
            text-decoration: none !important;
            cursor: pointer;
        }
    </style>
    <script>

            $(document).ready(function() {
            function handleResponsive() {
                var width = $(window).width();
                if (width < 767) {
                    $('.menu').show();
                    $('.menu1').hide();
                } else {
                    $('.menu').hide();
                    $('.menu1').show();
                }
            }

            // Run on load and resize
            handleResponsive();
            $(window).resize(handleResponsive);
        });

        function get_db(new_db) {
            if (new_db) {
                top.location.href = "../erp/main.php?get_db=" + encodeURIComponent(new_db);
            }
        }

        function openInventory() {
            $.get('api_session.php', function(data) {
                console.log('API Response:', data); // Debug
                if (data.has_access) {
                    const params = new URLSearchParams({
                        username: data.username,
                        nama: data.nama,
                        role_id: data.role_id,
                        role_name: data.role_name,
                        id_cabang: data.id_cabang || '',
                        email: data.email || '',
                        token: data.token || '',
                        access_granted: '1',
                        source: 'erp'
                    });
                    // Try with parameters first, fallback to direct link
                    window.open('https://inventit.simcmbonline.com/?' + params.toString(), '_blank');
                    // Uncomment below for direct access testing:
                    // window.open('https://inventit.simcmbonline.com/', '_blank');
                } else {
                    alert('Access Denied: Only authorized users can access Inventory System. Role: ' + (data.role_name || 'Unknown'));
                }
            }).fail(function(xhr) {
                if (xhr.status === 403) {
                    alert('Access Denied: You do not have permission to access Inventory System.');
                } else {
                    alert('Session expired. Please login again.');
                }
            });
        }

    </script>
</head>

<body class="bg-img-num1">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="block block-fill-white">
                    <div class="content">
                        <div style="width: 100%;">
                            <table width='100%' cellpadding='10' cellspacing='10'>
                            <tr>
                            <td align='left' valign='top'>

<?php
$nama_modul = GetValue_New($koneksi, "adm_modul", "nama_modul", "modul='$modul'");
?>
<font class='mainTitle'><?php echo $nama_modul ?></font>
<hr style='background-color: #0080c0; height: 1px; border: 0;'>
<table border='0' cellpadding='2' cellspacing='0'>

<?php
$sql = "SELECT target, kode_menu, nama_menu, nama_folder
        FROM adm_role_menu_v
        WHERE modul='$modul' AND role_id='$s_role' AND status_aktif='Y'
        ORDER BY kode_menu";

$rs = mysqli_query($koneksi, $sql);

while ($row = mysqli_fetch_array($rs)) {
    $nama_folder = $row['nama_folder'];
    $target = $row['target'];
?>
<tr height=25>
    <td width='40' align='center' valign='top'></td>
    <td colspan=3 width='50' align='left' valign='top'></td>
    <td colspan=3 width='500' align='left' valign='top'>
        <?php
        // Tambahkan class 'menu-link' ke semua tag <a>
        if (strpos(strtoupper($row['nama_menu']), 'INVENTORY IT') !== false) { ?>
            <a href='javascript:openInventory()' class='menu-link'>
                <?= $row['kode_menu'] ?>.&nbsp;&nbsp;&nbsp;<?= $row['nama_menu'] ?>
            </a>
        <?php } elseif (strpos(strtoupper($row['nama_menu']), 'TICKETING') !== false) { ?>
            <a href='<?php echo $nama_folder ?>' target='_blank' class='menu-link'>
                <?= $row['kode_menu'] ?>.&nbsp;&nbsp;&nbsp;<?= $row['nama_menu'] ?>
            </a>
        <?php } elseif (strpos(strtoupper($row['nama_menu']), 'TICKETING IT') !== false) { ?>
            <a href='<?php echo $nama_folder ?>' target='_blank' class='menu-link'>
                <?= $row['kode_menu'] ?>.&nbsp;&nbsp;&nbsp;<?= $row['nama_menu'] ?>
            </a>
        <?php } else { ?>
            <a href='<?php echo $nama_folder ?>' target='<?= $target ?>' class='menu-link'>
                <?= $row['kode_menu'] ?>.&nbsp;&nbsp;&nbsp;<?= $row['nama_menu'] ?>
            </a>
        <?php } ?>
    </td>
</tr>
<?php
}
?>
</table>

<br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>
<br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>

</td>
</tr>
</table>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>