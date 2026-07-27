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

$p_tanggal =date('Y-m-d');    
if (isset($_REQUEST["p_tanggal"]))    
$p_tanggal = $_REQUEST["p_tanggal"];

$p_tanggal_akhir =null;    
if (isset($_REQUEST["p_tanggal_akhir"]))    
$p_tanggal_akhir = $_REQUEST["p_tanggal_akhir"];

$from =null;    
if (isset($_REQUEST["from"]))    
$from = $_REQUEST["from"];

$p_db ="";    
if (isset($_REQUEST["p_db"]))    
$p_db = $_REQUEST["p_db"];

$p_zona ="";    
if (isset($_REQUEST["p_zona"]))    
$p_zona = $_REQUEST["p_zona"];

$p_id_atm ="";    
if (isset($_REQUEST["p_id_atm"]))    
$p_id_atm = $_REQUEST["p_id_atm"];

$p_id ="";    
if (isset($_REQUEST["p_id"]))    
$p_id = $_REQUEST["p_id"];

$mode ="";    
if (isset($_REQUEST["mode"]))    
$mode = $_REQUEST["mode"];

$p_cabang ="";    
if (isset($_REQUEST["p_cabang"]))    
$p_cabang = $_REQUEST["p_cabang"];

if($p_tanggal_akhir!=='' && $p_tanggal_akhir!==null){
  if($p_tanggal==$p_tanggal_akhir){
    $hd="$p_tanggal";
  }else{
    $hd="$p_tanggal s/d $p_tanggal_akhir";
  }
  $g_wh="(tanggal_data between '$p_tanggal' and '$p_tanggal_akhir')";
}else{
  $hd="$p_tanggal";
  $g_wh="(tanggal_data = '$p_tanggal')";
}

?>   
<html >   
<link rel="stylesheet" type="text/css" href="../../style/style/style.css">   
<meta http-equiv="pragma" content="no-cache">   
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />   
<title>Preview</title>   
<link rel="stylesheet" type="text/css" href="../../style/style/tooltips.css">   
<script language="javascript" src="../../script/script/tooltips.js"></script>   
<script language="javascript" src="../../script/script/tables.js"></script>   
<script language="javascript" src="../../script/script/tools.js"></script> 
<script language="javascript" src="../script/jquery-2.1.3.min.js"></script>  
<meta http-equiv=Content-Type content="text/html; charset=windows-1252"> 
<meta name=ProgId content=Excel.Sheet> 
<meta name=Generator content="Microsoft Excel 11"> 
<link rel=File-List href="header_files/filelist.xml"> 
<link rel=Edit-Time-Data href="header_files/editdata.mso"> 
<link rel=OLE-Object-Data href="header_files/oledata.mso"> 

<script type="text/javascript">
// Specify the normal table row background color
//   and the background color for when the mouse 
//   hovers over the table row.

var TableBackgroundNormalColor = "#ffffff";
var TableBackgroundMouseoverColor = "#9999ff";

// These two functions need no customization.
function ChangeBackgroundColor(row) { row.style.backgroundColor = TableBackgroundMouseoverColor; }
function RestoreBackgroundColor(row) { row.style.backgroundColor = TableBackgroundNormalColor; }

function detil_rekap3(cabang,tgl_awal,tgl_akhir,problem,id_atm) {    
  newWindow("../rekap_problem/rekap_problem_report_cetak_new.php?cabang="+cabang+"&tgl_awal="+tgl_awal+"&tgl_akhir="+tgl_akhir+"&problem="+problem+"&id_atm="+id_atm+"", "EditPegawai","2000","1400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}
</script>


 
</head>   
<body>   
<TABLE align=center border=0 width="98%" cellpadding="0" cellspacing="0" > 
    <tr>   
    <td COLSPAN=2 align="right">   
        <!--<a href="sb_donasi_progress_report_cetak_pdf.php" ><img src="../images/ico/pdf.png" border="0"/>Cetak PDF</a> 
        <a href="data_struk_atm_penarikan_report_cetak_xls.php?id_atm=<?php echo $id_atm?>&tgl_awal=<?php echo $tgl_awal?>&tgl_akhir=<?php echo $tgl_akhir?>" ><img src="../images/ico/excel.png" border="0"/>Cetak Excel</a>
		-->
        <a href="#" onClick="window.print();"><img src="../images/ico/print.png" border="0"/>Cetak</a>  
        <!--
		
		-->
		<a href="#" onclick="window.close();"><img src="../images/ico/exit.png" width="16" height="16" border="0" />Tutup</a></td>   
  </tr>   
</table>   
<table border="0" cellpadding="10" cellpadding="5" width="100%" align="left">   
<?php  include("../common/inc_header.php"); ?>
<tr><td align="left" valign="top">   
<center>   
  <font size="4"><strong>DATA DETAIL SLA TANGGAL <?php echo $hd?></strong></font>

 </center><br /><br />   
</font>   
  <table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="left" bordercolor="#000000">   
    <tr bgcolor=#93CAED height="30">   
        <td width="4%" rowspan=3 align="center"><b>NO</b></td>   
        <td width="*" rowspan=3 align=center><b>TANGGAL</b></td>
        <td width="*" rowspan=3 align=center><b>ID ATM</b></td>
        <td width="*" rowspan=3 align=center><b>LOKASI</b></td>
        <td width="*" rowspan=3 align=center><b>REGION</b></td>
        <td width="*" rowspan=3 align=center><b>AREA</b></td>
        <td width="*" rowspan=3 align=center><b>PENGELOLA</b></td>
        <td width="*" rowspan=3 align=center><b>OPERATIONAL<br>HOURS</b></td>
        <td width="*" rowspan=3 align=center><b>IN<br>SERVICE %</b></td>
        <td width="*" colspan=7 align=center><b>OUT OF SERVICE</b></td>
        <!-- <td width="*" rowspan=3 align=center>VANDALISM</td>
        <td width="*" rowspan=3 align=center>DAILY BALANCING</td>
        <td width="*" rowspan=3 align=center>INFRASTRUCTURE</td>
        <td width="*" rowspan=3 align=center>PREVENTIVE<br>MAINTENANCE</td> -->
        <?php
        if($from==''){
        ?>
        <td width="*" rowspan=3 align=center><b>AKSI</b></td>
        <?php
        }
        ?>
     </tr>   
     <tr bgcolor=#93CAED height="30">
     <td width="*" rowspan=2 align=center><b>TOTAL OUT OF<br>SERVICE %</b></td>
     <td width="*" colspan=3 align=center><b>HARDFAULTS</b></td>
     <td width="*" colspan=2 align=center><b>COMMSDOWN</b></td>
     <!-- <td width="*" rowspan=2 align=center>SUPPLY OUT</td> -->
     <td width="*" rowspan=2 align=center><b>CASH OUT</b></td>
     </tr>
     <tr bgcolor=#93CAED height="30">
     <td width="*" align=center><b>TOTAL</b></td>
     <td width="*" align=center><b>PENGELOLA</b></td>
     <td width="*" align=center><b>VENDOR<br>MESIN</b></td>
     <td width="*" align=center><b>TOTAL</b></td>
     <td width="*" align=center><b>PENGELOLA</b></td>
     <!-- <td width="*" align=center>VENDOR<br>KOMUNIKASI</td> -->
     </tr>
<?php        
  OpenDb();   
	
  if($from=='rekap5'){
    $sql="SELECT a.* FROM 
    db_wilayah_mesin_2021_v b left join rekap_sla_v_all a on
    a.id_atm=b.id_atm  
    where $g_wh and b.nama_cabang='$p_cabang'";
    if($p_zona!==''){
      $sql.=" and b.id_zona='$p_zona'";         
    }
    if($p_id_atm!==''){
      $sql.=" and a.id_atm='$p_id_atm'";         
    }
    $sql.=" group by a.tanggal_data,a.id_atm order by AVG(100-(a.hf_pengelola+a.hf_vendor_mesin+a.cd_pengelola+a.cash_out)) asc";
  }else{
    $sql="SELECT a.* FROM 
    db_wilayah_mesin_2021_v b left join data_sla a on
    a.id_atm=b.id_atm  
    where $g_wh and b.nama_cabang='$p_cabang'";
    if($p_zona!==''){
      $sql.=" and b.id_zona='$p_zona'";         
    }
    if($p_id_atm!==''){
      $sql.=" and a.id_atm='$p_id_atm'";         
    }
    $sql.=" group by a.tanggal_data,a.id_atm order by AVG(100-(a.hf_pengelola+a.hf_vendor_mesin+a.cd_pengelola+a.cash_out)) asc";
  }   
    // echo $sql;
    $result=mysqli_query($koneksi,$sql);   
  if ($page==0)   
    $cnt = 0;   
  else   
    $cnt = (int)$page*(int)$varbaris;   
    $sum_in_service=0;
  while ($row = mysqli_fetch_array($result))  {

    $hf_pengelola=number_format($row[hf_pengelola],2);
    $hf_vendor_mesin=number_format($row[hf_vendor_mesin],2);
    $cd_pengelola=number_format($row[cd_pengelola],2);
    $cd_vendor_kom=number_format($row[cd_vendor_kom],2);
    $supply_out=number_format($row[supply_out],2);
    $cash_out=number_format($row[cash_out],2);
    $vandalism=number_format($row[vandalism],2);
    $daily_balancing=number_format($row[daily_balancing],2);
    $infrastructure=number_format($row[infrastructure],2);
    $preventive_maintenance=number_format($row[preventive_maintenance],2);

    $total_hf=number_format($hf_pengelola+$hf_vendor_mesin,2);
    $total_cd=number_format($cd_pengelola,2);

    // "(hf_pengelola-hf_vendor_mesin)+(cd_pengelola-cd_vendor_kom)+supply_out+cash_out+vandalism+daily_balancing+infrastructure+preventive_maintenance"

    // $out_of_service=number_format($hf_pengelola+$cd_pengelola+$supply_out+$cash_out+$vandalism+$daily_balancing+$infrastructure+$preventive_maintenance,2);
    $out_of_service=number_format(($total_hf+$total_cd+$cash_out),2);

    // $in_service=number_format(100-$out_of_service,2);
    $in_service=number_format(100-$out_of_service,2);
    $sum_in_service=$sum_in_service+$in_service;

			   
   ?>   
        <tr height="25" onmouseover="ChangeBackgroundColor(this)" onmouseout="RestoreBackgroundColor(this)">
            <td align="center"><?php echo  ++$cnt ?></td>   
			<td align="center"><?php echo wordwrap(get_tanggal_text($row[tanggal_data]),20,"<br>\n")?></td>
			<td align="center"><a href="javascript:detil_rekap3('<?=$row['nama_cabang']?>','<?=$row['tanggal_data']?>','<?=$row['tanggal_data']?>','','<?=$row['id_atm']?>')"><?php echo wordwrap($row[id_atm],20,"<br>\n")?></a></td>
      <td align="center"><?php echo wordwrap(GetValue("$p_db.data_mesin","min(lokasi)","id_atm='".$row[id_atm]."'"),20,"<br>\n")?></td>
      <td align="center"><?php echo wordwrap(GetValue("db_wilayah_mesin_2021_v","min(nama_region)","id_atm='".$row[id_atm]."'"),20,"<br>\n")?></td>
      <td align="center"><?php echo wordwrap(GetValue("db_wilayah_mesin_2021_v","min(nama_area)","id_atm='".$row[id_atm]."'"),20,"<br>\n")?></td>
			<td align="center"><?php echo GetValue("database_cabang_2021_v","min(vendor)","nama_cabang='$p_cabang'")?></td>
			<td align="center"><?php echo $row[operational_hours]?></td>
			<td align="center" <?php if($in_service<number_format('99.10',2)) echo "style='background:#ff6666'";?>><?php echo $in_service?></td>
			<td align="center"><?php echo $out_of_service?></td>
			<td align="center"><?php echo $total_hf?></td>
      <?php
      if(isset($_REQUEST['ubah'])){
        $hf_pengelola=$_REQUEST['hf_pengelola'];
        $hf_vendor_mesin=$_REQUEST['hf_vendor_mesin'];
        $cd_pengelola=$_REQUEST['cd_pengelola'];
        $cash_out=$_REQUEST['cash_out'];

        $update=$koneksi->query("update data_sla set hf_pengelola='$hf_pengelola',hf_vendor_mesin='$hf_vendor_mesin',cd_pengelola='$cd_pengelola',cash_out='$cash_out' where id='$p_id'");

        ?>
        <script>
          location.href="data_sla_report_cetak.php?p_tanggal=<?=$p_tanggal?>&p_db=<?=$p_db?>&p_cabang=<?=$p_cabang?>";
        </script>
        <?php
      }
      ?>
      <form method="post">
      <input type="hidden" name="p_id" value="<?php echo $p_id?>"/>
      <input type="hidden" name="p_tanggal" value="<?php echo $p_tanggal?>"/>
      <input type="hidden" name="p_db" value="<?php echo $p_db?>"/>
      <input type="hidden" name="p_cabang" value="<?php echo $p_cabang?>"/>
			<td align="center">
        <?php
        if($mode==''){
        ?>
        <?php echo $hf_pengelola?>
        <?php
        }else{
          if($row['id']==$p_id){
        ?>
        <input type="text" name="hf_pengelola" value="<?php echo $hf_pengelola?>"/>
        <?php
          }else{
            ?>
            <?php echo $hf_pengelola?>
            <?php
          }
        }
        ?>
      </td>
			<td align="center">
        <?php
        if($mode==''){
        ?>
        <?php echo $hf_vendor_mesin?>
        <?php
        }else{
          if($row['id']==$p_id){
        ?>
        <input type="text" name="hf_vendor_mesin" value="<?php echo $hf_vendor_mesin?>"/>
        <?php
          }else{
            ?>
            <?php echo $hf_vendor_mesin?>
            <?php
          }
        }
        ?>
      </td>
			<td align="center"><?php echo $total_cd?></td>
			<td align="center">
        <?php
        if($mode==''){
        ?>
        <?php echo $cd_pengelola?>
        <?php
        }else{
          if($row['id']==$p_id){
        ?>
        <input type="text" name="cd_pengelola" value="<?php echo $cd_pengelola?>"/>
        <?php
          }else{
            ?>
            <?php echo $cd_pengelola?>
            <?php
          }
        }
        ?>
      </td>
			<!-- <td align="center"><?php echo $cd_vendor_kom?></td>
			<td align="center"><?php echo $supply_out?></td> -->
			<td align="center">
      <?php
        if($mode==''){
        ?>
        <?php echo $cash_out?>
        <?php
        }else{
          if($row['id']==$p_id){
        ?>
        <input type="text" name="cash_out" value="<?php echo $cash_out?>"/>
        <?php
          }else{
            ?>
            <?php echo $cash_out?>
            <?php
          }
        }
        ?>
      </td>
			<!-- <td align="center"><?php echo $vandalism?></td>
			<td align="center"><?php echo $daily_balancing?></td>
			<td align="center"><?php echo $infrastructure?></td>
			<td align="center"><?php echo $preventive_maintenance?></td> -->
      <?php
      if($from==''){
      ?>
			<td align="center">
        <?php
        if($mode==''){
        ?>
        <a href="data_sla_report_cetak.php?p_tanggal=<?=$p_tanggal?>&p_db=<?=$p_db?>&p_cabang=<?=$p_cabang?>&p_id=<?=$row['id']?>&mode=xm8r389xemx23xb2378e23"><img src="../images/ico/ubah.png" border="0" onMouseOver="showhint('Ubah Data !', this, event, '80px')"/></a>
        <?php
        }else{
          if($row['id']==$p_id){
        ?>
        <input type="submit" name="ubah" value="U B A H"/>
        <hr>
        <a href="data_sla_report_cetak.php?p_tanggal=<?=$p_tanggal?>&p_db=<?=$p_db?>&p_cabang=<?=$p_cabang?>">Batal</a>
        <?php
          }else{
            ?>
            <a href="data_sla_report_cetak.php?p_tanggal=<?=$p_tanggal?>&p_db=<?=$p_db?>&p_cabang=<?=$p_cabang?>&p_id=<?=$row['id']?>&mode=xm8r389xemx23xb2378e23"><img src="../images/ico/ubah.png" border="0" onMouseOver="showhint('Ubah Data !', this, event, '80px')"/></a>
            <?php
          }
        }
        ?>
      </td>
      <?php
      }
      ?>
  </form>
        </tr>   
        <?php  } CloseDb();

        if($from=='rekap5'){
          $sql_init="(
          select
          aa.id_atm,
          aa.tanggal_data,
          aa.hf_pengelola,
          aa.hf_vendor_mesin,
          aa.cd_pengelola,
          aa.cash_out,
          a.id_zona
          from
          rekap_sla_v aa 
          inner join db_wilayah_mesin_2021_v a
          on a.id_atm=aa.id_atm
          where $g_wh
          ";
          if($p_cabang!=''){
            $sql_init.=" and aa.cabang ='$p_cabang'";
          }
          if($p_zona!=''){
            $sql_init.=" and a.id_zona ='$p_zona'";
          }
          if($p_id_atm!==''){
            $sql_init.=" and a.id_atm='$p_id_atm'";         
          }
          $sql_init.=" group aa.id_atm)"; 
        }else{
          $sql_init="(
            select
            a.id_atm,
            a.tanggal_data,
            a.hf_pengelola,
            a.hf_vendor_mesin,
            a.cd_pengelola,
            a.cash_out,
            b.id_zona
            from 
            db_wilayah_mesin_2021_v b left join data_sla a on
            a.id_atm=b.id_atm
            where 
            $g_wh";
          if($p_cabang!=''){
            $sql_init.=" and b.nama_cabang ='$p_cabang'";
          }
          if($p_zona!=''){
            $sql_init.=" and b.id_zona ='$p_zona'";
          }
          if($p_id_atm!==''){
            $sql_init.=" and a.id_atm='$p_id_atm'";         
          }
          $sql_init.=" group by a.tanggal_data,a.id_atm)"; 
        }

    // echo $sql_init;
    $avg_in_service=GetValue("$sql_init aa","FORMAT(ifnull(AVG(100-(aa.hf_pengelola+aa.hf_vendor_mesin+aa.cd_pengelola+aa.cash_out)),0),2)","1=1");

        ?>     
        <tr  height="25" >
        <td align="center" style="background:yellow" colspan=8>GRAND TOTAL</td>
        <td align="center" <?php if(number_format($avg_in_service,2)<number_format('99.10',2)) echo 'style="background:#ff6666"';?>><?=number_format($avg_in_service,2)?></td>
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
