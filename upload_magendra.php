<?php
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

$host = 'localhost';
$dbname = 'db_cit';
$username = 'cmb';
$password = 'Cmb#2020';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
} catch (PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['files'])) {
    foreach ($_FILES['files']['tmp_name'] as $index => $fileTmpPath) {
        if (!$fileTmpPath)
            continue;

        $spreadsheet = IOFactory::load($fileTmpPath);
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray(null, false, false, false);
            

        // echo "<pre>";
        //         print_r($rows);
        //         echo "</pre>";



        $rownum = 0;
        foreach ($rows as $row) {
            $rownum++;
            if ($rownum === 1)
                continue; // Skip header baris pertama

            // Skip baris kosong total
            $isEmpty = true;
            for ($i = 0; $i <= 25; $i++) {
                if (isset($row[$i]) && trim($row[$i]) !== '') {
                    $isEmpty = false;
                    break;
                }
            }
            if ($isEmpty)
                continue;

            // Skip baris yang berisi "Total" di kolom 9 (J)
            if (isset($row[9]) && stripos($row[9], 'Total') !== false)
                continue;

                // echo "<pre>";
                // print_r($row);
                // echo "</pre>";

            try {
                $stmt = $pdo->prepare("
            INSERT INTO trip_magendra_xlsx (
                order_date, due_date, cash_point, cash_point_name, kode_spbu,
                staff, no_bag, no_seal, no_stick, no_or,
                denom_100k, denom_75k, denom_50k, denom_20k, denom_10k,
                denom_5k, denom_2k, denom_1k, denom_500, jumlah_uang, 
                alamat_client_id, nasabah, user_vendor, center, cco_pengelola, vendor_assign
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

                $stmt->execute([
                    excelDateToPhp($row[0]),
                    excelDateToPhp($row[1]),
                    $row[2],
                    $row[3],
                    $row[4],
                    $row[5],
                    $row[6],
                    $row[7],
                    $row[8],
                    $row[9],
                    toInt($row[10]),
                    toInt($row[11]),
                    toInt($row[12]),
                    toInt($row[13]),
                    toInt($row[14]),
                    toInt($row[15]),
                    toInt($row[16]),
                    toInt($row[17]),
                    toInt($row[18]), // jumlah_uang next
                    array_sum(array_map('toInt', array_slice($row, 10, 9))), // jumlah_uang dihitung manual
                    $row[20],
                    $row[21],
                    $row[22],
                    $row[23],
                    $row[24],
                    $row[25] // vendor assign juga ikut
                ]);

                $stmt->debugDumpParams();

            } catch (PDOException $e) {
                echo "Error insert row {$rownum}: " . $e->getMessage() . "<br>";
            }
        }

    }

    echo "<p>Upload dan simpan semua file berhasil!</p>";
}


function toInt($val)
{
    return preg_replace('/[^\d]/', '', $val) ?: 0;
}

function excelDateToPhp($serialDate) {
    // Excel dates start at 1900-01-01, but offset is 25569 (days between 1-Jan-1900 and 1-Jan-1970)
    $unixDate = ($serialDate - 25569) * 86400;
    return gmdate("Y-m-d", $unixDate); // Atau pakai date() jika ingin pakai lokal timezone
}

?>

<!DOCTYPE html>
<html>

<head>
    <title>Upload & Simpan Excel</title>
</head>

<body>
    <h2>Upload Multiple Excel File</h2>
    <form method="post" enctype="multipart/form-data">
        <input type="file" name="files[]" multiple accept=".xls,.xlsx">
        <br><br>
        <button type="submit">Upload dan Simpan ke DB</button>
    </form>
</body>

</html>