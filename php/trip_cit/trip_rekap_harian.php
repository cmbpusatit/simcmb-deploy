<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/sessioninfo.php");

// Handle AJAX requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'save') {
        $period_key = $_POST['period_key'] ?? '';
        $manual_data = json_decode($_POST['manual_data'] ?? '{}', true);
        
        // Create table if not exists
        $koneksi->query("CREATE TABLE IF NOT EXISTS trip_manual_data (
            id INT AUTO_INCREMENT PRIMARY KEY,
            period_key VARCHAR(50) NOT NULL,
            row_index INT NOT NULL,
            nasabah_name VARCHAR(255) NOT NULL,
            date_values JSON NOT NULL,
            ol_total INT DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY unique_period_row (period_key, row_index)
        )");
        
        // Clear existing data for this period
        $stmt = $koneksi->prepare("DELETE FROM trip_manual_data WHERE period_key = ?");
        $stmt->bind_param("s", $period_key);
        $stmt->execute();
        
        // Insert new data
        foreach ($manual_data as $row_index => $row_data) {
            if (!empty($row_data['name']) || array_sum($row_data['values']) > 0 || ($row_data['ol_total'] ?? 0) > 0) {
                $stmt = $koneksi->prepare("INSERT INTO trip_manual_data (period_key, row_index, nasabah_name, date_values, ol_total) VALUES (?, ?, ?, ?, ?)");
                $date_values_json = json_encode($row_data['values']);
                $ol_total = $row_data['ol_total'] ?? 0;
                $stmt->bind_param("sissi", $period_key, $row_index, $row_data['name'], $date_values_json, $ol_total);
                $stmt->execute();
            }
        }
        
        echo json_encode(['success' => true]);
        exit;
    }
    
    if ($action === 'delete') {
        $period_key = $_POST['period_key'] ?? '';
        $row_index = $_POST['row_index'] ?? '';
        
        $stmt = $koneksi->prepare("DELETE FROM trip_manual_data WHERE period_key = ? AND row_index = ?");
        $stmt->bind_param("si", $period_key, $row_index);
        $stmt->execute();
        
        echo json_encode(['success' => true]);
        exit;
    }
}

$p_tgl_awal = $_REQUEST['p_tgl_awal'] ?? date('Y-m-01');
$p_tgl_akhir = $_REQUEST['p_tgl_akhir'] ?? date('Y-m-d');
$p_jenis = $_REQUEST['p_jenis'] ?? 'All';

// Generate array tanggal
$date_range = [];
$current_date = $p_tgl_awal;
while ($current_date <= $p_tgl_akhir) {
    $date_range[] = $current_date;
    $current_date = date('Y-m-d', strtotime($current_date . ' +1 day'));
}

// Query untuk mendapatkan data
$jenis_filter = $p_jenis != 'All' ? "AND a.JENIS_ID = '$p_jenis'" : "";
$q = "
WITH nasabah_header AS (
    SELECT
        x.ID AS ID_HEADER,
        CONCAT('HEADER_', x.ID, '_', x.ID) AS ID,
        x.NAMA,
        x.LOKASI
    FROM db_cit.master_nasabah_header x
    UNION ALL
    SELECT
        x.ID AS ID_HEADER,
        CONCAT('DETAIL_', x.ID, '_', y.ID) AS ID,
        y.NAMA,
        y.LOKASI
    FROM db_cit.master_nasabah_header x
    JOIN db_cit.master_nasabah_detail y
        ON x.ID = y.ID_HEADER
), trip_data AS (
    SELECT
        a.ID,
        h.NAMA AS AREA_NAMA,
        h.ID AS ID_HEADER,
        a.TANGGAL,
        CONCAT(a.NASABAH_TYPE, '_', a.NASABAH_ID) AS XID,
        COALESCE(SUM(CASE WHEN d.VALUTA_KODE='IDR' THEN d.DENOM*d.TOTAL_LEMBAR ELSE 0 END), 0) AS TOTAL_IDR,
        COALESCE(SUM(CASE WHEN d.VALUTA_KODE != 'IDR' THEN d.DENOM*d.TOTAL_LEMBAR*db_cit.getKursLokal(d.VALUTA_KODE, CASE WHEN a.KURS_TANGGAL > SYSDATE() THEN db_cit.getHariKerjaTerdekat(a.TANGGAL) ELSE db_cit.getHariKerjaTerdekat(a.KURS_TANGGAL) END, 'tengah') ELSE 0 END), 0) AS TOTAL_FOREIGN_EQ
    FROM db_cit.trip_cit_header a
    LEFT JOIN db_cit.trip_cit_detail d
        ON a.ID = d.ID_HEADER
    JOIN db_cit.master_nasabah_header h
        ON CONCAT(a.NASABAH_TYPE, '_', a.NASABAH_ID) IN (
            SELECT b.ID FROM nasabah_header b WHERE b.ID_HEADER = h.ID
        )
    WHERE
        a.TANGGAL BETWEEN '$p_tgl_awal' AND '$p_tgl_akhir'
        $jenis_filter
    GROUP BY
        a.ID, h.NAMA, h.ID, a.TANGGAL, a.NASABAH_TYPE, a.NASABAH_ID, a.KURS_TANGGAL
), summary_data AS (
    SELECT
        AREA_NAMA,
        TANGGAL,
        COUNT(DISTINCT ID) AS TRIP,
        SUM(CASE WHEN (TOTAL_IDR + TOTAL_FOREIGN_EQ) > 25000000000 THEN CEILING(((TOTAL_IDR + TOTAL_FOREIGN_EQ) - 25000000000) / 500000000) ELSE 0 END) AS OVER_LIMIT_PICKUP
    FROM trip_data
    GROUP BY
        AREA_NAMA, TANGGAL
)
SELECT 
    AREA_NAMA AS NASABAH_NAMA,
    TANGGAL,
    TRIP AS TOTAL_TRIP,
    OVER_LIMIT_PICKUP AS TOTAL_OVER_LIMIT
FROM summary_data
ORDER BY 
    AREA_NAMA, TANGGAL";

$sql = $koneksi->query($q);
$data = [];
$over_limit_data = [];
if ($sql) {
    while ($row = $sql->fetch_assoc()) {
        $data[$row['NASABAH_NAMA']][$row['TANGGAL']] = $row['TOTAL_TRIP'];
        $over_limit_data[$row['NASABAH_NAMA']][$row['TANGGAL']] = $row['TOTAL_OVER_LIMIT'];
    }
}

// Get unique nasabah
$nasabah_list = array_keys($data);
$ctn = count($nasabah_list);

// Load saved manual data - use monthly period key with migration
$period_key = date('Y-m', strtotime($p_tgl_awal)); // Format: 2024-01
$saved_manual_data = [];

$table_exists = $koneksi->query("SHOW TABLES LIKE 'trip_manual_data'");
if ($table_exists && $table_exists->num_rows > 0) {
    // First try monthly format
    $stmt = $koneksi->prepare("SELECT * FROM trip_manual_data WHERE period_key = ? ORDER BY row_index");
    $stmt->bind_param("s", $period_key);
    $stmt->execute();
    $manual_result = $stmt->get_result();
    
    if (isset($_GET['debug'])) {
        echo "<pre>Monthly period key: $period_key</pre>";
        echo "<pre>Monthly format found: " . $manual_result->num_rows . " rows</pre>";
    }
    
    // If no monthly data, try to migrate from old format
    if ($manual_result->num_rows == 0) {
        $month_pattern = $period_key . '-%'; // e.g., '2024-01-%'
        $stmt = $koneksi->prepare("SELECT * FROM trip_manual_data WHERE period_key LIKE ? ORDER BY row_index");
        $stmt->bind_param("s", $month_pattern);
        $stmt->execute();
        $old_result = $stmt->get_result();
        
        if (isset($_GET['debug'])) {
            echo "<pre>Looking for old format: $month_pattern</pre>";
            echo "<pre>Old format found: " . $old_result->num_rows . " rows</pre>";
        }
        
        if ($old_result && $old_result->num_rows > 0) {
            // Migrate old data to monthly format
            while ($row = $old_result->fetch_assoc()) {
                $stmt_migrate = $koneksi->prepare("INSERT INTO trip_manual_data (period_key, row_index, nasabah_name, date_values, ol_total) VALUES (?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE nasabah_name = VALUES(nasabah_name), date_values = VALUES(date_values), ol_total = VALUES(ol_total)");
                $stmt_migrate->bind_param("sissi", $period_key, $row['row_index'], $row['nasabah_name'], $row['date_values'], $row['ol_total']);
                $stmt_migrate->execute();
                
                if (isset($_GET['debug'])) {
                    echo "<pre>Migrated: {$row['nasabah_name']} from {$row['period_key']} to $period_key</pre>";
                }
            }
            
            // Get migrated data
            $stmt = $koneksi->prepare("SELECT * FROM trip_manual_data WHERE period_key = ? ORDER BY row_index");
            $stmt->bind_param("s", $period_key);
            $stmt->execute();
            $manual_result = $stmt->get_result();
        }
    }
    
    if ($manual_result && $manual_result->num_rows > 0) {
        while ($row = $manual_result->fetch_assoc()) {
            $row_index = $row['row_index'];
            $stored_values = json_decode($row['date_values'], true);
            
            // Adjust values array to match current date range
            $adjusted_values = [];
            $current_date_count = count($date_range);
            
            for ($i = 0; $i < $current_date_count; $i++) {
                $adjusted_values[$i] = isset($stored_values[$i]) ? $stored_values[$i] : 0;
            }
            
            $saved_manual_data[$row_index] = [
                'name' => $row['nasabah_name'],
                'values' => $adjusted_values,
                'ol_total' => $row['ol_total'] ?? 0
            ];
        }
    }
    
    if (isset($_GET['debug'])) {
        echo "<pre>Final manual data count: " . count($saved_manual_data) . "</pre>";
    }
}

// Manual OL totals will be added by JavaScript to avoid double-counting

// Hitung totals
$daily_totals = [];
$daily_over_limit = [];
$grand_total = 0;
$grand_over_limit = 0;
foreach ($date_range as $date) {
    $daily_totals[$date] = 0;
    $daily_over_limit[$date] = 0;
    foreach ($nasabah_list as $nasabah) {
        $trip_count = $data[$nasabah][$date] ?? 0;
        $over_limit_count = $over_limit_data[$nasabah][$date] ?? 0;
        $daily_totals[$date] += $trip_count;
        $daily_over_limit[$date] += $over_limit_count;
        $grand_total += $trip_count;
        $grand_over_limit += $over_limit_count;
    }
}
?>
<html lang="id">
<head>
    <title>Rekap Harian Trip CIT</title>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
    <link rel="stylesheet" href="../s_style.css" type="text/css">
    <style>
        .grand-total-row td { font-weight: bold; background-color: #d1d1d1; }
        .printed { display: none; }
        .row-highlight { background-color: #f0f8ff !important; }
        .col-highlight { background-color: #e6f3ff !important; }
        .cell-highlight { background-color: #d4edda !important; }
        .manual-row { background-color: #fff3cd; }
        .manual-row input { width: 50px; text-align: center; border: 1px solid #ccc; }
        .editable-cell { cursor: pointer; }
        .editable-cell:hover { background-color: #e6f3ff; }
        .delete-btn { background-color: #dc3545; color: white; border: none; padding: 2px 6px; cursor: pointer; font-size: 11px; }
        .delete-btn:hover { background-color: #c82333; }
        @media print {
            .noprint { display: none !important; }
            .printed { display: inline !important; }
            body { font-size: 10px; }
            .row-highlight, .col-highlight, .cell-highlight { background-color: transparent !important; }
            .manual-row { background-color: transparent !important; }
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const dataTable = document.querySelector('table[border="1"]');
            if (!dataTable) return;
            
            const cells = dataTable.querySelectorAll('tbody td');
            
            cells.forEach(cell => {
                cell.addEventListener('mouseenter', function() {
                    const row = this.parentNode;
                    const cellIndex = this.cellIndex;
                    
                    Array.from(row.cells).forEach(c => c.classList.add('row-highlight'));
                    
                    const rows = dataTable.querySelectorAll('tr');
                    rows.forEach(r => {
                        if (r.cells[cellIndex] && !r.classList.contains('grand-total-row')) {
                            r.cells[cellIndex].classList.add('col-highlight');
                        }
                    });
                    
                    this.classList.add('cell-highlight');
                });
                
                cell.addEventListener('mouseleave', function() {
                    dataTable.querySelectorAll('.row-highlight, .col-highlight, .cell-highlight').forEach(c => {
                        c.classList.remove('row-highlight', 'col-highlight', 'cell-highlight');
                    });
                });
            });
        });
    </script>
</head>

<body bgcolor="#FFFFFF" text="#000000">
<table width="100%" align="center" border="0" cellspacing="1" cellpadding="0">
    <tr>
        <td style="padding-top:10px;">
            <table width="100%" align="center" border="0" cellspacing="0" cellpadding="0">
                <tr>
                    <td align="center" style="font:bold; font-size:14px;">REKAP HARIAN TRIP CIT</td>
                </tr>
                <tr>
                    <td align="center" style="letter-spacing:2px; font:bold; font-size:12px;">PT. CAKRAWALA MITRA BERSAMA</td>
                </tr>
            </table>
        </td>
    </tr>

    <tr>
        <td style="padding-top:10px; padding-bottom:5px;">
            <form name="form-report" action="" method="get">
                <table width="100%" align="center" border="0" cellspacing="0" cellpadding="0">
                    <tr>
                        <td align="left">Jenis</td>
                        <td align="left">:</td>
                        <td align="left">
                            <select name="p_jenis" class="noprint" onchange="this.form.submit()">
                                <option value="All" <?= $p_jenis == 'All' ? 'selected' : '' ?>>All</option>
                                <?php
                                $sql_jenis = $koneksi->query("SELECT ID, NAMA FROM db_cit.master_jenis ORDER BY NAMA");
                                while($row_jenis = $sql_jenis->fetch_assoc()) {
                                    $selected = $p_jenis == $row_jenis['ID'] ? 'selected' : '';
                                    echo "<option value='{$row_jenis['ID']}' $selected>{$row_jenis['NAMA']}</option>";
                                }
                                ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td align="left">Periode</td>
                        <td align="left">:</td>
                        <td align="left">
                            <input type="date" name="p_tgl_awal" class="noprint" value="<?= $p_tgl_awal ?>" onchange="this.form.submit()" />
                            <span class="printed"><?= tgl_indo($p_tgl_awal) ?></span>
                            S.D
                            <input type="date" name="p_tgl_akhir" class="noprint" value="<?= $p_tgl_akhir ?>" onchange="this.form.submit()" />
                            <span class="printed"><?= tgl_indo($p_tgl_akhir) ?></span>
                            <input type="button" name="p_refresh" class="noprint" onclick="refresh()" value="REFRESH"/>
                            <input type="button" name="p_print" class="noprint" onclick="print_view()" value="PRINT"/>
                            <input type="button" name="p_add_manual" class="noprint" onclick="addManualRow()" value="ADD MANUAL DATA"/>
                            <input type="button" name="p_debug" class="noprint" onclick="window.location.href='?p_tgl_awal=<?= $p_tgl_awal ?>&p_tgl_akhir=<?= $p_tgl_akhir ?>&debug=1'" value="DEBUG"/>
                        </td>
                    </tr>
                </table>
            </form>
        </td>
    </tr>
    <tr>
        <td>
            <?php if ($ctn > 0) { ?>
            <table width="100%" border="1" cellspacing="0" cellpadding="2">
                <thead>
                    <tr bgcolor="#edf4ed">
                        <th>No.</th>
                        <th>Nama Nasabah</th>
                        <?php foreach ($date_range as $date) { ?>
                            <th><?= date('d/m/Y', strtotime($date)) ?></th>
                        <?php } ?>
                        <th>Total Trip</th>
                        <th>Total OL</th>
                        <?php if (!empty($saved_manual_data)) { ?><th class="noprint">Action</th><?php } ?>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    foreach ($nasabah_list as $nasabah) {
                        $row_total = 0;
                        $row_over_limit = 0;
                    ?>
                    <tr>
                        <td align="center"><?= $no++ ?></td>
                        <td><?= $nasabah ?></td>
                        <?php foreach ($date_range as $date) {
                            $trip_count = $data[$nasabah][$date] ?? 0;
                            $over_limit_count = $over_limit_data[$nasabah][$date] ?? 0;
                            $row_total += $trip_count;
                            $row_over_limit += $over_limit_count;
                        ?>
                            <td align="center"><?= $trip_count > 0 ? $trip_count : '-' ?></td>
                        <?php } ?>
                        <td align="center"><?= $row_total ?></td>
                        <td align="center"><?= $row_over_limit ?></td>
                        <?php if (!empty($saved_manual_data)) { ?><td class="noprint"></td><?php } ?>
                    </tr>
                    <?php } ?>
                    
                    <?php
                    // Display saved manual rows
                    foreach ($saved_manual_data as $index => $manual_row) {
                        $row_total = array_sum($manual_row['values']);
                    ?>
                    <tr class="manual-row" data-index="<?= $index ?>">
                        <td align="center"><?= $no++ ?></td>
                        <td class="editable-cell" onclick="editCell(<?= $index ?>, 'name', this)"><?= htmlspecialchars($manual_row['name']) ?: 'Nama Nasabah' ?></td>
                        <?php foreach ($manual_row['values'] as $i => $value) { ?>
                            <td align="center" class="editable-cell" onclick="editCell(<?= $index ?>, <?= $i ?>, this)"><?= $value > 0 ? $value : '-' ?></td>
                        <?php } ?>
                        <td align="center" class="row-total"><?= $row_total ?></td>
                        <td align="center" class="editable-cell row-ol" onclick="editCell(<?= $index ?>, 'ol', this)"><?= $manual_row['ol_total'] ?? 0 ?></td>
                        <td align="center" class="noprint"><button class="delete-btn" onclick="deleteRow(<?= $index ?>)">Delete</button></td>
                    </tr>
                    <?php } ?>
                    
                    <tr class="grand-total-row" id="grand-total-row">
                        <td align="center" colspan="2">GRAND TOTAL</td>
                        <?php foreach ($date_range as $date) { ?>
                            <td align="center"><?= $daily_totals[$date] ?></td>
                        <?php } ?>
                        <td align="center"><?= $grand_total ?></td>
                        <td align="center"><?= $grand_over_limit ?></td>
                        <?php if (!empty($saved_manual_data)) { ?><td class="noprint"></td><?php } ?>
                    </tr>
                </tbody>
            </table>
            <?php } else { ?>
            <p align="center">Tidak ada data untuk periode yang dipilih.</p>
            <?php } ?>
        </td>
    </tr>
    <tr>
        <td>&nbsp;</td>
    </tr>
</table>
    <script>
        const dateCount = <?= count($date_range) ?>;
        const originalTotals = <?php echo json_encode(array_values($daily_totals)); ?>;
        const originalGrandTotal = <?= $grand_total ?>;
        const originalOverLimit = <?= $grand_over_limit ?>;
        const periodKey = '<?= $period_key ?>';
        
        let manualData = <?php echo json_encode($saved_manual_data); ?>;
        let nextIndex = <?php echo empty($saved_manual_data) ? 0 : max(array_keys($saved_manual_data)) + 1; ?>;
        
        function addManualRow() {
            const tbody = document.querySelector('table[border="1"] tbody');
            const grandTotalRow = document.getElementById('grand-total-row');
            
            if (!tbody || !grandTotalRow) {
                console.error('Required elements not found');
                return;
            }
            
            // Find next available index
            while (manualData.hasOwnProperty(nextIndex)) {
                nextIndex++;
            }
            
            const rowIndex = nextIndex++;
            manualData[rowIndex] = { name: '', values: new Array(dateCount).fill(0), ol_total: 0 };
            
            // Calculate current row number
            const currentRowNumber = document.querySelectorAll('tbody tr:not(.grand-total-row)').length + 1;
            
            const newRow = document.createElement('tr');
            newRow.className = 'manual-row';
            newRow.dataset.index = rowIndex;
            
            // Build row HTML safely
            const dateInputs = Array(dateCount).fill().map((_, i) => 
                `<td align="center"><input type="number" min="0" value="0" data-field="${i}" data-row="${rowIndex}" style="width: 50px; text-align: center; border: 1px solid #ccc;"></td>`
            ).join('');
            
            newRow.innerHTML = `
                <td align="center">${currentRowNumber}</td>
                <td><input type="text" placeholder="Nama Nasabah" data-field="name" data-row="${rowIndex}" style="width: 100px; border: 1px solid #ccc;"></td>
                ${dateInputs}
                <td align="center" class="row-total">0</td>
                <td align="center" class="editable-cell row-ol" onclick="editCell(${rowIndex}, 'ol', this)">0</td>
                <td align="center" class="noprint"><button class="delete-btn" onclick="deleteRow(${rowIndex})">Delete</button></td>
            `;
            
            // Add event listeners to inputs
            newRow.querySelectorAll('input').forEach(input => {
                const field = input.dataset.field;
                const rowIdx = parseInt(input.dataset.row);
                
                input.addEventListener('keypress', function(event) {
                    if (event.key === 'Enter') {
                        finishEdit(rowIdx, field === 'name' ? 'name' : parseInt(field), this.value);
                    }
                });
                
                input.addEventListener('blur', function() {
                    finishEdit(rowIdx, field === 'name' ? 'name' : parseInt(field), this.value);
                });
            });
            
            tbody.insertBefore(newRow, grandTotalRow);
            
            // Focus on the name input
            const nameInput = newRow.querySelector('input[data-field="name"]');
            if (nameInput) {
                nameInput.focus();
            }
        }
        

        function finishEdit(rowIndex, field, value) {
            if (!manualData[rowIndex]) {
                manualData[rowIndex] = { name: '', values: new Array(dateCount).fill(0), ol_total: 0 };
            }
            
            if (field === 'name') {
                manualData[rowIndex].name = value;
            } else if (field === 'ol') {
                manualData[rowIndex].ol_total = parseInt(value) || 0;
            } else {
                manualData[rowIndex].values[field] = parseInt(value) || 0;
            }
            
            const row = document.querySelector(`[data-index="${rowIndex}"]`);
            if (row) {
                if (field === 'name') {
                    const cell = row.cells[1];
                    if (cell) {
                        cell.className = 'editable-cell';
                        cell.textContent = value || 'Nama Nasabah';
                        cell.onclick = () => editCell(rowIndex, 'name', cell);
                    }
                } else if (field === 'ol') {
                    const cell = row.cells[2 + dateCount + 1];
                    if (cell) {
                        const displayValue = parseInt(value) || 0;
                        cell.className = 'editable-cell row-ol';
                        cell.textContent = displayValue > 0 ? displayValue : '0';
                        cell.onclick = () => editCell(rowIndex, 'ol', cell);
                    }
                } else {
                    const cell = row.cells[2 + field];
                    if (cell) {
                        const displayValue = parseInt(value) || 0;
                        cell.className = 'editable-cell';
                        cell.textContent = displayValue > 0 ? displayValue : '-';
                        cell.onclick = () => editCell(rowIndex, field, cell);
                    }
                }
            }
            
            updateTotals();
            saveData();
        }
        
        function editCell(rowIndex, field, element) {
            // Prevent multiple edits on the same cell
            if (element.querySelector('input')) {
                return;
            }
            
            const currentValue = field === 'name' ? (manualData[rowIndex] ? manualData[rowIndex].name : '') : 
                                field === 'ol' ? (manualData[rowIndex] ? (manualData[rowIndex].ol_total || 0) : 0) : 
                                (manualData[rowIndex] ? manualData[rowIndex].values[field] : 0);
            const inputType = field === 'name' ? 'text' : 'number';
            const placeholder = field === 'name' ? 'Nama Nasabah' : '0';
            
            // Clear onclick and class
            element.onclick = null;
            element.className = '';
            
            // Create input element
            const input = document.createElement('input');
            input.type = inputType;
            input.value = currentValue;
            input.placeholder = placeholder;
            input.style.cssText = 'width: 50px; text-align: center; border: 1px solid #ccc;';
            
            if (inputType === 'number') {
                input.min = '0';
            }
            
            // Add event listeners
            input.addEventListener('keypress', function(event) {
                if (event.key === 'Enter') {
                    finishEdit(rowIndex, field, this.value);
                }
            });
            
            input.addEventListener('blur', function() {
                finishEdit(rowIndex, field, this.value);
            });
            
            // Replace content with input
            element.textContent = '';
            element.appendChild(input);
            
            // Focus and select
            input.focus();
            input.select();
        }
        
        function updateTotals() {
            const dailyTotals = [...originalTotals];
            let grandTotal = originalGrandTotal;
            let grandOL = originalOverLimit;
            
            for (const rowIndex in manualData) {
                const row = manualData[rowIndex];
                if (!row || !row.values) continue;
                
                let rowTotal = 0;
                for (let i = 0; i < row.values.length; i++) {
                    const value = row.values[i] || 0;
                    if (i < dailyTotals.length) {
                        dailyTotals[i] += value;
                        rowTotal += value;
                    }
                }
                
                const manualRow = document.querySelector(`[data-index="${rowIndex}"]`);
                if (manualRow) {
                    const rowTotalCell = manualRow.querySelector('.row-total');
                    if (rowTotalCell) rowTotalCell.textContent = rowTotal;
                }
                
                grandTotal += rowTotal;
                grandOL += (row.ol_total || 0);
            }
            
            const grandTotalRow = document.getElementById('grand-total-row');
            if (grandTotalRow) {
                const hasManualData = Object.keys(manualData).length > 0;
                const dailyTotalCells = dailyTotals.map(total => `<td align="center">${total}</td>`).join('');
                const actionColumn = hasManualData ? '<td class="noprint"></td>' : '';
                
                grandTotalRow.innerHTML = `
                    <td align="center" colspan="2">GRAND TOTAL</td>
                    ${dailyTotalCells}
                    <td align="center">${grandTotal}</td>
                    <td align="center">${grandOL}</td>
                    ${actionColumn}
                `;
            }
        }
        
        function saveData() {
            fetch('', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `action=save&period_key=${periodKey}&manual_data=${encodeURIComponent(JSON.stringify(manualData))}`
            });
        }
        
        function deleteRow(rowIndex) {
            if (confirm('Are you sure you want to delete this row?')) {
                // Send delete request to server
                fetch('', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `action=delete&period_key=${periodKey}&row_index=${rowIndex}`
                }).then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Refresh after delete
                        const params = new URLSearchParams();
                        params.set('p_tgl_awal', '<?= $p_tgl_awal ?>');
                        params.set('p_tgl_akhir', '<?= $p_tgl_akhir ?>');
                        params.set('p_jenis', '<?= $p_jenis ?>');
                        window.location.href = 'trip_rekap_harian.php?' + params.toString();
                    } else {
                        alert('Failed to delete row');
                    }
                }).catch(error => {
                    console.error('Error:', error);
                    alert('Error deleting row');
                });
            }
        }
        
        function updateRowNumbers() {
            const rows = document.querySelectorAll('tbody tr:not(.grand-total-row)');
            rows.forEach((row, index) => {
                const firstCell = row.cells[0];
                if (firstCell) {
                    firstCell.textContent = index + 1;
                }
            });
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            updateTotals();
        });
        
        function refresh() {
            const params = new URLSearchParams();
            params.set('p_tgl_awal', '<?= $p_tgl_awal ?>');
            params.set('p_tgl_akhir', '<?= $p_tgl_akhir ?>');
            params.set('p_jenis', '<?= $p_jenis ?>');
            window.location.href = 'trip_rekap_harian.php?' + params.toString();
        }

        function print_view() {
            window.print();
        }

        var isprint = "<?php echo (isset($_REQUEST['print']) ? 'Y' : 'N')?>";
        if(isprint == 'Y'){
            window.onload = function() {
                window.print();  
                window.onafterprint = function() {
                    window.close(); 
                };
            };
        }
    </script>
</body>
</html>