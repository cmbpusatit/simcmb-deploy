<?php     
require_once("../../include/sessionchecker.php");  
require_once("../../include/common.php");  
require_once("../../include/rupiah.php");  
require_once("../../include/mainconfig.php");  
require_once("../../include/db_functions.php");  
require_once("../../include/theme.php");  
require_once("../../include/sessioninfo.php");  
OpenDb();    
$s_user = $_SESSION['login'];  
$G_LOGO = $_SESSION['G_LOGO'];    
$g_title  			= "data_remaining_cash";
$g_nama_applikasi 	= "cmb";
$g_nama_user 			= $s_user;
if ($s_user == "Admin")
 {
 $g_nama_user = "Administrator";
 }
$g_tanggal_ini 		= date("d")." ".getBulanSingkat(date("m"))." ".date("Y");
$g_hari_ini 			= GetHari(date("Ymd"));

$id_proses ="";   
if (isset($_REQUEST["id_proses"]))   
  $id_proses=$_REQUEST["id_proses"];     
$tanggal_upload ="";   
if (isset($_REQUEST["tgl_upload"]))   
  $tanggal_upload=$_REQUEST["tgl_upload"];     

// $sql="select a.id_atm,sum(a.jumlah_denom_50) setoran_jumlah_50,sum(a.nominal_setoran_50) setoran_nominal_50,sum(a.jumlah_denom_100) setoran_jumlah_100,sum(a.nominal_setoran_100) setoran_nominal_100,b.jumlah_denom_50 pengisian_jumlah_50,b.nominal_pengisian_50 pengisian_nominal_50,b.jumlah_denom_100 pengisian_jumlah_100,b.nominal_pengisian_100 pengisian_nominal_100,sum(c.jumlah_denom_50) penarikan_jumlah_50,sum(c.nominal_penarikan_50) penarikan_nominal_50,sum(c.jumlah_denom_100) penarikan_jumlah_100,sum(c.nominal_penarikan_100) penarikan_nominal_100 from data_struk_atm_setoran_crm a join data_struk_atm_pengisian_crm b on a.id_proses=b.id_proses join data_struk_atm_penarikan_crm c on a.id_proses=c.id_proses where a.id_proses='$id_proses'";

$sql="select b.jumlah_denom_50 pengisian_jumlah_50,b.nominal_pengisian_50 pengisian_nominal_50,b.jumlah_denom_100 pengisian_jumlah_100,b.nominal_pengisian_100 pengisian_nominal_100 from data_struk_atm_pengisian_crm b where b.id_proses='$id_proses'";
$query=$koneksi->query($sql);
$data=mysqli_fetch_array($query);

//pengisian
$pengisian_jumlah_50=$data['pengisian_jumlah_50'];
$pengisian_nominal_50=$data['pengisian_nominal_50'];
$pengisian_jumlah_100=$data['pengisian_jumlah_100'];
$pengisian_nominal_100=$data['pengisian_nominal_100'];
$denom_pengisian=$pengisian_jumlah_50+$pengisian_jumlah_100;
$nominal_pengisian=$pengisian_nominal_50+$pengisian_nominal_100;


$start_record = GetValue_New($koneksi,"data_struk_atm_ej_recon_crm","setoran_start","id_proses='$id_proses'");
$end_record = GetValue_New($koneksi,"data_struk_atm_ej_recon_crm","setoran_end","id_proses='$id_proses'");
  
$sql="select a.id_atm,sum(a.jumlah_denom_50) setoran_jumlah_50,sum(a.nominal_setoran_50) setoran_nominal_50,sum(a.jumlah_denom_100) setoran_jumlah_100,sum(a.nominal_setoran_100) setoran_nominal_100,sum(nominal_setoran) setoran_nominal_all from data_struk_atm_setoran_crm a where a.id_proses='$id_proses' and (a.waktu between '$start_record' and '$end_record')";
$query=$koneksi->query($sql);
$data=mysqli_fetch_array($query);

//setoran
$id_atm=$data['id_atm'];
$setoran_jumlah_50=$data['setoran_jumlah_50'];
$setoran_nominal_50=$data['setoran_nominal_50'];
$setoran_jumlah_100=$data['setoran_jumlah_100'];
$setoran_nominal_100=$data['setoran_nominal_100'];
$denom_setoran=$setoran_jumlah_50+$setoran_jumlah_100;
$nominal_setoran=$setoran_nominal_50+$setoran_nominal_100;

//setoran+pengisian
$denom_50_sp=$setoran_jumlah_50+$pengisian_jumlah_50;
$denom_100_sp=$setoran_jumlah_100+$pengisian_jumlah_100;
$nominal_50_sp=$setoran_nominal_50+$pengisian_nominal_50;
$nominal_100_sp=$setoran_nominal_100+$pengisian_nominal_100;
$denom_sp=$denom_50_sp+$denom_100_sp;
$nominal_sp=$nominal_setoran+$nominal_pengisian;


$start_record = GetValue_New($koneksi,"data_struk_atm_ej_recon_crm","penarikan_start","id_proses='$id_proses'");
$end_record = GetValue_New($koneksi,"data_struk_atm_ej_recon_crm","penarikan_end","id_proses='$id_proses'");

$sql="select sum(c.jumlah_denom_50) penarikan_jumlah_50,sum(c.nominal_penarikan_50) penarikan_nominal_50,sum(c.jumlah_denom_100) penarikan_jumlah_100,sum(c.nominal_penarikan_100) penarikan_nominal_100,sum(c.nominal_penarikan) penarikan_nominal_all from data_struk_atm_penarikan_crm c where c.id_proses='$id_proses' and (c.waktu between '$start_record' and '$end_record')";
$query=$koneksi->query($sql);
$data=mysqli_fetch_array($query);

//penarikan
$penarikan_jumlah_50=$data['penarikan_jumlah_50'];
$penarikan_nominal_50=$data['penarikan_nominal_50'];
$penarikan_jumlah_100=$data['penarikan_jumlah_100'];
$penarikan_nominal_100=$data['penarikan_nominal_100'];
$denom_penarikan=$penarikan_jumlah_50+$penarikan_jumlah_100;
$nominal_penarikan=$data['penarikan_nominal_all'];

//setoran+pengisian-penarikan
$total_50=$denom_50_sp-$penarikan_jumlah_50;
$total_nominal_50=$nominal_50_sp-$penarikan_nominal_50;
$total_100=$denom_100_sp-$penarikan_jumlah_100;
$total_nominal_100=$nominal_100_sp-$penarikan_nominal_100;
$total_denom=$denom_sp-$denom_penarikan;
$total_nominal=$nominal_sp-$nominal_penarikan;

?>
<html xmlns="http://www.w3.org/1999/xhtml">   
<head>   
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />   
<title>DETAIL CRM ID <?php echo $id_atm?> TANGGAL <?php echo $tanggal_upload?></title>   
<link rel="icon" type="image/ico" href="../../upload/<?php echo $G_LOGO?>"/>
</head>
<body onload="document.getElementById('id').focus()">    
<TABLE align=center border=0 width="98%" height="100%" cellpadding="0" cellspacing="0" >
<TR height=5>
  <TD colspan=2><img width="70px" height="30px" src="../../upload/<?php echo $G_LOGO?>"></TD>
</TR>
<TR height=3 bgcolor=gray>
  <TD colspan=2></TD>
</TR>
<TR height=3 bgcolor=gray>
  <TD colspan=2></TD>
</TR>
<!-- Start Content -->
<TR valign=top>
  <TD colspan=2 width="100%">
  <table class="tab" id="table" border="0" style="border-collapse:collapse" width="100%" align="center" bordercolor="#000000" />    
    <tr >    
    <td >
    <br>
    <center><h3>DETAIL CRM ID <?php echo $id_atm?> TANGGAL <?php echo $tanggal_upload?> BY EJ</h3></center>
    </td >
    </tr > 
    </table>
    <table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="center" bordercolor="#000000" >    
    <tr height="30" align="center" class="header">    
        <td align="center" background="../style/style/formbg2.gif" style="color:white" rowspan=2>*</td>    		
        <td align="center" background="../style/style/formbg2.gif" style="color:white" colspan=2>DENOM@50.000</td>    		
        <td align="center" background="../style/style/formbg2.gif" style="color:white" colspan=2>DENOM@100.000</td>    		
        <td align="center" background="../style/style/formbg2.gif" style="color:white" colspan=2>TOTAL</td>    		
    </tr>
    <tr height="30" align="center" class="header">    
        <td align="center" background="../style/style/formbg2.gif" style="color:white">Jumlah</td>    		
        <td align="center" background="../style/style/formbg2.gif" style="color:white">Nominal</td>    		
        <td align="center" background="../style/style/formbg2.gif" style="color:white">Jumlah</td>    		
        <td align="center" background="../style/style/formbg2.gif" style="color:white">Nominal</td>    		
        <td align="center" background="../style/style/formbg2.gif" style="color:white">Jumlah Denom</td>    		
        <td align="center" background="../style/style/formbg2.gif" style="color:white">Nominal</td>    		
    </tr>
    <tr height="30" align="center" class="header">    
        <td align="center" background="../style/style/formbg2.gif" style="color:white">SETORAN</td>    		    		
        <td align="center"><?php echo $setoran_jumlah_50;?></td>    		    		
        <td align="center"><?php echo "Rp. ".number_format($setoran_nominal_50).".00";?></td>    		    		
        <td align="center"><?php echo $setoran_jumlah_100;?></td>    		    		
        <td align="center"><?php echo "Rp. ".number_format($setoran_nominal_100).".00";?></td>
        <td align="center"><?php echo $denom_setoran;?></td>
        <td align="center"><?php echo "Rp. ".number_format($nominal_setoran).".00";?></td>
    </tr>
    <tr height="30" align="center" class="header">    
        <td align="center" background="../style/style/formbg2.gif" style="color:white">PENGISIAN</td>    		    
        <td align="center"><?php echo $pengisian_jumlah_50;?></td>    		    		
        <td align="center"><?php echo "Rp. ".number_format($pengisian_nominal_50).".00";?></td>    		    		
        <td align="center"><?php echo $pengisian_jumlah_100;?></td>    		    		
        <td align="center"><?php echo "Rp. ".number_format($pengisian_nominal_100).".00";?></td>
        <td align="center"><?php echo $denom_pengisian;?></td>
        <td align="center"><?php echo "Rp. ".number_format($nominal_pengisian).".00";?></td> 		
    </tr>
    <tr height="30" align="center" class="header">    
        <td align="center" background="../style/style/formbg2.gif" style="color:white">SETORAN + PENGISIAN (A)</td>      			  
        <td align="center"><?php echo $denom_50_sp;?></td>    		    		
        <td align="center"><?php echo "Rp. ".number_format($nominal_50_sp).".00";?></td>    		    		
        <td align="center"><?php echo $denom_100_sp;?></td>    		    		
        <td align="center"><?php echo "Rp. ".number_format($nominal_100_sp).".00";?></td>
        <td align="center"><?php echo $denom_sp;?></td>
        <td align="center"><?php echo "Rp. ".number_format($nominal_sp).".00";?></td>  		
    </tr>
    <tr height="30" align="center" class="header">    
        <td align="center" background="../style/style/formbg2.gif" style="color:white">PENARIKAN (B)</td>
        <td align="center"><?php echo $penarikan_jumlah_50;?></td>    		    		
        <td align="center"><?php echo "Rp. ".number_format($penarikan_nominal_50).".00";?></td>    		    		
        <td align="center"><?php echo $penarikan_jumlah_100;?></td>    		    		
        <td align="center"><?php echo "Rp. ".number_format($penarikan_nominal_100).".00";?></td>
        <td align="center"><?php echo $denom_penarikan;?></td>
        <td align="center"><?php echo "Rp. ".number_format($nominal_penarikan).".00";?></td>    		    		
    </tr>
    <tr height="30" align="center" class="header">    
        <td align="center" background="../style/style/formbg2.gif" style="color:white">TOTAL ALL (A-B)</td>    	
        <td align="center"><?php echo $total_50;?></td>    		    		
        <td align="center"><?php echo "Rp. ".number_format($total_nominal_50).".00";?></td>    		    		
        <td align="center"><?php echo $total_100;?></td>    		    		
        <td align="center"><?php echo "Rp. ".number_format($total_nominal_100).".00";?></td>
        <td align="center"><?php echo $total_denom;?></td>
        <td align="center"><?php echo "Rp. ".number_format($total_nominal).".00";?></td> 	    		
    </tr>
    </table>    
  </TD>
</TR>  
<!--End Content -->  
<script language='JavaScript'>    
      Tables('table', 1, 0);    
</script>    
    <?php    if ($page==0){     
    $disback="style='visibility:hidden;'";    
    $disnext="style='visibility:visible;'";    
    }    
    if ($page<$total & $page>0){    
    $disback="style='visibility:visible;'";    
    $disnext="style='visibility:visible;'";    
    }    
    if ($page==$total-1 & $page>0){    
    $disback="style='visibility:visible;'";    
    $disnext="style='visibility:hidden;'";    
    }    
    if ($page==$total-1 & $page==0){    
    $disback="style='visibility:hidden;'";    
    $disnext="style='visibility:hidden;'";    
    }    
  ?>    
</TABLE>
</BODY>
</HTML>