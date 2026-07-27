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
$tgl_awal = date("Y-m") . "-01";
if (isset($_REQUEST["tgl_awal"]))
	$tgl_awal = $_REQUEST["tgl_awal"];

$id_atm = "";
if (isset($_REQUEST["id_atm"]))
	$id_atm = $_REQUEST["id_atm"];

$record = "";
if (isset($_REQUEST["record"]))
	$record = $_REQUEST["record"];

$status = "";
if (isset($_REQUEST["status"]))
	$status = $_REQUEST["status"];

$op = "";
if (isset($_REQUEST["op"]))
	$op = $_REQUEST["op"];


if ($op == "change") {
	$sql = "update data_struk_atm_penarikan set updated_by=null where id_atm='$id_atm' and updated_by='$status'";
	mysqli_query($koneksi, $sql);
	$sql = "update data_struk_atm_penarikan set updated_by='$status' where id_atm='$id_atm' and record='$record'";
	mysqli_query($koneksi, $sql);
	$record = "";
}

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
    document.location.href = "data_struk_atm_penarikan_report_cetak.php?id_atm=<?php echo $id_atm ?>&record=" + record;
}

function change_status(record) {
    var status = document.getElementById("status").value;
    document.location.href =
        "data_struk_atm_penarikan_report_cetak.php?op=change&id_atm=<?php echo $id_atm ?>&record=" + record +
        "&status=" + status;
}
</script>

</head>

<body>
    <TABLE align=center border=0 width="98%" cellpadding="0" cellspacing="0">
        <tr>
            <td COLSPAN=2 align="right">
                <!--<a href="sb_donasi_progress_report_cetak_pdf.php" ><img src="../images/ico/pdf.png" border="0"/>Cetak PDF</a> -->
                <a
                    href="data_struk_atm_penarikan_report_cetak_xls.php?id_atm=<?php echo $id_atm ?>&tgl_awal=<?php echo $tgl_awal ?>&tgl_akhir=<?php echo $tgl_akhir ?>"><img
                        src="../images/ico/excel.png" border="0" />Cetak Excel</a>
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
                    <font size="4"><strong>DATA STRUK ATM PENARIKAN</strong></font>
                    <form id="form1" name="form1" enctype="multipart/form-data" method="post"
                        action="data_struk_atm_penarikan_report_cetak.php">
                        MESIN ATM
                        <select required="" name="id_atm" id="id_atm" onchange="this.form.submit()">
                            <option value="" <?php echo StringIsSelected("", $jabatan); ?>>Pilih</option>
                            <?php
							$sql = "select distinct id_atm from data_struk_atm_spv_fiks ";
							$result = mysqli_query($koneksi, $sql);
							while ($row = mysqli_fetch_array($result)) {
								?>
                            <option value="<?php echo $row[id_atm] ?>"
                                <?php echo StringIsSelected($row[id_atm], $id_atm); ?>>
                                <?php echo $row[id_atm] ?>
                            </option>
                            <?php
							}
							?>
                        </select>
                    </form>

                </center><br /><br />
                </font>
                <table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="left"
                    bordercolor="#000000">
                    <tr bgcolor=gray height="30">
                        <td width="4%" align="center">No</td>
                        <th>NAMA FILE</th>
                        <th>TANGGAL</th>
                        <th>ID ATM</th>
                        <th>TANGGAL TRANS</th>
                        <th>WAKTU</th>
                        <th>RECORD</th>
                        <th>NOMINAL PENARIKAN</th>
                        <th>Keterangan</th>
                    </tr>
                    <?php
					OpenDb();
					$begining_cash = 0;
					$last_replenishment_time = "";
					$sql3 = "SELECT waktu, nominal_pengisian from data_struk_atm_pengisian WHERE id_atm='$id_atm'";
					$rs3 = mysqli_query($koneksi, $sql3);
					while ($row3 = mysqli_fetch_array($rs3)) {
						$begining_cash = $row3[nominal_pengisian];
						$last_replenishment_time = $row3[waktu];
					}

					$start_record = GetValueN("data_struk_atm_penarikan", "min(waktu)", "id_atm='$id_atm' and updated_by='START'");
					if ($start_record == 0) {
						$start_record = GetValueN("data_struk_atm_penarikan", "min(waktu)", "id_atm='$id_atm' AND waktu >= '$last_replenishment_time' LIMIT 1");
					}

					$end_record = GetValueN("data_struk_atm_penarikan", "max(waktu)", "id_atm='$id_atm' and updated_by='END'");
					if ($end_record == 0) {
						$end_record = GetValueN("data_struk_atm_penarikan", "max(waktu)", "id_atm='$id_atm'");
					}

					$sql = "SELECT * FROM data_struk_atm_penarikan where id_atm='$id_atm' order by waktu";
					$result = mysqli_query($koneksi, $sql);
					if ($page == 0)
						$cnt = 0;
					else
						$cnt = (int) $page * (int) $varbaris;
					$sum_nominal_penarikan = 0;
					$sum_nominal_penarikan_ok = 0;
					while ($row = mysqli_fetch_array($result)) {
						$sum_nominal_penarikan = $sum_nominal_penarikan + $row[nominal_penarikan];
						$status = $row[updated_by];
						$warna = "";
						if ($row[waktu] < $start_record) {
							$warna = " bgcolor=red ";
						} elseif ($row[waktu] > $end_record) {
							$warna = " bgcolor=red ";
						} else {
							$sum_nominal_penarikan_ok = $sum_nominal_penarikan_ok + $row[nominal_penarikan];
						}


						?>
                    <tr height="25">
                        <td align="center">
                            <?php echo ++$cnt ?>
                        </td>
                        <td>
                            <?php echo $row[nama_file] ?>
                        </td>
                        <td>
                            <?php echo $row[tanggal] ?>
                        </td>
                        <td>
                            <?php echo $row[id_atm] ?>
                        </td>
                        <td>
                            <?php echo $row[tanggal_trans] ?>
                        </td>
                        <td>
                            <?php echo $row[waktu] ?>
                        </td>
                        <td <?php echo $warna ?>>
                            <?php echo $row[record] ?> =>
                            <?php echo $row[updated_by] ?>
                            <?php
								if ($record == $row[record]) {
									?>
                            <select required="" name="status" id="status"
                                onchange="change_status('<?php echo $row[record] ?>')">
                                <option value="" <?php echo StringIsSelected("", $status); ?>>Default</option>
                                <option value="START" <?php echo StringIsSelected("START", $status); ?>>START</option>
                                <option value="END" <?php echo StringIsSelected("END", $status); ?>>END</option>
                            </select>
                            <?php
								} else {
									?>
                            <a href="JavaScript:edit('<?php echo $row[record] ?>')"><img src="../images/ico/ubah.png"
                                    border="0" onMouseOver="showhint('Ubah Data !', this, event, '80px')" /></a>
                            <?php
								}
								?>
                        </td>
                        <td align=right><?php echo number_format($row[nominal_penarikan]); ?>&nbsp;&nbsp;</td>
                        <td align="left">
                            <?php echo $row['remark'] ?>
                        </td>
                        <!--  <td align="left"><a href="#" onclick="view('<?php echo $row[supplier] ?>')"><font color=blue><?php echo $row[tgl_bukti] ?></font></a></td>  -->
                    </tr>
                    <?php }
					CloseDb(); ?>
                    <tr bgcolor=gray height="25">
                        <td align="center" colspan=7> Jumlah ALL</td>
                        <td align=right><?php echo number_format($sum_nominal_penarikan); ?>&nbsp;&nbsp;</td>
                        <td align="right">&nbsp;&nbsp;</td>
                    </tr>
                    <tr bgcolor=gray height="25">
                        <td align="center" colspan=7> Jumlah OK</td>
                        <td align=right><?php echo number_format($sum_nominal_penarikan_ok); ?>&nbsp;&nbsp;</td>
                        <td align="right">&nbsp;&nbsp;</td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td colspan=2>
                <?php include("../common/inc_footer.php"); ?>
            </td>
        </tr>
        <!-- END TABLE CENTER -->
    </table>
</body>

</html>
<?php
CloseDb();
?>