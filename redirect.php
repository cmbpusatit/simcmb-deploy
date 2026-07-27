<?php 
	session_name("jp");
	session_start();

	header("Last-Modified: " .gmdate("D, d M Y H:i:s"). " GMT");
	header("Cache-control: no-store, no-cache, must-revalidate");
	header("Cache-control: post-check=0, pre-check=0", false);

	require_once('include/mainconfig.php');
	require_once('include/db_functions.php');
	OpenDb();

	$G_LOGO = GetValueC_New($koneksi,"adm_identitas","logo","1=1");
	$G_COPYRIGHT = GetValueC_New($koneksi,"adm_identitas","nama","1=1");
	$G_NAME ="SIM";
		
	global $username, $password;
	$login_page = "index.php";
	$page_ok = "main.php";

	$username = trim($_REQUEST['username']);
	if ($username=="admin") {
		$username="Admin";
	}
	$password = trim($_REQUEST['password']);

	$user_exists = false;
	$is_admin = false;

	if(!$is_admin) {

		$username = mysqli_real_escape_string($koneksi, htmlspecialchars($username));
		$password = mysqli_real_escape_string($koneksi, htmlspecialchars($password));

		$query = "SELECT * FROM adm_user WHERE username = '$username'  ".
				//"AND password='".md5($password)."'";
				"AND password='".$password."'";
		$result = mysqli_query($koneksi,$query);
		$row = mysqli_fetch_array($result);
		$num = mysqli_num_rows($result);
		if($num != 0) {
			$un=$username;
			if($username=='cmb_pusat')
				$un="admin";

			$_SESSION['login'] = $username;
			$_SESSION['role_id'] = $row['role_id'];
			$_SESSION['nama'] = $row['nama'];
			$user_exists = true;
			$_SESSION['id_cabang'] = $row['id_cabang'];
			$_SESSION['token'] = $row['token'];
			$_SESSION['ip_address'] = $row['ip_address'];
		}


	}	
			
	if(!$user_exists) {
		?>
		<script language="JavaScript">
			alert("Username atau password tidak cocok ok!");
			document.location.href = "index.php";
		</script>
		<?php 
	}else if($user_exists) {
		$query_dir = "INSERT INTO adm_user_historikal SET nip='$_SESSION[login]', waktu='".date("Y-m-d H:i:s")."'";
		mysqli_query($koneksi,$query_dir);
	}
	
	if (isset($_SESSION['nama'])){
		$id_cabang = $_SESSION['id_cabang'];
		$G_COPYRIGHT = GetValueC_New($koneksi,"data_cabang","nama_cabang","id_cabang=$id_cabang");
		$database_cabang = GetValueC_New($koneksi,"data_cabang","db_2","id_cabang=$id_cabang");
		if($G_COPYRIGHT=='PUSAT'){
			$idnya=99;
			$cabangnya=$G_COPYRIGHT;
		}else{
			$idnya=1;
			$cabangnya="Cabang ".$G_COPYRIGHT;
			if($G_COPYRIGHT=='Jaksel'){
				$G_COPYRIGHT='BSDS';
			}elseif($G_COPYRIGHT=='Surabaya'){
				$G_COPYRIGHT='Surabaya & Mojokerto';
			}elseif($G_COPYRIGHT=='Jatinegara'){
				$G_COPYRIGHT='Jatinegara & Jakut';
			}
		}

		$G_COPYRIGHT = "PT. Cakrawala Mitra Bersama ".$cabangnya;
		$_SESSION['G_NAME'] = $G_NAME;
		$_SESSION['G_COPYRIGHT'] = $G_COPYRIGHT;
		$_SESSION['G_LOGO'] = $G_LOGO;
		$_SESSION['G_DATABASE'] = $database_cabang;
		
		$folder = GetValueC_New($koneksi,"data_cabang","folder","id_cabang='$idnya'");
		$folder_main = "../erp/main.php";
		
	?>
    <script language="JavaScript">
        top.location.href = "<?php echo $folder_main?>";
    </script>
    <?php 
	}
	exit();
?>