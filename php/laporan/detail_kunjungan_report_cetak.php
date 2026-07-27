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

$db =GetValue("database_cabang_2021_v","min(db_cabang)","nama_cabang='$cabang'");    
$vendor =GetValue("database_cabang_2021_v","min(vendor)","nama_cabang='$cabang'");    

$tgl_awal =date('Y-m-d');    
if (isset($_REQUEST["tgl_awal"]))    
$tgl_awal = $_REQUEST["tgl_awal"];

$tgl_akhir =date('Y-m-d');    
if (isset($_REQUEST["tgl_akhir"]))    
$tgl_akhir = $_REQUEST["tgl_akhir"];

$problem ="";    
if (isset($_REQUEST["problem"]))    
$problem = $_REQUEST["problem"];

$petugas ="";    
if (isset($_REQUEST["petugas"]))    
$petugas = $_REQUEST["petugas"];

$tanggal="$tgl_awal s/d $tgl_akhir";

function menit($awal,$timestamp)
{
    $selisih = strtotime($awal) - strtotime($timestamp);
    if(strtotime($timestamp) > strtotime($awal)){
      $timestamp=strtotime('24:00:00')-strtotime($timestamp);
      $awal=strtotime($awal)-strtotime('00:00:01');
      $selisih=$awal+$timestamp;
    }
    $detik = $selisih ;
    $menit = round($selisih / 60 );
    $jam = round($selisih / 3600 );
    $hari = round($selisih / 86400 );
    $minggu = round($selisih / 604800 );
    $bulan = round($selisih / 2419200 );
    $tahun = round($selisih / 29030400 );
    if ($detik <= 60) {
        $waktu = $detik.' detik';
    } else if ($menit <= 60) {
        $waktu = $menit.' menit';
    } else if ($jam <= 24) {
        $waktu = $jam.' jam';
    } else if ($hari <= 7) {
        $waktu = $hari.' hari';
    } else{
      $waktu="";
    }
    return $waktu;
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
$(document).ready(function() {
    $('#problem').select2({width:'50%'});
});
$(document).ready(function() {
    $('#petugas').select2({width:'50%'});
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
  <font size="4"><strong>DATA DETAIL KUNJUNGAN TANGGAL <?php echo $tanggal?></strong></font>
  <br>
  <br>
  <form id="form1" name="form1" enctype="multipart/form-data" method="get" action="detail_kunjungan_report_cetak.php">   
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
        <td width="30%" ><strong>PROBLEM</strong></td>  
        <td  width="70%" colspan="2"> 
            <select name="problem" id="problem" onchange="this.form.submit()">  
            <option value="">--All Problem--</option>
            <?php  
            // $sql ="select distinct nama from data_problem_cabang order by nama asc"; #ori  
            $sql ="select distinct kode,nama from cmb_admin2.adm_system where kategori='PROBLEM' order by nama asc";  
            $result = mysqli_query($koneksi,$sql);    
            while ($row = mysqli_fetch_array($result))    
            {    
            ?>    
            <option value="<?php echo $row[kode]?>" <?php echo StringIsSelected($row[kode], $problem); ?>><?php echo $row[nama]?> </option>  
            <?php  
            }
            ?>    
          </select>
        </td>  
     </tr> 	
     
     <tr>  
        <td width="30%" ><strong>PETUGAS</strong></td>  
        <td  width="70%" colspan="2"> 
            <select name="petugas" id="petugas" onchange="this.form.submit()">  
            <option value="">--All Petugas--</option>
            <?php  
            OpenDb();                
            $sql ="select a.* from $db.data_pegawai a join $db.job_card b on a.id_pegawai=b.petugas_flm group by b.petugas_flm order by a.nama_pegawai asc";      
            $result = mysqli_query($koneksi,$sql);    
            while ($row = mysqli_fetch_array($result))    
            {    
            ?>    
            <option value="<?php echo $row[id_pegawai]?>" <?php echo StringIsSelected($row[id_pegawai], $petugas); ?>><?php echo $row[nama_pegawai]?> </option>  
            <?php  
            }
            CloseDb();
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

      <tr>
      <td colspan=5>
      <table width="100%">
      <tr>
      <td width=10 bgcolor="Aquamarine"></td>
      <td>Sudah Dikonfirmasi Oleh Monitoring</td>
      </tr>
      </table>
      </td>
      </tr> 
	 		 
		  </table>           
		  </form> 

 </center><br /><br />   
</font>   
<table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="center" bordercolor="#000000" />    
    <tr height="30" align="center" class="header">    
		<td align="center" background="../style/style/formbg2.gif" >No</td>    				
		<td background="../style/style/formbg2.gif">
		  TANGGAL<?php echo change_urut_new('tanggal',$urut,$urutan); ?></td>    
		<td background="../style/style/formbg2.gif">
		  NAMA PETUGAS<?php echo change_urut_new('petugas_flm',$urut,$urutan); ?></td>    
		<td background="../style/style/formbg2.gif">
		  LOKASI<?php echo change_urut_new('id_atm',$urut,$urutan); ?></td>    
		<td background="../style/style/formbg2.gif">
		  VENDOR<?php echo change_urut_new('vendor',$urut,$urutan); ?></td>    
		<td background="../style/style/formbg2.gif">
		  PROBLEM<?php echo change_urut_new('problem',$urut,$urutan); ?></td>    
		<td background="../style/style/formbg2.gif">
		  START PROBLEM<?php echo change_urut_new('start_problem',$urut,$urutan); ?></td>        
		<td background="../style/style/formbg2.gif">
		  JAM PENGERJAAN<?php echo change_urut_new('jam_mulai',$urut,$urutan); ?></td>    
		<td background="../style/style/formbg2.gif">
		  JAM SELESAI<?php echo change_urut_new('jam_selesai',$urut,$urutan); ?></td>    
		<td background="../style/style/formbg2.gif" width="*">DURASI</td>
		<td background="../style/style/formbg2.gif" width="*">KETERANGAN</td>
		<td background="../style/style/formbg2.gif" width="*">STATUS</td>
</tr>    
    <?php      
    $sql="SELECT a.*,b.status status_jobcard FROM $db.job_card a left join cmb_admin2.status_jobcard b on a.id = b.id_jobcard and b.db_cabang='$db'  where (tanggal between '$tgl_awal' and '$tgl_akhir')";  
    if($vendor!==""){
      $sql.=" and a.vendor='$vendor'";
    }
    if($id_atm!==""){
      $sql.=" and a.id_atm='$id_atm'";
    }
    if($zona!==""){
      $sql.=" and get_zona(a.id_atm)='$zona'";
    }
    if($problem!==""){
      $sql.=" and a.problem='$problem'";
    }
    if($petugas!==""){
      $sql.=" and a.petugas_flm='$petugas'";
    }
    // if($pegawai!==""){
    //   $sql.=" and petugas_flm='$pegawai'";
    // }
    $sql.=" ORDER BY b.status desc,a.start_problem asc";   
    // echo $sql; 
    $result=mysqli_query($koneksi,$sql);    

    $cnt = 1;    
      
  while ($row = mysqli_fetch_array($result)) { 

    $status=$row['status_jobcard'];
    
    $warna2 = "";
    if ($status=='Y')
    {
      $warna2 = " bgcolor=Aquamarine ";
      $mark="Sudah Dikonfirmasi";
    }
    else
    {
      $warna2 = " bgcolor=white ";
      $mark="";
    }

    
    ?>    
    <tr height="25">    
		<td width="20" align="center" <?=$warna2?>><?php echo  $cnt ?></td>
		<td align="center" <?=$warna2?>><?php echo  get_tanggal_text($row['tanggal']) ?></td>
		<td <?=$warna2?>><?php echo GetValue("$db.data_pegawai","nama_pegawai","id_pegawai='$row[petugas_flm]'")?></td>
		<td <?=$warna2?>><?php echo "Id Mesin : ".$row[id_atm]."</br>Lokasi : ".GetValue("$db.data_mesin","lokasi","id_atm='$row[id_atm]'")."</br>";?></td>
		<td <?=$warna2?>><?php echo $row[vendor]?></td>
		<td <?=$warna2?>><?php echo $row[problem]?></td>
		<td <?=$warna2?>><?php echo $row[start_problem]?></td>
		<td <?=$warna2?>><?php echo $row[jam_mulai]?></td>
		<td <?=$warna2?>><?php echo $row[jam_selesai]?></td>
    <?php
    $sel=preg_replace("/[^0-9]/","",$row[jam_selesai])-preg_replace("/[^0-9]/","",$row[start_problem]);
    $sp=$row[start_problem];
    $js=$row[jam_selesai];

    $menit=menit($js,$sp);

    $sel="$menit";
    ?>
		<td <?=$warna2?>><?php echo $sel?></td>
    <td align="left" <?=$warna2?>><?php echo $row[keterangan]?></td>    
    <td align="left" <?=$warna2?>><?php echo $mark?></td>    
	</tr>    
<?php    $cnt++; }    
CloseDb(); ?>      
</table>   
</body>   
</html>     