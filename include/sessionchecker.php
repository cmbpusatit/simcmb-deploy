<?php
session_name("jp");
session_start();

$G_DATABASE = $_SESSION['G_DATABASE'];
$db_host_sc = 'localhost';
$db_user_sc = 'cmb';
$db_pass_sc = 'Cmb#2020';
$db_name_sc = '' . $G_DATABASE . '';

$koneksi_sc = mysqli_connect($db_host_sc, $db_user_sc, $db_pass_sc, $db_name_sc);

function GetValueC_New_sc($koneksi2, $tablename, $column, $where)
{
	$sql = "SELECT $column FROM $tablename WHERE $where";
	$result_get_value = mysqli_query($koneksi2, $sql);
	$row_get_value = mysqli_fetch_row($result_get_value);
	$cValue = $row_get_value['0'];
	if ($cValue == null)
		$cValue = "-";
	return $cValue;
}

if (empty($_SESSION['login'])) {
	if (file_exists("logout.php"))
		$addr = "logout.php";
	elseif (file_exists("../logout.php"))
		$addr = "../logout.php";
	elseif (file_exists("../../logout.php"))
		$addr = "../../logout.php";
	else
		$addr = "../../../logout.php"; ?>
	<script language="javascript">
		alert('Sesi Login Sudah Berakhir');
		if (self != self.top) {
			top.window.location.href = '<?= $addr ?>';
		} else if (self.name != "") {
			opener.top.window.location.href = '<?= $addr ?>';
			window.close();
		} else {
			window.location.href = '<?= $addr ?>';
		}
	</script>
	<?php
	exit();
}

$token_exist = GetValueC_New_sc($koneksi_sc, "cmb_admin2.adm_user", "token", "username='" . $_SESSION['login'] . "'");
$token = $_SESSION['token'];

if ($token_exist !== $token) {
	if (file_exists("logout.php"))
		$addr = "logout.php";
	elseif (file_exists("../logout.php"))
		$addr = "../logout.php";
	elseif (file_exists("../../logout.php"))
		$addr = "../../logout.php";
	else
		$addr = "../../../logout.php"; ?>
	<script language="javascript">
		alert('Ada Pengguna Lain Yang Sedang Login Dengan User <?php echo strtoupper($_SESSION['login']) ?> !');
		if (self != self.top) {
			top.window.location.href = '<?= $addr ?>';
		} else if (self.name != "") {
			opener.top.window.location.href = '<?= $addr ?>';
			window.close();
		} else {
			window.location.href = '<?= $addr ?>';
		}
	</script>
	<?php
	exit();
}