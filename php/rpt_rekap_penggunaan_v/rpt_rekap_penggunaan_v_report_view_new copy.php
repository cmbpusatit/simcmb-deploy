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
$g_title  			= "rpt_rekap_penggunaan_v";
$g_nama_applikasi 	= "cmb_admin";
$g_nama_user 			= $s_user;
if ($s_user == "Admin")
 {
 $g_nama_user = "Administrator";
 }
$g_tanggal_ini 		= date("d")." ".getBulanSingkat(date("m"))." ".date("Y");
$g_hari_ini 			= GetHari(date("Ymd"));

$id ="";   
if (isset($_REQUEST["id"]))   
  $id=$_REQUEST["id"];   

$cabang ="";   
if (isset($_REQUEST["cabang"]))   
  $cabang=$_REQUEST["cabang"];   

$realisasi_tanggal =date("Y-m-d");
$realisasi_tanggal = GetValue_New($koneksi,"dual","DATE_ADD('$realisasi_tanggal', INTERVAL -1 day)","1=1");    
if (isset($_REQUEST["realisasi_tanggal"]))   
  $realisasi_tanggal=$_REQUEST["realisasi_tanggal"];   

$scheduler ="";   
if (isset($_REQUEST["scheduler"]))   
  $scheduler=$_REQUEST["scheduler"];   

$pengisian_cpc ="";   
if (isset($_REQUEST["pengisian_cpc"]))   
  $pengisian_cpc=$_REQUEST["pengisian_cpc"];   

$cr ="";   
if (isset($_REQUEST["cr"]))   
  $cr=$_REQUEST["cr"];   

$penyerahan_kuncen ="";   
if (isset($_REQUEST["penyerahan_kuncen"]))   
  $penyerahan_kuncen=$_REQUEST["penyerahan_kuncen"];   

$pengembalian_kuncen ="";   
if (isset($_REQUEST["pengembalian_kuncen"]))   
  $pengembalian_kuncen=$_REQUEST["pengembalian_kuncen"];   

$return_cpc ="";   
if (isset($_REQUEST["return_cpc"]))   
  $return_cpc=$_REQUEST["return_cpc"];   

$remark ="";   
if (isset($_REQUEST["remark"]))   
  $remark=$_REQUEST["remark"];   

$created_by ="";   
if (isset($_REQUEST["created_by"]))   
  $created_by=$_REQUEST["created_by"];   

$created_date ="";   
if (isset($_REQUEST["created_date"]))   
  $created_date=$_REQUEST["created_date"];   

$updated_by ="";   
if (isset($_REQUEST["updated_by"]))   
  $updated_by=$_REQUEST["updated_by"];   

$updated_date ="";   
if (isset($_REQUEST["updated_date"]))   
  $updated_date=$_REQUEST["updated_date"];   

$varbaris=15;    
if (isset($_REQUEST["varbaris"]))    
  $varbaris = $_REQUEST["varbaris"];    
    
$page=0;    
if (isset($_REQUEST["page"]))    
  $page = $_REQUEST["page"];    
      
$hal=0;    
if (isset($_REQUEST["hal"]))    
  $hal = $_REQUEST["hal"];    
    
$op = "";    
if (isset($_REQUEST["op"]))    
$op = $_REQUEST["op"];    
    
if ($op == "xm8r389xemx23xb2378e23") {    
  $sql = "DELETE FROM rpt_rekap_penggunaan_v WHERE id = '$id'";    
  $result = mysqli_query($koneksi,$sql);    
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
        "rpt_rekap_penggunaan_v_report_view_new.php?id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";
}

function hapus(id) {
    if (confirm("Apakah anda yakin akan menghapus Data ini?"))
        document.location.href = "rpt_rekap_penggunaan_v_report_view_new.php?id=" + id +
        "&op=xm8r389xemx23xb2378e23&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";
}

function change_urut(urut, urutan) {
    var varbaris = document.getElementById("varbaris").value;

    if (urutan == "ASC") {
        urutan = "DESC"
    } else {
        urutan = "ASC"
    }

    document.location.href =
        "rpt_rekap_penggunaan_v_report_view_new.php?id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=" +
        urut + "&urutan=" + urutan + ""
}

function tambah() {
    newWindow("rpt_rekap_penggunaan_v_add.php?id=<?php echo $id?>&ok=ok", "TambahPegawai", "800", "400",
        "resizable=1,scrollbars=1,status=0,toolbar=0")
}

function upload() {
    newWindow("rpt_rekap_penggunaan_v_import.php?id=<?php echo $id?>&ok=ok", "TambahPegawai", "800", "400",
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
        "rpt_rekap_penggunaan_v_report_cetak.php?id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>",
        "CetakData", "800", "800", "resizable=1,scrollbars=1,status=0,toolbar=0")
}

function cetak_xls(urut, urutan) {
    var total = document.getElementById("total").value;
    newWindow(
        "rpt_rekap_penggunaan_v_report_cetak_xls.php?id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>",
        "CetakData", "790", "650", "resizable=1,scrollbars=1,status=0,toolbar=0")
}

function change_hal() {
    var hal = document.getElementById("hal").value;
    var varbaris = document.getElementById("varbaris").value;
    document.location.href = "rpt_rekap_penggunaan_v_report_view_new.php?id=<?php echo $id?>&page=" + hal + "&hal=" +
        hal + "&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";
}

function change_baris() {
    var varbaris = document.getElementById("varbaris").value;
    document.location.href = "rpt_rekap_penggunaan_v_report_view_new.php?id=<?php echo $id?>&page=0&hal=0&varbaris=" +
        varbaris + "&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";
}
</script>
</head>

<body onload="document.getElementById('id').focus()">
    <TABLE align=center border=0 width="98%" height="100%" cellpadding="0" cellspacing="0">
        <?php  include("../inc_all_header_new.php"); ?>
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
                <input type="hidden" name="total" id="total" value="<?php echo $total?>" />
                <form id="form1" name="form1" enctype="multipart/form-data" method="post"
                    action="rpt_rekap_penggunaan_v_report_view_new.php">
                    <table width="100%">
                        <br>
                        Tanggal Pengisian : <input type=date id=realisasi_tanggal name=realisasi_tanggal
                            value='<?php echo $realisasi_tanggal?>'>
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

    $add_sql=" db_cabang like 'cmb%'";
    if($_SESSION['role_id']==1032 || $_SESSION['role_id']==1033){
      $dbnyaa = GetValue_New($koneksi,"adm_user","db_cabang","username='".$_SESSION['login']."'");
      if(!empty($dbnyaa)){
        $add_sql=" db_cabang='$dbnyaa'";
      }
    }

    $sql_tot="select nama_cabang,db_cabang,vendor from database_cabang_2021_v where $add_sql";
    $sql="select nama_cabang,db_cabang,vendor from database_cabang_2021_v where $add_sql
    order by nama_cabang asc";    
        
    $result_tot = mysqli_query($koneksi,$sql_tot);    
    $total = ceil(mysqli_num_rows($result_tot)/(int)$varbaris);    
    $jumlah = mysqli_num_rows($result_tot);    
                
    $akhir = ceil($jumlah/5)*5;    
    $result=mysqli_query($koneksi,$sql);    
  ?><input type="hidden" name="total" id="total" value="<?php echo $total?>" /> <?php 
  if ($page==0)    
    $cnt = 1;    
  else     
    $cnt = (int)$page*(int)$varbaris+1;    
      

    $sum_scheduler=0;
    $sum_return_isi_cpc=0;
    $sum_cr=0;
    $sum_serah_kembali_kuncen=0;
    $sum_admin_cpc=0;
    $sum_monitoring=0;
    $sum_flm=0;
    $sum_flm_ims=0;
    $sum_ej=0;
    $sum_aktivitas=0;
  while ($row = mysqli_fetch_array($result)) { 
    
    $nama_cabang=$row['nama_cabang'];
    $db_cabang=$row['db_cabang'];
    $vendor_cabang=$row['vendor'];

    if($db_cabang=='cmb_jatinegara' || $db_cabang=='cmb_jaksel' || $db_cabang=='cmb_surabaya'){
      // $wh="(select max(nama_cabang) from db_wilayah_mesin_2021_v where id_atm=a.id_atm) ='$nama_cabang'";
      $wh="$db_cabang.get_vendor(trim(a.id_atm)) ='$vendor_cabang'";
    }else{
      $wh="1=1";
    }

    $scheduler=GetValue("(select id_atm from $db_cabang.data_schedule_daily_v_2022 a where a.realisasi_tanggal ='$realisasi_tanggal' and $wh) AA","COUNT(DISTINCT AA.id_atm)","1=1");
    $cr=GetValue("(select id_atm from $db_cabang.data_schedule_daily_v_2022 a where a.realisasi_tanggal ='$realisasi_tanggal' and $wh and realisasi_petugas is not null) AA","COUNT(distinct AA.id_atm)","1=1");
    $penyerahan_kuncen=GetValue("(select id_atm from $db_cabang.data_schedule_daily_v_2022 a where a.realisasi_tanggal ='$realisasi_tanggal' and $wh and penyerahan_kunci_petugas is not null) AA","COUNT(distinct AA.id_atm)","1=1");
    $pengembalian_kuncen=GetValue("(select id_atm from $db_cabang.data_schedule_daily_v_2022 a where a.realisasi_tanggal ='$realisasi_tanggal' and $wh and pengembalian_kunci_petugas is not null) AA","COUNT(distinct AA.id_atm)","1=1");

    $serah_kembali_kuncen=GetValue("(select id_atm from $db_cabang.data_schedule_daily_kuncen_all_v a where a.realisasi_tanggal ='$realisasi_tanggal' and $wh and penyerahan_kunci_jam is not null and pengembalian_kunci_jam is not null) AA","COUNT(distinct AA.id_atm)","1=1");

    $q_ret_isi="select a.* ,
    case 
      when substr(terminal_id,1,3) like 'S1R%' then sum(total_value*denom)
      else
      (total_value*denom)
      end total_value_new, 
    case 
      when substr(terminal_id,1,3) like 'S1R%' then sum(isi_jumlah)
      else
      (isi_jumlah)
      end isi_jumlah_new
    from (select 
      (a.return_riject1+a.return_kaset1+a.return_kaset2+a.return_kaset3+a.return_kaset4+a.return_kaset5) total_value,
      a.isi_jumlah,
      a.denom,
      $db_cabang.get_vendor(a.id_atm) vendor, 
      a.id_atm terminal_id, 
      b.lokasi
     from $db_cabang.data_schedule_daily_v_2022 a
    left join $db_cabang.data_mesin b on (a.id_atm=b.id_atm and CAST(a.denom as UNSIGNED)=CAST(b.denom as UNSIGNED))
    where a.realisasi_tanggal='$realisasi_tanggal' and $wh ) a where 1=1 group by terminal_id";

    $return_isi_cpc=GetValue("($q_ret_isi) AA","COUNT(1)","1=1 and AA.total_value_new <> 0 and AA.isi_jumlah_new <> 0");

    $sql11="
    select
    id_atm
    from
    $db_cabang.data_schedule_daily_return_admin_v a
    where
    a.realisasi_tanggal ='$realisasi_tanggal' 
    and $wh
    and substr(id_atm,1,3) <> 'S1R'
    UNION
    select
    id_atm
    from
    $db_cabang.data_schedule_daily_return_cpc_v a
    where
    a.realisasi_tanggal ='$realisasi_tanggal'
    and substr(id_atm,1,3) = 'S1R'
    and $wh
    group by a.id_atm
    ";
    $admin_cpc=GetValue("($sql11) aa","count(id_atm)","1=1");

    if($db_cabang=='cmb_jatinegara' || $db_cabang=='cmb_jaksel' || $db_cabang=='cmb_surabaya'){
      $wh22="$db_cabang.get_vendor(trim(a.asset_id)) ='$vendor_cabang'";
    }else{
      $wh22="1=1";
    }

    $flm_ims = GetValue("data_ims a","ifnull(count(1),0)","tanggal_data='$realisasi_tanggal' and db_cabang='$db_cabang' and $wh22");
    $flm=GetValue("$db_cabang.job_card a","COUNT(1)","a.tanggal ='$realisasi_tanggal' and $wh");

    $monitoring=GetValue("laphar_monitoring a,data_problem_cabang b","COUNT(1)","a.kode_problem = b.kode and a.tanggal ='$realisasi_tanggal' and ($wh or vendor='$vendor_cabang') and db_cabang='$db_cabang'");

    $db1=GetValue("data_cabang","db","vendor='$vendor_cabang'");

    $ej_atm=GetValue("(SELECT 
    a.id_atm 
  FROM 
    $db_cabang.data_schedule_daily_v_2022  a left join data_struk_atm_ej_recon_v b on (trim(a.id_atm) = REPLACE(REPLACE(b.id_atm, ' ', ''), '\t', '') and a.realisasi_tanggal=b.tanggal_ej)  where substr(trim(a.id_atm),1,3) <> 'S1R' and a.realisasi_tanggal  = '$realisasi_tanggal' and $wh and id_proses is not null group by a.id_atm ORDER BY b.id_proses desc) aa","COUNT(id_atm)","1=1");
    
    $ej_crm=GetValue("(SELECT 
    a.id_atm 
    FROM $db_cabang.data_schedule_daily_v_2022 a left join data_struk_atm_ej_recon_crm b on (trim(a.id_atm) = REPLACE(REPLACE(b.id_atm, ' ', ''), '\t', '') and a.realisasi_tanggal=b.tanggal_ej) where substr(trim(a.id_atm),1,3) = 'S1R' and a.realisasi_tanggal = '$realisasi_tanggal' and $wh and id_proses is not null group by a.id_atm ORDER BY b.id_proses desc) aa","COUNT(id_atm)","1=1");
    $ej=($ej_atm+$ej_crm);

    $aktivitas=GetValue("data_sstob","COUNT(1)","db_cabang='$db_cabang' and $db_cabang.get_vendor(asset_id)='$vendor_cabang' and tanggal_data = '$realisasi_tanggal'");

    $sum_scheduler=$sum_scheduler+$scheduler;
    $sum_return_isi_cpc=$sum_return_isi_cpc+$return_isi_cpc;
    $sum_cr=$sum_cr+$cr;
    $sum_serah_kembali_kuncen=$sum_serah_kembali_kuncen+$serah_kembali_kuncen;
    $sum_admin_cpc=$sum_admin_cpc+$admin_cpc;
    $sum_monitoring=$sum_monitoring+$monitoring;
    $sum_flm=$sum_flm+$flm;
    $sum_flm_ims=$sum_flm_ims+$flm_ims;
    $sum_ej=$sum_ej+$ej;
    $sum_aktivitas=$sum_aktivitas+$aktivitas;

    $clr="";
    if($return_isi_cpc <> $scheduler || $cr <> $scheduler || $serah_kembali_kuncen <> $scheduler || $admin_cpc <> $scheduler || $ej <> $scheduler){
      $clr="pink";
    }


    $clr_scheduler="";
    if($scheduler == 0){
      $clr_scheduler="pink";
    }
    
    $clr_cpc="";
    if($return_isi_cpc <> $scheduler || $scheduler == 0){
      $clr_cpc="pink";
    }
    
    $clr_cr="";
    if($cr <> $scheduler || $scheduler == 0){
      $clr_cr="pink";
    }

    $clr_kuncen="";
    if($serah_kembali_kuncen <> $scheduler || $scheduler == 0){
      $clr_kuncen="pink";
    }

    $clr_admin_cpc="";
    if($admin_cpc <> $scheduler || $scheduler == 0){
      $clr_admin_cpc="pink";
    }

    $clr_ej="";
    if($ej <> $scheduler || $scheduler == 0){
      $clr_ej="pink";
    }

    ?>
        <tr height="25">
            <td width="20" align="center"><?php echo  $cnt ?></td>
            <td align="center"><?php echo $nama_cabang?></td>
            <td align="center"><?php echo $realisasi_tanggal?></td>
            <td align="center" bgcolor="<?=$clr_scheduler?>"><a
                    href="javascript:detail_scheduler('<?=$db_cabang?>','<?=$vendor_cabang?>','<?=$realisasi_tanggal?>')"><?php echo $scheduler?></a>
            </td>
            <td align="center" bgcolor="<?=$clr_cpc?>"><a
                    href="javascript:detail_cpc('<?=$db_cabang?>','<?=$vendor_cabang?>','<?=$realisasi_tanggal?>')"><?php echo $return_isi_cpc?></a>
            </td>
            <td align="center" bgcolor="<?=$clr_cr?>"><a
                    href="javascript:detail_cr('<?=$db_cabang?>','<?=$vendor_cabang?>','<?=$realisasi_tanggal?>')"><?php echo $cr?></a>
            </td>
            <td align="center" bgcolor="<?=$clr_kuncen?>"><a
                    href="javascript:detail_kuncen('<?=$db_cabang?>','<?=$vendor_cabang?>','<?=$realisasi_tanggal?>')"><?php echo $serah_kembali_kuncen?></a>
            </td>
            <td align="center" bgcolor="<?=$clr_admin_cpc?>"><a
                    href="javascript:detail_admin_cpc('<?=$db_cabang?>','<?=$vendor_cabang?>','<?=$realisasi_tanggal?>')"><?php echo $admin_cpc?></a>
            </td>
            <td align="center" bgcolor="<?=$clr_ej?>"><a
                    href="javascript:detail_ej('<?=$db_cabang?>','<?=$vendor_cabang?>','<?=$realisasi_tanggal?>')"><?php echo $ej?></a>
            </td>
            <td align="center"><a
                    href="javascript:detail_flm_ims('<?=$db_cabang?>','<?=$nama_cabang?>','<?=$realisasi_tanggal?>')"><?php echo $flm_ims?></a>
            </td>
            <td align="center"><a
                    href="javascript:detail_monitoring('<?=$db_cabang?>','<?=$vendor_cabang?>','<?=$realisasi_tanggal?>')"><?php echo $monitoring?></a>
            </td>
            <td align="center"><a
                    href="javascript:detail_aktivitas('<?=$db_cabang?>','<?=$vendor_cabang?>','<?=$realisasi_tanggal?>')"><?php echo $aktivitas?></a>
            </td>
            <td align="center"><a
                    href="javascript:detail_flm('<?=$db_cabang?>','<?=$vendor_cabang?>','<?=$realisasi_tanggal?>')"><?php echo $flm?></a>
            </td>
        </tr>
        <?php    $cnt++; }    
CloseDb(); ?>
        <tr>
            <td colspan=3 align=center><b>T O T A L</b></td>
            <td align=center><b><?=$sum_scheduler?></b></td>
            <td align=center><b><?=$sum_return_isi_cpc?></b></td>
            <td align=center><b><?=$sum_cr?></b></td>
            <td align=center><b><?=$sum_serah_kembali_kuncen?></b></td>
            <td align=center><b><?=$sum_admin_cpc?></b></td>
            <td align=center><b><?=$sum_ej?></b></td>
            <td align=center><b><?=$sum_flm_ims?></b></td>
            <td align=center><b><?=$sum_monitoring?></b></td>
            <td align=center><b><?=$sum_aktivitas?></b></td>
            <td align=center><b><?=$sum_flm?></b></td>
        </tr>
    </table>
    </td>
    </tr>

    <!--End Content -->
    <script language='JavaScript'>
    // Tables('table', 1, 0);         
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
    <tr height=30>
        <td colspan=2>
            <table border="0" width="100%" align="center" cellpadding="0" cellspacing="0">
                <tr>
                    <td width="30%" align="left">Halaman
                        <select name="hal" id="hal" onChange="change_hal()">
                            <?php    for ($m=0; $m<$total; $m++) {?>
                            <option value="<?php echo  $m ?>" <?php echo  IntIsSelected($hal,$m); ?>><?php echo  $m+1 ?>
                            </option>
                            <?php   } ?>
                        </select>
                        dari <?php echo $total?> halaman
                    </td>
                    <td width="30%" align="right">Jumlah baris per halaman
                        <select name="varbaris" id="varbaris" onChange="change_baris()">
                            <?php     for ($m=10; $m <= 10000; $m=$m+5) { ?>
                            <option value="<?php echo  $m ?>" <?php echo  IntIsSelected($varbaris,$m); ?>>
                                <?php echo  $m ?></option>
                            <?php     } ?>

                        </select>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
    <?php  include("../inc_all_footer.php"); ?>
    </TABLE>
</BODY>

</HTML>