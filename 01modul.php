<?php 
require_once("include/sessionchecker.php");  
require_once("include/common.php");  
require_once("include/rupiah.php");  
require_once("include/mainconfig.php");  
require_once("include/db_functions.php");  
//require_once("include/theme.php");  
require_once("include/sessioninfo.php");  
//require_once("classes/tc_calendar.php");  
$s_user = $_SESSION['login'];  
$s_nama = $_SESSION['nama'];  
$s_role = $_SESSION['role_id'];    
	OpenDb();  
$user = $s_user;

$modul = "";  
if (isset($_REQUEST["modul"]))  
  $modul=$_REQUEST["modul"];

?>
<!DOCTYPE html>
<html lang="en">
<head>        
    <title>Utility</title>
    
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    
    <link rel="icon" type="image/ico" href="img/logo_new.png"/>
    
    <link href="css/stylesheets.css" rel="stylesheet" type="text/css" />        
    
<!--    <script type='text/javascript' src='js/plugins/jquery/jquery.min.js'></script>
    <script type='text/javascript' src='js/plugins/jquery/jquery-ui.min.js'></script>   
    <script type='text/javascript' src='js/plugins/jquery/jquery-migrate.min.js'></script>
    <script type='text/javascript' src='js/plugins/jquery/globalize.js'></script>    
    <script type='text/javascript' src='js/plugins/bootstrap/bootstrap.min.js'></script>
    
    <script type='text/javascript' src='js/plugins/uniform/jquery.uniform.min.js'></script>
    
    <script type='text/javascript' src='js/plugins/knob/jquery.knob.js'></script>
    <script type='text/javascript' src='js/plugins/sparkline/jquery.sparkline.min.js'></script>
    
    <script type='text/javascript' src='js/plugins/flot/jquery.flot.js'></script>
    <script type='text/javascript' src='js/plugins/flot/jquery.flot.pie.js'></script>    
    <script type='text/javascript' src='js/plugins/flot/jquery.flot.resize.js'></script>
    
    <script type='text/javascript' src='js/plugins.js'></script>    
    <script type='text/javascript' src='js/actions.js'></script>    
    <script type='text/javascript' src='js/charts.js'></script>
    <script type='text/javascript' src='js/settings.js'></script>
-->
	<link href="css/ema_style.css" rel="stylesheet" type="text/css" />
    <script language=JavaScript>
	function logout() {
    if (confirm("Anda yakin akan menutup Aplikasi SIM ini?"))
		document.location.href="logout.php";
	}	
	function get_db(new_db){
        top.location.href="../erp/main.php?get_db="+new_db;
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
// $nama_modul = GetValue_New($koneksi,"adm_modul","nama_modul","modul='$modul'");
?>    
<font class='mainTitle'><?php echo "MODUL APLIKASI"?></font>
<hr style='background-color: #0080c0; height: 1px; border: 0;'>
<table border='0' cellpadding='2' cellspacing='0'>
<?php 
//$sql = "select * from adm_menu where modul='$modul' order by kode_menu";
$sql = "select distinct modul from adm_role_menu_v where role_id='$s_role' order by modul";
$rs = mysqli_query($koneksi,$sql);
while ($row = mysqli_fetch_array($rs))
{
    $nama_modul = GetValue_New($koneksi,"adm_modul","nama_modul","modul='$row[modul]'");
?>
<tr height=25>
    <td width='40' align='center' valign='top'>
    </td>
    <td colspan=3 width='50' align='left' valign='top'>
    </td>
    <td colspan=3 width='500' align='left' valign='top'>
        <a href='01master.php?modul=<?php echo $row[modul]?>' target='framemain'>
		<span class="icon-pencil"></span>&nbsp;&nbsp;&nbsp;
        <?php echo $nama_modul?>
        </a>
    </td>
</tr>
<?php 

}
?>
<tr height=25>
    <td width='40' align='center' valign='top'>
    </td>
    <td colspan=3 width='50' align='left' valign='top'>
    </td>
    <td colspan=3 width='500' align='left' valign='top'>
        <a href='JavaScript:logout()'>
        <span class="icon-off" style="color:red"></span>&nbsp;&nbsp;&nbsp;
        <font color=red>Log Out</font>
        </a>
    </td>
</tr>
<?php
if($_SESSION[login]=='cmb_pusat'){
?>
<tr height=25>
    <td width='40' align='center' valign='top'>
    </td>
    <td colspan=3 width='50' align='left' valign='top'>
    </td>
    <td colspan=3 width='500' align='left' valign='top'>
        <select name="dbnya" onChange="get_db(this.value)">
            <?php
            $link = mysqli_connect('localhost', 'cmb', 'Cmb#2020');
            $q="SELECT case when schema_name='cmb_admin2' then 'PUSAT' when schema_name='cmb_bandung' then 'BANDUNG' when schema_name='cmb_banyuwangi' then 'BANYUWANGI' when schema_name='cmb_bojonegoro' then 'BOJONEGORO' when schema_name='cmb_jaksel' then 'BSDS' when schema_name='cmb_jatinegara' then 'JATINEGARA & JAKUT' when schema_name='cmb_karawang' then 'KARAWANG' when schema_name='cmb_kediri' then 'KEDIRI' when schema_name='cmb_sleman' then 'JOGJA' else 'SURABAYA & MOJOKERTO' end s_n,schema_name from INFORMATION_SCHEMA.SCHEMATA where (schema_name='cmb_admin2' or schema_name='cmb_bandung' or schema_name='cmb_bandung' or schema_name='cmb_banyuwangi' or schema_name='cmb_bojonegoro' or schema_name='cmb_jaksel' or schema_name='cmb_jatinegara' or schema_name='cmb_karawang' or schema_name='cmb_kediri' or schema_name='cmb_sleman' or schema_name='cmb_surabaya')";
            $sql=mysqli_query($link,$q);
            while($data=mysqli_fetch_array($sql)){
            ?>
            <option value="<?php echo $data[schema_name]?>" <?php if($data[schema_name]==$_SESSION['G_DATABASE']) echo 'selected'?>><?php echo $data[s_n]?></option>
            <?php
            }
            ?>
        </select>
    </td>
</tr>
<?php
}
?>
</table>

<br>
<br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>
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