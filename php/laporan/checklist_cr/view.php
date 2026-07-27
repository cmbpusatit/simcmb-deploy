<?php
require_once("../../../include/common.php");
require_once("../../../include/mainconfig.php");
require_once("../../../include/db_functions.php");

session_start();

// Default values from GET
$p_tahun = $_GET['p_tahun'] ?? date('Y');
$p_bulan = $_GET['p_bulan'] ?? date('m');
$p_vendor = $_GET['p_vendor'] ?? 'all';
$p_type = $_GET['p_type'] ?? 'team';
$p_view = $_GET['p_view'] ?? null;

// Kalender
$kalender = CAL_GREGORIAN;
$hari = cal_days_in_month($kalender, $p_bulan, $p_tahun);

// Manage session
$tool_pass = $_SESSION['s_pass'] ?? null;
$isValid = 1; // Bypass untuk debugging

// Default database
$p_db = $_SESSION['db'] ?? 'cmb_jatinegara';
$cabang = str_replace('cmb_', ' ', $p_db);

// Override db from vendor selection (if not "all")
try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($p_vendor !== 'all') {
        $q = "SELECT db_cabang, nama_cabang FROM database_cabang_2021_v WHERE vendor = ?";
        $stmt = $pdo->prepare($q);
        $stmt->execute([$p_vendor]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $p_db = $row['db_cabang'];
            $cabang = $row['nama_cabang'];
        }
    }
} catch (Exception $e) {
    die("DB Error: " . $e->getMessage());
}
?>
<html>
<head>
    <title>Laporan Checklist Pengisian</title>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
    <link rel="stylesheet" href="../../../css/report/s_style.css" type="text/css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <style>
        .modal-header .close { display: none; }
        .table td { vertical-align: middle; }
        .badge { font-size: 100%; }
        .clickable-cell { 
            cursor: pointer; 
            transition: all 0.2s;
        }
        .clickable-cell:hover { 
            background-color: #ffff99 !important;
            font-weight: bold;
        }
        .modal-lg { max-width: 90%; }
        .detail-table th { white-space: nowrap; }
    </style>
</head>
<body>
<?php if ($isValid == 1): ?>
    <div class="container mt-4">
        <h4>LAPORAN CHECKLIST PENGISIAN CR BY SIM <span id="judulBulan"><?= getBulanSingkat($p_bulan) . ' ' . $p_tahun ?></span></h4>
        <br>
        <form method="get" class="mb-4">
            <input type="hidden" name="p_hari" value="<?= $hari ?>" />
            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Vendor</label>
                        <select name="p_vendor" class="form-control">
                            <option value="all" <?= ($p_vendor == 'all') ? 'selected' : '' ?>>All</option>
                            <?php
                            $q = "SELECT nama_cabang, db_cabang, vendor FROM database_cabang_2021_v 
                                  WHERE db_cabang LIKE 'cmb%' ORDER BY nama_cabang ASC";
                            $sql = mysqli_query($koneksi, $q);
                            while ($row = mysqli_fetch_array($sql)): ?>
                                <option value="<?= $row['vendor'] ?>" <?= ($p_vendor == $row['vendor']) ? 'selected' : '' ?>>
                                    <?= $row['nama_cabang'] ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Bulan</label>
                        <select name="p_bulan" class="form-control">
                            <?php
                            $q = "SELECT kode, nama FROM adm_system WHERE kategori = 'BULAN' ORDER BY kode ASC";
                            $sql = mysqli_query($koneksi, $q);
                            while ($row = mysqli_fetch_array($sql)): ?>
                                <option value="<?= $row['kode'] ?>" <?= ($p_bulan == $row['kode']) ? 'selected' : '' ?>>
                                    <?= $row['nama'] ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Tahun</label>
                        <select name="p_tahun" class="form-control">
                            <?php for ($i = ($p_tahun - 2); $i <= $p_tahun; $i++): ?>
                                <option value="<?= $i ?>" <?= ($p_tahun == $i) ? 'selected' : '' ?>>
                                    <?= $i ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <div class="form-group">
                        <button type="submit" name="p_view" value="VIEW" class="btn btn-primary mr-2">VIEW</button>
                        <a href="xls.php?p_tahun=<?= $p_tahun ?>&p_bulan=<?= $p_bulan ?>&p_vendor=<?= $p_vendor ?>&p_type=<?= $p_type ?>" target="_blank" class="btn btn-success mr-2">Cetak Xls</a>
                        <a href="view.php" class="btn btn-secondary">Reload</a>
                    </div>
                </div>
            </div>
        </form>

        <?php if ($p_view): ?>
            <?php
            // Prepare DB connection for specific cabang
            try {
                $koneksiCabang = new PDO("mysql:host=$db_host;dbname=cmb_admin2", $db_user, $db_pass);
                $koneksiCabang->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                // Get all data for the modal
                $qAllData = "SELECT
                    a.*
                FROM data_jobcard_cr a
                WHERE a.db_cabang = ?
                AND YEAR(a.realisasi_tanggal) = ?
                AND MONTH(a.realisasi_tanggal) = ?
                ORDER BY a.realisasi_tanggal ASC";

                $stmtAll = $koneksiCabang->prepare($qAllData);
                $stmtAll->execute([$p_db, $p_tahun, $p_bulan]);
                $allData = $stmtAll->fetchAll(PDO::FETCH_ASSOC);

                // Group data for the main table
                $groupedData = [];
                foreach ($allData as $row) {
                    $cr = $row['cr_nama'];
                    $date = (int)date('j', strtotime($row['realisasi_tanggal']));
                    if (!isset($groupedData[$cr])) {
                        $groupedData[$cr] = [
                            'petugas' => $cr,
                            'dates' => array_fill(1, $hari, 0),
                            'total' => 0,
                            'details' => array_fill(1, $hari, []) // Store details for each day
                        ];
                    }
                    $groupedData[$cr]['dates'][$date]++;
                    $groupedData[$cr]['total']++;
                    $groupedData[$cr]['details'][$date][] = $row; // Add detail to the day
                }
            } catch (Exception $e) {
                echo "<div class='alert alert-danger'>Gagal ambil data: " . $e->getMessage() . "</div>";
                $groupedData = [];
            }
            ?>

            <!-- Detail Modal -->
            <div class="modal fade" id="detailModal" tabindex="-1" role="dialog" aria-labelledby="detailModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-xl" role="document">
                    <div class="modal-content">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title" id="detailModalLabel">Detail Job Card</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <strong>Tanggal:</strong> <span id="modalDate"></span>
                                </div>
                                <div class="col-md-4">
                                    <strong>Petugas:</strong> <span id="modalPetugas"></span>
                                </div>
                                <div class="col-md-4">
                                    <strong>Jumlah Data:</strong> <span id="modalJumlah"></span>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped detail-table" id="detailTable">
                                    <thead class="thead-dark">
                                        <tr>
                                            <th>ID ATM</th>
                                            <th>Lokasi</th>
                                            <th>Denom</th>
                                            <th>CR</th>
                                            <th>No. Polisi</th>
                                            <th>Driver</th>
                                            <th>Jenis Kendaraan</th>
                                            <th>Start Time</th>
                                            <th>End Time</th>
                                            <th>Seal Bag</th>
                                            <th>Seal Kaset 1</th>
                                            <th>Seal Kaset 2</th>
                                            <th>Seal Kaset 3</th>
                                            <th>Seal Kaset 4</th>
                                            <th>Seal Kaset 5</th>
                                            <th>Status Kaset 1</th>
                                            <th>Status Kaset 2</th>
                                            <th>Status Kaset 3</th>
                                            <th>Status Kaset 4</th>
                                            <th>Lembar Kaset 1</th>
                                            <th>Lembar Kaset 2</th>
                                            <th>Lembar Kaset 3</th>
                                            <th>Lembar Kaset 4</th>
                                            <th>Denom Kaset 1</th>
                                            <th>Denom Kaset 2</th>
                                            <th>Denom Kaset 3</th>
                                            <th>Denom Kaset 4</th>
                                            <th>Uang Tertinggal</th>
                                            <th>EJ Lengkap</th>
                                            <th>Jumlah Admin</th>
                                            <th>Keterangan Admin</th>
                                            <th>Remaining Lama</th>
                                            <th>Remaining Baru</th>
                                            <th>Kombin Datang Diacak</th>
                                            <th>Kombin Selesai Diacak</th>
                                            <th>Kartu Tersangkut</th>
                                            <th>Keterangan</th>
                                        </tr>
                                    </thead>
                                    <tbody id="detailTableBody">
                                        <!-- Details will be inserted here by JavaScript -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="tb_1">
                    <thead class="thead-dark">
                        <tr>
                            <th rowspan="2" style="width:5%">NO.</th>
                            <th rowspan="2">CABANG</th>
                            <th rowspan="2">PETUGAS</th>
                            <th colspan="<?= $hari ?>">TANGGAL</th>
                            <th rowspan="2">GRAND TOTAL</th>
                        </tr>
                        <tr>
                            <?php for ($i = 1; $i <= $hari; $i++): ?>
                                <th><?= $i ?></th>
                            <?php endfor; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($groupedData)): ?>
                            <tr>
                                <td colspan="<?= ($hari + 4) ?>" class="text-center">Tidak ada data ditemukan</td>
                            </tr>
                        <?php else: ?>
                            <?php $no = 1; foreach ($groupedData as $cr => $row): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= ucwords($cabang) ?></td>
                                    <td><?= $row['petugas'] ?></td>
                                    <?php for ($i = 1; $i <= $hari; $i++): ?>
                                        <td class="text-center clickable-cell" 
                                            onclick="showDetails('<?= $p_tahun ?>', '<?= $p_bulan ?>', '<?= $i ?>', '<?= $row['petugas'] ?>')"
                                            <?php if ($row['dates'][$i] > 0): ?>
                                                data-toggle="tooltip" title="Klik untuk melihat detail"
                                            <?php endif; ?>
                                        >
                                            <?= $row['dates'][$i] ?: '' ?>
                                        </td>
                                    <?php endfor; ?>
                                    <td class="text-center font-weight-bold"><?= $row['total'] ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <script>
            // Store all data in JavaScript variable
            var allDetails = <?php echo json_encode($groupedData); ?>;

            function showDetails(year, month, day, petugas) {
                // Format the date
                var formattedDate = day + ' ' + getMonthName(month) + ' ' + year;
                
                // Set modal title and basic info
                $('#modalDate').text(formattedDate);
                $('#modalPetugas').text(petugas);
                
                // Find the details for this day and petugas
                var details = [];
                if (allDetails[petugas] && allDetails[petugas].details[day]) {
                    details = allDetails[petugas].details[day];
                }
                
                // Set jumlah data
                $('#modalJumlah').text(details.length);
                
                // Populate the table
                var tableBody = $('#detailTableBody');
                tableBody.empty();
                
                if (details.length > 0) {
                    $.each(details, function(index, detail) {
                        var row = '<tr>' +
                            '<td>' + (detail.id_atm || '-') + '</td>' +
                            '<td>' + (detail.lokasi || '-') + '</td>' +
                            '<td>' + (detail.denom || '-') + '</td>' +
                            '<td>' + (detail.cr_nama || '-') + '</td>' +
                            '<td>' + (detail.polisi || '-') + '</td>' +
                            '<td>' + (detail.driver_nama || '-') + '</td>' +
                            '<td>' + (detail.jenis_kendaraan_nama || '-') + '</td>' +
                            '<td>' + (detail.start_time ? formatDateTime(detail.start_time) : '-') + '</td>' +
                            '<td>' + (detail.end_time ? formatDateTime(detail.end_time) : '-') + '</td>' +
                            '<td>' + (detail.seal_bag || '-') + '</td>' +
                            '<td>' + (detail.seal_kaset_1 || '-') + '</td>' +
                            '<td>' + (detail.seal_kaset_2 || '-') + '</td>' +
                            '<td>' + (detail.seal_kaset_3 || '-') + '</td>' +
                            '<td>' + (detail.seal_kaset_4 || '-') + '</td>' +
                            '<td>' + (detail.seal_kaset_5 || '-') + '</td>' +
                            '<td>' + (detail.status_kaset_1 || '0') + '</td>' +
                            '<td>' + (detail.status_kaset_2 || '0') + '</td>' +
                            '<td>' + (detail.status_kaset_3 || '0') + '</td>' +
                            '<td>' + (detail.status_kaset_4 || '0') + '</td>' +
                            '<td>' + (detail.lembar_kaset_1 || '0') + '</td>' +
                            '<td>' + (detail.lembar_kaset_2 || '0') + '</td>' +
                            '<td>' + (detail.lembar_kaset_3 || '0') + '</td>' +
                            '<td>' + (detail.lembar_kaset_4 || '0') + '</td>' +
                            '<td>' + (detail.denom_kaset_1 || '0') + '</td>' +
                            '<td>' + (detail.denom_kaset_2 || '0') + '</td>' +
                            '<td>' + (detail.denom_kaset_3 || '0') + '</td>' +
                            '<td>' + (detail.denom_kaset_4 || '0') + '</td>' +
                            '<td>' + (detail.uang_tertinggal || '0') + '</td>' +
                            '<td>' + (detail.ej_lengkap || '0') + '</td>' +
                            '<td>' + (detail.jumlah_admin || '0') + '</td>' +
                            '<td>' + (detail.keterangan_admin || '0') + '</td>' +
                            '<td>' + (detail.remaining_lama || '0') + '</td>' +
                            '<td>' + (detail.remaining_baru || '0') + '</td>' +
                            '<td>' + (detail.kombin_datang_diacak || '0') + '</td>' +
                            '<td>' + (detail.kombin_selesai_diacak || '0') + '</td>' +
                            '<td>' + (detail.kartu_tersangkut || '0') + '</td>' +
                            '<td>' + (detail.keterangan || '-') + '</td>' +
                            '</tr>';
                        tableBody.append(row);
                    });
                } else {
                    tableBody.append('<tr><td colspan="36" class="text-center">Tidak ada data</td></tr>');
                }
                
                // Show the modal
                $('#detailModal').modal('show');
            }

            function getMonthName(month) {
                var months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 
                              'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                return months[parseInt(month) - 1];
            }

            function formatDateTime(datetime) {
                if (!datetime) return '-';
                var date = new Date(datetime);
                return date.toLocaleString();
            }

            $(document).ready(function(){
                $('[data-toggle="tooltip"]').tooltip();
            });
            </script>
        <?php else: ?>
            <div class="alert alert-info text-center">
                Klik tombol "VIEW" untuk menampilkan data
            </div>
        <?php endif; ?>
    </div>
<?php else: ?>
    <div class="alert alert-danger text-center">
        Anda tidak memiliki akses ke halaman ini. Silakan login terlebih dahulu.
    </div>
<?php endif; ?>
</body>
</html>