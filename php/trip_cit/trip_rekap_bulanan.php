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
        $koneksi->query("CREATE TABLE IF NOT EXISTS trip_manual_data_monthly (
            id INT AUTO_INCREMENT PRIMARY KEY,
            period_key VARCHAR(50) NOT NULL,
            row_index INT NOT NULL,
            nasabah_name VARCHAR(255) NOT NULL,
            month_values JSON NOT NULL,
            ol_total INT DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY unique_period_row (period_key, row_index)
        )");
        
        // Clear existing data for this period
        $stmt = $koneksi->prepare("DELETE FROM trip_manual_data_monthly WHERE period_key = ?");
        $stmt->bind_param("s", $period_key);
        $stmt->execute();
        
        // Insert new data
        foreach ($manual_data as $row_index => $row_data) {
            if (!empty($row_data['name']) || array_sum($row_data['values']) > 0 || ($row_data['ol_total'] ?? 0) > 0) {
                $stmt = $koneksi->prepare("INSERT INTO trip_manual_data_monthly (period_key, row_index, nasabah_name, month_values, ol_total) VALUES (?, ?, ?, ?, ?)");
                $month_values_json = json_encode($row_data['values']);
                $ol_total = $row_data['ol_total'] ?? 0;
                $stmt->bind_param("sissi", $period_key, $row_index, $row_data['name'], $month_values_json, $ol_total);
                $stmt->execute();
            }
        }
        
        echo json_encode(['success' => true]);
        exit;
    }
    
    if ($action === 'delete') {
        $period_key = $_POST['period_key'] ?? '';
        $row_index = $_POST['row_index'] ?? '';
        
        $stmt = $koneksi->prepare("DELETE FROM trip_manual_data_monthly WHERE period_key = ? AND row_index = ?");
        $stmt->bind_param("si", $period_key, $row_index);
        $stmt->execute();
        
        echo json_encode(['success' => true]);
        exit;
    }
}

$p_bulan_awal = $_REQUEST['p_tgl_awal'] ?? date('Y-m');
$p_bulan_akhir = $_REQUEST['p_tgl_akhir'] ?? date('Y-m');
$p_jenis = $_REQUEST['p_jenis'] ?? 'All';

// Konversi ke tanggal untuk query
$p_tgl_awal = date('Y-m-01', strtotime($p_bulan_awal . '-01'));
$p_tgl_akhir = date('Y-m-t', strtotime($p_bulan_akhir . '-01'));

// Generate array bulan
$month_range = [];
$current_month = $p_bulan_awal;
$end_month = $p_bulan_akhir;
while ($current_month <= $end_month) {
    $month_range[] = $current_month;
    $current_month = date('Y-m', strtotime($current_month . '-01 +1 month'));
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
        DATE_FORMAT(a.TANGGAL, '%Y-%m') AS BULAN,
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
        a.ID, h.NAMA, h.ID, DATE_FORMAT(a.TANGGAL, '%Y-%m'), a.NASABAH_TYPE, a.NASABAH_ID, a.KURS_TANGGAL
), summary_data AS (
    SELECT
        AREA_NAMA,
        BULAN,
        COUNT(DISTINCT ID) AS TRIP,
        SUM(CASE WHEN (TOTAL_IDR + TOTAL_FOREIGN_EQ) > 25000000000 THEN CEILING(((TOTAL_IDR + TOTAL_FOREIGN_EQ) - 25000000000) / 500000000) ELSE 0 END) AS OVER_LIMIT_PICKUP
    FROM trip_data
    GROUP BY
        AREA_NAMA, BULAN
)
SELECT 
    AREA_NAMA AS NASABAH_NAMA,
    BULAN,
    TRIP AS TOTAL_TRIP,
    OVER_LIMIT_PICKUP AS TOTAL_OVER_LIMIT
FROM summary_data
ORDER BY 
    AREA_NAMA, BULAN";

    // echo $q;    

$sql = $koneksi->query($q);
$data = [];
$over_limit_data = [];
if ($sql) {
    while ($row = $sql->fetch_assoc()) {
        $data[$row['NASABAH_NAMA']][$row['BULAN']] = $row['TOTAL_TRIP'];
        $over_limit_data[$row['NASABAH_NAMA']][$row['BULAN']] = $row['TOTAL_OVER_LIMIT'];
    }
}

// Get unique nasabah
$nasabah_list = array_keys($data);
$ctn = count($nasabah_list);

// Load saved manual data from all periods
$period_key = $p_bulan_awal . '_' . $p_bulan_akhir;
$saved_manual_data = [];

$table_exists = $koneksi->query("SHOW TABLES LIKE 'trip_manual_data_monthly'");
if ($table_exists && $table_exists->num_rows > 0) {
    // Get all manual data entries
    $manual_result = $koneksi->query("SELECT * FROM trip_manual_data_monthly ORDER BY nasabah_name, row_index");
    if ($manual_result) {
        $all_manual_data = [];
        while ($row = $manual_result->fetch_assoc()) {
            $period_months = explode('_', $row['period_key']);
            $start_month = $period_months[0];
            $end_month = $period_months[1];
            
            $all_manual_data[] = [
                'name' => $row['nasabah_name'],
                'start_month' => $start_month,
                'end_month' => $end_month,
                'values' => json_decode($row['month_values'], true),
                'ol_total' => $row['ol_total'] ?? 0,
                'row_index' => $row['row_index']
            ];
        }
        
        // Group by nasabah name and merge data for current period
        $grouped_data = [];
        foreach ($all_manual_data as $entry) {
            $name = $entry['name'];
            if (!isset($grouped_data[$name])) {
                $grouped_data[$name] = [
                    'name' => $name,
                    'values' => array_fill(0, count($month_range), 0),
                    'ol_total' => 0
                ];
            }
            
            // Map months from entry to current period
            $entry_months = [];
            $current_month = $entry['start_month'];
            while ($current_month <= $entry['end_month']) {
                $entry_months[] = $current_month;
                $current_month = date('Y-m', strtotime($current_month . '-01 +1 month'));
            }
            
            // Add values that fall within current period
            foreach ($entry['values'] as $i => $value) {
                if (isset($entry_months[$i])) {
                    $entry_month = $entry_months[$i];
                    $current_index = array_search($entry_month, $month_range);
                    if ($current_index !== false) {
                        $grouped_data[$name]['values'][$current_index] += $value;
                    }
                }
            }
            
            // Add OL total if any months overlap
            $has_overlap = false;
            foreach ($entry_months as $entry_month) {
                if (in_array($entry_month, $month_range)) {
                    $has_overlap = true;
                    break;
                }
            }
            if ($has_overlap) {
                $grouped_data[$name]['ol_total'] += $entry['ol_total'];
            }
        }
        
        // Convert to indexed array for display
        $index = 0;
        foreach ($grouped_data as $name => $data_entry) {
            // Only include if there's actual data in current period
            if (array_sum($data_entry['values']) > 0 || $data_entry['ol_total'] > 0) {
                $saved_manual_data[$index] = $data_entry;
                $index++;
            }
        }
    }
}

// Hitung totals
$monthly_totals = [];
$monthly_over_limit = [];
$grand_total = 0;
$grand_over_limit = 0;
foreach ($month_range as $month) {
    $monthly_totals[$month] = 0;
    $monthly_over_limit[$month] = 0;
    foreach ($nasabah_list as $nasabah) {
        $trip_count = $data[$nasabah][$month] ?? 0;
        $over_limit_count = $over_limit_data[$nasabah][$month] ?? 0;
        $monthly_totals[$month] += $trip_count;
        $monthly_over_limit[$month] += $over_limit_count;
        $grand_total += $trip_count;
        $grand_over_limit += $over_limit_count;
    }
}
?>
<html lang="id">
<head>
    <title>Rekap Bulanan Trip CIT</title>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
    <link rel="stylesheet" href="../s_style.css" type="text/css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.8.7/chosen.min.css">
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.8.7/chosen.jquery.min.js"></script>
    <style>
        .grand-total-row td { font-weight: bold; background-color: #d1d1d1; }
        .total-trip-col { background-color: #e8f5e8; }
        .total-ol-col { background-color: #fff2e8; }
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
                    <td align="center" style="font:bold; font-size:14px;">REKAP BULANAN TRIP CIT</td>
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
                            <input type="month" name="p_tgl_awal" class="noprint" value="<?= $p_bulan_awal ?>" onchange="this.form.submit()" />
                            <span class="printed"><?= date('M Y', strtotime($p_bulan_awal . '-01')) ?></span>
                            S.D
                            <input type="month" name="p_tgl_akhir" class="noprint" value="<?= $p_bulan_akhir ?>" onchange="this.form.submit()" />
                            <span class="printed"><?= date('M Y', strtotime($p_bulan_akhir . '-01')) ?></span>
                            <input type="button" name="p_refresh" class="noprint" onclick="refresh()" value="REFRESH"/>
                            <input type="button" name="p_print" class="noprint" onclick="print_view()" value="PRINT"/>
                            <input type="button" name="p_add_manual" class="noprint" onclick="addManualRow()" value="ADD MANUAL DATA"/>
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
                        <?php foreach ($month_range as $month) { ?>
                            <th><?= date('M Y', strtotime($month . '-01')) ?></th>
                        <?php } ?>
                        <th class="total-trip-col">Total Trip</th>
                        <th class="total-ol-col">Total OL</th>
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
                        <?php foreach ($month_range as $month) {
                            $trip_count = $data[$nasabah][$month] ?? 0;
                            $over_limit_count = $over_limit_data[$nasabah][$month] ?? 0;
                            $row_total += $trip_count;
                            $row_over_limit += $over_limit_count;
                        ?>
                            <td align="center"><?= $trip_count > 0 ? $trip_count : '-' ?></td>
                        <?php } ?>
                        <td align="center" class="total-trip-col"><?= $row_total ?></td>
                        <td align="center" class="total-ol-col"><?= $row_over_limit ?></td>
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
                        <td align="center" class="row-total total-trip-col"><?= $row_total ?></td>
                        <td align="center" class="editable-cell row-ol total-ol-col" onclick="editCell(<?= $index ?>, 'ol', this)"><?= $manual_row['ol_total'] ?? 0 ?></td>
                        <td align="center" class="noprint"><button class="delete-btn" onclick="deleteRow(<?= $index ?>)">Delete</button></td>
                    </tr>
                    <?php } ?>
                    
                    <tr class="grand-total-row" id="grand-total-row">
                        <td align="center" colspan="2">GRAND TOTAL</td>
                        <?php foreach ($month_range as $month) { ?>
                            <td align="center"><?= $monthly_totals[$month] ?></td>
                        <?php } ?>
                        <td align="center" class="total-trip-col"><?= $grand_total ?></td>
                        <td align="center" class="total-ol-col"><?= $grand_over_limit ?></td>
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
        const monthCount = <?= count($month_range) ?>;
        const originalTotals = <?php echo json_encode(array_values($monthly_totals)); ?>;
        const originalGrandTotal = <?= $grand_total ?>;
        const originalOverLimit = <?= $grand_over_limit ?>;
        const periodKey = '<?= $period_key ?>';
        
        let manualData = <?php echo json_encode($saved_manual_data); ?>;
        let nextIndex = <?php echo empty($saved_manual_data) ? 0 : max(array_keys($saved_manual_data)) + 1; ?>;
        
        function addManualRow() {
            const tbody = document.querySelector('table[border="1"] tbody');
            const grandTotalRow = document.getElementById('grand-total-row');
            
            while (manualData.hasOwnProperty(nextIndex)) {
                nextIndex++;
            }
            
            const rowIndex = nextIndex++;
            manualData[rowIndex] = { name: '', values: new Array(monthCount).fill(0), ol_total: 0 };
            
            const newRow = document.createElement('tr');
            newRow.className = 'manual-row';
            newRow.dataset.index = rowIndex;
            newRow.innerHTML = `
                <td align="center">${document.querySelectorAll('tbody tr:not(.grand-total-row)').length + 1}</td>
                <td><input type="text" placeholder="Nama Nasabah" onkeypress="handleEnter(event, ${rowIndex}, 'name')" onblur="finishEdit(${rowIndex}, 'name', this.value)"></td>
                ${Array(monthCount).fill().map((_, i) => `<td align="center"><input type="number" min="0" value="0" onkeypress="handleEnter(event, ${rowIndex}, ${i})" onblur="finishEdit(${rowIndex}, ${i}, this.value)"></td>`).join('')}
                <td align="center" class="row-total total-trip-col">0</td>
                <td align="center" class="editable-cell row-ol total-ol-col" onclick="editCell(${rowIndex}, 'ol', this)">0</td>
                <td align="center" class="noprint"><button class="delete-btn" onclick="deleteRow(${rowIndex})">Delete</button></td>
            `;
            
            tbody.insertBefore(newRow, grandTotalRow);
        }
        
        function handleEnter(event, rowIndex, field) {
            if (event.key === 'Enter') {
                finishEdit(rowIndex, field, event.target.value);
            }
        }
        
        function finishEdit(rowIndex, field, value) {
            if (!manualData[rowIndex]) {
                manualData[rowIndex] = { name: '', values: new Array(monthCount).fill(0), ol_total: 0 };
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
                    cell.className = 'editable-cell';
                    cell.innerHTML = value || 'Nama Nasabah';
                    cell.onclick = () => editCell(rowIndex, 'name', cell);
                } else if (field === 'ol') {
                    const cell = row.cells[2 + monthCount + 1];
                    const displayValue = parseInt(value) || 0;
                    cell.className = 'editable-cell row-ol total-ol-col';
                    cell.innerHTML = displayValue > 0 ? displayValue : '0';
                    cell.onclick = () => editCell(rowIndex, 'ol', cell);
                } else {
                    const cell = row.cells[2 + field];
                    const displayValue = parseInt(value) || 0;
                    cell.className = 'editable-cell';
                    cell.innerHTML = displayValue > 0 ? displayValue : '-';
                    cell.onclick = () => editCell(rowIndex, field, cell);
                }
            }
            
            updateTotals();
            saveData();
        }
        
        function editCell(rowIndex, field, element) {
            const currentValue = field === 'name' ? manualData[rowIndex].name : 
                                field === 'ol' ? (manualData[rowIndex].ol_total || 0) : 
                                manualData[rowIndex].values[field];
            const inputType = field === 'name' ? 'text' : 'number';
            const placeholder = field === 'name' ? 'Nama Nasabah' : '0';
            
            element.onclick = null;
            element.className = '';
            
            const fieldParam = field === 'name' ? "'name'" : field === 'ol' ? "'ol'" : field;
            element.innerHTML = `<input type="${inputType}" value="${currentValue}" onkeypress="handleEnter(event, ${rowIndex}, ${fieldParam})" onblur="finishEdit(${rowIndex}, ${fieldParam}, this.value)" ${inputType === 'number' ? 'min="0"' : ''} placeholder="${placeholder}" style="width: 50px; text-align: center; border: 1px solid #ccc;">`;
            
            const input = element.querySelector('input');
            input.focus();
            input.select();
        }
        
        function updateTotals() {
            const monthlyTotals = [...originalTotals];
            let grandTotal = originalGrandTotal;
            let grandOL = originalOverLimit;
            
            for (const rowIndex in manualData) {
                const row = manualData[rowIndex];
                if (!row || !row.values) continue;
                
                let rowTotal = 0;
                for (let i = 0; i < row.values.length; i++) {
                    const value = row.values[i] || 0;
                    if (i < monthlyTotals.length) {
                        monthlyTotals[i] += value;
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
            const hasManualData = Object.keys(manualData).length > 0;
            grandTotalRow.innerHTML = `
                <td align="center" colspan="2">GRAND TOTAL</td>
                ${monthlyTotals.map(total => `<td align="center">${total}</td>`).join('')}
                <td align="center" class="total-trip-col">${grandTotal}</td>
                <td align="center" class="total-ol-col">${grandOL}</td>
                ${hasManualData ? '<td class="noprint"></td>' : ''}
            `;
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
                fetch('', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `action=delete&period_key=${periodKey}&row_index=${rowIndex}`
                }).then(() => {
                    const params = new URLSearchParams();
                    params.set('p_tgl_awal', '<?= $p_bulan_awal ?>');
                    params.set('p_tgl_akhir', '<?= $p_bulan_akhir ?>');
                    params.set('p_jenis', '<?= $p_jenis ?>');
                    window.location.href = 'trip_rekap_bulanan.php?' + params.toString();
                });
            }
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            updateTotals();
        });
        
        function refresh() {
            const params = new URLSearchParams();
            params.set('p_tgl_awal', '<?= $p_bulan_awal ?>');
            params.set('p_tgl_akhir', '<?= $p_bulan_akhir ?>');
            params.set('p_jenis', '<?= $p_jenis ?>');
            window.location.href = 'trip_rekap_bulanan.php?' + params.toString();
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