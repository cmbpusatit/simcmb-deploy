<?php    
require_once("../../include/sessionchecker.php");  
require_once("../../include/common.php");  
require_once("../../include/rupiah.php");  
require_once("../../include/mainconfig.php"); 
require_once("../../include/db_functions.php");  
require_once("../../include/sessioninfo.php");  
$s_user = $_SESSION['login'];  
$s_panggilan = $_SESSION['panggilan'];  
$s_unit = $_SESSION['unit'];    
$sub_unit = $_SESSION['sub_unit']; 
OpenDb();    

$p_db ="";    
if (isset($_REQUEST["p_db"]))    
  $p_db=$_REQUEST["p_db"];

$p_vendor ="";    
if (isset($_REQUEST["p_vendor"]))    
  $p_vendor=$_REQUEST["p_vendor"];

$p_tanggal =date("Y-m-d");    
if (isset($_REQUEST["p_tanggal"]))    
  $p_tanggal=$_REQUEST["p_tanggal"];   

?>   
<html >   
<link rel="stylesheet" type="text/css" href="../../style/style/style.css">   
<meta http-equiv="pragma" content="no-cache">   
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />   
<title>Detail Admin CPC</title>   
<link rel="stylesheet" type="text/css" href="../../style/style/tooltips.css">   
<script language="javascript" src="../../script/script/tooltips.js"></script>   
<script language="javascript" src="../../script/script/tables.js"></script>   
<script language="javascript" src="../../script/script/tools.js"></script>   
<meta http-equiv=Content-Type content="text/html; charset=windows-1252"> 
<meta name=ProgId content=Excel.Sheet> 
<meta name=Generator content="Microsoft Excel 11"> 
<link rel=File-List href="header_files/filelist.xml"> 
<link rel=Edit-Time-Data href="header_files/editdata.mso"> 
<link rel=OLE-Object-Data href="header_files/oledata.mso"> 
 
</head>   
<body>   
<TABLE align=center border=0 width="98%" cellpadding="0" cellspacing="0" > 
    <tr>   
    <td COLSPAN=2 align="right">   
        <a href="#" onClick="window.print();"><img src="../images/ico/print.png" border="0"/>Cetak</a>  
        <a href="#" onclick="window.close();"><img src="../images/ico/exit.png" width="16" height="16" border="0" />Tutup</a></td>   
  </tr>   
</table>   
<table border="0" cellpadding="10" cellpadding="5" width="100%" align="left">   
<?php  include("../common/inc_header.php"); ?>
<tr><td align="left" valign="top">   
<center>   
  <font size="4"><strong>Detail Admin CPC Realisasi Tanggal <?=date('d M Y',strtotime($p_tanggal))?> <?=$p_vendor?></strong></font>
 </center><br /><br />   
</font>   
  <table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="left" bordercolor="#000000">   
    <tr bgcolor=gray height="30">   
        <td width="4%" align="center">No</td>   
            <th>ID MESIN</th>
            <th>LOKASI</th>
            <th>REMAINING</th>
     </tr>   
<?php        
  OpenDb();   

    if($p_db=='cmb_jatinegara' || $p_db == 'cmb_jaksel' || $p_db == 'cmb_surabaya'){
      $wh = "$p_db.get_vendor(a.id_atm) = '$p_vendor'";
    }else{
      $wh="1=1";
    }

    $sql="select
    *
    from
    $p_db.data_schedule_daily_return_admin_v a
    where
    a.realisasi_tanggal ='$p_tanggal' 
    and $wh
    and substr(id_atm,1,3) <> 'S1R'";   
    $result=mysqli_query($koneksi,$sql);   
    if ($page==0)   
      $cnt = 0;   
    else   
    $cnt = (int)$page*(int)$varbaris;   
           $sum_jml = 0;
           $sum_jml_ret = 0;
    while ($row = mysqli_fetch_array($result)){

      $lokasi = GetValue("$p_db.data_mesin","lokasi","id_atm='$row[id_atm]' and denom='$row[denom]'");

      $sum_jml=$sum_jml+$row['return_total_remaining'];

            $bg='';
            if(empty($row['return_total_remaining']))
            {
              $bg='red';
            }
   ?>   
        <tr height="25" bgcolor="<?=$bg?>">   
          <td align="center"><?php echo  ++$cnt ?></td>   
          <td><?php echo $row['id_atm']?></td>
          <td><?php echo $lokasi?></td>
					<td align=right><?php echo number_format($row['return_total_remaining']); ?>&nbsp;&nbsp;</td> 
        </tr>   
        <?php  } CloseDb();?>       
        <tr height="25">   
          <td align="center"></td>   
          <td align="center" colspan=2><b>SUB TOTAL ATM</b></td>   
          <td align=right><?php echo number_format($sum_jml); ?>&nbsp;&nbsp;</td> 
        </tr>   
  </table>   

  <table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="left" bordercolor="#000000">   
    <tr bgcolor=gray height="30">   
        <td width="4%" align="center">No</td>   
            <th>ID MESIN</th>
            <th>LOKASI</th>
            <th>BILLCOUNT</th>
     </tr>   
<?php        
  OpenDb();   

    if($p_db=='cmb_jatinegara' || $p_db == 'cmb_jaksel' || $p_db == 'cmb_surabaya'){
      $wh = "$p_db.get_vendor(a.id_atm) = '$p_vendor'";
    }else{
      $wh="1=1";
    }

    $sql="select
    *
    from
    $p_db.data_schedule_daily_return_cpc_v a
    where
    a.realisasi_tanggal ='$p_tanggal'
    and substr(id_atm,1,3) = 'S1R'
    and $wh
    group by a.id_atm";   
    $result=mysqli_query($koneksi,$sql);   
    if ($page==0)   
      $cnt = 0;   
    else   
    $cnt = (int)$page*(int)$varbaris;   
           $sum_jml = 0;
           $sum_jml_ret = 0;
    while ($row = mysqli_fetch_array($result)){

      $lokasi = GetValue("$p_db.data_mesin","lokasi","id_atm='$row[id_atm]' and denom='$row[denom]'");

      $total_bc=($row['billcount_100']*$row['denom'])+($row['billcount_50']*$row['denom']);
      $total_bc_100=($row['billcount_100']*$row['denom']);
      $total_bc_50=($row['billcount_50']*$row['denom']);

      $sum_jml=$sum_jml+$total_bc;

      $bg='';
      if($total_bc < 1)
      {
        $bg='red';
      }

   ?>   
        <tr height="25" bgcolor="<?=$bg?>">   
          <td align="center"><?php echo  ++$cnt ?></td>   
          <td><?php echo $row['id_atm']?></td>
          <td><?php echo $lokasi?></td>
					<td align=left>
            Billcount 100k : <?php echo number_format($total_bc_100); ?>&nbsp;&nbsp;<hr>
            Billcount 50k : <?php echo number_format($total_bc_50); ?>&nbsp;&nbsp;
            <br>
          </td> 
        </tr>   
        <?php  } CloseDb();?>       
        <tr height="25">   
          <td align="center"></td>   
          <td align="center" colspan=2><b>SUB TOTAL CRM</b></td>   
          <td align=right><?php echo number_format($sum_jml); ?>&nbsp;&nbsp;</td> 
        </tr>   
  </table>   
  </td>   
</tr>   
<tr>   
       <td colspan=2 ><?php  include("../common/inc_footer.php"); ?></td>     
</tr>  
<!-- END TABLE CENTER -->       
</table>   
</body>   
</html>   
<?php     
CloseDb();   
?>   
