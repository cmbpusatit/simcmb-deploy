<?php    
require_once("../../include/sessionchecker.php");  
require_once("../../include/common.php");  
require_once("../../include/rupiah.php");  
require_once("../../include/mainconfig.php"); 
require_once("../../include/db_functions.php");  
require_once("../../include/sessioninfo.php");  
$s_user = $_SESSION[login];  
$s_panggilan = $_SESSION[panggilan];  
$s_unit = $_SESSION[unit];    
$sub_unit = $_SESSION[sub_unit]; 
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
<title>Detail CPC</title>   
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
  <font size="4"><strong>Detail CPC Realisasi Tanggal <?=date('d M Y',strtotime($p_tanggal))?> (ATM) <?=$p_vendor?></strong></font>
 </center><br /><br />   
</font>   
  <table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="left" bordercolor="#000000">   
    <tr bgcolor=gray height="30">   
        <td width="4%" align="center" rowspan=2>No</td>   
        <th rowspan=2>ID MESIN</th>
        <th rowspan=2>LOKASI</th>
        <th rowspan=2>DENOM</th>
        <th rowspan=2>VENDOR</th>
        <th colspan=2>PENGISIAN</th>
        <th colspan=2>RETURN</th>
        <th rowspan=2>PERSENTASE (%)</th>
     </tr>   
     <tr bgcolor=gray height="30">
        <th>NOMINAL</th>
        <th>SEAL</th>
        <th>NOMINAL</th>
        <th>SEAL</th>
     </tr>
<?php        
  OpenDb();   

    if($p_db=='cmb_jatinegara' || $p_db == 'cmb_jaksel' || $p_db == 'cmb_surabaya'){
      $wh = "$p_db.get_vendor(a.id_atm) = '$p_vendor'";
    }else{
      $wh="1=1";
    }

    $sql="select a.* ,
    case 
      when substr(terminal_id,1,3) like 'S1R%' then ifnull(sum(total_value),0)
      else
      ifnull(total_value,0)
      end total_value_new, 
    case 
      when substr(terminal_id,1,3) like 'S1R%' then 'CRM'
      else
      denom
      end denom_new, 
    case 
      when substr(terminal_id,1,3) like 'S1R%' then ifnull(sum(isi_jumlah),0)
      else
      ifnull(isi_jumlah,0)
      end isi_jumlah_new
    from (select 
      ((a.return_riject1+a.return_kaset1+a.return_kaset2+a.return_kaset3+a.return_kaset4+a.return_kaset5)*a.denom) total_value,
      a.isi_jumlah,
      a.denom,
      $p_db.get_vendor(a.id_atm) vendor, 
      a.id_atm terminal_id, 
      b.lokasi,
      isi_bag_seal_bag,
      isi_bag_seal_casset_1, 
      isi_bag_seal_casset_2,
      isi_bag_seal_casset_3,
      isi_bag_seal_casset_4,
      isi_bag_seal_casset_5,
      isi_bag_seal_reject,
      return_seal_bag,
      return_seal_casset_1,   
      return_seal_casset_2,   
      return_seal_casset_3,   
      return_seal_casset_4  
     from $p_db.data_schedule_daily a
    left join $p_db.data_mesin b on (a.id_atm=b.id_atm and CAST(a.denom as UNSIGNED)=CAST(b.denom as UNSIGNED))
    where a.realisasi_tanggal='$p_tanggal' and $wh ) a where 1=1 and substr(terminal_id,1,3) <> 'S1R' group by terminal_id";   
    $result=mysqli_query($koneksi,$sql);   
    if ($page==0)   
      $cnt = 0;   
    else   
    $cnt = (int)$page*(int)$varbaris;   
           $sum_jml = 0;
           $sum_jml_ret = 0;
    while ($row = mysqli_fetch_array($result)){

            $total_value=($row['total_value_new']);

	          $sum_jml = $sum_jml+ $row['isi_jumlah_new'];
            $sum_jml_ret = $sum_jml_ret+ $total_value;
            
            $percentase=($total_value/$row['isi_jumlah_new'])*100;

            $bg='';
            if($percentase > 15){
              $bg='pink';
            }
            
            if($total_value < 1 || $row['isi_jumlah_new'] < 1 || empty($row['isi_bag_seal_bag']))
            {
              $bg='red';
            }
   ?>   
        <tr height="25" bgcolor="<?=$bg?>">   
          <td align="center"><?php echo  ++$cnt ?></td>   
          <td><?php echo $row[terminal_id]?></td>
          <td><?php echo $row[lokasi]?></td>
          <td><?php echo $row[denom_new]?></td>
          <td><?php echo $row[vendor]?></td>
					<td align=right><?php echo number_format($row[isi_jumlah_new]); ?>&nbsp;&nbsp;</td> 
					<td>
            <b>Bag</b> : <?php echo $row['isi_bag_seal_bag']?><br>
            <b>Kaset 1</b> : <?php echo $row['isi_bag_seal_casset_1']?><br>
            <b>Kaset 2</b> : <?php echo $row['isi_bag_seal_casset_2']?><br>
            <b>Kaset 3</b> : <?php echo $row['isi_bag_seal_casset_3']?><br>
            <b>Kaset 4</b> : <?php echo $row['isi_bag_seal_casset_4']?><br>
          </td> 
					<td align=right><?php echo number_format($total_value); ?>&nbsp;&nbsp;</td> 
          <td>
            <b>Riject</b> : <?php echo $row['isi_bag_seal_reject']?><br>
            <b>Bag</b> : <?php echo $row['return_seal_bag']?><br>
            <b>Kaset 1</b> : <?php echo $row['return_seal_casset_1']?><br>
            <b>Kaset 2</b> : <?php echo $row['return_seal_casset_2']?><br>
            <b>Kaset 3</b> : <?php echo $row['return_seal_casset_3']?><br>
            <b>Kaset 4</b> : <?php echo $row['return_seal_casset_4']?><br>
          </td>
					<td align=right><?php echo (is_nan($percentase)?0:number_format($percentase,2))." %"; ?>&nbsp;&nbsp;</td> 
        </tr>   
        <?php  } CloseDb();?>       
        <tr height="25" bgcolor="yellow">   
          <td align="center" colspan=5><b>T O T A L</b></td>   
          <td align=right><b><?php echo number_format($sum_jml); ?>&nbsp;&nbsp;</b></td> 
          <td align=right></td> 
          <td align=right><b><?php echo number_format($sum_jml_ret); ?>&nbsp;&nbsp;</b></td> 
          <td align=right></td> 
          <?php
          $percentase=($sum_jml_ret/$sum_jml)*100;
          ?>
          <td align=right><b><?php echo (is_nan($percentase)?0:number_format($percentase,2))." %"; ?>&nbsp;&nbsp;</b></td> 
        </tr>   
  </table>   
  </td>   
</tr>   
<?php
$sum_jml1=$sum_jml;
$sum_jml_ret1=$sum_jml_ret;
?>
<tr><td align="left" valign="top">   
<center>   
  <font size="4"><strong>Detail CPC Realisasi Tanggal <?=date('d M Y',strtotime($p_tanggal))?> (CRM) <?=$p_vendor?></strong></font>
 </center><br /><br />   
</font>   
  <table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="left" bordercolor="#000000">   
      <tr bgcolor=gray height="30">   
        <td width="4%" align="center" rowspan=2>No</td>   
            <th rowspan=2>ID MESIN</th>
            <th rowspan=2>LOKASI</th>
            <th rowspan=2>DENOM</th>
            <th rowspan=2>VENDOR</th>
            <th colspan=2>PENGISIAN</th>
            <th colspan=2>RETURN</th>
     </tr>   
     <tr bgcolor=gray height="30">
      <th>NOMINAL</th>
      <th>SEAL</th>
      <th>NOMINAL</th>
      <th>SEAL</th>
     </tr>
<?php        
  OpenDb();   

    if($p_db=='cmb_jatinegara' || $p_db == 'cmb_jaksel' || $p_db == 'cmb_surabaya'){
      $wh = "$p_db.get_vendor(a.id_atm) = '$p_vendor'";
    }else{
      $wh="1=1";
    }

    $sql="select a.* ,
    case 
      when substr(terminal_id,1,3) like 'S1R%' then ifnull(sum(total_value),0)
      else
      ifnull(total_value,0)
      end total_value_new, 
    case 
      when substr(terminal_id,1,3) like 'S1R%' then 'CRM'
      else
      denom
      end denom_new, 
    case 
      when substr(terminal_id,1,3) like 'S1R%' then ifnull(sum(isi_jumlah),0)
      else
      ifnull(isi_jumlah,0)
      end isi_jumlah_new
    from (select 
      ((a.return_riject1+a.return_kaset1+a.return_kaset2+a.return_kaset3+a.return_kaset4+a.return_kaset5)*a.denom) total_value,
      a.isi_jumlah,
      a.denom,
      $p_db.get_vendor(a.id_atm) vendor, 
      a.id_atm terminal_id, 
      b.lokasi,
      isi_bag_seal_bag,
      isi_bag_seal_casset_1, 
      isi_bag_seal_casset_2,
      isi_bag_seal_casset_3,
      isi_bag_seal_casset_4,
      isi_bag_seal_casset_5,
      isi_bag_seal_reject,
      return_seal_bag,
      return_seal_casset_1,   
      return_seal_casset_2,   
      return_seal_casset_3,   
      return_seal_casset_4,
      return_seal_casset_5
     from $p_db.data_schedule_daily a
    left join $p_db.data_mesin b on (a.id_atm=b.id_atm and CAST(a.denom as UNSIGNED)=CAST(b.denom as UNSIGNED))
    where a.realisasi_tanggal='$p_tanggal' and $wh ) a where 1=1 and substr(terminal_id,1,3) = 'S1R' group by terminal_id";   
    $result=mysqli_query($koneksi,$sql);   
    if ($page==0)   
      $cnt = 0;   
    else   
    $cnt = (int)$page*(int)$varbaris;   
           $sum_jml = 0;
           $sum_jml_ret = 0;
    while ($row = mysqli_fetch_array($result)){

            $total_value=($row[total_value_new]);

	          $sum_jml = $sum_jml+ $row[isi_jumlah_new];
            $sum_jml_ret = $sum_jml_ret+ $total_value;
            
            $percentase=number_format($total_value)/number_format($row[isi_jumlah_new])*100;

            $bg='';
            if($total_value < 1 || $row['isi_jumlah_new'] < 1 || empty($row['isi_bag_seal_bag']))
            {
              $bg='red';
            }
   ?>   
        <tr height="25" bgcolor="<?=$bg?>"> 
          <td align="center"><?php echo  ++$cnt ?></td>   
          <td><?php echo $row[terminal_id]?></td>
          <td><?php echo $row[lokasi]?></td>
          <td><?php echo $row[denom_new]?></td>
          <td><?php echo $row[vendor]?></td>
					<td align=right><?php echo number_format($row[isi_jumlah_new]); ?>&nbsp;&nbsp;</td> 
          <td>
            <b>Bag</b> : <?php echo $row['isi_bag_seal_bag']?><br>
            <b>Kaset 1</b> : <?php echo $row['isi_bag_seal_casset_1']?><br>
            <b>Kaset 2</b> : <?php echo $row['isi_bag_seal_casset_2']?><br>
            <b>Kaset 3</b> : <?php echo $row['isi_bag_seal_casset_3']?><br>
            <b>Kaset 4</b> : <?php echo $row['isi_bag_seal_casset_4']?><br>
            <b>Kaset 5</b> : <?php echo $row['isi_bag_seal_casset_5']?><br>
          </td> 
					<td align=right><?php echo number_format($total_value); ?>&nbsp;&nbsp;</td> 
          <td>
            <b>Riject</b> : <?php echo $row['isi_bag_seal_reject']?><br>
            <b>Bag</b> : <?php echo $row['return_seal_bag']?><br>
            <b>Kaset 1</b> : <?php echo $row['return_seal_casset_1']?><br>
            <b>Kaset 2</b> : <?php echo $row['return_seal_casset_2']?><br>
            <b>Kaset 3</b> : <?php echo $row['return_seal_casset_3']?><br>
            <b>Kaset 4</b> : <?php echo $row['return_seal_casset_4']?><br>
            <b>Kaset 5</b> : <?php echo $row['return_seal_casset_5']?><br>
          </td>
					<!-- <td align=right><?php echo (is_nan($percentase)?0:number_format($percentase,2))." %"; ?>&nbsp;&nbsp;</td>  -->
        </tr>   
        <?php  } CloseDb();?>       
        <tr height="25" bgcolor="yellow">   
          <td align="center" colspan=5><b>T O T A L</b></td>   
          <td align=right><b><?php echo number_format($sum_jml); ?>&nbsp;&nbsp;</b></td> 
          <td align=right></td> 
          <td align=right><b><?php echo number_format($sum_jml_ret); ?>&nbsp;&nbsp;</b></td> 
          <td align=right></td> 
          <!-- <td align=right>&nbsp;&nbsp;</td>  -->
        </tr>   
  </table>   
  </td>   
</tr>   
<tr><td align="left" valign="top">   
  <table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="left" bordercolor="#000000">   
    <tr height="25" bgcolor="yellow">   
      <td align="center" colspan=5><b>G R A N D&nbsp;&nbsp;T O T A L</b></td>   
      <td align=right><b><?php echo number_format($sum_jml+$sum_jml1); ?>&nbsp;&nbsp;</b></td> 
      <td align=right><b><?php echo number_format($sum_jml_ret+$sum_jml_ret1); ?>&nbsp;&nbsp;</b></td> 
    </tr>  
    </table>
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
