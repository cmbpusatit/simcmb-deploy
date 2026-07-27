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

$cabang ="";    
if (isset($_REQUEST["cabang"]))    
$cabang = $_REQUEST["cabang"];

$zona ="";    
if (isset($_REQUEST["zona"]))    
$zona = $_REQUEST["zona"];

$id_atm ="";    
if (isset($_REQUEST["id_atm"]))    
$id_atm = $_REQUEST["id_atm"];

$type ="TAHUNAN";    
if (isset($_REQUEST["type"]))    
$type = $_REQUEST["type"];

$db =GetValue("database_cabang_2021_v","min(db_cabang)","nama_cabang='$cabang'");    

$tgl_awal =date('Y-m-d');    
if (isset($_REQUEST["tgl_awal"]))    
$tgl_awal = $_REQUEST["tgl_awal"];

$tgl_akhir =date('Y-m-d');    
if (isset($_REQUEST["tgl_akhir"]))    
$tgl_akhir = $_REQUEST["tgl_akhir"];

$tahun =date('Y');    
if (isset($_REQUEST["tahun"]))    
$tahun = $_REQUEST["tahun"];

$bulan =date('m');    
if (isset($_REQUEST["bulan"]))    
$bulan = $_REQUEST["bulan"];

if($type=='TAHUNAN'){
  $g_wh="YEAR(tanggal_data)='$tahun'";
  $hd="TAHUN $tahun";
}elseif($type=='BULANAN'){
  $g_wh="(tanggal_data like '$tahun-$bulan%')";
  $hd="BULAN ".getBulanSingkat($bulan)." $tahun";
}else{
  $g_wh="(tanggal_data between '$tgl_awal' and '$tgl_awal')";
  if($tgl_awal==$tgl_akhir){
    $hd="TANGGAL ".tgl_indo($tgl_awal)."";
  }else{
    $hd="TANGGAL ".tgl_indo($tgl_awal)." s/d ".tgl_indo($tgl_akhir)."";
  }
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

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script>

<script language="javascript">
$(document).ready(function() {
    $('#cabang').select2({width:'50%'});
});
$(document).ready(function() {
    $('#zona').select2({width:'50%'});
});
$(document).ready(function() {
    $('#id_atm').select2({width:'50%'});
});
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
  <font size="4"><strong>DATA DETAIL REKAP SELISIH <?php echo $hd?></strong></font>

  <br>
  <br>
  <form id="form1" name="form1" enctype="multipart/form-data" method="get" action="rekap_selisih_report_cetak_new.php">   
          <table width="100%">		 
			<tr>  
        <td width="30%" ><strong>CABANG</strong></td>  
        <td  width="70%" colspan="2"> 
            <select required="" name="cabang" id="cabang" onchange="this.form.submit()">  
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
        <td width="30%" ><strong>ID MESIN</strong></td>  
        <td  width="70%" colspan="2"> 
            <select name="id_atm" id="id_atm" onchange="this.form.submit()">  
            <option value="">--All Id Mesin--</option>
            <?php  
            $add_zona="id_zona='$zona'";
            if($zona=="")
              $add_zona="1=1";
            $sql ="select distinct id_atm from new_kolom_data_mesin where id_atm in (select id_atm from $db.data_mesin order by id_atm asc) and db_cabang ='$db' and $add_zona order by id_atm asc";  
            $result = mysqli_query($koneksi,$sql);    
            while ($row = mysqli_fetch_array($result))    
            {    
            ?>    
            <option value="<?php echo $row[id_atm]?>" <?php echo StringIsSelected($row[id_atm], $id_atm); ?>><?php echo $row[id_atm]?> </option>  
            <?php  
            }
            ?>    
          </select>
        </td>  
     </tr> 	

     <tr>
            <td width="30%" ><strong>TYPE</strong></td>
            <td  width="70%" colspan="2">
              <select name="type" id="type" onChange="this.form.submit()">
                <option value="TAHUNAN" <?php if("TAHUNAN"==$type) echo 'selected'?>>Tahunan</option>
                <option value="BULANAN" <?php if("BULANAN"==$type) echo 'selected'?>>Bulanan</option>
                <option value="HARIAN" <?php if("HARIAN"==$type) echo 'selected'?>>Harian</option>
              </select>
            </td>
            </tr>

     <?php
            if($type=='TAHUNAN'){
            ?>
          <tr>
            <td width="30%" ><strong>PERIODE TAHUN</strong></td>
            <td  width="70%" colspan="2">
              <select name="tahun" id="tahun" onChange="this.form.submit()">
                <?php
                $a=date('Y')-5;
                for($i=$a;$i <= date('Y');$i++){
                ?>
                <option value="<?php echo $i?>" <?php if($i==$tahun) echo 'selected'?>><?php echo $i?></option>
                <?php
                }
                ?>
              </select>
              &nbsp;&nbsp;
            </td>
          </tr>
          <?php
          }elseif($type=='BULANAN'){
          ?>
          <tr>
            <td width="30%" ><strong>PERIODE BULAN</strong></td>
            <td  width="70%" colspan="2">
              <select name="bulan" id="bulan" onChange="this.form.submit()">
                <?php
                $q="select kode,nama from cmb_jatinegara.adm_system where kategori='BULAN' order by kode asc";
                $sql=$koneksi->query($q);
                while($data=mysqli_fetch_array($sql)){
                ?>
                <option value="<?php echo $data['kode']?>" <?php if($data['kode']==$bulan) echo 'selected'?>><?php echo strtoupper($data['nama'])?></option>
                <?php
                }
                ?>
              </select>
              <select name="tahun" id="tahun" onChange="this.form.submit()">
                <?php
                $a=date('Y')-5;
                for($i=$a;$i <= date('Y');$i++){
                ?>
                <option value="<?php echo $i?>" <?php if($i==$tahun) echo 'selected'?>><?php echo $i?></option>
                <?php
                }
                ?>
              </select>
              &nbsp;&nbsp;
            </td>
            </tr>
          <?php
          }else{
          ?>
          <tr>
            <td width="30%" ><strong>PERIODE TANGGAL</strong></td>
            <td  width="70%" colspan="2">
              <input type="date" name="tgl_awal" onchange="this.form.submit()" value="<?=$tgl_awal?>"/>
              &nbsp;&nbsp;
              <input type="date" name="tgl_akhir" onchange="this.form.submit()" value="<?=$tgl_akhir?>"/>
            </td>
            </tr>
          <?php
          }
          ?>

      <!-- <tr>  
        <td width="30%" ><strong>PERIODE TANGGAL</strong></td>  
        <td  width="70%" colspan="2"> 
		      <input type=date id=tgl_awal name=tgl_awal value='<?php echo $tgl_awal?>' onchange="this.form.submit()" > s/d <input type=date id=tgl_akhir name=tgl_akhir value='<?php echo $tgl_akhir?>' onchange="this.form.submit()" >
        </td>  
      </tr>  -->
      <!-- <tr>  
        <td width="30%" ></td>  
        <td  width="70%" colspan="2"> 
          <input type=submit value="V I E W">
        </td>  
      </tr>  -->
	 		 
		  </table>           
		  </form> 

 </center><br /><br />   
</font>   
  <table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="left" bordercolor="#000000">   
    <tr bgcolor=gray height="30">   
        <td width="4%" align="center" rowspan=2><strong>NO.</strong></td>   
        <td align="center" rowspan=2><strong>TANGGAL</strong></td>   
        <td align="center" rowspan=2><strong>ID ATM</strong></td>   
        <td align="center" rowspan=2><strong>LOKASI</strong></td>   
        <td align="center" rowspan=2><strong>CABANG</strong></td>   
        <td align="center" colspan=2><strong>PENGISIAN</strong></td>   
        <td align="center" colspan=2><strong>UANG SISA</strong></td>   
        <td align="center" rowspan=2><strong>BILLCOUNT</strong></td>   
        <td align="center" rowspan=2><strong>FISIK BY EJ</strong></td>   
        <td align="center" rowspan=2><strong>SELISIH BY EJ</strong></td>   
        <td align="center" rowspan=2><strong>KETERANGAN</strong></td>   
     </tr>   
    <tr bgcolor=gray height="30">   
        <td align="center"><strong>100.000</strong></td>   
        <td align="center"><strong>50.000</strong></td>   
        <td align="center"><strong>100.000</strong></td>   
        <td align="center"><strong>50.000</strong></td>   
     </tr>   
<?php        
  OpenDb();   
	
    $sql="SELECT * from data_selisih_v where $g_wh";
    if($cabang!=""){
      $sql.=" and nama_cabang='$cabang'";
    }   
    if($zona!=""){
      $sql.=" and id_atm in (select id_atm from new_kolom_data_mesin where id_zona='$zona')";
    }   
    if($id_atm!=""){
      $sql.=" and id_atm = '$id_atm'";
    }
    // echo $sql;
    $result=mysqli_query($koneksi,$sql);   
  if ($page==0)   
    $cnt = 0;   
  else   
    $cnt = (int)$page*(int)$varbaris;   

    $sum_isi_100=0;
    $sum_isi_50=0;
    $sum_return_100=0;
    $sum_return_50=0;
    $sum_billcount=0;
    $sum_return_ej=0;
    $sum_selisih=0;
  while ($row = mysqli_fetch_array($result))  {

    $sum_isi_100=$sum_isi_100+$row['isi_100'];
    $sum_isi_50=$sum_isi_50+$row['isi_50'];
    $sum_return_100=$sum_return_100+$row['return_100'];
    $sum_return_50=$sum_return_50+$row['return_50'];
    $sum_billcount=$sum_billcount+$row['billcount'];
    $sum_return_ej=$sum_return_ej+$row['return_ej'];
    $sum_selisih=$sum_selisih+$row['selisih'];

			   
   ?>   
        <tr height="25">   
            <td align="center"><?php echo  ++$cnt ?></td>   
            <td align="center"><?php echo  tgl_indo($row['tanggal_data']); ?></td>   
            <td align="center"><?php echo  $row['id_atm']; ?></td>   
            <td align="center"><?php echo  $row['lokasi']; ?></td>   
            <td align="center"><?php echo  $row['vendor']; ?></td>   
            <td align="center"><strong><?php echo  number_format($row['isi_100']); ?></strong></td>   
            <td align="center"><strong><?php echo  number_format($row['isi_50']); ?></strong></td>   
            <td align="center"><strong><?php echo  number_format($row['return_100']); ?></strong></td>   
            <td align="center"><strong><?php echo  number_format($row['return_50']); ?></strong></td>   
            <td align="center"><strong><?php echo  number_format($row['billcount']); ?></strong></td>   
            <td align="center"><strong><?php echo  number_format($row['return_ej']); ?></strong></td>   
            <td align="center"><strong><?php echo  number_format($row['selisih']); ?></strong></td>      
            <td align="center"><?php echo  $row['remark']; ?></td>   
        </tr>   
        <?php  } CloseDb();?>    
        <tr>
          <td colspan=5 align=center><strong>T O T A L</strong></td>
          <td align=center><strong><?=number_format($sum_isi_100)?></strong></td>
          <td align=center><strong><?=number_format($sum_isi_50)?></strong></td>
          <td align=center><strong><?=number_format($sum_return_100)?></strong></td>
          <td align=center><strong><?=number_format($sum_return_50)?></strong></td>
          <td align=center><strong><?=number_format($sum_billcount)?></strong></td>
          <td align=center><strong><?=number_format($sum_return_ej)?></strong></td>
          <td align=center><strong><?=number_format($sum_selisih)?></strong></td>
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
