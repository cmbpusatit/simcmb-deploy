<?php
require_once("../../include/sessionchecker.php");  
require_once("../../include/sessioninfo.php");  

$G_NAME = $_SESSION['G_NAME'];    
$G_COPYRIGHT = $_SESSION['G_COPYRIGHT'];        
$G_LOGO = $_SESSION['G_LOGO'];    
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $G_NAME?> - <?php echo $G_COPYRIGHT?></title>
    <link rel="shortcut icon" href="../../upload/<?php echo $G_LOGO?>">
    <style>
        #map_container {
            display: flex;
            height: 100vh;
        }
        #sidebar {
            width: 320px;
            display: flex;
            flex-direction: column;
            overflow: auto;
        }
        #map_content {
            flex: 1;
            position: relative;
        }
        #mapFrame {
            width: 100%;
            height: 100%;
        }
    </style>
</head>
<body>
    <div id="map_container">
        <!-- Kolom kiri untuk map_filter dan map_menu -->
        <div id="sidebar">
            <iframe src="map_filter.php" name="map_filter" style="width: 100%; height: 15%; border: none;"></iframe>
            <iframe src="map_menu.php" name="map_menu" style="width: 100%; height: 85%; border: none;"></iframe>
        </div>

        <!-- Kolom kanan untuk map_content -->
        <div id="map_content">
            <iframe id="mapFrame" src="map_blank.php" name="map_content"></iframe>
        </div>
    </div>
    <script>
        alert('Proses generate data membutuhkan waktu 1-2 menit, mohon ditunggu apabila data belum ter-update')
    </script>
</body>
</html>
