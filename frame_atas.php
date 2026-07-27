<?php
require_once("include/sessionchecker.php");
require_once("include/sessioninfo.php");
require_once("include/mainconfig.php");
require_once("include/db_functions.php");
require_once("include/sso.php");

// Debug session start
session_start();
if (!isset($_SESSION['login'])) {
    die("Session not initialized properly");
}

$s_user = $_SESSION['login'] ?? 'UNKNOWN_USER';
$s_nama = $_SESSION['nama'] ?? 'UNKNOWN_NAME';
$s_role = $_SESSION['role_id'] ?? 0;

$G_NAME = $_SESSION['G_NAME'] ?? 'Application';
$G_COPYRIGHT = $_SESSION['G_COPYRIGHT'] ?? '';
$G_LOGO = $_SESSION['G_LOGO'] ?? 'default_logo.png';

// Verify database connection
OpenDb();
if (!$koneksi) {
    die("Database connection failed");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title><?php echo htmlspecialchars($G_NAME); ?></title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <link rel="icon" type="image/ico" href="upload/<?php echo htmlspecialchars($G_LOGO); ?>" />
    <link href="css/stylesheets.css" rel="stylesheet" type="text/css" />
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script language=JavaScript>
        function logout() {
            if (confirm("Anda yakin akan menutup Aplikasi SIM ini?")) {
                document.location.href = "logout.php";
            }
        }
    </script>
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
        
    </script>
    <style>
        .navbar {
            background: linear-gradient(to bottom, #142437ff 0%, #2a4c67ff 100%);
            min-height: 50px;
            margin-bottom: 0;
            border: none;
            border-radius: 0;
        }
        
        .navbar-brand img {
            margin-top: -5px;
        }
        
        .navbar-nav > a {
            height: 40px;
            color: #FFF;
            text-transform: uppercase;
            text-decoration: none;
            text-align: center;
            display: block;
            float: left;
            width: auto;
            min-width: 120px;
            position: relative;
            border-left: 1px solid rgba(255,255,255,0.1);
            border-right: 1px solid rgba(0,0,0,0.2);
            padding: 13px 15px 9px 35px;
            font-size: 11px;
            font-weight: bold;
            line-height: 17px;
            transition: all 0.3s ease;
        }
        
        .navbar-nav > a:hover {
            background: rgba(255,255,255,0.1);
        }
        
        .navbar-nav > a > span {
            font-size: 14px;
            color: #4e809aff;
            position: absolute;
            left: 12px;
            top: 13px;
        }
        
        .navbar-nav a {
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
        }
        
        .navbar-nav select {
            margin: 8px 15px;
            padding: 5px;
            background: rgba(255,255,255,0.9);
            border: none;
            border-radius: 3px;
        }
        
        @media (max-width: 767px) {
            .navbar-nav > a {
                width: 100%;
                text-align: left;
            }
        }
    </style>
</head>

<body class="bg-img-num1">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <nav class="navbar brb" role="navigation">
                    <div class="navbar-header">
                        <a class="navbar-brand" href="#">
                            <img width=25 height=25 src="upload/<?php echo htmlspecialchars($G_LOGO); ?>" alt="<?php echo htmlspecialchars($G_NAME); ?>" />
                        </a>
                        
                        <?php
                        // Get accessible modules
                        $sql = "SELECT DISTINCT a.modul 
                                FROM adm_role_menu_v a 
                                JOIN adm_modul m ON a.modul = m.modul
                                WHERE a.role_id = ? 
                                AND a.status_aktif = 'Y'
                                ORDER BY m.urut ASC";
                                
                        $stmt = mysqli_prepare($koneksi, $sql);
                        mysqli_stmt_bind_param($stmt, "i", $s_role);
                        mysqli_stmt_execute($stmt);
                        $rs = mysqli_stmt_get_result($stmt);
                        
                        if (!$rs) {
                            echo "<!-- Query error: " . htmlspecialchars(mysqli_error($koneksi)) . " -->";
                        }
                        
                        $module_count = 0;
                        
                        if (mysqli_num_rows($rs) > 0) {
                            while ($row = mysqli_fetch_assoc($rs)) {
                                $modul = $row['modul'];
                                $nama_modul = GetValue_New($koneksi, "adm_modul", "nama_modul", "modul='".mysqli_real_escape_string($koneksi, $modul)."'");
                                $url_modul = GetValue_New($koneksi, "adm_modul", "url_modul", "modul='".mysqli_real_escape_string($koneksi, $modul)."'");
                                
                                if ($nama_modul && $url_modul) {
                                    echo '<div class="navbar-nav menu1">';
                                    echo '<a href="'.htmlspecialchars($url_modul).'" target="framemain">';
                                    echo '<span class="icon-pencil"></span>'.htmlspecialchars($nama_modul);
                                    echo '</a>';
                                    echo '</div>';
                                    $module_count++;
                                }
                            }
                        }
                        
                        if ($module_count === 0) {
                            echo '<div class="navbar-nav menu1">';
                            echo '<a href="#" style="color:orange"><span class="icon-warning"></span>No Modules Available</a>';
                            echo '</div>';
                        }
                        ?>
                        
                        <div class="navbar-nav menu1">
                            <a href="JavaScript:logout()"><span class="icon-off" style="color:red"></span>
                                <font color="red">Log Out</font>
                            </a>
                        </div>
                        
                        <?php
                        // Database selector for admin
                        if ($s_role == 1000 || $s_role == 1040 || $s_role == 1032) {
                            $q = "SELECT * FROM cmb_admin2.list_db_cabang_2022 ORDER BY schema_name ASC";
                            $sql = mysqli_query($koneksi, $q);
                            
                            if ($sql && mysqli_num_rows($sql) > 0) {
                                echo '<div class="navbar-nav menu1">';
                                echo '<select name="dbnya" onChange="get_db(this.value)">';
                                
                                while ($data = mysqli_fetch_assoc($sql)) {
                                    $selected = ($data['schema_name'] == ($_SESSION['G_DATABASE'] ?? '')) ? 'selected' : '';
                                    echo '<option value="'.htmlspecialchars($data['schema_name']).'" '.$selected.'>';
                                    echo htmlspecialchars($data['s_n'] ?? $data['schema_name']);
                                    echo '</option>';
                                }
                                
                                echo '</select>';
                                echo '</div>';
                            }
                        }
                        ?>
                        
                        <div class="navbar-nav menu" style="display:none">
                            <a href="01modul.php" target="framemain"><span class="icon-list"></span>Modul</a>
                        </div>
                    </div>
                </nav>
            </div>
        </div>
    </div>
</body>
</html>