<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/sessioninfo.php");

$createdBy  = $_SESSION['login'];  
$createdAt  = date('Y-m-d H:i:s');

$vendorCode = $_REQUEST["vendorCode"];
$ejDate     = $_REQUEST["ejDate"];
$processId  = 1;
$oksukses   = 0;
$okgagal    = 0;

// // Truncate table
// $koneksi->query("TRUNCATE TABLE tJalinContent");

// Delete content by username
$koneksi->query("DELETE FROM tJalinContent WHERE createdBy = '$createdBy'");

$values = [];

for ($i = 0; $i < count($_FILES['p_file']['name']); $i++) 
{
    $fileTmp    = $_FILES["p_file"]["tmp_name"][$i];  
    $fileName   = $_FILES["p_file"]["name"][$i];  
    $fileSize   = $_FILES["p_file"]["size"][$i];  
    $fileError  = $_FILES["p_file"]["error"][$i];  

    if ($fileSize > 0 && $fileError == 0) 
    {
        $fileContent = file_get_contents($fileTmp);
        $fileContent = preg_replace('/\015/', '<br>', $fileContent); 
        $fileContent = str_replace('', '', $fileContent);
        $lines = explode('<br>', $fileContent);

        foreach ($lines as $value) {
            $value = trim($value);
            $value = str_replace("'", "`", $value); 
            $value = preg_replace('/[\x00-\x1F\x7F]/u', '', $value);

            if (!empty($value)) {
                $values[] = "('$processId', '$vendorCode', '$fileName', '" . $koneksi->real_escape_string($value) . "', '$createdBy', '$createdAt')";
            }
        }
    }
}

// Batch insert if values are present
if (count($values) > 0) {
    $query = "INSERT INTO tJalinContent (processId, vendorCode, fileName, textContent, createdBy, createdAt) VALUES " . implode(',', $values);
    if ($koneksi->query($query)) {
        $oksukses = count($values);
    } else {
        $okgagal = count($values);
    }
}

$updatedAt = date("Y-m-d H:i:s");

echo 'sukses : ' . $oksukses;
echo '<br>gagal : ' . $okgagal;
echo '<br>' . $createdAt . ' s/d ' . $updatedAt;
