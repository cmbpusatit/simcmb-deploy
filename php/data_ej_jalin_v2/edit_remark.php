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
$g_title  			= "edit_remark";
$g_nama_applikasi 	= "cmb_admin";
$g_nama_user 			= $s_user;
if ($s_user == "Admin")
 {
 $g_nama_user = "Administrator";
 }
$g_tanggal_ini 		= date("d")." ".getBulanSingkat(date("m"))." ".date("Y");
$g_hari_ini 			= GetHari(date("Ymd"));

$p_vendor ="";   
if (isset($_REQUEST["p_vendor"]))   
  $p_vendor=$_REQUEST["p_vendor"];   

$p_id_hdr ="";   
if (isset($_REQUEST["p_id_hdr"]))   
  $p_id_hdr=$_REQUEST["p_id_hdr"];      

$p_remark ="";   
if (isset($_REQUEST["p_remark"]))   
  $p_remark=$_REQUEST["p_remark"];   
  

if(isset($_REQUEST['p_save'])){


  $created_by  = $_SESSION["login"];    
  $created_date  = date("Y-m-d H:i:s");    

  $get_data=GetValue("remark_lap_ej","COUNT(1)","id_hdr='$p_id_hdr' and vendor='$p_vendor' and type='JALIN'");

  if($get_data==0){
    $rs=$koneksi->query("insert into remark_lap_ej set id_hdr='$p_id_hdr',vendor='$p_vendor',type='JALIN',remark='$p_remark',created_by='$created_by',created_date='$created_date'");
  }else{
    $rs=$koneksi->query("update remark_lap_ej set vendor='$p_vendor',type='JALIN',remark='$p_remark',updated_by='$created_by',updated_date='$created_date' where id_hdr='$p_id_hdr'");
  }

  if($rs)  
  {          
    ?>   
    <script language="JavaScript">   
      opener.refresh();   
      window.close();   
    </script>   
    <?php        
  }  

}


$q="select * from remark_lap_ej where id_hdr='$p_id_hdr' and vendor='$p_vendor' and type='JALIN'";
$sql=$koneksi->query($q);
while($d=mysqli_fetch_array($sql)){
  $p_remark=$d['remark'];
}

?>
<body onload="document.getElementById('id').focus()">    
<TABLE align=center border=0 width="98%" height="100%" cellpadding="0" cellspacing="0" >
<TR height=5>
  <TD colspan=2></TD>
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
<form method="post" enctype="multipart/form-data" action="edit_remark.php">
    <table class="tab" id="table" border="0" style="border-collapse:collapse" width="100%" align="center" bordercolor="#000000" />    
    <tr >    
    <td >
<h1>UBAH KETERANGAN</h1>
    </td >
    </tr >    
    <tr >    
    <td >
      <textarea name="p_remark" rows=10 cols=30><?=$p_remark?></textarea>
<input name="p_save" type="submit" value="S I M P A N">
<input type=hidden id=p_id_hdr name=p_id_hdr value="<?php echo $p_id_hdr?>">
<input type=hidden id=p_vendor name=p_vendor value="<?php echo $p_vendor?>">
  </TD>   
</TR>
</table>
</form>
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

