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
$g_title = "rpt_rekap_penggunaan_v";
$g_nama_applikasi = "cmb_admin";
$g_nama_user = $s_user;
if ($s_user == "Admin") {
  $g_nama_user = "Administrator";
}
$g_tanggal_ini = date("d") . " " . getBulanSingkat(date("m")) . " " . date("Y");
$g_hari_ini = GetHari(date("Ymd"));

$id = "";
if (isset($_REQUEST["id"]))
  $id = $_REQUEST["id"];

$cabang = "";
if (isset($_REQUEST["cabang"]))
  $cabang = $_REQUEST["cabang"];

$realisasi_tanggal = date("Y-m-d");
$realisasi_tanggal = GetValue_New($koneksi, "dual", "DATE_ADD('$realisasi_tanggal', INTERVAL -1 day)", "1=1");
if (isset($_REQUEST["realisasi_tanggal"]))
  $realisasi_tanggal = $_REQUEST["realisasi_tanggal"];

$scheduler = "";
if (isset($_REQUEST["scheduler"]))
  $scheduler = $_REQUEST["scheduler"];

$pengisian_cpc = "";
if (isset($_REQUEST["pengisian_cpc"]))
  $pengisian_cpc = $_REQUEST["pengisian_cpc"];

$cr = "";
if (isset($_REQUEST["cr"]))
  $cr = $_REQUEST["cr"];

$penyerahan_kuncen = "";
if (isset($_REQUEST["penyerahan_kuncen"]))
  $penyerahan_kuncen = $_REQUEST["penyerahan_kuncen"];

$pengembalian_kuncen = "";
if (isset($_REQUEST["pengembalian_kuncen"]))
  $pengembalian_kuncen = $_REQUEST["pengembalian_kuncen"];

$return_cpc = "";
if (isset($_REQUEST["return_cpc"]))
  $return_cpc = $_REQUEST["return_cpc"];

$remark = "";
if (isset($_REQUEST["remark"]))
  $remark = $_REQUEST["remark"];

$created_by = "";
if (isset($_REQUEST["created_by"]))
  $created_by = $_REQUEST["created_by"];

$created_date = "";
if (isset($_REQUEST["created_date"]))
  $created_date = $_REQUEST["created_date"];

$updated_by = "";
if (isset($_REQUEST["updated_by"]))
  $updated_by = $_REQUEST["updated_by"];

$updated_date = "";
if (isset($_REQUEST["updated_date"]))
  $updated_date = $_REQUEST["updated_date"];

$varbaris = 15;
if (isset($_REQUEST["varbaris"]))
  $varbaris = $_REQUEST["varbaris"];

$page = 0;
if (isset($_REQUEST["page"]))
  $page = $_REQUEST["page"];

$hal = 0;
if (isset($_REQUEST["hal"]))
  $hal = $_REQUEST["hal"];

$op = "";
if (isset($_REQUEST["op"]))
  $op = $_REQUEST["op"];

if ($op == "xm8r389xemx23xb2378e23") {
  $sql = "DELETE FROM rpt_rekap_penggunaan_v WHERE id = '$id'";
  $result = mysqli_query($koneksi, $sql);
}

$urut = "id";
if (isset($_REQUEST["urut"]))
  $urut = $_REQUEST["urut"];

$urutan = "DESC";
if (isset($_REQUEST["urutan"]))
  $urutan = $_REQUEST["urutan"];
?>

<html xmlns="http://www.w3.org/1999/xhtml">
<link rel="stylesheet" type="text/css" href="../style/style/style.css">
<meta http-equiv="pragma" content="no-cache">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title> RPT REKAP PENGGUNAAN V </title>
<link href="../../../images/assyifa.jpg" rel="shortcut icon" />
<script src="../script/script/SpryValidationSelect.js" type="text/javascript"></script>
<link href="../script/script/SpryValidationSelect.css" rel="stylesheet" type="text/css" />
<link rel="stylesheet" type="text/css" href="../style/style/tooltips.css">
<link rel="stylesheet" type="text/css" href="../style/style/tooltips.css">
<link href="calendar.css" rel="stylesheet" type="text/css" />
<script language="javascript" src="../calendar.js"></script>
<script language="javascript" src="../script/script/tooltips.js"></script>
<script language="javascript" src="../script/script/tables.js"></script>
<script language="javascript" src="../script/script/tools.js"></script>

<link rel="stylesheet" href="../select/chosen.css">
<script language="javascript" src="../select/jquery.js"></script>
<script src="../select/chosen.jquery.js"></script>
<script src="../select/jquery-ui.js"></script>
<script language="javascript">
  function panggil(elem) {
    var lain = new Array('hr', 'bln', 'thn');
    for (i = 0; i < lain.length; i++) {
      if (lain[i] == elem) {
        document.getElementById(elem).style.background = '#4cff15';
      } else {
        document.getElementById(lain[i]).style.background = '#FFFFFF';
      }
    }
  }

  function refresh() {
    document.location.href =
      "rpt_rekap_penggunaan_v_report_view_new.php?id=<?php echo $id ?>&page=<?php echo $page ?>&hal=<?php echo $hal ?>&varbaris=<?php echo $varbaris ?>&urut=<?php echo $urut ?>&urutan=<?php echo $urutan ?>";
  }

  function hapus(id) {
    if (confirm("Apakah anda yakin akan menghapus Data ini?"))
      document.location.href = "rpt_rekap_penggunaan_v_report_view_new.php?id=" + id +
        "&op=xm8r389xemx23xb2378e23&page=<?php echo $page ?>&hal=<?php echo $hal ?>&varbaris=<?php echo $varbaris ?>&urut=<?php echo $urut ?>&urutan=<?php echo $urutan ?>";
  }

  function change_urut(urut, urutan) {
    var varbaris = document.getElementById("varbaris").value;

    if (urutan == "ASC") {
      urutan = "DESC"
    } else {
      urutan = "ASC"
    }

    document.location.href =
      "rpt_rekap_penggunaan_v_report_view_new.php?id=<?php echo $id ?>&page=<?php echo $page ?>&hal=<?php echo $hal ?>&varbaris=<?php echo $varbaris ?>&urut=" +
      urut + "&urutan=" + urutan + ""
  }

  function tambah() {
    newWindow("rpt_rekap_penggunaan_v_add.php?id=<?php echo $id ?>&ok=ok", "TambahPegawai", "800", "400",
      "resizable=1,scrollbars=1,status=0,toolbar=0")
  }

  function upload() {
    newWindow("rpt_rekap_penggunaan_v_import.php?id=<?php echo $id ?>&ok=ok", "TambahPegawai", "800", "400",
      "resizable=1,scrollbars=1,status=0,toolbar=0")
  }


  function view(id) {
    newWindow("rpt_rekap_penggunaan_v_detil.php?id=" + id + "&ok=ok", "TambahPegawai", "800", "800",
      "resizable=1,scrollbars=1,status=0,toolbar=0")
  }

  function edit(id) {
    newWindow("rpt_rekap_penggunaan_v_edit.php?id=" + id + "&ok=ok", "TambahPegawai", "800", "400",
      "resizable=1,scrollbars=1,status=0,toolbar=0")
  }

  function detail_scheduler(db, vendor, tgl) {
    newWindow("detail_scheduler_report_cetak.php?p_db=" + db + "&p_vendor=" + vendor + "&p_tanggal=" + tgl + "&ok=ok",
      "TambahPegawaidsc", "1800", "1400", "resizable=1,scrollbars=1,status=0,toolbar=0")
  }

  function detail_cpc(db, vendor, tgl) {
    newWindow("detail_cpc_report_cetak.php?p_db=" + db + "&p_vendor=" + vendor + "&p_tanggal=" + tgl + "&ok=ok",
      "TambahPegawaidcpc", "1800", "1400", "resizable=1,scrollbars=1,status=0,toolbar=0")
  }

  function detail_aktivitas(db, vendor, tgl) {
    newWindow("detail_aktivitas_report_cetak.php?p_db=" + db + "&p_vendor=" + vendor + "&p_tanggal=" + tgl + "&ok=ok",
      "TambahPegawaidaktivitas", "1800", "1400", "resizable=1,scrollbars=1,status=0,toolbar=0")
  }

  function detail_ej(db, vendor, tgl) {
    newWindow("detail_ej_report_cetak.php?p_db=" + db + "&p_vendor=" + vendor + "&p_tanggal=" + tgl + "&ok=ok",
      "TambahPegawaide", "1800", "1400", "resizable=1,scrollbars=1,status=0,toolbar=0")
  }

  function detail_cr(db, vendor, tgl) {
    newWindow("detail_cr_report_cetak.php?p_db=" + db + "&p_vendor=" + vendor + "&p_tanggal=" + tgl + "&ok=ok",
      "TambahPegawaidcr", "1800", "1400", "resizable=1,scrollbars=1,status=0,toolbar=0")
  }

  function detail_kuncen(db, vendor, tgl) {
    newWindow("detail_kuncen_report_cetak.php?p_db=" + db + "&p_vendor=" + vendor + "&p_tanggal=" + tgl + "&ok=ok",
      "TambahPegawaidk", "1800", "1400", "resizable=1,scrollbars=1,status=0,toolbar=0")
  }

  function detail_admin_cpc(db, vendor, tgl) {
    newWindow("detail_admin_cpc_report_cetak.php?p_db=" + db + "&p_vendor=" + vendor + "&p_tanggal=" + tgl + "&ok=ok",
      "TambahPegawaidac", "1800", "1400", "resizable=1,scrollbars=1,status=0,toolbar=0")
  }

  function detail_flm(db, vendor, tgl) {
    newWindow("detail_flm_report_cetak.php?p_db=" + db + "&p_vendor=" + vendor + "&p_tanggal=" + tgl + "&ok=ok",
      "TambahPegawaidf", "1800", "1400", "resizable=1,scrollbars=1,status=0,toolbar=0")
  }

  function detail_flm_ims(db, vendor, tgl) {
    newWindow("detail_ims_report_cetak.php?p_db=" + db + "&p_cabang=" + vendor + "&p_tanggal=" + tgl + "&ok=ok",
      "TambahPegawaifi", "1800", "1400", "resizable=1,scrollbars=1,status=0,toolbar=0")
  }

  function detail_monitoring(db, vendor, tgl) {
    newWindow("detail_monitoring_report_cetak.php?p_db=" + db + "&p_vendor=" + vendor + "&p_tanggal=" + tgl + "&ok=ok",
      "TambahPegawaidm", "1800", "1400", "resizable=1,scrollbars=1,status=0,toolbar=0")
  }

  function cetak(urut, urutan) {
    var total = document.getElementById("total").value;
    newWindow(
      "rpt_rekap_penggunaan_v_report_cetak.php?id=<?php echo $id ?>&page=<?php echo $page ?>&hal=<?php echo $hal ?>&varbaris=<?php echo $varbaris ?>&urut=<?php echo $urut ?>&urutan=<?php echo $urutan ?>",
      "CetakData", "800", "800", "resizable=1,scrollbars=1,status=0,toolbar=0")
  }

  function cetak_xls(urut, urutan) {
    var total = document.getElementById("total").value;
    newWindow(
      "rpt_rekap_penggunaan_v_report_cetak_xls.php?id=<?php echo $id ?>&page=<?php echo $page ?>&hal=<?php echo $hal ?>&varbaris=<?php echo $varbaris ?>&urut=<?php echo $urut ?>&urutan=<?php echo $urutan ?>",
      "CetakData", "790", "650", "resizable=1,scrollbars=1,status=0,toolbar=0")
  }

  function change_hal() {
    var hal = document.getElementById("hal").value;
    var varbaris = document.getElementById("varbaris").value;
    document.location.href = "rpt_rekap_penggunaan_v_report_view_new.php?id=<?php echo $id ?>&page=" + hal + "&hal=" +
      hal + "&varbaris=<?php echo $varbaris ?>&urut=<?php echo $urut ?>&urutan=<?php echo $urutan ?>";
  }

  function change_baris() {
    var varbaris = document.getElementById("varbaris").value;
    document.location.href = "rpt_rekap_penggunaan_v_report_view_new.php?id=<?php echo $id ?>&page=0&hal=0&varbaris=" +
      varbaris + "&urut=<?php echo $urut ?>&urutan=<?php echo $urutan ?>";
  }
</script>
</head>

<body>
  <TABLE align=center border=0 width="98%" height="100%" cellpadding="0" cellspacing="0">
    <?php include("../inc_all_header_new.php"); ?>
    <TR height=5>
      <TD colspan=2>
        <font size=3>RPT REKAP PENGGUNAAN V</font>
      </TD>
    </TR>
    <TR height=3 bgcolor=gray>
      <TD colspan=2></TD>
    </TR>
    <tr height=30 valign=top>
      <td width="60%">
        <input type="hidden" name="total" id="total" value="<?php echo $total ?>" />
        <form id="form1" name="form1" enctype="multipart/form-data" method="post"
          action="rpt_rekap_penggunaan_v_report_view_new.php">
          <table width="100%">
            <br>
            Tanggal Pengisian : <input type=date id=realisasi_tanggal name=realisasi_tanggal
              value='<?php echo $realisasi_tanggal ?>'>
            <input type=submit value="VIEW">
          </table>
        </form>
      </td>
      <td align="right">
        <a href="#" onClick="refresh()"><img src="../images/ico/refresh.png" border="0"
            onMouseOver="showhint('Refresh!', this, event, '50px')" />Refresh</a>
      </td>
    </tr>
    <tr height=10 valign=top>
      <td colspan=2 align=left><a href="javascript:void(0)"
          style="width:20px;height:10px;background-color:pink">&nbsp;&nbsp;&nbsp;</a>&nbsp;<strong><i>Data CPC
            / CR / KUNCEN / ADMIN CPC / EJ belum sesuai SCHEDULER<br> atau Data SCHEDULER / CPC / CR /
            KUNCEN / ADMIN CPC / EJ kosong</i></strong></td>
    </tr>
    <tr valign=top>
      <td colspan=2>
        <br>
        <table class="tab" border="1" style="border-collapse:collapse" width="100%" align="center"
          bordercolor="#000000" />
    <tr height="30" align="center" class="header">
      <td align="center" background="../style/style/formbg2.gif">NO.</td>
      <td align="center" background="../style/style/formbg2.gif">CABANG</td>
      <td align="center" background="../style/style/formbg2.gif">REALISASI TANGGAL</td>
      <td align="center" background="../style/style/formbg2.gif">SCHEDULER</td>
      <td align="center" background="../style/style/formbg2.gif">CPC</td>
      <td align="center" background="../style/style/formbg2.gif">CASH REPLENISH (CR)</td>
      <td align="center" background="../style/style/formbg2.gif">KUNCEN</td>
      <td align="center" background="../style/style/formbg2.gif">ADMIN CPC</td>
      <td align="center" background="../style/style/formbg2.gif">ELECTRONIC JOURNAL (EJ)</td>
      <td align="center" background="../style/style/formbg2.gif">PROBLEM</td>
      <td align="center" background="../style/style/formbg2.gif">MONITORING</td>
      <td align="center" background="../style/style/formbg2.gif">FLM</td>
      <td align="center" background="../style/style/formbg2.gif">JOBCARD</td>

    </tr>
    <?php

    $dbnya = ($_SESSION['G_DATABASE'] <> 'cmb_admin2' ? $_SESSION['G_DATABASE'] : '');

    $sql = "SELECT 
        x.vendor,
        a.nama_cabang,
        a.db_2 db_cabang,
        x.realisasi_tanggal,
        COUNT(DISTINCT x.id_atm) scheduler,
        COUNT(DISTINCT CASE WHEN x.isi_bag_petugas_cpc IS NOT NULL THEN x.id_atm ELSE NULL END) cpc,
        COUNT(DISTINCT CASE WHEN x.realisasi_petugas IS NOT NULL THEN x.id_atm ELSE NULL END) cr,
        COUNT(DISTINCT CASE WHEN x.penyerahan_kunci_jam IS NOT NULL AND x.pengembalian_kunci_jam IS NOT NULL THEN x.id_atm ELSE NULL END) kuncen,
        COUNT(DISTINCT CASE WHEN x.return_total_remaining IS NOT NULL OR (x.billcount_100 IS NOT NULL AND x.billcount_50 IS NOT NULL) THEN x.id_atm ELSE NULL END) admin_cpc,
        COUNT(DISTINCT CASE WHEN b.id_proses IS NOT NULL THEN x.id_atm ELSE NULL END) ej_crm,
        COUNT(DISTINCT CASE WHEN c.id_proses IS NOT NULL THEN x.id_atm ELSE NULL END) ej_atm,
        ifnull(d.jml,0) problem,
        ifnull(e.jml,0) flm,
        ifnull(f.jml,0) monitoring,
        ifnull(g.jml,0) jobcard
    FROM (
        SELECT 
            a.id_atm,
            cmb_jatinegara.get_vendor(a.id_atm) vendor,
            a.realisasi_tanggal,
            a.isi_bag_petugas_cpc,
            a.realisasi_petugas,
            a.penyerahan_kunci_jam,
            a.pengembalian_kunci_jam,
            a.return_remaining return_total_remaining,
            a.billcount_100,
            a.billcount_50
        FROM 
            cmb_jatinegara.data_schedule_daily a
        WHERE 
            a.realisasi_tanggal = '$realisasi_tanggal'
        UNION ALL 
        SELECT 
            a.id_atm,
            cmb_surabaya.get_vendor(a.id_atm) vendor,
            a.realisasi_tanggal,
            a.isi_bag_petugas_cpc,
            a.realisasi_petugas,
            a.penyerahan_kunci_jam,
            a.pengembalian_kunci_jam,
            a.return_remaining return_total_remaining,
            a.billcount_100,
            a.billcount_50
        FROM 
            cmb_surabaya.data_schedule_daily a
        WHERE 
            a.realisasi_tanggal = '$realisasi_tanggal'
        GROUP BY 
            a.id_atm, 
            cmb_jaksel.get_vendor(a.id_atm), 
            a.realisasi_tanggal, 
            a.isi_bag_petugas_cpc, 
            a.realisasi_petugas, 
            a.penyerahan_kunci_jam, 
            a.pengembalian_kunci_jam,
            a.return_remaining,
            a.billcount_100,
            a.billcount_50
        UNION ALL 
        SELECT 
            a.id_atm,
            cmb_jaksel.get_vendor(a.id_atm) vendor,
            a.realisasi_tanggal,
            a.isi_bag_petugas_cpc,
            a.realisasi_petugas,
            a.penyerahan_kunci_jam,
            a.pengembalian_kunci_jam,
            a.return_remaining return_total_remaining,
            a.billcount_100,
            a.billcount_50
        FROM 
            cmb_jaksel.data_schedule_daily a
        WHERE 
            a.realisasi_tanggal = '$realisasi_tanggal'
        UNION ALL 
        SELECT 
            a.id_atm,
            cmb_bandung.get_vendor(a.id_atm) vendor,
            a.realisasi_tanggal,
            a.isi_bag_petugas_cpc,
            a.realisasi_petugas,
            a.penyerahan_kunci_jam,
            a.pengembalian_kunci_jam,
            a.return_remaining return_total_remaining,
            a.billcount_100,
            a.billcount_50
        FROM 
            cmb_bandung.data_schedule_daily a
        WHERE 
            a.realisasi_tanggal = '$realisasi_tanggal'
    ) x
    JOIN cmb_admin2.data_cabang a ON a.vendor = x.vendor COLLATE utf8mb3_general_ci
    LEFT JOIN cmb_admin2.data_struk_atm_ej_recon_crm b ON trim(b.id_atm) = REPLACE(REPLACE(x.id_atm, ' ', ''), '\t', '') and b.cabang = a.db AND b.tanggal_ej = x.realisasi_tanggal
    LEFT JOIN cmb_admin2.data_struk_atm_ej_recon c ON trim(c.id_atm) = REPLACE(REPLACE(x.id_atm, ' ', ''), '\t', '') and c.cabang = a.db AND c.tanggal_ej = x.realisasi_tanggal
    LEFT JOIN (
      SELECT
      assigned_party,
      tanggal_data,
      COUNT(1) jml
      FROM 
      cmb_admin2.data_ims
      GROUP BY
      assigned_party,
      tanggal_data
    ) d ON d.assigned_party = x.vendor AND d.tanggal_data = x.realisasi_tanggal
    LEFT JOIN (
      SELECT
      assigned_party,
      tanggal_data,
      COUNT(1) jml
      FROM 
      cmb_admin2.data_sstob
      GROUP BY
      assigned_party,
      tanggal_data
    ) e ON e.assigned_party = x.vendor AND e.tanggal_data = x.realisasi_tanggal
    LEFT JOIN (
      SELECT
      vendor,
      tanggal,
      COUNT(1) jml
      FROM 
      cmb_admin2.laphar_monitoring a,
      cmb_admin2.data_problem_cabang b 
      where a.kode_problem = b.kode
      GROUP BY
      vendor,
      tanggal
    ) f ON f.vendor = x.vendor AND f.tanggal = x.realisasi_tanggal
    LEFT JOIN (
      SELECT
      vendor,
      tanggal,
      COUNT(1) jml
      FROM 
      cmb_jatinegara.job_card
      GROUP BY
      vendor,
      tanggal
      UNION ALL 
      SELECT
      vendor,
      tanggal,
      COUNT(1) jml
      FROM 
      cmb_jaksel.job_card
      GROUP BY
      vendor,
      tanggal
      UNION ALL 
      SELECT
      vendor,
      tanggal,
      COUNT(1) jml
      FROM 
      cmb_surabaya.job_card
      GROUP BY
      vendor,
      tanggal
      UNION ALL 
      SELECT
      vendor,
      tanggal,
      COUNT(1) jml
      FROM 
      cmb_bandung.job_card
      GROUP BY
      vendor,
      tanggal
    ) g ON g.vendor = x.vendor AND g.tanggal = x.realisasi_tanggal
    WHERE
    (a.db_2 = '$dbnya' or '$dbnya' = '')
    AND a.status_rbc = 'Y'
    GROUP BY 
        x.vendor, 
        a.nama_cabang, 
        a.db_2,
        x.realisasi_tanggal
    ORDER BY 
        x.vendor";

    // echo $sql;
    $result = mysqli_query($koneksi, $sql);
    
    $cnt = 1;


       $sum_scheduler = 0;
       $sum_return_isi_cpc = 0;
       $sum_cr = 0;
       $sum_serah_kembali_kuncen = 0;
       $sum_admin_cpc = 0;
       $sum_monitoring = 0;
       $sum_flm = 0;
       $sum_flm_ims = 0;
       $sum_ej = 0;
       $sum_aktivitas = 0;
       while ($row = mysqli_fetch_array($result)) {

         $nama_cabang = $row['nama_cabang'];
         $db_cabang = $row['db_cabang'];
         $vendor_cabang = $row['vendor'];

         $scheduler = $row['scheduler'];
         $return_isi_cpc = $row['cpc'];
         $cr = $row['cr'];
         $serah_kembali_kuncen = $row['kuncen'];
         $admin_cpc = $row['admin_cpc'];
         $ej = ($row['ej_crm']+$row['ej_atm']);
         $flm_ims = $row['problem'];
         $monitoring = $row['monitoring'];
         $aktivitas = $row['flm'];
         $flm = $row['jobcard'];

         $sum_scheduler = $sum_scheduler + $scheduler;
         $sum_return_isi_cpc = $sum_return_isi_cpc + $return_isi_cpc;
         $sum_cr = $sum_cr + $cr;
         $sum_serah_kembali_kuncen = $sum_serah_kembali_kuncen + $serah_kembali_kuncen;
         $sum_admin_cpc = $sum_admin_cpc + $admin_cpc;
         $sum_monitoring = $sum_monitoring + $monitoring;
         $sum_flm = $sum_flm + $flm;
         $sum_flm_ims = $sum_flm_ims + $flm_ims;
         $sum_ej = $sum_ej + $ej;
         $sum_aktivitas = $sum_aktivitas + $aktivitas;

         $clr = "";
         if ($return_isi_cpc <> $scheduler || $cr <> $scheduler || $serah_kembali_kuncen <> $scheduler || $admin_cpc <> $scheduler || $ej <> $scheduler) {
           $clr = "pink";
         }


         $clr_scheduler = "";
         if ($scheduler == 0) {
           $clr_scheduler = "pink";
         }

         $clr_cpc = "";
         if ($return_isi_cpc <> $scheduler || $scheduler == 0) {
           $clr_cpc = "pink";
         }

         $clr_cr = "";
         if ($cr <> $scheduler || $scheduler == 0) {
           $clr_cr = "pink";
         }

         $clr_kuncen = "";
         if ($serah_kembali_kuncen <> $scheduler || $scheduler == 0) {
           $clr_kuncen = "pink";
         }

         $clr_admin_cpc = "";
         if ($admin_cpc <> $scheduler || $scheduler == 0) {
           $clr_admin_cpc = "pink";
         }

         $clr_ej = "";
         if ($ej <> $scheduler || $scheduler == 0) {
           $clr_ej = "pink";
         }

         ?>
      <tr height="25">
        <td width="20" align="center"><?php echo $cnt ?></td>
        <td align="center"><?php echo $nama_cabang ?></td>
        <td align="center"><?php echo $realisasi_tanggal ?></td>
        <td align="center" bgcolor="<?= $clr_scheduler ?>"><a
            href="javascript:detail_scheduler('<?= $db_cabang ?>','<?= $vendor_cabang ?>','<?= $realisasi_tanggal ?>')"><?php echo $scheduler ?></a>
        </td>
        <td align="center" bgcolor="<?= $clr_cpc ?>"><a
            href="javascript:detail_cpc('<?= $db_cabang ?>','<?= $vendor_cabang ?>','<?= $realisasi_tanggal ?>')"><?php echo $return_isi_cpc ?></a>
        </td>
        <td align="center" bgcolor="<?= $clr_cr ?>"><a
            href="javascript:detail_cr('<?= $db_cabang ?>','<?= $vendor_cabang ?>','<?= $realisasi_tanggal ?>')"><?php echo $cr ?></a>
        </td>
        <td align="center" bgcolor="<?= $clr_kuncen ?>"><a
            href="javascript:detail_kuncen('<?= $db_cabang ?>','<?= $vendor_cabang ?>','<?= $realisasi_tanggal ?>')"><?php echo $serah_kembali_kuncen ?></a>
        </td>
        <td align="center" bgcolor="<?= $clr_admin_cpc ?>"><a
            href="javascript:detail_admin_cpc('<?= $db_cabang ?>','<?= $vendor_cabang ?>','<?= $realisasi_tanggal ?>')"><?php echo $admin_cpc ?></a>
        </td>
        <td align="center" bgcolor="<?= $clr_ej ?>"><a
            href="javascript:detail_ej('<?= $db_cabang ?>','<?= $vendor_cabang ?>','<?= $realisasi_tanggal ?>')"><?php echo $ej ?></a>
        </td>
        <td align="center"><a
            href="javascript:detail_flm_ims('<?= $db_cabang ?>','<?= $nama_cabang ?>','<?= $realisasi_tanggal ?>')"><?php echo $flm_ims ?></a>
        </td>
        <td align="center"><a
            href="javascript:detail_monitoring('<?= $db_cabang ?>','<?= $vendor_cabang ?>','<?= $realisasi_tanggal ?>')"><?php echo $monitoring ?></a>
        </td>
        <td align="center"><a
            href="javascript:detail_aktivitas('<?= $db_cabang ?>','<?= $vendor_cabang ?>','<?= $realisasi_tanggal ?>')"><?php echo $aktivitas ?></a>
        </td>
        <td align="center"><a
            href="javascript:detail_flm('<?= $db_cabang ?>','<?= $vendor_cabang ?>','<?= $realisasi_tanggal ?>')"><?php echo $flm ?></a>
        </td>
      </tr>
      <?php $cnt++;
       }
       CloseDb(); ?>
    <tr>
      <td colspan=3 align=center><b>T O T A L</b></td>
      <td align=center><b><?= $sum_scheduler ?></b></td>
      <td align=center><b><?= $sum_return_isi_cpc ?></b></td>
      <td align=center><b><?= $sum_cr ?></b></td>
      <td align=center><b><?= $sum_serah_kembali_kuncen ?></b></td>
      <td align=center><b><?= $sum_admin_cpc ?></b></td>
      <td align=center><b><?= $sum_ej ?></b></td>
      <td align=center><b><?= $sum_flm_ims ?></b></td>
      <td align=center><b><?= $sum_monitoring ?></b></td>
      <td align=center><b><?= $sum_aktivitas ?></b></td>
      <td align=center><b><?= $sum_flm ?></b></td>
    </tr>
  </table>
  </td>
  </tr>

  <!--End Content -->
  <script language='JavaScript'>
    // Tables('table', 1, 0);         
  </script>
  <?php include("../inc_all_footer.php"); ?>
  </TABLE>
</BODY>

</HTML>