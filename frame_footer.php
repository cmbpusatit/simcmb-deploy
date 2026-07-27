<?php
require_once("include/sessionchecker.php");  
require_once("include/sessioninfo.php");
require_once("include/mainconfig.php");
require_once("include/db_functions.php");

$s_user = $_SESSION[login];  
$s_nama = $_SESSION[nama];  
$s_role = $_SESSION[role_id];    

$G_NAME = $_SESSION[G_NAME];    
$G_COPYRIGHT = $_SESSION[G_COPYRIGHT];    

?>

<!DOCTYPE html>
<html lang="en">
<head>        
   
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    
    <link rel="icon" type="image/ico" href="img/logo_new.png"/>
    
    <link href="css/stylesheets.css" rel="stylesheet" type="text/css" />        
    
</head>
<body class="bg-img-num1"> 
    <div class="container">        
        <div class="row">                   
            <div class="col-md-12">
                @<?php
                $ip_footer = !empty($_SERVER['HTTP_CF_CONNECTING_IP']) ? $_SERVER['HTTP_CF_CONNECTING_IP'] : $_SERVER['REMOTE_ADDR'];
                echo $G_COPYRIGHT." || user: ".$s_user." || ip: ".$ip_footer." || protocol: ".($_SERVER['HTTPS'] == 'on' ? 'HTTPS' : 'HTTP');
                ?>
            </div>            
        </div>
	
    </div>
    
</body>
</html>

<?php
$q = "select kode from cmb_admin2.adm_system where kategori='MAINTENANCE'";
$sql = $koneksi->query($q);
$data = mysqli_fetch_array($sql);

if ($data['kode'] == 'OK') {
    ?>

    <script>
        alert('Perhatian Sistem Sedang Dalam Tahap Maintenance, Mohon Maaf Jika Ada Kegiatan Yang Terganggu');
    </script>

    <?php
}
?>