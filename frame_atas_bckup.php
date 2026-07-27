<?php 
require_once("include/sessionchecker.php");  
require_once("include/sessioninfo.php");  
require_once("include/mainconfig.php");  
require_once("include/db_functions.php");  

$s_user = $_SESSION['login'];  
$s_nama = $_SESSION['nama'];  
$s_role = $_SESSION['role_id'];    

$G_NAME = $_SESSION['G_NAME'];    
$G_COPYRIGHT = $_SESSION['G_COPYRIGHT'];    
$G_LOGO = $_SESSION['G_LOGO'];    

?>

<!DOCTYPE html>
<html lang="en">
<head>        
    <title></title>
    
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    
    <link rel="icon" type="image/ico" href="upload/<?php echo $G_LOGO?>"/>
    
    <link href="css/stylesheets.css" rel="stylesheet" type="text/css" />        
	<script language=JavaScript>
	function logout() {
    if (confirm("Anda yakin akan menutup Aplikasi SIM ini?"))
		document.location.href="logout.php";
	}	
	
	</script>
</head>
<body class="bg-img-num1"> 
    <div class="container">        
        <div class="row">                   
            <div class="col-md-12">
                
                 <nav class="navbar brb" role="navigation">
                    <div class="navbar-header">
                        <a class="navbar-brand" href=""><img width=25 height=25 src="upload/<?php echo $G_LOGO?>"/></a>
                        <ul class="nav navbar-nav">
						<?php 
						OpenDb();
						//$sql = "select * from adm_modul order by modul";
						$sql = "select distinct modul from adm_role_menu_v where role_id='$s_role' order by modul";
						//echo $sql;
						$rs = mysqli_query($koneksi,$sql);
						while ($row = mysqli_fetch_array($rs))
						{
							$nama_modul = GetValue_New($koneksi,"adm_modul","nama_modul","modul='$row[modul]'");
						?>
                            <li class="dropdown"><a href="01master.php?modul=<?php echo $row[modul]?>" target="framemain"><span class="icon-pencil"></span><?php echo $nama_modul?></a></li>
						<?php 
						}
						?>	
                            <li class="dropdown"><a href="JavaScript:logout()"><span class="icon-off" style="color:red"></span><font color=red>Log Out</font></a></li>
							
                        </ul>
                    </div>
                </nav>               

            </div>            
        </div>
	
    </div>
    
</body>
</html>