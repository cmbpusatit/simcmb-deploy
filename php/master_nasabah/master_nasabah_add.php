<?php
error_reporting(E_ALL);
ini_set('display_errors', 0); // Don't display errors to user, log them instead
ini_set('log_errors', 1);

require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/sessioninfo.php");

$res = [];

try {

$username = $_SESSION['login'];
$now = date('Y-m-d H:i:s');

$p_id = '';
if(isset($_REQUEST['p_id']))
    $p_id = $_REQUEST['p_id'];

$p_jenis = '';
if(isset($_REQUEST['p_jenis']))
    $p_jenis = $_REQUEST['p_jenis'];

$p_kode_vendor = [];
if(isset($_REQUEST['p_kode_vendor']) && is_array($_REQUEST['p_kode_vendor']))
    $p_kode_vendor = $_REQUEST['p_kode_vendor'];
elseif(isset($_REQUEST['p_kode_vendor']))
    $p_kode_vendor = [$_REQUEST['p_kode_vendor']];

$p_nama = '';
if(isset($_REQUEST['p_nama']))
    $p_nama = $_REQUEST['p_nama'];

$p_lokasi = '';
if(isset($_REQUEST['p_lokasi']))
    $p_lokasi = $_REQUEST['p_lokasi'];

$p_spk_no = '';
if(isset($_REQUEST['p_spk_no']))
    $p_spk_no = $_REQUEST['p_spk_no'];

$p_berlaku_mulai = '';
if(isset($_REQUEST['p_berlaku_mulai']))
    $p_berlaku_mulai = $_REQUEST['p_berlaku_mulai'];

$p_berlaku_sampai = '';
if(isset($_REQUEST['p_berlaku_sampai']))
    $p_berlaku_sampai = $_REQUEST['p_berlaku_sampai'];

$p_premi_cit = 0;
if(isset($_REQUEST['p_premi_cit']) && $_REQUEST['p_premi_cit'] !== '')
    $p_premi_cit = floatval($_REQUEST['p_premi_cit']);

$p_premi_cis = 0;
if(isset($_REQUEST['p_premi_cis']) && $_REQUEST['p_premi_cis'] !== '')
    $p_premi_cis = floatval($_REQUEST['p_premi_cis']);

$p_fee_ol = 0;
if(isset($_REQUEST['p_fee_ol']) && $_REQUEST['p_fee_ol'] !== '')
    $p_fee_ol = floatval($_REQUEST['p_fee_ol']);

$p_fee_invoice = 0;
if(isset($_REQUEST['p_fee_invoice']) && $_REQUEST['p_fee_invoice'] !== '')
    $p_fee_invoice = floatval($_REQUEST['p_fee_invoice']);

$p_valas = 0;
if(isset($_REQUEST['p_valas']))
    $p_valas = $_REQUEST['p_valas'];

$p_jasa_simpan = 'TIDAK';
if(isset($_REQUEST['p_jasa_simpan']))
    $p_jasa_simpan = $_REQUEST['p_jasa_simpan'];

$p_harga_jasa_simpan = 0;
if(isset($_REQUEST['p_harga_jasa_simpan']) && $_REQUEST['p_harga_jasa_simpan'] !== '')
    $p_harga_jasa_simpan = floatval($_REQUEST['p_harga_jasa_simpan']);

$p_harga_fix = 0;
if(isset($_REQUEST['p_harga_fix']) && $_REQUEST['p_harga_fix'] !== '')
    $p_harga_fix = floatval($_REQUEST['p_harga_fix']);

$p_keterangan = '';
if(isset($_REQUEST['p_keterangan']))
    $p_keterangan = $_REQUEST['p_keterangan'];

$existing_spk_file = '';
if(isset($_REQUEST['existing_spk_file']))
    $existing_spk_file = $_REQUEST['existing_spk_file'];

$add_file = '';
if (!empty($_FILES['p_spk_file']['name'])) {
    // New file uploaded
    $file = $_FILES['p_spk_file'];
    
    // Validate file upload
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('File upload error: ' . $file['error']);
    }
    
    // Validate file size (max 10MB)
    if ($file['size'] > 10 * 1024 * 1024) {
        throw new Exception('File size too large. Maximum 10MB allowed.');
    }
    
    // Validate file type
    $allowed_types = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png'];
    $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($file_ext, $allowed_types)) {
        throw new Exception('Invalid file type. Allowed: ' . implode(', ', $allowed_types));
    }
    
    $name = $file['name'];
    $nama_file = date('Ymd') . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $name);
    $tmp_name = $file['tmp_name'];
    $nama_folder = "../../upload/";
    
    // Ensure upload directory exists
    if (!is_dir($nama_folder)) {
        if (!mkdir($nama_folder, 0755, true)) {
            throw new Exception('Failed to create upload directory');
        }
    }
    
    $file_baru = $nama_folder . basename($nama_file);

    $p_spk_file = '';
    if(move_uploaded_file($tmp_name, $file_baru)){
        $p_spk_file = $nama_file;
    } else {
        throw new Exception('Failed to move uploaded file');
    }

    $add_file = "SPK_FILE = '" . mysqli_real_escape_string($koneksi, $p_spk_file) . "',";
} else if (!empty($existing_spk_file) && !empty($p_id)) {
    // Keep existing file during edit
    $add_file = "SPK_FILE = '" . mysqli_real_escape_string($koneksi, $existing_spk_file) . "',";
} else if (empty($p_id)) {
    // New record without file
    $add_file = "SPK_FILE = NULL,";
}

// Escape all input values
$p_jenis = mysqli_real_escape_string($koneksi, $p_jenis);
$p_nama = mysqli_real_escape_string($koneksi, $p_nama);
$p_lokasi = mysqli_real_escape_string($koneksi, $p_lokasi);
$p_spk_no = mysqli_real_escape_string($koneksi, $p_spk_no);
$p_berlaku_mulai = mysqli_real_escape_string($koneksi, $p_berlaku_mulai);
$p_berlaku_sampai = mysqli_real_escape_string($koneksi, $p_berlaku_sampai);
$p_premi_cit = mysqli_real_escape_string($koneksi, $p_premi_cit);
$p_premi_cis = mysqli_real_escape_string($koneksi, $p_premi_cis);
$p_jasa_simpan = mysqli_real_escape_string($koneksi, $p_jasa_simpan);
$p_harga_jasa_simpan = mysqli_real_escape_string($koneksi, $p_harga_jasa_simpan);
$p_harga_fix = mysqli_real_escape_string($koneksi, $p_harga_fix);
$p_keterangan = mysqli_real_escape_string($koneksi, $p_keterangan);
$p_fee_ol = mysqli_real_escape_string($koneksi, $p_fee_ol);
$p_fee_invoice = mysqli_real_escape_string($koneksi, $p_fee_invoice);
$p_valas = mysqli_real_escape_string($koneksi, $p_valas);
$username = mysqli_real_escape_string($koneksi, $username);
$p_id = mysqli_real_escape_string($koneksi, $p_id);

if(empty($p_id))
{
    $p_act = 'tambah';

    $sql = "INSERT INTO db_cit.master_nasabah_header SET
        ID_JENIS = '$p_jenis',
        NAMA = '$p_nama',
        LOKASI = '$p_lokasi',
        SPK_NO = '$p_spk_no',
        $add_file
        BERLAKU_MULAI = '$p_berlaku_mulai',
        BERLAKU_SAMPAI = '$p_berlaku_sampai',
        PREMI_CIT = '$p_premi_cit',
        PREMI_CIS = '$p_premi_cis',
        JASA_SIMPAN = '$p_jasa_simpan',
        HARGA_JASA_SIMPAN = '$p_harga_jasa_simpan',
        HARGA_FIX = '$p_harga_fix',
        KETERANGAN = '$p_keterangan',
        FEE_OL = '$p_fee_ol',
        FEE_INVOICE = '$p_fee_invoice',
        VALAS = '$p_valas',
        CREATED_BY = '$username'";
        
    $result = $koneksi->query($sql);
    
    if($result) {
        $nasabah_id = $koneksi->insert_id;
        
        foreach($p_kode_vendor as $vendor_code) {
            $vendor_code = mysqli_real_escape_string($koneksi, $vendor_code);
            $vendor_sql = "INSERT INTO db_cit.master_nasabah_vendor SET
                ID_NASABAH = '$nasabah_id',
                KODE_VENDOR = '$vendor_code',
                CREATED_BY = '$username'";
            $koneksi->query($vendor_sql);
        }
    }
}
else
{
    $p_act = 'update';

    $sql = "UPDATE db_cit.master_nasabah_header SET
        ID_JENIS = '$p_jenis',
        NAMA = '$p_nama',
        LOKASI = '$p_lokasi',
        SPK_NO = '$p_spk_no',
        $add_file
        BERLAKU_MULAI = '$p_berlaku_mulai',
        BERLAKU_SAMPAI = '$p_berlaku_sampai',
        PREMI_CIT = '$p_premi_cit',
        PREMI_CIS = '$p_premi_cis',
        JASA_SIMPAN = '$p_jasa_simpan',
        HARGA_JASA_SIMPAN = '$p_harga_jasa_simpan',
        HARGA_FIX = '$p_harga_fix',
        KETERANGAN = '$p_keterangan',
        FEE_OL = '$p_fee_ol',
        FEE_INVOICE = '$p_fee_invoice',
        VALAS = '$p_valas',
        UPDATED_BY = '$username',
        UPDATED_AT = '$now'
        WHERE ID = '$p_id'";
        
    $result = $koneksi->query($sql);
    
    if($result) {
        $delete_sql = "DELETE FROM db_cit.master_nasabah_vendor WHERE ID_NASABAH = '$p_id'";
        $koneksi->query($delete_sql);
        
        foreach($p_kode_vendor as $vendor_code) {
            $vendor_code = mysqli_real_escape_string($koneksi, $vendor_code);
            $vendor_sql = "INSERT INTO db_cit.master_nasabah_vendor SET
                ID_NASABAH = '$p_id',
                KODE_VENDOR = '$vendor_code',
                CREATED_BY = '$username'";
            $koneksi->query($vendor_sql);
        }
    }
}

if($result)
{
    $res['status'] = true;
    $res['message'] = 'Berhasil '.$p_act.' data!';
}else{
    $res['status'] = false;
    $res['message'] = 'Gagal '.$p_act.' data! Error: ' . mysqli_error($koneksi);
    error_log('SQL Error: ' . mysqli_error($koneksi) . ' Query: ' . $sql);
}

} catch (Exception $e) {
    $res['status'] = false;
    $res['message'] = 'Error: ' . $e->getMessage();
    error_log('Master Nasabah Add Error: ' . $e->getMessage());
} catch (Error $e) {
    $res['status'] = false;
    $res['message'] = 'System error occurred. Please try again.';
    error_log('Master Nasabah Add Fatal Error: ' . $e->getMessage());
}

header('Content-Type: application/json');
echo json_encode($res);