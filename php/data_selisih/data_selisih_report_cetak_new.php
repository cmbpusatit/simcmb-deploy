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

$p_db ="";    
if (isset($_REQUEST["p_db"]))    
$p_db = $_REQUEST["p_db"];

$p_cabang ="";    
if (isset($_REQUEST["p_cabang"]))    
$p_cabang = $_REQUEST["p_cabang"];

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
 
</head>   
<body>   
<TABLE align=center border=0 width="98%" cellpadding="0" cellspacing="0" > 
    <tr>   
    <td COLSPAN=2 align="right">   
        <!--<a href="sb_donasi_progress_report_cetak_pdf.php" ><img src="../images/ico/pdf.png" border="0"/>Cetak PDF</a> 
        <a href="data_struk_atm_penarikan_report_cetak_xls.php?id_atm=<?php echo $id_atm?>&tgl_awal=<?php echo $tgl_awal?>&tgl_akhir=<?php echo $tgl_akhir?>" ><img src="../images/ico/excel.png" border="0"/>Cetak Excel</a>
		-->
        <a href="#" onClick="window.print();"><img src="../images/ico/print.png" border="0"/>Cetak</a> 
        <a href="#" onClick="location.href='';"><img src="../images/ico/refresh.png" border="0" onMouseOver="showhint('Refresh!', this, event, '50px')"/>Refresh</a>     
        <!--
		
		-->
		<a href="#" onclick="window.close();"><img src="../images/ico/exit.png" width="16" height="16" border="0" />Tutup</a></td>   
  </tr>   
</table>   
<table border="0" cellpadding="10" cellpadding="5" width="100%" align="left">   
<?php  include("../common/inc_header.php"); ?>
<tr><td align="left" valign="top">   
<center>   
  <font size="4"><strong>DATA DETAIL SELISIH TANGGAL <?php echo $p_tanggal?></strong></font>

 </center><br /><br />   

 <form id="form1" name="form1" enctype="multipart/form-data" method="get" action="rekap_problem_report_cetak_new.php">   
          <table width="100%">		 
		  
			<tr>  
        <td width="30%" ><strong>CABANG</strong></td>  
        <td  width="70%" colspan="2"> 
            <select required="" name="cabang" id="cabang" onchange="this.form.submit()">
            <option value="">--Pilih Cabang--</option>  
            <?php  
            $sql ="select nama_cabang from database_cabang_2021_v where db_cabang like 'cmb_%' order by nama_cabang asc";  
            $result = mysqli_query($koneksi,$sql);    
            while ($row = mysqli_fetch_array($result))    
            {    
            ?>    
            <option value="<?php echo $row[nama_cabang]?>" <?php echo StringIsSelected($row[nama_cabang], $cabang); ?>><?php echo $row[nama_cabang]?> </option>  
            <?php  
            }
            ?>    
          </select>

        </td>  
      </tr> 	

			<tr>  
        <td width="30%" ><strong>ZONA</strong></td>  
        <td  width="70%" colspan="2"> 
            <select name="zona" id="zona" onchange="this.form.submit()">  
            <option value="">--All Zona--</option>
            <?php  
            $sql ="select id,nama from data_zona where db_cabang ='$db' order by nama asc";  
            $result = mysqli_query($koneksi,$sql);    
            while ($row = mysqli_fetch_array($result))    
            {    
            ?>    
            <option value="<?php echo $row[id]?>" <?php echo StringIsSelected($row[id], $zona); ?>><?php echo $row[nama]?> </option>  
            <?php  
            }
            ?>    
          </select>

        </td>  
     </tr> 	

      <tr>  
        <td width="30%" ><strong>PERIODE TANGGAL</strong></td>  
        <td  width="70%" colspan="2"> 
		      <input type=date id=tgl_awal name=tgl_awal value='<?php echo $tgl_awal?>' onchange="this.form.submit()" > s/d <input type=date id=tgl_akhir name=tgl_akhir value='<?php echo $tgl_akhir?>' onchange="this.form.submit()" >
        </td>  
      </tr> 
      <!-- <tr>  
        <td width="30%" ></td>  
        <td  width="70%" colspan="2"> 
          <input type=submit value="V I E W">
        </td>  
      </tr>  -->
	 		 
		  </table>           
		  </form> 
</font>   
  <table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="left" bordercolor="#000000">   
    <tr bgcolor=gray height="30">   
        <td width="4%" align="center" rowspan=2><strong>NO.</strong></td>   
        <td align="center" rowspan=2><strong>ID ATM</strong></td>   
        <td align="center" rowspan=2><strong>LOKASI</strong></td>   
        <td align="center" rowspan=2><strong>CABANG</strong></td>   
        <td align="center" colspan=2><strong>UANG SISA</strong></td>   
        <td align="center" rowspan=2><strong>FISIK BY EJ</strong></td>   
        <td align="center" rowspan=2><strong>SELISIH BY EJ</strong></td>   
        <td align="center" rowspan=2><strong>SELISIH BY B24</strong></td>   
        <td align="center" rowspan=2><strong>CKS</strong></td>   
        <td align="center" rowspan=2><strong>SELISIH MURNI BY B24</strong></td>   
        <td align="center" rowspan=2><strong>KETERANGAN</strong></td>   
     </tr>   
    <tr bgcolor=gray height="30">   
        <td align="center"><strong>100.000</strong></td>   
        <td align="center"><strong>50.000</strong></td>   
     </tr>   
<?php        
  OpenDb();   
	
    $sql="SELECT aa.* FROM 
    (
      SELECT 
      case when ifnull((a.return_50+a.return_100),0) > ifnull((a.return_ej),0) then ifnull(((a.return_50+a.return_100)-a.return_ej),0) else ifnull((a.return_ej-(a.return_50+a.return_100)),0) end selisih,
      ifnull(((a.selisih_b24+a.cks)),0) selisih_murni_b24,
      a.nama_cabang,
      a.db_cabang,
      a.tanggal_data, 
      a.id_atm,
      ifnull(a.return_50,0) return_50,
      ifnull(a.return_100,0) return_100,
      ifnull(a.selisih_b24,0) selisih_b24,
      ifnull(a.cks,0) cks,
      a.remark,
      ifnull(a.return_ej,0) return_ej,
      (select max(lokasi) from $p_db.data_mesin where id_atm=a.id_atm) lokasi, 
      (select max(vendor) from database_cabang_2021_v where nama_cabang='$p_cabang') vendor 
      FROM data_selisih a
    ) aa where aa.tanggal_data='$p_tanggal' and aa.db_cabang='$p_db' and aa.nama_cabang='$p_cabang' order by aa.tanggal_data asc";   
    $result=mysqli_query($koneksi,$sql);   
  if ($page==0)   
    $cnt = 0;   
  else   
    $cnt = (int)$page*(int)$varbaris;   

    $sum_return_100=0;
    $sum_return_50=0;
    $sum_return_ej=0;
    $sum_return_ej=0;
    $sum_selisih=0;
    $sum_selisih_b24=0;
    $sum_selisih_murni_b24=0;
    $sum_cks=0;
  while ($row = mysqli_fetch_array($result))  {

    $sum_return_100=$sum_return_100+$row['return_100'];
    $sum_return_50=$sum_return_50+$row['return_50'];
    $sum_return_ej=$sum_return_ej+$row['return_ej'];
    $sum_return_ej=$sum_return_ej+$row['return_ej'];
    $sum_selisih=$sum_selisih+$row['selisih'];
    $sum_selisih_b24=$sum_selisih_b24+$row['selisih_b24'];
    $sum_selisih_murni_b24=$sum_selisih_murni_b24+$row['selisih_murni_b24'];
    $sum_cks=$sum_cks+$row['cks'];

			   
   ?>   
        <tr height="25">   
            <td align="center"><?php echo  ++$cnt ?></td>   
            <td align="center"><?php echo  $row['id_atm']; ?></td>   
            <td align="center"><?php echo  $row['lokasi']; ?></td>   
            <td align="center"><?php echo  $row['vendor']; ?></td>   
            <td align="center"><strong><?php echo  number_format($row['return_100']); ?></strong></td>   
            <td align="center"><strong><?php echo  number_format($row['return_50']); ?></strong></td>   
            <td align="center"><strong><?php echo  number_format($row['return_ej']); ?></strong></td>   
            <td align="center"><strong><?php echo  number_format($row['selisih']); ?></strong></td>   
            <td align="center"><strong><?php echo  number_format($row['selisih_b24']); ?></strong></td>   
            <td align="center"><strong><?php echo  number_format($row['cks']); ?></strong></td>   
            <td align="center"><strong><?php echo  number_format($row['selisih_murni_b24']); ?></td>   
            <td align="center"><?php echo  $row['remark']; ?></td>   
        </tr>   
        <?php  } CloseDb();?>    
        <tr>
          <td colspan=4 align=center><strong>T O T A L</strong></td>
          <td align=center><strong><?=number_format($sum_return_100)?></strong></td>
          <td align=center><strong><?=number_format($sum_return_50)?></strong></td>
          <td align=center><strong><?=number_format($sum_return_ej)?></strong></td>
          <td align=center><strong><?=number_format($sum_selisih)?></strong></td>
          <td align=center><strong><?=number_format($sum_selisih_b24)?></strong></td>
          <td align=center><strong><?=number_format($sum_cks)?></strong></td>
          <td align=center><strong><?=number_format($sum_selisih_murni_b24)?></strong></td>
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
