<?php

$db_host = 'localhost';
$db_user = 'cmb';
$db_pass = 'Cmb#2020';
$db_name = 'cmb_admin2';
$charset = 'utf8mb4';


$koneksi = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if (!$koneksi) {
	header('Location: https://drc.simcmbonline.com/erp/maintenance.html');
	exit;	
}

$dsn = "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4";
$username = $db_user;
$password = $db_pass;
$pdo = new PDO($dsn, $username, $password, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false
]);



function OpenDb()
{
	return "";
}


function CloseDb()
{
	return "";
}

$G_DB = $db_name;

date_default_timezone_set('Asia/Jakarta');

$ENCRYPT_KEY = 'CMB@2025';

function Encoded($q)
{
	$cryptKey = 'qJB0rGtIn5UB1xG03efyCp';
	$qEncoded = base64_encode(mcrypt_encrypt(MCRYPT_RIJNDAEL_256, md5($cryptKey), $q, MCRYPT_MODE_CBC, md5(md5($cryptKey))));
	return ($qEncoded);
}

function Decoded($q)
{
	$cryptKey = 'qJB0rGtIn5UB1xG03efyCp';
	$qDecoded = rtrim(mcrypt_decrypt(MCRYPT_RIJNDAEL_256, md5($cryptKey), base64_decode($q), MCRYPT_MODE_CBC, md5(md5($cryptKey))), "\0");
	return ($qDecoded);
}


function GetValueC($tablename, $column, $where)
{
	global $koneksi;
	global $db_host;
	global $db_user;
	global $db_pass;
	global $db_name;
	$koneksi2 = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
	$sql = "SELECT $column FROM $tablename WHERE $where";
	$result_get_value = mysqli_query($koneksi2, $sql);
	$row_get_value = mysqli_fetch_row($result_get_value);
	$cValue = $row_get_value['0'];
	if ($cValue == null)
		$cValue = "-";
	return $cValue;
	mysqli_close($koneksi2);
}

function GetValueN($tablename, $column, $where)
{
	global $db_host;
	global $db_user;
	global $db_pass;
	global $db_name;
	$koneksi2 = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
	$sql = "SELECT $column FROM $tablename WHERE $where";
	$result_get_value = mysqli_query($koneksi2, $sql);
	$row_get_value = mysqli_fetch_row($result_get_value);
	$cValue = $row_get_value[0];
	if ($cValue == null)
		$cValue = "0";
	return $cValue;
	mysqli_close($koneksi2);
}


function GetValue($tablename, $column, $where)
{
	global $db_host;
	global $db_user;
	global $db_pass;
	global $db_name;
	$koneksi2 = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
	$sql = "SELECT $column FROM $tablename WHERE $where";
	$result_get_value = mysqli_query($koneksi2, $sql);
	$row_get_value = mysqli_fetch_row($result_get_value);
	$cValue = $row_get_value[0];
	return $cValue;
	mysqli_close($koneksi2);
}

function GetValue2024($tablename, $column, $where)
{
	global $koneksi;

	$sql = "SELECT $column FROM $tablename WHERE $where";
	$result_get_value = mysqli_query($koneksi, $sql);
	$row_get_value = mysqli_fetch_array($result_get_value);
	return $row_get_value;
}

function GetValueC_New($koneksi2, $tablename, $column, $where)
{
	$sql = "SELECT $column FROM $tablename WHERE $where";
	$result_get_value = mysqli_query($koneksi2, $sql);
	$row_get_value = mysqli_fetch_row($result_get_value);
	$cValue = $row_get_value['0'];
	if ($cValue == null)
		$cValue = "-";
	return $cValue;
}

function GetValueN_New($koneksi2, $tablename, $column, $where)
{
	$sql = "SELECT $column FROM $tablename WHERE $where";
	$result_get_value = mysqli_query($koneksi2, $sql);
	$row_get_value = mysqli_fetch_row($result_get_value);
	$cValue = $row_get_value[0];
	if ($cValue == null)
		$cValue = "0";
	return $cValue;
}


function GetValue_New($koneksi2, $tablename, $column, $where)
{
	$sql = "SELECT $column FROM $tablename WHERE $where";
	$result_get_value = mysqli_query($koneksi2, $sql);
	$row_get_value = mysqli_fetch_row($result_get_value);
	$cValue = $row_get_value[0];
	return $cValue;
}

function getBulanSingkat($pBln)
{
	switch ($pBln) {
		case "01":
			$strHasil = "Januari";
			break;
		case "02":
			$strHasil = "Februari";
			break;
		case "03":
			$strHasil = "Maret";
			break;
		case "04":
			$strHasil = "April";
			break;
		case "05":
			$strHasil = "Mei";
			break;
		case "06":
			$strHasil = "Juni";
			break;
		case "07":
			$strHasil = "Juli";
			break;
		case "08":
			$strHasil = "Agustus";
			break;
		case "09":
			$strHasil = "September";
			break;
		case "10":
			$strHasil = "Oktober";
			break;
		case "11":
			$strHasil = "Nopember";
			break;
		case "12":
			$strHasil = "Desember";
			break;
		default:
			$strHasil = "Januari";
	}
	return
		$strHasil;
}

function GetHari($tanggal)
{
	global $db_host;
	global $db_user;
	global $db_pass;
	global $db_name;
	$koneksi2 = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
	$sql = "select dayofweek('$tanggal')";
	$result_get_value = mysqli_query($koneksi2, $sql);
	$row_get_value = mysqli_fetch_row($result_get_value);
	$cValue = $row_get_value[0];
	if ($cValue == null)
		$cValue = "0";

	switch ($cValue) {
		case 1:
			$strHasil = "Ahad";
			break;
		case 2:
			$strHasil = "Senin";
			break;
		case 3:
			$strHasil = "Selasa";
			break;
		case 4:
			$strHasil = "Rabu";
			break;
		case 5:
			$strHasil = "Kamis";
			break;
		case 6:
			$strHasil = "Jum'at";
			break;
		case 7:
			$strHasil = "Sabtu";
			break;
		default:
			$strHasil = "Ahad-";
	}
	return
		$strHasil;
	mysqli_close($koneksi2);
}

function get_tanggal_text($tanggal)
{
	$ex = explode("-", $tanggal);
	$day = $ex[2];
	$bln = getBulanSingkat($ex[1]);
	$thn = $ex[0];

	return $day . " " . $bln . " " . $thn;
}

function MasaKerja($tgl_masuk)
{
	if ($tgl_masuk == '0000-00-00' || $tgl_masuk == '' || $tgl_masuk == null || $tgl_masuk == '-') {
		return "#";
	} else {
		$diff = date_diff(date_create($tgl_masuk), date_create());
		$data = $diff->format('%y Tahun %m Bulan %d Hari'); // Usia anda adalah 29 tahun 9 hari.
		return $data;
	}
}

function tgl_indo($tanggal)
{
	$bulan = array(
		1 => 'Januari',
		'Februari',
		'Maret',
		'April',
		'Mei',
		'Juni',
		'Juli',
		'Agustus',
		'September',
		'Oktober',
		'November',
		'Desember'
	);
	$pecahkan = explode('-', $tanggal);

	// variabel pecahkan 0 = tanggal
	// variabel pecahkan 1 = bulan
	// variabel pecahkan 2 = tahun

	return $pecahkan[2] . ' ' . $bulan[(int) $pecahkan[1]] . ' ' . $pecahkan[0];
}

function encrypt($string)
{

	global $ENCRYPT_KEY;

	// you may change these values to your own
	$secret_key = $ENCRYPT_KEY;
	$secret_iv = $ENCRYPT_KEY;
	$output = false;
	$encrypt_method = "AES-256-CBC";
	$key = hash('sha256', $secret_key);
	$iv = substr(hash('sha256', $secret_iv), 0, 16);
	$output = base64_encode(openssl_encrypt($string, $encrypt_method, $key, 0, $iv));
	// $output=base64_encode(base64_encode(base64_encode($string)));
	return $output;
}

function decrypt($string)
{

	global $ENCRYPT_KEY;

	// you may change these values to your own
	$secret_key = $ENCRYPT_KEY;
	$secret_iv = $ENCRYPT_KEY;
	$output = false;
	$encrypt_method = "AES-256-CBC";
	$key = hash('sha256', $secret_key);
	$iv = substr(hash('sha256', $secret_iv), 0, 16);
	$output = openssl_decrypt(base64_decode($string), $encrypt_method, $key, 0, $iv);


	// $output=base64_decode(base64_decode(base64_decode($string)));
	return $output;
}

function getKursLokal($mts, $p_tgl)
{
    global $pdo;

    try {
        $stmt = $pdo->prepare("
            SELECT mts, tgl, beli, jual, tengah
            FROM db_cit.master_kurs
            WHERE mts = ? AND tgl = ?
            LIMIT 1
        ");
        $stmt->execute([$mts, $p_tgl]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return false;
        }

        // Format angka ke 2 desimal
        return [
            'mts'    => $row['mts'],
            'tgl'    => $row['tgl'],
            'beli'   => number_format((float)$row['beli'], 2),
            'jual'   => number_format((float)$row['jual'], 2),
            'tengah' => number_format((float)$row['tengah'], 2),
        ];
    } catch (PDOException $e) {
        error_log("Database error in getKursLokal: " . $e->getMessage());
        return false;
    }
}


//pindah ke DB agar tiap akses tidak hit XML
// function getKursLokal($mts, $p_tgl)
// {

//     $url = "https://www.bi.go.id/biwebservice/wskursbi.asmx/getSubKursLokal3?mts=$mts&startdate=$p_tgl&enddate=$p_tgl";

//     $xmlContent = file_get_contents($url);

//     if ($xmlContent === false) {
// 		return false;
//     }

//     $dom = new DOMDocument();
//     libxml_use_internal_errors(true); 

//     if (!$dom->loadXML($xmlContent)) {
//         // echo "Error saat memuat XML:\n";
//         // foreach (libxml_get_errors() as $error) {
//         //     echo $error->message . "\n";
//         // }
//         // libxml_clear_errors();
//         return false;
//     }

//     $xpath = new DOMXPath($dom);
//     $xpath->registerNamespace('diffgr', 'urn:schemas-microsoft-com:xml-diffgram-v1');
//     $xpath->registerNamespace('msdata', 'urn:schemas-microsoft-com:xml-msdata');

//     $tables = $xpath->query('//diffgr:diffgram/NewDataSet/Table');

//     if ($tables->length === 0) {
// 		return false;
//     }

//     $data = [];
//     foreach ($tables as $i => $table) {

//         $mts_subkurslokal = $table->getElementsByTagName('mts_subkurslokal')->item(0);
//         $mts_subkurslokalValue = $mts_subkurslokal ? $mts_subkurslokal->nodeValue : 0;

//         $tgl_subkurslokal = $table->getElementsByTagName('tgl_subkurslokal')->item(0);
//         $tgl_subkurslokalValue = $tgl_subkurslokal ? $tgl_subkurslokal->nodeValue : 0;

//         $beli_subkurslokal = $table->getElementsByTagName('beli_subkurslokal')->item(0);
//         $beli_subkurslokalValue = $beli_subkurslokal ? $beli_subkurslokal->nodeValue : 0;

//         $jual_subkurslokal = $table->getElementsByTagName('jual_subkurslokal')->item(0);
//         $jual_subkurslokalValue = $jual_subkurslokal ? $jual_subkurslokal->nodeValue : 0;

// 		if($mts == 'JPY')
// 		{
// 			$beli_subkurslokalValue = (($beli_subkurslokalValue/100));
// 			$jual_subkurslokalValue = (($jual_subkurslokalValue/100));
// 		}

//         $dt = new DateTime($tgl_subkurslokalValue);
//         $timestamp = $dt->getTimestamp();

//         $data[$i]['mts'] = $mts_subkurslokalValue;
//         $data[$i]['tgl'] = date('Y-m-d', $timestamp);

//         $data[$i]['beli'] = number_format($beli_subkurslokalValue, 2);
//         $data[$i]['jual'] = number_format($jual_subkurslokalValue, 2);

//         $data[$i]['tengah'] = number_format(($jual_subkurslokalValue + $beli_subkurslokalValue) / 2, 2);
//     }

//     return $data[0];
// }

function getHariLiburNasional($tahun = null) {

    if (!$tahun) {
        $tahun = date('Y');
    }

	global $pdo;

    try {

        $stmt = $pdo->prepare("SELECT date FROM db_cit.master_libnas WHERE YEAR(date) = ?");
        $stmt->execute([$tahun]);
        $rows = $stmt->fetchAll(PDO::FETCH_COLUMN);

        return $rows;

    } catch (PDOException $e) {
        error_log("Database error: " . $e->getMessage());
        return [];
    }
}


function getHariKerjaTerdekat($tanggal) {
    $timestamp = strtotime($tanggal);
    $tahun = date('Y', $timestamp);
    $liburNasional = getHariLiburNasional($tahun);

    do {
        $hari = date('w', $timestamp); // 0 = Minggu, 6 = Sabtu
        $tgl_str = date('Y-m-d', $timestamp);
        $is_libur = in_array($tgl_str, $liburNasional);

        if ($hari == 0 || $hari == 6 || $is_libur) {
            $timestamp = strtotime('-1 day', $timestamp); // Mundur
        } else {
            break;
        }
    } while (true);

    return date('Y-m-d', $timestamp);
}

