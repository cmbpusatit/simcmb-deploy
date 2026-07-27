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
$tgl_awal =date("Y-m")."-01";    
if (isset($_REQUEST["tgl_awal"]))    
  $tgl_awal=$_REQUEST["tgl_awal"];    
$urut = "progress_id";      
$urutan = $_REQUEST["urutan"];   

$id_atm ="";    
if (isset($_REQUEST["id_atm"]))    
$id_atm = $_REQUEST["id_atm"];   


$cabang ="cmb_surabaya";   
if (isset($_REQUEST["cabang"]))   
  $cabang=$_REQUEST["cabang"];   

$tanggal_isi  = date("Y-m-d");      
$tanggal_isi = GetValue("dual","DATE_ADD('$tanggal_isi', INTERVAL -1 DAY)","1=1");
if (isset($_REQUEST["tanggal_isi"]))    
$tanggal_isi = $_REQUEST["tanggal_isi"];    


$varbaris = $_REQUEST["varbaris"];     
$page = $_REQUEST["page"];   
$total = $_REQUEST["total"];

//redis
$redis = new Redis();
$redis->connect('127.0.0.1', 6379);
$cacheKey = 'rekap_ej_crm'.($cabang.$tanggal_isi);
$cachedData = $redis->get($cacheKey);

function cacheDataInRedis($data, $ttl = 600)
{

  global $redis;
  global $cacheKey;

  $redis->setex($cacheKey, $ttl, json_encode($data));
}

function deleteCache()
{

  global $redis;
  global $cacheKey;

  $redis->del($cacheKey);
}

function getData($query)
{

  global $koneksi;

  $result = $koneksi->query($query);
  $data = [];

  while ($row = $result->fetch_assoc()) {
    $data[] = $row;
  }

  return $data;
}

?>   
<html >   
<link rel="stylesheet" type="text/css" href="../../style/style/style.css">   
<meta http-equiv="pragma" content="no-cache">   
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />   
<title>Rekon EJ CRM</title>   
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
 
<script language="javascript"> 
function report(){   
  var  tgl_awal = document.getElementById("tgl_awal").value;    
  var  tgl_akhir = document.getElementById("tgl_akhir").value;     
  document.location.href="sb_donasi_progress_cetak.php?tgl_awal="+tgl_awal+"&tgl_akhir="+tgl_akhir;
}    

function refresh(){   
  document.location.href="data_struk_atm_spv_report_cetak_rekon_crm_2024.php?tanggal_isi=<?php echo $tanggal_isi?>&cabang=<?php echo $cabang?>";
}    

function detil_ej(id_atm) {    
  newWindow("../data_struk_atm_spv/data_struk_atm_penarikan_report_cetak.php?id_proses="+id_atm, "TambahPegawai","1800","1400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}

function detil_crm(id_atm,tgl) {    
  newWindow("detail_crm.php?id_proses="+id_atm+"&tgl_upload="+tgl, "TambahPegawai","1800","1400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    

function return_total_fisik(id_proses) {    
  newWindow("data_struk_atm_ej_recon_edit.php?id_proses="+id_proses, "TambahPegawai","1800","1400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    



function pengisian_manual(id_proses) {    
  newWindow("data_struk_atm_spv_report_cetak_proses.php?id_proses="+id_proses, "TambahPegawai","1800","1400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    

function upload_bc() {    
  newWindow("data_struk_atm_ej_recon_import.php?tanggal_ej=<?php echo $tanggal_isi?>", "TambahPegawai3","800","400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    

function edit_remark(p_vendor,p_id) {    
  newWindow("edit_remark.php?p_vendor="+p_vendor+"&p_id_hdr="+p_id, "TambahPegawai3","800","400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    

</script> 
 
</head>   
<body>   
<TABLE align=center border=0 width="98%" cellpadding="0" cellspacing="0" > 
    <tr>   
    <td COLSPAN=2 align="right">   
        <!--<a href="sb_donasi_progress_report_cetak_pdf.php" ><img src="../images/ico/pdf.png" border="0"/>Cetak PDF</a> 
        <a href="sb_donasi_progress_excel.php?tgl_awal=<?php echo $tgl_awal?>&tgl_akhir=<?php echo $tgl_akhir?>" ><img src="../images/ico/excel.png" border="0"/>Cetak Excel</a> -->
        <a href="cetak_report_rekon_crm.php?tanggal_isi=<?php echo $tanggal_isi ?>&cabang=<?php echo $cabang ?>" target="_blank"><img src="../images/ico/excel.png" border="0" />Cetak (.xls)</a>
        <a href="#" onClick="window.print();"><img src="../images/ico/print.png" border="0"/>Cetak</a>  
        <a href="#" onclick="window.close();"><img src="../images/ico/exit.png" width="16" height="16" border="0" />Tutup</a></td>   
  </tr>   
</table>   
<table border="0" cellpadding="10" cellpadding="5" width="100%" align="left">   
<?php  include("../common/inc_header.php"); ?>
<tr><td align="left" valign="top">   
<center>   
  <font size="4"><strong>LAPORAN REKONSILIASI EJ CRM</strong></font>
  <!--<br />   PERIODE : <input type=text size=10 id=tgl_awal name=tgl_awal value="<?php echo $tgl_awal?>"> s/d <input type=text size=10 id=tgl_akhir name=tgl_akhir value="<?php echo $tgl_akhir?>">  
  <input type=button value="VIEW" onclick="report()">   -->
  <br>
  <form id="form1" name="form1" enctype="multipart/form-data" method="post" action="data_struk_atm_spv_report_cetak_rekon_crm_2024.php">   
          <table width="100%">
	<tr>  
      <td width="30%" ><strong>TANGGAL PENGISIAN</strong></td>  
        <td  width="70%" colspan="2"> 
		<input type=date id=tanggal_isi name=tanggal_isi value='<?php echo $tanggal_isi?>' >
        </td>  
     </tr> 		 
		  
			<tr>  
      <td width="30%" ><strong>CABANG</strong></td>  
        <td  width="70%" colspan="2"> 
      <select required="" name="cabang" id="cabang" onchange="this.form.submit()">  
			<option value="" <?php echo StringIsSelected('', $cabang); ?>>--Pilih--</option>
      <?php

      $add_sql = "";
      if ($_SESSION['role_id'] == 1032) {
        $dbnyaa = GetValue_New($koneksi, "adm_user", "db_cabang", "username='" . $_SESSION['login'] . "'");
        if (!empty ($dbnyaa)) {
          $add_sql = " and db_2='$dbnyaa'";
        }
      }

      $sql = "select * from data_cabang where status_rbc='Y' $add_sql order by db";
      $result = mysqli_query($koneksi,$sql);    
			while ($row = mysqli_fetch_array($result))    
			{    
			?>    
			<option value="<?php echo $row['db']?>" <?php echo StringIsSelected($row['db'], $cabang); ?>><?php echo $row['nama_cabang']?> </option>  
			<?php  
			}
			?>    
		</select>
				<input type=submit value="V I E W">
				<!--<input type=button onclick="Javascript:upload_bc()" value="UPLOAD RETURN & BILLCOUNT">-->

        </td>  
     </tr> 	
	 		 
		  </table>           
		  </form> 
 </center><br /><br />   
</font>   
  <table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="left" bordercolor="#000000">   
    <tr bgcolor=gray height="30">   
            <td width="4%"  align="center" rowspan=2>No</td>   
            <th rowspan=2>ID MESIN</th>
            <th rowspan=2>LOKASI</th>
            <th colspan=4>PENGISIAN</th>
            <th colspan=4>RETURN CPC</th>
            <th colspan=4>BILLCOUNT</th>
            <th rowspan=2>RETURN EJ</th>
            <th rowspan=2>RETURN <br>(CPC-BC)</th>
            <th rowspan=2>RETURN <br>(CPC-EJ)</th>
            <th rowspan=2>KETERANGAN</th>
     </tr>   
     <tr bgcolor=gray height="30">
       <th>Tanggal</th>
       <th>@50k</th>
       <th>@100k</th>
       <th>TOTAL</th>
       <th>Tanggal</th>
       <th>@50k</th>
       <th>@100k</th>
       <th>TOTAL</th>
       <th>Tanggal</th>
       <th>@50k</th>
       <th>@100k</th>
       <th>TOTAL</th>
    </tr>
<?php        
  OpenDb();   

  $db2=GetValue("data_cabang","db_2","db='$cabang'");
  $vendor=GetValue("data_cabang","vendor","db='$cabang'");

    if($db2=='cmb_surabaya' || $db2=='cmb_jaksel' || $db2=='cmb_jatinegara'){
      $add_vendor=" and $db2.get_vendor(a.id_atm)='$vendor'";
    }else{
      $add_vendor='';
    }

  $sum_remaining_ej = 0;
  $sum_pengisian_50 = 0;
  $sum_pengisian_100 = 0;
  $sum_pengisian_all = 0;
  $sum_return_50 = 0;
  $sum_return_100 = 0;
  $sum_return_all = 0;
  $sum_return_admin_50 = 0;
  $sum_return_admin_100 = 0;
  $sum_return_admin_all = 0;
  $sum_return_final = 0;
  $sum_return_final_bc = 0;

    $sql="
    SELECT
	aa.*
	,
(select isi_jumlah from $db2.data_schedule_daily_v_2022 where id_atm=aa.id_atm and realisasi_tanggal = aa.isi_waktu_sebelumnya and denom='50000') begining_cash_50,
    (select isi_jumlah from $db2.data_schedule_daily_v_2022 where id_atm=aa.id_atm and realisasi_tanggal = aa.isi_waktu_sebelumnya and denom='100000') begining_cash_100,
    (select sum(isi_jumlah) from $db2.data_schedule_daily_v_2022 where id_atm=aa.id_atm and realisasi_tanggal = aa.isi_waktu_sebelumnya) begining_cash
FROM
	(
	SELECT
		a.id,
		a.id_atm,
		b.id_proses,
		a.denom,
		a.realisasi_tanggal,
		b.tanggal_ej,
		a.return_tanggal,
		((a.return_riject1 + a.return_kaset1 + a.return_kaset2 + a.return_kaset3 + a.return_kaset4 + a.return_kaset5) * a.denom) AS return_nominal,
		b.setoran_nominal,
		b.penarikan_nominal,
		b.remark,
		IFNULL(MAX(a.lokasi), MIN(a.lokasi)) AS lokasi,
		prev_realisasi.realisasi_tanggal AS isi_waktu_sebelumnya,
		dsd_return.return_50,
		dsd_return.return_100,
		dsd_return_admin_50.return_admin_50,
		dsd_return_admin_100.return_admin_100,
		rle.remark AS remarknya
	FROM
		$db2.data_schedule_daily_v_2022 a
	LEFT JOIN data_struk_atm_ej_recon_crm b ON
		TRIM(a.id_atm) = REPLACE(REPLACE(b.id_atm, ' ', ''), ' ', '')
		AND a.realisasi_tanggal = b.tanggal_ej
	LEFT JOIN (
		SELECT
			id_atm,
			MAX(realisasi_tanggal) AS realisasi_tanggal
		FROM
			$db2.data_schedule_daily_v_2022
		WHERE
			realisasi_tanggal < '$tanggal_isi'
		GROUP BY
			id_atm) prev_realisasi ON
		a.id_atm = prev_realisasi.id_atm
	LEFT JOIN (
		SELECT
			id_atm,
			MAX(CASE WHEN denom = '50000' THEN (return_riject1 + return_kaset1 + return_kaset2 + return_kaset3 + return_kaset4 + return_kaset5) END) AS return_50,
			MAX(CASE WHEN denom = '100000' THEN (return_riject1 + return_kaset1 + return_kaset2 + return_kaset3 + return_kaset4 + return_kaset5) END) AS return_100
		FROM
			$db2.data_schedule_daily_v_2022
		WHERE
			realisasi_tanggal = '$tanggal_isi'
		GROUP BY
			id_atm) dsd_return ON
		a.id_atm = dsd_return.id_atm
	LEFT JOIN (
		SELECT
			id_atm,
			(billcount_50 * 50000) AS return_admin_50
		FROM
			$db2.data_schedule_daily_return_cpc_v
		WHERE
			realisasi_tanggal = '$tanggal_isi') dsd_return_admin_50 ON
		a.id_atm = dsd_return_admin_50.id_atm
	LEFT JOIN (
		SELECT
			id_atm,
			(billcount_100 * 100000) AS return_admin_100
		FROM
			$db2.data_schedule_daily_return_cpc_v
		WHERE
			realisasi_tanggal = '$tanggal_isi') dsd_return_admin_100 ON
		a.id_atm = dsd_return_admin_100.id_atm
	LEFT JOIN (
		SELECT
			id_hdr,
			MAX(remark) AS remark
		FROM
			remark_lap_ej
		WHERE
			vendor = '$vendor'
			AND type = 'CRM'
		GROUP BY
			id_hdr) rle ON
		a.id = rle.id_hdr
	WHERE
		SUBSTR(a.id_atm, 1, 3) = 'S1R'
		AND a.realisasi_tanggal = '$tanggal_isi' $add_vendor
	GROUP BY
		a.id_atm
	ORDER BY
		b.id_proses DESC ) aa";
    
    // echo $sql;

  if ($page==0)   
    $cnt = 0;   
  else   
    $cnt = (int)$page*(int)$varbaris;   
  $sum_total = 0;

  // if ($cachedData) {
  //   $cache = 'Y';
  //   $data = json_decode($cachedData, true);
  // } else {

  //   $cache = 'N';
  //   $data = getData($sql);

  //   // Simpan data ke cache
  //   cacheDataInRedis($data);
  // }

$data = getData($sql);

  foreach ($data as $row) {
   
    //update biar lebih cepet -- 03082022
        $lokasi=$row['lokasi'];

        $isi_waktu_sebelumnya=$row['isi_waktu_sebelumnya'];

        // $begining_cash = $row[pengisian_nominal];
        $return_50 = $row['return_50'];

        $return_100 = $row['return_100'];

        $return_admin_50 = $row['return_admin_50'];

        $return_admin_100 = $row['return_admin_100'];

        $return_admin_all=($return_admin_50+$return_admin_100);

        $return_all=($return_50+$return_100);

        $begining_cash_50 = $row['begining_cash_50'];

        $begining_cash_100 = $row['begining_cash_100'];

        $begining_cash = $row['begining_cash'];
        
        $deposit_cash = $row['setoran_nominal'];
        $deposit_cash_50 = $row['setoran_nominal_50'];
        $deposit_cash_100 = $row['setoran_nominal_100'];
        $jumlah_tarik = $row['penarikan_nominal'];
        $jumlah_tarik_50 = $row['penarikan_nominal_50'];
        $jumlah_tarik_100 = $row['penarikan_nominal_100'];

        $remaining_ej =0;
        $remaining_ej_50 =0;
        $remaining_ej_100 =0;
        if ($jumlah_tarik > 0)
        {
          $remaining_ej = ($begining_cash + $deposit_cash) - $jumlah_tarik;
          $remaining_ej_50 = ($begining_cash_50 + $deposit_cash_50) - $jumlah_tarik_50;
          $remaining_ej_100 = ($begining_cash_100 + $deposit_cash_100) - $jumlah_tarik_100;
        }


        $sum_remaining_ej = $sum_remaining_ej + $remaining_ej;
        $sum_pengisian_50 = $sum_pengisian_50 + $begining_cash_50;
        $sum_pengisian_100 = $sum_pengisian_100 + $begining_cash_100;
        $sum_pengisian_all = $sum_pengisian_all + $begining_cash;
        $sum_return_50 = $sum_return_50 + $return_50;
        $sum_return_100 = $sum_return_100 + $return_100;
        $sum_return_all = $sum_return_all + $return_all;
        $sum_return_admin_50 = $sum_return_admin_50 + $return_admin_50;
        $sum_return_admin_100 = $sum_return_admin_100 + $return_admin_100;
        $sum_return_admin_all = $sum_return_admin_all + $return_admin_all;
        $sum_return_final = $sum_return_final + ($return_all-$remaining_ej);
        $sum_return_final_bc = $sum_return_final_bc + ($return_all-$return_admin_all);


        $color="";
        if(empty($row['id_proses']))
          $color='pink';


   ?>   
        <tr height="25" bgcolor="<?=$color?>">   
          <td align="center"><?php echo  ++$cnt ?></td>   
          <td><?php echo $row['id_atm']?></td>
          <td><?php echo $lokasi?></td>
          <td align=center><?php echo $isi_waktu_sebelumnya?></td>
          <td align=center><?php echo number_format($begining_cash_50)?></td>
          <td align=center><?php echo number_format($begining_cash_100)?></td>
          <td align=center><?php echo number_format($begining_cash)?></td>
          <td align=center><?php echo $tanggal_isi?></td>
          <td align=center><?php echo number_format($return_50)?></td>
          <td align=center><?php echo number_format($return_100)?></td>
          <td align=center><?php echo number_format($return_all)?></td>
          <td align=center><?php echo $tanggal_isi?></td>
          <td align=center><?php echo number_format($return_admin_50)?></td>
          <td align=center><?php echo number_format($return_admin_100)?></td>
          <td align=center><?php echo number_format($return_admin_all)?></td>
          <td align=center><a href="javascript:detil_crm('<?php echo $row["id_proses"]?>','<?php echo $tanggal_isi;?>')"><?php echo number_format($remaining_ej)?></a></td>
          <td align=center><?php echo number_format($return_all-$return_admin_all)?></td>
          <td align=center><?php echo number_format($return_all-$remaining_ej)?></td>
          <td>
            <?php 
              echo $row['remark'];
            ?>
            <br>
            <?php 
              echo $row['remarknya'];
            ?>
            <br><a href="JavaScript:edit_remark('<?php echo $vendor?>','<?php echo $row['id']?>')"><img src="../images/ico/ubah.png" border="0" onMouseOver="showhint('Ubah Keterangan !', this, event, '80px')" /></a>
            </br>
            <?php
            $brm=GetValue_New($koneksi,"aktivitas_mesin","COUNT(1)","id_mesin='".trim($row['id_atm'])."' and tanggal_isi like '%".$tanggal_isi."%' and aktivitas like '%BRM%'");
            $gagal=GetValue_New($koneksi,"aktivitas_mesin","COUNT(1)","id_mesin='".trim($row['id_atm'])."' and tanggal_isi like '%".$tanggal_isi."%' and aktivitas like '%MAAF,%'");

            if($brm > 0){
              echo '<br><b><i>BRM : '.$brm.'</i></b>';
            }
            if($gagal > 0){
              echo '<br><b><i>Trans. Gagal : '.$gagal.'</i></b>';
            }
            ?>
          </td>
        </tr>
    <?php
  }
?>
        <tr height="25">   
           <td align="center" colspan=3>Jumlah <?=$cache?></td>
            <td></td>
						<td align=center><b><?php echo number_format($sum_pengisian_50); ?>&nbsp;</b></td>
						<td align=center><b><?php echo number_format($sum_pengisian_100); ?>&nbsp;</b></td>
						<td align=center><b><?php echo number_format($sum_pengisian_all); ?>&nbsp;</b></td>
            <td></td>
            <td align=center><b><?php echo number_format($sum_return_50); ?>&nbsp;</b></td>
						<td align=center><b><?php echo number_format($sum_return_100); ?>&nbsp;</b></td>
						<td align=center><b><?php echo number_format($sum_return_all); ?>&nbsp;</b></td>
            <td></td>
            <td align=center><b><?php echo number_format($sum_return_admin_50); ?>&nbsp;</b></td>
						<td align=center><b><?php echo number_format($sum_return_admin_100); ?>&nbsp;</b></td>
						<td align=center><b><?php echo number_format($sum_return_admin_all); ?>&nbsp;</b></td>
						<td align=center><b><?php echo number_format($sum_remaining_ej); ?>&nbsp;</b></td>
            <td align=center><b><?php echo number_format($sum_return_final_bc); ?>&nbsp;</b></td>
						<td align=center><b><?php echo number_format($sum_return_final); ?>&nbsp;</b></td>
						<td></td>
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

// // Hapus cache lama
deleteCache();

// // Ambil data baru dari database dan perbarui cache
// $data = getData($sql);
// cacheDataInRedis($data);
?>   
