<?php
// ── Konfigurasi per nasabah (key = nama file xlsx tanpa ekstensi) ──────────────
// Setiap sheet dalam Excel didefinisikan di sini.
// Jika file baru diupload tapi belum ada di sini, akan tampil sebagai sheet kosong.
$nasabah_config = [
    'Template SPJ - Magendra' => [
        'TIMUR' => [
            'type'              => 'spbu',
            'nomor_prefix'      => 'CMB / PickUp-Service.V',
            'kepada'            => 'PT. Magendra Group',
            'perihal'           => 'Surat Tugas Pick Up Service SPBU',
            'kegiatan'          => 'Pick Up Service',
            'kendaraan_kalimat' => 'Pickup Service ini akan dilaksanakan menggunakan kendaraan dinas PT. Cakrawala Mitra Bersama',
            'kendaraan'         => 'Daihatsu Grand Max B 9310 PCZ',
            'start_time'        => '16:00',
            'finish_time'       => '',
            'rows'              => 15,
            'items' => [
                ['no'=>'34-13307','lokasi'=>'JATINEGARA',    'pengelola'=>'TRI BAGIO',   'hp'=>'0812 8549 2775','kantor'=>'021 - 85913243'],
                ['no'=>'34-13103','lokasi'=>'MATRAMAN',      'pengelola'=>'LASTO',        'hp'=>'0821 2541 3309','kantor'=>'021- 8509561'],
                ['no'=>'34-13501','lokasi'=>'CONDET',        'pengelola'=>'RADI',         'hp'=>'085770677780',  'kantor'=>'021-22877605'], // Removed extra items as they were not part of the request.
                ['no'=>'34-10603','lokasi'=>'GUNUNG SAHARI', 'pengelola'=>'GUNADI',       'hp'=>'0878 0848 3612','kantor'=>'021 - 6259047'],
                ['no'=>'34-14304','lokasi'=>'TONGKOL',       'pengelola'=>'EDI AHYADI',   'hp'=>'0815 1930 4040','kantor'=>'021 - 4360277'],
            ],
            'ttd' => [
                ['nama'=>'Rama Pradipta', 'jabatan'=>'Koordinator CPUD'],
            ],
        ],
        'BITUNG' => [
            'type'              => 'spbu',
            'nomor_prefix'      => 'CMB / PickUp-Service.V',
            'kepada'            => 'PT. Magendra Group',
            'perihal'           => 'Surat Tugas Pick Up Service SPBU',
            'kegiatan'          => 'Pick Up Service',
            'kendaraan_kalimat' => 'Pick Up Service akan dilaksanakan menggunakan kendaraan dinas PT. Cakrawala Mitra Bersama',
            'kendaraan'         => 'Daihatsu Grand Max B 9306 PCZ',
            'start_time'        => '16:00',
            'finish_time'       => '',
            'rows'              => 15,
            'items' => [
                ['no'=>'34-15812','lokasi'=>'BITUNG',           'pengelola'=>'ANDRI',        'hp'=>'0821 2270 3879','kantor'=>'021 - 5980440'],
                ['no'=>'34-15805','lokasi'=>'KARAWACI',         'pengelola'=>'H. RUSDIYANTO','hp'=>'0813 1135 3629','kantor'=>'021 - 55662949'],
                ['no'=>'34-12303','lokasi'=>'BINTARO',          'pengelola'=>'WIDODO',       'hp'=>'0821 1183 1110','kantor'=>'021 - 22733319'], // Removed extra items as they were not part of the request.
                ['no'=>'34-12805','lokasi'=>'CASABLANCA',       'pengelola'=>'H.SETIABUDI',  'hp'=>'0811 825 740',  'kantor'=>'0812 82199 064'],
                ['no'=>'34-13104','lokasi'=>'MATRAMAN TEGALAN', 'pengelola'=>'-',            'hp'=>'-',             'kantor'=>'-'],
            ],
            'ttd' => [
                ['nama'=>'Rama Pradipta', 'jabatan'=>'Koordinator CPUD'],
            ],
        ],
        'KAMAL' => [
            'type'              => 'spbu',
            'nomor_prefix'      => 'CMB / PickUp-Service.V',
            'kepada'            => 'PT. Magendra Group',
            'perihal'           => 'Surat Tugas Pick Up Service SPBU',
            'kegiatan'          => 'Pick Up Service',
            'kendaraan_kalimat' => 'Pick Up Service akan dilaksanakan menggunakan kendaraan dinas PT. Cakrawala Mitra Bersama',
            'kendaraan'         => 'Daihatsu Grand Max B 9295 PCZ',
            'start_time'        => '',
            'finish_time'       => '',
            'rows'              => 15,
            'items' => [
                ['no'=>'34-14415','lokasi'=>'MEDITERANIA', 'pengelola'=>'H.FARID',  'hp'=>'0852 1393 6969','kantor'=>'021 - 29031764'],
                ['no'=>'34-14401','lokasi'=>'PLUIT',       'pengelola'=>'H.HENDRO', 'hp'=>'0888 0860 1490','kantor'=>'021 - 6604372'],
                ['no'=>'34-11802','lokasi'=>'TEGAL ALUR',  'pengelola'=>'DONIH',    'hp'=>'0838 7520 3581','kantor'=>'021 - 55955257'], // Removed extra items as they were not part of the request.
                ['no'=>'34-11710','lokasi'=>'KAMAL',       'pengelola'=>'IWAN',     'hp'=>'0817 0361 1710','kantor'=>'021 - 55963706'],
                ['no'=>'34-14403','lokasi'=>'PENJARINGAN', 'pengelola'=>'H.DJONI',  'hp'=>'0812 9635 3215','kantor'=>'0813 8371 4956'],
            ],
            'ttd' => [
                ['nama'=>'Rama Pradipta', 'jabatan'=>'Koordinator CPUD'],
            ],
        ],
    ],
];

// ── Scan folder untuk daftar nasabah (semua .xlsx) ────────────────────────────
$template_dir = __DIR__ . '/template spj/';
$nasabah_list = [];
foreach (glob($template_dir . '*.xlsx') as $file) {
    $name = pathinfo($file, PATHINFO_FILENAME);
    $nasabah_list[] = $name;
}
sort($nasabah_list);

// ── Aktif nasabah & sheet ─────────────────────────────────────────────────────
$active_nasabah = isset($_GET['nasabah']) && in_array($_GET['nasabah'], $nasabah_list)
    ? $_GET['nasabah']
    : ($nasabah_list[0] ?? '');

$sheets_for_nasabah = isset($nasabah_config[$active_nasabah])
    ? array_keys($nasabah_config[$active_nasabah])
    : [];

// Normalisasi: buang sheet dengan nama duplikat (trailing space)
$sheets_for_nasabah = array_values(array_unique(array_map('trim', $sheets_for_nasabah)));

$active_sheet = isset($_GET['sheet']) && in_array(trim($_GET['sheet']), $sheets_for_nasabah)
    ? trim($_GET['sheet'])
    : ($sheets_for_nasabah[0] ?? '');

$t = $nasabah_config[$active_nasabah][array_search($active_sheet, $sheets_for_nasabah) !== false
    ? $active_sheet
    : ($sheets_for_nasabah[0] ?? '')] ?? null;

// Cari config sheet yang cocok (trim key)
if ($active_nasabah && isset($nasabah_config[$active_nasabah])) {
    foreach ($nasabah_config[$active_nasabah] as $sheet_key => $sheet_cfg) {
        if (trim($sheet_key) === $active_sheet) {
            $t = $sheet_cfg;
            break;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>SPJ CIT<?= $active_nasabah ? ' - ' . htmlspecialchars($active_nasabah) : '' ?></title>
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: Arial, sans-serif; font-size: 11px; background: #f0f0f0; }

/* ── Toolbar atas ── */
.toolbar { background: #fff; padding: 10px 20px; border-bottom: 2px solid #ddd; display: flex; align-items: center; gap: 12px; }
.toolbar label { font-weight: bold; font-size: 12px; white-space: nowrap; }
.toolbar select { padding: 5px 10px; font-size: 12px; border: 1px solid #ccc; border-radius: 4px; }
.toolbar button { padding: 6px 16px; background: #1a73e8; color: #fff; border: none; border-radius: 4px; font-size: 12px; cursor: pointer; }
.toolbar button:hover { background: #1558b0; }

/* ── Halaman ── */
.page { width: 210mm; min-height: 297mm; margin: 16px auto; background: #fff; padding: 4mm 14mm 4mm 14mm; }
.page-header img, .page-footer img { width: 100%; display: block; }
.page-header { margin-bottom: 6px; }
.page-footer { margin-top: 10px; }

.fm-code { text-align: right; font-size: 9px; margin-bottom: 6px; }

table.surat { width: 100%; border-collapse: collapse; }
table.surat td { padding: 1px 3px; vertical-align: top; font-size: 11px; }

table.data-table { width: 100%; border-collapse: collapse; margin: 5px 0; }
table.data-table th, table.data-table td { border: 1px solid #333; padding: 2px 4px; font-size: 10px; text-align: left; }
table.data-table th { background: #d9d9d9; text-align: center; font-weight: bold; }
table.data-table td.center { text-align: center; }
.total-row td { font-weight: bold; }

.editable { background: #fffacd; border: none; border-bottom: 1px solid #ccc; width: 100%; font-size: 11px; font-family: Arial, sans-serif; padding: 1px 2px; }
.editable:focus { outline: 1px solid #f0c040; background: #fff9c4; }

.petugas-grid { display: grid; grid-template-columns: 1fr 1fr 1fr 1fr; gap: 0; margin: 4px 0; }
.petugas-col { border: 1px solid #333; }
.petugas-col .col-header { background: #d9d9d9; text-align: center; font-weight: bold; padding: 2px; border-bottom: 1px solid #333; font-size: 10px; }
.petugas-col .col-row { padding: 1px 3px; border-bottom: 1px solid #eee; font-size: 10px; min-height: 16px; }
.petugas-col .col-row:last-child { border-bottom: none; }

.ttd-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 0; margin-top: 10px; }
.ttd-box { padding: 4px 8px; }
.ttd-box .ttd-nama { margin-top: 38px; font-weight: bold; border-top: 1px solid #333; display: inline-block; min-width: 120px; }
.ttd-box .ttd-jabatan { font-size: 10px; }

.start-finish table td { padding: 1px 6px; font-size: 11px; }

/* ── Nav sheet bawah ── */
.nav-sheet { width: 210mm; margin: 0 auto; display: flex; flex-wrap: wrap; gap: 6px; padding: 10px 0 16px; }
.nav-sheet a { padding: 6px 16px; background: #e8e8e8; border: 1px solid #ccc; border-radius: 4px; font-size: 12px; text-decoration: none; color: #333; }
.nav-sheet a.active { background: #1a73e8; color: #fff; border-color: #1a73e8; font-weight: bold; }
.nav-sheet a:hover:not(.active) { background: #d0d0d0; }

.no-data { width: 210mm; margin: 40px auto; text-align: center; color: #888; font-size: 14px; }

@media print {
    .toolbar, .nav-sheet { display: none !important; }
    body { background: #fff; }
    .page { margin: 0; padding: 10mm 12mm 8mm 12mm; }
    .editable { background: transparent !important; border-bottom: 1px solid #aaa; }
}
</style>
</head>
<body>

<!-- Toolbar atas -->
<div class="toolbar">
    <label>Nasabah:</label>
    <select onchange="location.href='?nasabah='+encodeURIComponent(this.value)">
        <?php foreach($nasabah_list as $n): ?>
        <option value="<?= htmlspecialchars($n) ?>" <?= $active_nasabah === $n ? 'selected' : '' ?>>
            <?= htmlspecialchars($n) ?>
        </option>
        <?php endforeach; ?>
    </select>
    <button onclick="window.print()">🖨️ Print</button>
    <button onclick="location.reload()">🔄 Refresh</button>
</div>

<?php if(!$t): ?>
<div class="no-data">
    Belum ada konfigurasi untuk <strong><?= htmlspecialchars($active_nasabah) ?></strong>.<br>
    Tambahkan data template di <code>$nasabah_config</code>.
</div>
<?php else: ?>

<!-- Halaman dokumen -->
<div class="page">

    <div class="page-header"><img src="../trip_cit/head&footer/header.png" alt="header"></div>


    <div class="fm-code">FM-OP-18, Rev 00 / 01.04.2016</div>

    <table class="surat">
        <tr>
            <td width="65">Nomor</td><td width="8">:</td>
            <td>
                <?= htmlspecialchars($t['nomor_prefix']) ?>
                <input class="editable" style="width:40px" type="text" value="">
                / <input class="editable" style="width:40px" type="text" value="<?= date('Y') ?>">
            </td>
        </tr>
        <tr>
            <td>Tanggal</td><td>:</td>
            <td><input class="editable" style="width:130px" type="date" value="<?= date('Y-m-d') ?>"></td>
        </tr>
        <tr>
            <td>Lampiran</td><td>:</td>
            <td><input class="editable" style="width:60px" type="text" value="-"></td>
        </tr>
    </table>

    <br>
    <div>Kepada<?= $t['type'] === 'spbu' ? ' Yth,' : ',' ?></div>
    <div><input class="editable" style="width:300px" type="text" value="<?= htmlspecialchars($t['kepada']) ?>"></div>
    <div>Di Tempat.</div>
    <br>

    <table class="surat">
        <tr>
            <td width="65">Perihal</td><td width="8">:</td>
            <td><input class="editable" style="width:350px" type="text" value="<?= htmlspecialchars($t['perihal']) ?>"></td>
        </tr>
    </table>
    <br>

    <div>Dengan Hormat,</div><br>
    <div>Menunjuk perihal tersebut diatas, dengan ini kami beritahukan bahwa kegiatan
        <input class="editable" style="width:260px" type="text" value="<?= htmlspecialchars($t['kegiatan']) ?>">
        akan dilakukan oleh petugas kami sebagai berikut :
    </div><br>

    <!-- Tabel Petugas -->
    <?php if($t['type'] === 'atm'): ?>
    <table class="data-table">
        <thead>
            <tr><th width="28">No.</th><th>Nama</th><th width="120">NIK / KTP</th><th width="120">Jabatan</th></tr>
        </thead>
        <tbody>
            <?php for($i=1;$i<=5;$i++): ?>
            <tr>
                <td class="center"><?= $i ?></td>
                <td><input class="editable" type="text" value=""></td>
                <td><input class="editable" type="text" value="-"></td>
                <td><input class="editable" type="text" value=""></td>
            </tr>
            <?php endfor; ?>
        </tbody>
    </table>
    <?php else: ?>
    <div class="petugas-grid">
        <?php foreach(['CR','DRIVER','POLISI','SECURITY'] as $col): ?>
        <div class="petugas-col">
            <div class="col-header"><?= $col ?></div>
            <?php for($i=0;$i<10;$i++): ?>
            <div class="col-row"><input class="editable" type="text" value=""></div>
            <?php endfor; ?>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <br>

    <!-- Tabel Lokasi -->
    <?php if($t['type'] === 'atm'): ?>
    <div>Dengan daftar mesin ATM sebagai berikut :</div>
    <table class="data-table" style="margin-top:4px">
        <thead>
            <tr>
                <th width="25">No.</th><th width="75">ID Mesin</th><th>Lokasi</th>
                <th width="55">Denom</th><th width="65">Nama Bank</th>
                <th width="45">Kunci IN</th><th width="45">Kunci OUT</th>
            </tr>
        </thead>
        <tbody>
            <?php for($i=1;$i<=$t['rows'];$i++): ?>
            <tr>
                <td class="center"><?= $i ?></td>
                <td><input class="editable" type="text" value=""></td>
                <td><input class="editable" type="text" value=""></td>
                <td><input class="editable" type="text" value=""></td>
                <td><input class="editable" type="text" value="MANDIRI"></td>
                <td><input class="editable" type="text" value=""></td>
                <td><input class="editable" type="text" value=""></td>
            </tr>
            <?php endfor; ?>
        </tbody>
    </table>
    <?php else: ?>
    <div>Dengan daftar lokasi SPBU sebagai berikut :</div>
    <table class="data-table" style="margin-top:4px">
        <thead>
            <tr>
                <th width="25">NO</th><th width="65">SPBU</th><th>LOKASI SPBU</th>
                <th width="95">NAMA PENGELOLA</th><th width="95">NO. HP</th>
                <th width="85">NO. KANTOR</th><th width="75">Nominal</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $items = $t['items'];
            $rows  = max($t['rows'], count($items));
            for($i=0; $i<$rows; $i++):
                $item = $items[$i] ?? null;
            ?>
            <tr>
                <td class="center"><?= $i+1 ?></td>
                <td><?= $item ? htmlspecialchars($item['no']) : '' ?></td>
                <td><?= $item ? htmlspecialchars($item['lokasi']) : '' ?></td>
                <td><?= $item ? htmlspecialchars($item['pengelola']) : '' ?></td>
                <td><?= $item ? htmlspecialchars($item['hp']) : '' ?></td>
                <td><?= $item ? htmlspecialchars($item['kantor']) : '' ?></td>
                <td></td>
            </tr>
            <?php endfor; ?>
            <tr class="total-row">
                <td colspan="6" style="text-align:right;padding-right:6px">Total :</td>
                <td></td>
            </tr>
        </tbody>
    </table>
    <?php endif; ?>
    <br>

    <!-- Kendaraan -->
    <div>
        <?= htmlspecialchars($t['kendaraan_kalimat']) ?><br>
        jenis : <input class="editable" style="width:250px" type="text" value="<?= htmlspecialchars($t['kendaraan']) ?>">
    </div>
    <br>

    <div>Demikian kami sampaikan, atas perhatian dan kerjasamanya kami ucapkan terima kasih.</div>
    <div>NB : Surat Tugas ini juga berlaku sebagai Surat Jalan.</div>
    <br>
    <div><strong>PT. CAKRAWALA MITRA BERSAMA</strong></div>

    <!-- Start / Finish -->
    <div class="start-finish" style="margin:6px 0">
        <table>
            <tr><td>Start :</td><td><input type="time" value="<?= htmlspecialchars($t['start_time']) ?>"></td></tr>
            <tr><td>Finish :</td><td><input type="time" value="<?= htmlspecialchars($t['finish_time']) ?>"></td></tr>
            <?php if($t['type'] === 'atm'): ?>
            <tr><td>Jumlah Kunci :</td><td><input class="editable" style="width:60px" type="text" value="<?= htmlspecialchars($t['jumlah_kunci']) ?>"></td></tr>
            <tr><td>Jumlah Admin :</td><td><input class="editable" style="width:60px" type="text" value="<?= htmlspecialchars($t['jumlah_admin']) ?>"></td></tr>
            <?php endif; ?>
        </table>
    </div>

    <!-- TTD -->
    <?php
    $ttd = $t['ttd'] ?? [];
    // Bagi jadi 2 baris, masing-masing 2 kolom
    $ttd_rows = array_chunk($ttd, 2);
    foreach($ttd_rows as $row):
    ?>
    <div class="ttd-grid">
        <?php foreach($row as $td): ?>
        <div class="ttd-box">
            <div class="ttd-nama"><input class="editable" type="text" value="<?= htmlspecialchars($td['nama']) ?>"></div>
            <div class="ttd-jabatan"><input class="editable" type="text" value="<?= htmlspecialchars($td['jabatan']) ?>"></div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endforeach; ?>

    <div class="page-footer"><img src="../trip_cit/head&footer/footer.jpg" alt="footer"></div>

</div><!-- .page -->

<!-- Nav sheet bawah -->
<?php if(count($sheets_for_nasabah) > 1): ?>
<div class="nav-sheet">
    <?php foreach($sheets_for_nasabah as $sheet): ?>
    <a href="?nasabah=<?= urlencode($active_nasabah) ?>&sheet=<?= urlencode($sheet) ?>"
       class="<?= $active_sheet === $sheet ? 'active' : '' ?>">
        <?= htmlspecialchars($sheet) ?>
    </a>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<?php endif; ?>
</body>
</html>

    <!-- TTD -->
    <?php
    $ttd = $t['ttd'] ?? [];
    // Bagi jadi 2 baris, masing-masing 2 kolom
    $ttd_rows = array_chunk($ttd, 2);
    foreach($ttd_rows as $row):
    ?>
    <div class="ttd-grid">
        <?php foreach($row as $td): ?>
        <div class="ttd-box">
            <div class="ttd-nama"><input class="editable" type="text" value="<?= htmlspecialchars($td['nama']) ?>"></div>
            <div class="ttd-jabatan"><input class="editable" type="text" value="<?= htmlspecialchars($td['jabatan']) ?>"></div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endforeach; ?>

    <div class="page-footer"><img src="../trip_cit/head&footer/footer.jpg" alt="footer"></div>

</div><!-- .page -->

<!-- Nav sheet bawah -->
<?php if(count($sheets_for_nasabah) > 1): ?>
<div class="nav-sheet">
    <?php foreach($sheets_for_nasabah as $sheet): ?>
    <a href="?nasabah=<?= urlencode($active_nasabah) ?>&sheet=<?= urlencode($sheet) ?>"
       class="<?= $active_sheet === $sheet ? 'active' : '' ?>">
        <?= htmlspecialchars($sheet) ?>
    </a>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<?php endif; ?>
</body>
</html>
