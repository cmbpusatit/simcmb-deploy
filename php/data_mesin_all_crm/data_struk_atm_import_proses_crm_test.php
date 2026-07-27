<?php
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

// set_time_limit(60000000000);
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/theme.php");
require_once("../../include/sessioninfo.php");
require_once("../../include/excel_reader2.php");
OpenDb();
$s_user = $_SESSION['login'];
if ($s_user == 'cmb_pusat')
	$s_user = 'admin';
$g_title = "data_struk_atm";
$g_nama_applikasi = "cmb";
$g_nama_user = $s_user;
if ($s_user == "Admin") {
	$g_nama_user = "Administrator";
}
$g_tanggal_ini = "";
$g_hari_ini = "";
$id = $_REQUEST["id"];
$id_atm = $_REQUEST["id_atm"];
$tanggal = $_REQUEST["tanggal"];
$tanggal_isi = $_REQUEST["tanggal_isi"];
$type_file = $_REQUEST["type_file"];
$nama_file = $_REQUEST["nama_file"];
$txt = $_REQUEST["txt"];
$remark = $_REQUEST["remark"];
$created_by = $_REQUEST["created_by"];
$created_date = $_REQUEST["created_date"];
$updated_by = $_REQUEST["updated_by"];
$updated_date = $_REQUEST["updated_date"];
$cabang = $_REQUEST["cabang2"] ?? $_REQUEST["cabang"] ?? "";
mysqli_query($koneksi, "delete from file_upload_crm where created_by='$s_user'");

$dirnya = "../../RBC_CRM/";
if (!file_exists($dirnya.$cabang)) {
	mkdir($dirnya.$cabang, 0777, true);
	chmod($dirnya.$cabang, 0777);
}		

for ($i = 0; $i < count($_FILES['userfile']['name']); $i++) {

	$fileName = $_FILES["userfile"]["name"][$i];
	$fileSize = $_FILES["userfile"]["size"][$i];
	$fileError = $_FILES["userfile"]["error"][$i];
	$fileType = strtoupper(substr($fileName, -3));
	if ($fileSize > 0) {
		$created = date("YmdHis");
		$fileName = $created . "_" . $s_user . "_" . $fileName;
		mysqli_query($koneksi, "insert into file_upload_crm set dir='$fileName',created_by='$s_user'");
		$move = move_uploaded_file($_FILES["userfile"]["tmp_name"][$i], "../../RBC_CRM/" . $cabang . "/" . $fileName);
		if (!$move) {
			$fileName = "xxx";
		}
	} else {
		$fileName = "xxx";
	}

}

$oksukses = 0;
$okgagal = 0;
$error = "";
$periode = date("Ymd");
$created_date = date("Y-m-d H:i:s");
mysqli_query($koneksi, "truncate table data_struk_atm_rowdata_crm_" . $s_user . "");
mysqli_query($koneksi, "insert into data_struk_atm_ej_recon_crm set cabang='$cabang', tanggal_ej='$tanggal_isi', created_date='$created_date',created_by='$s_user'");
$id_proses = GetValue_New($koneksi, "data_struk_atm_ej_recon_crm", "max(id_proses)", "cabang='$cabang' and created_by='$s_user'");
$folder = "../../RBC_CRM/" . $cabang . "/";
$folder_bck = "../../RBC_BACKUP_CRM/";

$dirnamenya = $folder_bck . $periode . "/";

if (!file_exists($dirnamenya)) {
	mkdir($folder_bck . $periode);
}

$folder_bck_ok = "../../RBC_BACKUP_CRM/" . $periode . "/";
$start_upload = date("Y-m-d H:i:s");
$no = 0;
$nama_file = array();

$q = "select id,dir from file_upload_crm where created_by='$s_user' order by dir asc";
$sql = mysqli_query($koneksi, $q);
while ($data = mysqli_fetch_array($sql)) {
	$entry = $data['dir'];
	$idnyaa = $data['id'];
	if ($entry != "." && $entry != "..") {
		$filename = $entry;
		$newphrase = file_get_contents($folder . $filename);
		$newphrase = preg_replace('/\015/', '<br>', $newphrase);
		$newphrase = str_replace('', '', $newphrase);
		$newphrase = explode('<br>', $newphrase);
		foreach ($newphrase as $value_ori) {
			$no = $no + 1;
			$created_date = date("Y-m-d H:i:s");
			$value = str_replace("'", "`", $value_ori);
			$rs = mysqli_query($koneksi, "insert into data_struk_atm_rowdata_crm_" . $s_user . " set id_proses='$id_proses',cabang='$cabang',created_date='$created_date',nama_file='$entry', txt='$value'");
		}
		unlink($folder . $filename);
	}

	mysqli_query($koneksi, "delete from file_upload_crm where id='$idnyaa'");

}

$oksukses = $no;
$okgagal = 0;

include "log_aktivitas_mesin.php";
// include "log_kartu_tertelan.php";
include "01_01_proc_pengisian.php";
include "01_01_proc_pengisian_max.php";
include "01_02_proc_setoran.php";
include "01_02_proc_deposit.php";
include "01_03_proc_penarikan.php";
include "01_04_proc_ej_recon_crm.php";

$end_proses = date("Y-m-d H:i:s");
?>
<HTML>
<script language=javascript>
	opener.refresh();
	// window.close();
</script>

<body onload="document.getElementById('no_telp').focus()">
	<TABLE align=center border=0 width="98%" height="100%" cellpadding="0" cellspacing="0">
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
				<table class="tab" id="table" border="0" style="border-collapse:collapse" width="100%" align="center"
					bordercolor="#000000" />
		<tr>
			<td colspan=3>
				<h3>Proses Upload EJ CRM Progress </h3>
			</td>
		</tr>
		<tr>
			<td width="60%">Jumlah Record yang sukses diimport</td>
			<td width="5%">:</td>
			<td width="*"><?php echo $oksukses ?></td>
		</tr>
		<?php
		$okgagal = 0;
		?>
		<tr>
			<td width="30%">Jumlah Record yang gagal diimport</td>
			<td width="5%">:</td>
			<td width="*"><?php echo $okgagal ?><br><?php echo $error2 ?></td>
		</tr>
		<tr>
			<td width="60%">Jumlah Aktivitas yang sukses diimport</td>
			<td width="5%">:</td>
			<td width="*"><?php echo $i ?></td>
		</tr>
		<tr>
			<td width="30%">Petugas</td>
			<td width="5%">:</td>
			<td width="*"><?php echo $s_user ?><br>
				Start Proses = <?php echo $start_upload ?><br>
				End Proses = <?php echo $end_proses ?>

			</td>
		</TR>
		<tr>
			<td colspan=3><input type=button value="Tutup" onclick="javascript:window.close()"></td>
		</TR>
	</table>
	</TD>
	</TR>
	<!--End Content -->
	<script language='JavaScript'>
		Tables('table', 1, 0);    
	</script>
	<?php if ($page == 0) {
		$disback = "style='visibility:hidden;'";
		$disnext = "style='visibility:visible;'";
	}
	if ($page < $total & $page > 0) {
		$disback = "style='visibility:visible;'";
		$disnext = "style='visibility:visible;'";
	}
	if ($page == $total - 1 & $page > 0) {
		$disback = "style='visibility:visible;'";
		$disnext = "style='visibility:hidden;'";
	}
	if ($page == $total - 1 & $page == 0) {
		$disback = "style='visibility:hidden;'";
		$disnext = "style='visibility:hidden;'";
	}
	?>
	</TABLE>
</BODY>

</HTML>