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
$tgl_awal = date("Y-m") . "-01";
if (isset($_REQUEST["tgl_awal"]))
	$tgl_awal = $_REQUEST["tgl_awal"];

$id_atm = "";
if (isset($_REQUEST["id_atm"]))
	$id_atm = $_REQUEST["id_atm"];

$record = "";
if (isset($_REQUEST["record"]))
	$record = $_REQUEST["record"];

$id_proses = "";
if (isset($_REQUEST["id_proses"]))
	$id_proses = $_REQUEST["id_proses"];


$status = "";
if (isset($_REQUEST["status"]))
	$status = $_REQUEST["status"];

$op = "";
if (isset($_REQUEST["op"]))
	$op = $_REQUEST["op"];

$id_proses = $_REQUEST["id_proses"];
$jam_isi = $_REQUEST["waktu"];
$total = $_REQUEST["total"];

if ($op == "change") {
	if ($status == "START") {
		//$nominal_penarikan = GetValue("data_struk_atm_penarikan","ifnull(sum(nominal_penarikan),0)","id_proses=$id_proses AND waktu > '$jam_isi'");	
		$sql = "update data_struk_atm_note_present set min_pengisian='$jam_isi' where id_proses='$id_proses'";
		mysqli_query($koneksi, $sql);
	} elseif ($status == "END") {
		//$nominal_penarikan = GetValue("data_struk_atm_penarikan","ifnull(sum(nominal_penarikan),0)","id_proses=$id_proses AND waktu > '$jam_isi'");	
		$sql = "update data_struk_atm_note_present set max_pengisian='$jam_isi' where id_proses='$id_proses'";
		mysqli_query($koneksi, $sql);
	}

	$sqle = "call proc_data_struk_atm_ej_recon_note_present('$id_proses')";
	mysqli_query($koneksi, $sqle);

	?>
	<script>
		opener.refresh();
		window.close();
	</script>
<?php

}

$sqle = "call proc_data_struk_atm_ej_recon_note_present('$id_proses')";
mysqli_query($koneksi, $sqle);

$nama_file = $_REQUEST["nama_file"];

$urut = "progress_id";
$urutan = $_REQUEST["urutan"];
$varbaris = $_REQUEST["varbaris"];
$page = $_REQUEST["page"];
$total = $_REQUEST["total"];
?>
<html>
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

<script language="javascript">
	function report() {
		var tgl_awal = document.getElementById("tgl_awal").value;
		var tgl_akhir = document.getElementById("tgl_akhir").value;
		document.location.href = "sb_donasi_progress_cetak.php?tgl_awal=" + tgl_awal + "&tgl_akhir=" + tgl_akhir;
	}

	function edit(record) {
		document.location.href = "data_struk_atm_note_present_report_cetak.php?id_proses=<?php echo $id_proses ?>&record=" + record;
	}

	function change_status(waktu) {
		var status = document.getElementById("status").value;
		document.location.href = "data_struk_atm_note_present_report_cetak.php?op=change&id_proses=<?php echo $id_proses ?>&waktu=" + waktu + "&status=" + status;
	}

	function change_status2(waktu, rekod) {
		var status = document.getElementById("status" + rekod + "").value;
		document.location.href = "data_struk_atm_note_present_report_cetak.php?op=change&id_proses=<?= $id_proses ?>&waktu=" + waktu + "&status=" + status;
	}

	function muncull(id) {
		$('#status' + id + '').show();
		$('#ubbah' + id + '').hide();
	}

</script>

</head>

<body>
	<TABLE align=center border=0 width="98%" cellpadding="0" cellspacing="0">
		<tr>
			<td COLSPAN=2 align="right">
				<!--<a href="sb_donasi_progress_report_cetak_pdf.php" ><img src="../images/ico/pdf.png" border="0"/>Cetak PDF</a> 
		<a href="data_struk_atm_penarikan_report_cetak_xls.php?id_atm=<?php echo $id_atm ?>&tgl_awal=<?php echo $tgl_awal ?>&tgl_akhir=<?php echo $tgl_akhir ?>" ><img src="../images/ico/excel.png" border="0"/>Cetak Excel</a>
		-->
				<a href="data_notepresent_cetak_xls.php?id_proses=<?php echo $id_proses ?>" ><img src="../images/ico/excel.png" border="0"/>Cetak Excel</a>
				<a href="#" onClick="window.print();"><img src="../images/ico/print.png" border="0" />Cetak</a>
				<!--
		
		-->
				<a href="#" onclick="window.close();"><img src="../images/ico/exit.png" width="16" height="16"
						border="0" />Tutup</a>
			</td>
		</tr>
	</table>
	<table border="0" cellpadding="10" cellpadding="5" width="100%" align="left">
		<?php include("../common/inc_header.php"); ?>
		<tr>
			<td align="left" valign="top">
				<center>
					<font size="4"><strong>DATA STRUK ATM NOTE PRESENTED</strong></font>

				</center><br /><br />
				</font>

				<font>
					<b>
						Catatan:
					</b>
				</font>
				<br>
				<br>
				<font>
					Jumlah During=
					<?php echo GetValue("data_struk_atm_note_present", "max(during)", "id_proses='$id_proses'"); ?>
				</font>
				<br>
				<br>
				<table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="left"
					bordercolor="#000000">
					<tr bgcolor=gray height="30">
						<td width="4%" align="center">No</td>
						<th>ID PROSES</th>
						<th>ID ROWDATA</th>
						<th>TXT</th>
						<th>NOTE PRESENTED</th>
					</tr>
					<?php
					OpenDb();
					$begining_cash = 0;

					$sql = "SELECT * FROM data_struk_atm_note_present where id_proses='$id_proses' order by id_rowdata";
					$result = mysqli_query($koneksi, $sql);

					if ($page == 0)
						$cnt = 0;
					else
						$cnt = (int) $page * (int) $varbaris;
					$sum_nominal_penarikan = 0;
					$sum_nominal_penarikan_ok = 0;
					while ($row = mysqli_fetch_array($result)) {

						$start_record = $row['min_pengisian'];
						$end_record = $row['max_pengisian'];
						// $start_record = GetValue_New($koneksi,"data_struk_atm_note_present","max(min_pengisian)","id_proses='$id_proses'");
						// $end_record = GetValue_New($koneksi,"data_struk_atm_note_present","max(max_pengisian)","id_proses='$id_proses'");
					
						$sum_nominal_penarikan = $sum_nominal_penarikan + $row['note_present'];
						$status = $row['updated_by'];
						$warna = "";
						if ($row['id_rowdata'] < $start_record) {
							$warna = " bgcolor=red ";
						} elseif ($row['id_rowdata'] > $end_record) {
							$warna = " bgcolor=red ";
						} else {
							$sum_nominal_penarikan_ok = $sum_nominal_penarikan_ok + $row['note_present'];
						}


						?>
						<tr height="25">
							<td align="center"><?php echo ++$cnt ?></td>
							<td><?php echo $row['id_proses'] ?></td>
							<td><?php echo $row['id_rowdata'] ?></td>
							<td <?php echo $warna ?>><?php echo $row['txt'] ?> => <?php echo $row['updated_by'] ?>
								<select required="" name="status"
									id="status<?php echo str_replace(" ", "", $row['id_rowdata']); ?>"
									onchange="change_status2('<?= $row['id_rowdata'] ?>','<?php echo str_replace(' ', '', $row['id_rowdata']); ?>')"
									style="display:none">
									<option value="" <?= StringIsSelected("", $status) ?>>Default</option>
									<option value="START" <?= StringIsSelected("START", $status) ?>>START</option>
									<option value="END" <?= StringIsSelected("END", $status) ?>>END</option>
								</select>
								<?php
								if (getIconIP() == 1) {
									?>
									<a href="JavaScript:muncull('<?php echo str_replace(" ", "", $row['id_rowdata']); ?>')"
										id="ubbah<?php echo str_replace(" ", "", $row['id_rowdata']); ?>"><img
											src="../images/ico/ubah.png" border="0"
											onMouseOver="showhint('Ubah Data !', this, event, '80px')" /></a>
								<?php
								}
								if ($record == $row['id_rowdata']) {
									?>
									<select required="" name="status" id="status"
										onchange="change_status('<?php echo $row['id_rowdata'] ?>')">
										<option value="" <?php echo StringIsSelected("", $status); ?>>Default</option>
										<option value="START" <?php echo StringIsSelected("START", $status); ?>>START</option>
										<option value="END" <?php echo StringIsSelected("END", $status); ?>>END</option>
									</select>
								<?php
								} else {
									?>
									<!-- <a href="JavaScript:edit('<?php echo $row['id_rowdata'] ?>')"><img src="../images/ico/ubah.png" border="0" onMouseOver="showhint('Ubah Data !', this, event, '80px')" /></a> -->
								<?php
								}
								?>
							</td>
							<td align=right><?php echo number_format($row['note_present']); ?>&nbsp;&nbsp;</td>
						</tr>
					<?php }
					CloseDb(); ?>
					<tr bgcolor=gray height="25">
						<td align="center" colspan=4> Jumlah ALL</td>
						<td align=right><?php echo number_format($sum_nominal_penarikan); ?>&nbsp;&nbsp;</td>
					</tr>
					<tr bgcolor=gray height="25">
						<td align="center" colspan=4> Jumlah OK</td>
						<td align=right><?php echo number_format($sum_nominal_penarikan_ok); ?>&nbsp;&nbsp;</td>
					</tr>
				</table>
			</td>
		</tr>
		<tr>
			<td colspan=2><?php include("../common/inc_footer.php"); ?></td>
		</tr>
		<!-- END TABLE CENTER -->
	</table>
</body>

</html>
<?php
CloseDb();
?>