<?php     
require_once("../../include/sessionchecker.php");  
require_once("../../include/common.php");  
require_once("../../include/rupiah.php");  
require_once("../../include/mainconfig.php");  
require_once("../../include/db_functions.php");  
require_once("../../include/theme.php");  
require_once("../../include/sessioninfo.php");  
OpenDb();    
$s_user = $_SESSION[login];  
$G_LOGO = $_SESSION[G_LOGO];    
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

$isi =0;   
if (isset($_REQUEST["isi"]))   
  $isi=$_REQUEST["isi"];     

$tarik =0;   
if (isset($_REQUEST["tarik"]))   
  $tarik=$_REQUEST["tarik"];     

$tanggal_upload ="";   
if (isset($_REQUEST["tgl_upload"]))   
  $tanggal_upload=$_REQUEST["tgl_upload"];     

$sql="select a.* from data_struk_atm_ej_recon_v a where a.id_proses='$id_proses'";
$query=$koneksi->query($sql);
$data=mysqli_fetch_array($query);

$id_atm=$data['id_atm'];

//pengisian
// $denom_pengisian=$data['pengisian_nominal']/($data['denom']*1);
$denom_pengisian=$isi/($data['denom']*1);
$nominal_pengisian=$isi;

//penarikan
// $denom_penarikan=$data['penarikan_nominal']/($data['denom']*1);
$denom_penarikan=$tarik/($data['denom']*1);
$nominal_penarikan=$tarik;

//total
$total_denom=($denom_pengisian-$denom_penarikan)*1;
$total_nominal=($nominal_pengisian-$nominal_penarikan);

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
    <center><h3><b>DETAIL ATM ID <?php echo $id_atm?> TANGGAL <?php echo $tanggal_upload?> BY EJ</b></h3></center>
    </td >
    </tr > 
    </table>
    <table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="center" bordercolor="#000000" >    
    <tr height="30" align="center" class="header">    
        <td align="center" background="../style/style/formbg2.gif" style="color:white" rowspan=2>*</td>    		   		
        <td align="center" background="../style/style/formbg2.gif" style="color:white" colspan=2>TOTAL</td>    		
    </tr>
    <tr height="30" align="center" class="header">      		
        <td align="center" background="../style/style/formbg2.gif" style="color:white">Jumlah Lembar</td>    		
        <td align="center" background="../style/style/formbg2.gif" style="color:white">Nominal</td>    		
    </tr>
    <tr height="30" align="center" class="header">    
        <td align="center" background="../style/style/formbg2.gif" style="color:white">PENGISIAN (A)</td>    		    
        <td align="center"><?php echo $denom_pengisian;?></td>
        <td align="center"><?php echo "Rp. ".number_format($nominal_pengisian).".00";?></td> 		
    </tr>
    <tr height="30" align="center" class="header">    
        <td align="center" background="../style/style/formbg2.gif" style="color:white">PENARIKAN (B)</td>
        <td align="center"><?php echo $denom_penarikan;?></td>
        <td align="center"><?php echo "Rp. ".number_format($nominal_penarikan).".00";?></td>    		    		
    </tr>
    <tr height="30" align="center" class="header">    
        <td align="center" background="../style/style/formbg2.gif" style="color:white">TOTAL ALL (A-B)</td>    	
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