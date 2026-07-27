<?

if(ereg("config.php",$_SERVER['PHP_SELF'])) {
	header("location: ../index.php");
	exit();
}

//==============================================================================
$db_host = "localhost:3306";
$db_user = "root";
$db_pass = "";
$db_name = "bph";

//==============================================================================

$G_LOKASI = "Bandung";
$G_CLIENT_NAME = "SMA Indonesia Membaca";
$G_CLIENT_ADDR = "Jl. kebersamaan no.1 Bandung<br>Telp: (022)-2530355 Website: http://www.indonesiamembaca.net";
$G_START_YEAR = 2009;
$G_VERSION = "1.4.2";
$G_BUILDDATE = "3 November 2009";
$maxfoto = 20;
$max_uploaded_file_size="50 MB";

//$rootsharingfolder="c:\sharing";
$UPLOAD_DIR = "C:\\program files\\GMS\\JIBAS\\xampp\\htdocs\\filesharing\\";
$WEB_UPLOAD_DIR = "http://localhost/filesharing/";
//Galeri foto
$GALLERY_DIR = "C:\\\\program files\\GMS\\JIBAS\\xampp\\htdocs\\jibas\\infoguru\\buletin\\galerifoto\\";
$WEB_GALLERY_DIR = "http://localhost/jibas/infoguru/buletin/galerifoto/";
$WEB_GALLERY_DIR_IS = "http://localhost/jibas/infosiswa/buletin/galerifoto/";

$SITE_FINAL_ADDR = "http://localhost/bph/index.php"; //ex : www.jibasinfoguru.ac.id
$G_WEB_ADDR = "http://localhost/bph/";
$VAR_CATATAN_SISWA = 3 ;
$VAR_BERITA_SISWA = 3 ;
$VAR_BERITA_GURU = 3 ;

$full_url = "http://localhost/bph/";
?>