<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/sessioninfo.php");

// Fetch Solaria data
$sql = "SELECT id, hari, pengambilan_dari, latitude, longitude, wilayah, tim FROM geolokasi_solaria ORDER BY wilayah, pengambilan_dari, hari LIMIT 1000";
$result = $koneksi->query($sql);
$locations = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $locations[] = $row;
    }
}

// Fetch Bank Sumut data
$sql_bs = "SELECT id, id_atm, nama_atm, alamat, latitude, longitude, kab_kota, zona FROM geolokasi_bank_sumut ORDER BY kab_kota, nama_atm";
$result_bs = $koneksi->query($sql_bs);
$bank_sumut = [];
if ($result_bs && $result_bs->num_rows > 0) {
    while ($row = $result_bs->fetch_assoc()) {
        $bank_sumut[] = $row;
    }
}
$all_kab_kota = array_unique(array_column($bank_sumut, 'kab_kota'));
sort($all_kab_kota);

// Unique values for filters
$all_hari    = array_unique(array_column($locations, 'hari'));
$all_wilayah = array_unique(array_column($locations, 'wilayah'));
$all_tim     = array_filter(array_unique(array_column($locations, 'tim')));
sort($all_hari);
sort($all_wilayah);
sort($all_tim);

// Day colors (per hari)
$hari_colors = [
    'SENIN'   => '#e74c3c',
    'SELASA'  => '#3498db',
    'RABU'    => '#2ecc71',
    'KAMIS'   => '#f39c12',
    "JUM'AT"  => '#9b59b6',
    'SABTU'   => '#1abc9c',
    'MINGGU'  => '#e67e22',
];

// Wilayah shapes/symbols (for legend)
$wilayah_list = $all_wilayah;
$wilayah_symbols = ['circle', 'square', 'triangle', 'diamond', 'star', 'pentagon', 'hexagon', 'cross'];
$wilayah_symbol_map = [];
foreach ($wilayah_list as $i => $w) {
    $wilayah_symbol_map[$w] = $wilayah_symbols[$i % count($wilayah_symbols)];
}
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Geolokasi Solaria</title>
    <?php include('trip_cit_css.php'); ?>
    <style>
        #map { height: 600px; width: 100%; border: 1px solid #ddd; border-radius: 4px; }
        .legend-box { background: #fff; padding: 10px 14px; border: 1px solid #ddd; border-radius: 4px; font-size: 12px; max-height: 400px; overflow-y: auto; }
        .legend-item { display: flex; align-items: center; margin-bottom: 5px; }
        .legend-dot { width: 14px; height: 14px; border-radius: 50%; display: inline-block; margin-right: 7px; flex-shrink: 0; }
        .legend-symbol { width: 14px; height: 14px; display: inline-block; margin-right: 7px; flex-shrink: 0; text-align: center; line-height: 14px; font-size: 12px; }
        .filter-panel { background: #fff; padding: 12px 15px; border: 1px solid #ddd; border-radius: 4px; margin-bottom: 15px; }
        .filter-panel select { padding: 5px 8px; border: 1px solid #ccc; border-radius: 4px; font-size: 13px; }
        .filter-panel label { font-weight: bold; font-size: 13px; margin-right: 5px; }
        .filter-group { display: inline-block; margin-right: 15px; margin-bottom: 5px; }
        .map-container { position: relative; }
        .map-legend { position: absolute; top: 10px; right: 10px; z-index: 1000; min-width: 180px; }
        .info-table { width: 100%; border-collapse: collapse; font-size: 12px; }
        .info-table th { background: #133959; color: #fff; padding: 4px 8px; }
        .info-table td { padding: 3px 8px; border-bottom: 1px solid #eee; }
        .badge-hari { display: inline-block; padding: 2px 8px; border-radius: 10px; color: #fff; font-size: 11px; font-weight: bold; }
        #data-table-section { margin-top: 20px; }
        .autocomplete-suggestions { border: 1px solid #ddd; max-height: 150px; overflow-y: auto; background: #fff; position: absolute; width: 250px; z-index: 9999; box-shadow: 0 2px 6px rgba(0,0,0,.15); }
        .autocomplete-suggestion { padding: 7px 10px; cursor: pointer; font-size: 13px; }
        .autocomplete-suggestion:hover { background: #f0f0f0; }
        .search-wrap { position: relative; display: inline-block; }
        .multi-select-wrap { position: relative; display: inline-block; }
        .multi-select-dropdown { border: 1px solid #ccc; background: #fff; position: absolute; z-index: 9999; min-width: 220px; max-height: 220px; overflow-y: auto; box-shadow: 0 2px 6px rgba(0,0,0,.15); border-radius: 4px; padding: 4px 0; }
        .multi-select-dropdown label { display: flex; align-items: center; padding: 5px 10px; font-size: 13px; cursor: pointer; font-weight: normal; }
        .multi-select-dropdown label:hover { background: #f0f0f0; }
        .multi-select-dropdown label input { margin-right: 7px; }
        .multi-select-btn { padding: 5px 10px; border: 1px solid #ccc; border-radius: 4px; font-size: 13px; background: #fff; cursor: pointer; min-width: 160px; text-align: left; }
        /* Tabs */
        .view-tabs { display: flex; gap: 0; margin-bottom: 0; }
        .view-tab { padding: 8px 22px; font-size: 13px; font-weight: bold; cursor: pointer; border: 1px solid #ddd; border-bottom: none; border-radius: 4px 4px 0 0; background: #f0f0f0; color: #555; user-select: none; }
        .view-tab.active { background: #133959; color: #fff; border-color: #133959; }
        .tab-panel { display: none; background: #fff; border: 1px solid #ddd; border-radius: 0 4px 4px 4px; padding: 12px 15px; margin-bottom: 15px; }
        .tab-panel.active { display: block; }
    </style>
</head>
<body>
<table border="0" width="100%" height="100%">
<tr><td align="center" valign="top">
<table border="0" width="100%" align="center">
<tr><td align="left" valign="top">
<table border="0" width="95%" align="center">
    <tr>
        <td align="left">
            <font size="4" face="Verdana, Arial, Helvetica, sans-serif" style="background-color:#133959">&nbsp;</font>&nbsp;
            <font size="4" face="Verdana, Arial, Helvetica, sans-serif" color="Gray">Geolokasi Solaria</font>
        </td>
    </tr>
    <tr>
        <td align="left">
            <a href="../../01master.php?modul=C"><font size="1" color="#000000"><b>CIT</b></font></a>&nbsp;&gt;&nbsp;
            <font size="1" color="#000000"><b>Geolokasi Solaria</b></font>
        </td>
    </tr>
    <tr><td align="left">&nbsp;</td></tr>
</table>

<table border="0" width="95%" align="center">
<tr><td>

<!-- Tabs + Filter Panel -->
<div class="view-tabs">
    <div class="view-tab active" id="tab-solaria" onclick="switchTab('solaria')">🏪 Solaria</div>
    <div class="view-tab" id="tab-banksumut" onclick="switchTab('banksumut')">🏦 Bank Sumut</div>
</div>

<!-- Solaria Panel -->
<div class="tab-panel active" id="panel-solaria">
    <div class="filter-group">
        <label>Hari:</label>
        <div class="multi-select-wrap">
            <button class="multi-select-btn" onclick="toggleDropdown(event,'hari-dropdown')" id="hari-btn">Semua Hari ▾</button>
            <div class="multi-select-dropdown" id="hari-dropdown" style="display:none;">
                <label style="border-bottom:1px solid #eee;"><input type="checkbox" id="hari-all" checked onchange="toggleAll('hari-cb','hari-all')"> <b>Semua</b></label>
                <?php foreach ($all_hari as $h): ?>
                <label><input type="checkbox" class="hari-cb" value="<?= htmlspecialchars($h) ?>" checked onchange="applyFilters()"> <?= htmlspecialchars($h) ?></label>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <div class="filter-group">
        <label>Wilayah:</label>
        <select id="filter-wilayah" onchange="applyFilters()">
            <option value="">Semua Wilayah</option>
            <?php foreach ($all_wilayah as $w): ?>
            <option value="<?= htmlspecialchars($w) ?>"><?= htmlspecialchars($w) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <?php if (!empty($all_tim)): ?>
    <div class="filter-group">
        <label>Tim:</label>
        <select id="filter-tim" onchange="applyFilters()">
            <option value="">Semua Tim</option>
            <?php foreach ($all_tim as $t): ?>
            <option value="<?= htmlspecialchars($t) ?>"><?= htmlspecialchars($t) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <?php endif; ?>
    <div class="filter-group">
        <label>Lokasi:</label>
        <div class="multi-select-wrap">
            <button class="multi-select-btn" onclick="toggleDropdown(event,'lokasi-dropdown')" id="lokasi-btn">Semua Lokasi ▾</button>
            <div class="multi-select-dropdown" id="lokasi-dropdown" style="display:none;">
                <label style="border-bottom:1px solid #eee;"><input type="checkbox" id="lokasi-all" checked onchange="toggleAll('lokasi-cb','lokasi-all')"> <b>Semua</b></label>
                <?php foreach ($locations as $loc): ?>
                <label><input type="checkbox" class="lokasi-cb" value="<?= htmlspecialchars($loc['pengambilan_dari']) ?>" checked onchange="applyFilters()"> <?= htmlspecialchars($loc['pengambilan_dari']) ?></label>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <div class="filter-group">
        <label>Cari:</label>
        <div class="search-wrap">
            <input type="text" id="addressSearch" placeholder="Ketik nama lokasi..." oninput="filterAddresses()" autocomplete="off" style="padding:5px 8px; border:1px solid #ccc; border-radius:4px; font-size:13px; width:200px;">
            <div id="autocompleteList" class="autocomplete-suggestions" style="display:none;"></div>
        </div>
    </div>
    <div class="filter-group">
        <button onclick="resetSolaria()" style="padding:5px 12px; background:#133959; color:#fff; border:none; border-radius:4px; cursor:pointer; font-size:13px;">Reset</button>
        <span id="marker-count" style="margin-left:10px; font-size:13px; color:#555;"></span>
    </div>
</div>

<!-- Bank Sumut Panel -->
<div class="tab-panel" id="panel-banksumut">
    <div class="filter-group">
        <label>Kab/Kota:</label>
        <select id="filter-kab" onchange="applyBSFilters()">
            <option value="">Semua Kab/Kota</option>
            <?php foreach ($all_kab_kota as $k): ?>
            <option value="<?= htmlspecialchars($k) ?>"><?= htmlspecialchars($k) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="filter-group">
        <label>Zona:</label>
        <select id="filter-zona" onchange="applyBSFilters()">
            <option value="">Semua Zona</option>
            <?php
            $all_zona = array_filter(array_unique(array_column($bank_sumut, 'zona')));
            sort($all_zona);
            foreach ($all_zona as $z): ?>
            <option value="<?= htmlspecialchars($z) ?>"><?= htmlspecialchars($z) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="filter-group">
        <button onclick="resetBankSumut()" style="padding:5px 12px; background:#1a6b3c; color:#fff; border:none; border-radius:4px; cursor:pointer; font-size:13px;">Reset</button>
        <span id="bs-count" style="margin-left:10px; font-size:13px; color:#555;"></span>
    </div>
</div>

<!-- Map -->
<div class="map-container">
    <div id="map"></div>
    <div class="map-legend legend-box" id="map-legend" style="position:absolute; top:10px; right:10px; z-index:1000; min-width:200px; max-width:240px;">
        <!-- Solaria legend -->
        <div id="legend-solaria">
            <div style="font-weight:bold; margin-bottom:6px; font-size:13px; border-bottom:1px solid #eee; padding-bottom:4px;">Legenda Hari</div>
            <?php foreach ($hari_colors as $hari => $color): ?>
            <div class="legend-item">
                <span class="legend-dot" style="background:<?= $color ?>;"></span>
                <span><?= htmlspecialchars($hari) ?></span>
            </div>
            <?php endforeach; ?>
            <div style="font-weight:bold; margin:8px 0 6px; font-size:13px; border-bottom:1px solid #eee; padding-bottom:4px;">Legenda Wilayah</div>
            <?php foreach ($wilayah_list as $w): ?>
            <div class="legend-item">
                <span class="legend-symbol"><?= getWilayahEmoji($wilayah_symbol_map[$w]) ?></span>
                <span style="font-size:11px;"><?= htmlspecialchars($w) ?></span>
            </div>
            <?php endforeach; ?>
        </div>
        <!-- Bank Sumut legend -->
        <div id="legend-banksumut" style="display:none;">
            <div style="font-weight:bold; margin-bottom:6px; font-size:13px; border-bottom:1px solid #eee; padding-bottom:4px;">Bank Sumut ATM</div>
            <div class="legend-item"><span style="background:#1a6b3c;color:#fff;border-radius:50%;width:14px;height:14px;display:inline-flex;align-items:center;justify-content:center;font-size:8px;font-weight:bold;margin-right:7px;">BS</span><span style="font-size:11px;">ATM Bank Sumut</span></div>
            <?php foreach ($all_kab_kota as $k): ?>
            <div class="legend-item"><span style="font-size:11px; color:#555;">&#8226; <?= htmlspecialchars($k) ?></span></div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Data Table -->
<div id="data-table-section">
    <input type="text" id="searchBox" placeholder="Search tabel..." style="margin-bottom:10px; padding:5px; width:200px; border:1px solid #ccc; border-radius:4px;">
    <table id="grid" class="main-table"></table>
    <div id="pager"></div>
</div>

</td></tr>
</table>
</td></tr>
</table>
</td></tr>
</table>

<script>
const allLocations = <?= json_encode($locations) ?>;
const allBankSumut = <?= json_encode($bank_sumut) ?>;
const hariColors = <?= json_encode($hari_colors) ?>;
const wilayahSymbolMap = <?= json_encode($wilayah_symbol_map) ?>;

// Wilayah label abbreviations for map markers
const wilayahAbbr = {};
<?php foreach ($wilayah_list as $w): ?>
wilayahAbbr[<?= json_encode($w) ?>] = <?= json_encode(getWilayahAbbr($w)) ?>;
<?php endforeach; ?>

let map, infoWindow, markers = [], activeMarkers = [], bsMarkers = [];

function fitMapToMarkers(markerList) {
    if (!markerList.length) return;
    const bounds = new google.maps.LatLngBounds();
    markerList.forEach(m => bounds.extend(m.getPosition()));
    map.fitBounds(bounds);
}

function initMap() {
    map = new google.maps.Map(document.getElementById("map"), {
        center: { lat: 3.6, lng: 98.7 },
        zoom: 10,
        fullscreenControl: true
    });
    infoWindow = new google.maps.InfoWindow();
    buildMarkers(allLocations);
    fitMapToMarkers(markers);
    updateCount(allLocations.length);
}

function buildBankSumutMarkers(data) {
    bsMarkers.forEach(m => m.setMap(null));
    bsMarkers = [];
    data.forEach(loc => {
        const marker = new google.maps.Marker({
            position: { lat: parseFloat(loc.latitude), lng: parseFloat(loc.longitude) },
            map: map,
            title: loc.nama_atm,
            icon: {
                url: 'data:image/svg+xml;charset=UTF-8,' + encodeURIComponent(
                    `<svg xmlns="http://www.w3.org/2000/svg" width="32" height="38" viewBox="0 0 32 38">
                    <path d="M16 0 C7.16 0 0 7.16 0 16 C0 28 16 38 16 38 C16 38 32 28 32 16 C32 7.16 24.84 0 16 0Z" fill="#1a6b3c" stroke="#fff" stroke-width="1.5"/>
                    <text x="16" y="20" text-anchor="middle" font-size="8" font-family="Arial" font-weight="bold" fill="#fff">BS</text>
                    </svg>`
                ),
                scaledSize: new google.maps.Size(26, 31),
                anchor: new google.maps.Point(13, 31)
            }
        });
        marker.addListener('click', () => {
            const gmUrl = `https://www.google.com/maps?q=${loc.latitude},${loc.longitude}`;
            infoWindow.setContent(`
                <div style="font-size:13px; min-width:180px;">
                    <b>${loc.nama_atm}</b><br>
                    <span style="background:#1a6b3c;color:#fff;padding:1px 7px;border-radius:8px;font-size:11px;">Bank Sumut</span>
                    <br><b>ID ATM:</b> ${loc.id_atm}
                    <br><b>Alamat:</b> ${loc.alamat}
                    <br><b>Kab/Kota:</b> ${loc.kab_kota}
                    ${loc.zona ? '<br><b>Zona:</b> ' + loc.zona : ''}
                    <br><a href="${gmUrl}" target="_blank" style="color:#133959;">Buka di Google Maps</a>
                </div>
            `);
            infoWindow.open(map, marker);
        });
        bsMarkers.push(marker);
    });
}

function getMarkerIcon(hari, wilayah) {
    const color = hariColors[hari] || '#888888';
    const abbr = wilayahAbbr[wilayah] || '?';
    // SVG circle with wilayah abbreviation label
    const svg = `<svg xmlns="http://www.w3.org/2000/svg" width="36" height="42" viewBox="0 0 36 42">
        <path d="M18 0 C8.06 0 0 8.06 0 18 C0 31.5 18 42 18 42 C18 42 36 31.5 36 18 C36 8.06 27.94 0 18 0Z" fill="${color}" stroke="#fff" stroke-width="1.5"/>
        <circle cx="18" cy="18" r="11" fill="rgba(255,255,255,0.25)"/>
        <text x="18" y="22" text-anchor="middle" font-size="8" font-family="Arial" font-weight="bold" fill="#fff">${abbr}</text>
    </svg>`;
    return {
        url: 'data:image/svg+xml;charset=UTF-8,' + encodeURIComponent(svg),
        scaledSize: new google.maps.Size(28, 33),
        anchor: new google.maps.Point(14, 33)
    };
}

function buildMarkers(data) {
    markers.forEach(m => m.setMap(null));
    markers = [];
    data.forEach(loc => {
        const marker = new google.maps.Marker({
            position: { lat: parseFloat(loc.latitude), lng: parseFloat(loc.longitude) },
            map: map,
            title: loc.pengambilan_dari,
            icon: getMarkerIcon(loc.hari, loc.wilayah)
        });
        marker.addListener("click", () => {
            const gmUrl = `https://www.google.com/maps?q=${loc.latitude},${loc.longitude}`;
            infoWindow.setContent(`
                <div style="font-size:13px; min-width:180px;">
                    <b>${loc.pengambilan_dari}</b><br>
                    <span style="background:${hariColors[loc.hari]||'#888'};color:#fff;padding:1px 7px;border-radius:8px;font-size:11px;">${loc.hari}</span>
                    <br><b>Wilayah:</b> ${loc.wilayah}
                    ${loc.tim ? '<br><b>Tim:</b> ' + loc.tim : ''}
                    <br><b>Lat:</b> ${loc.latitude}<br><b>Lng:</b> ${loc.longitude}
                    <br><a href="${gmUrl}" target="_blank" style="color:#133959;">Buka di Google Maps</a>
                </div>
            `);
            infoWindow.open(map, marker);
        });
        markers.push(marker);
    });
    activeMarkers = [...markers];
}

// --- Tab switching ---
function switchTab(tab) {
    const isSolaria = tab === 'solaria';
    document.getElementById('tab-solaria').classList.toggle('active', isSolaria);
    document.getElementById('tab-banksumut').classList.toggle('active', !isSolaria);
    document.getElementById('panel-solaria').classList.toggle('active', isSolaria);
    document.getElementById('panel-banksumut').classList.toggle('active', !isSolaria);
    document.getElementById('legend-solaria').style.display = isSolaria ? '' : 'none';
    document.getElementById('legend-banksumut').style.display = isSolaria ? 'none' : '';
    document.getElementById('data-table-section').style.display = isSolaria ? '' : 'none';
    if (isSolaria) {
        buildBankSumutMarkers([]);
        applyFilters();
        fitMapToMarkers(markers);
    } else {
        markers.forEach(m => m.setMap(null));
        markers = [];
        applyBSFilters();
        fitMapToMarkers(bsMarkers);
    }
}

// --- Generic multi-select helpers ---
function toggleDropdown(e, id) {
    e.stopPropagation();
    document.querySelectorAll('.multi-select-dropdown').forEach(d => {
        d.style.display = (d.id === id && d.style.display === 'none') ? 'block' : 'none';
    });
}
function toggleAll(cbClass, allId) {
    const checked = document.getElementById(allId).checked;
    document.querySelectorAll('.' + cbClass).forEach(c => c.checked = checked);
    cbClass === 'hari-cb' ? applyFilters() : applyFilters();
}
document.addEventListener('click', () => {
    document.querySelectorAll('.multi-select-dropdown').forEach(d => d.style.display = 'none');
});

// --- Solaria filters ---
function applyFilters() {
    const fWilayah = document.getElementById('filter-wilayah').value;
    const fTim     = document.getElementById('filter-tim') ? document.getElementById('filter-tim').value : '';

    const selHari    = Array.from(document.querySelectorAll('.hari-cb:checked')).map(c => c.value);
    const allHariCbs = document.querySelectorAll('.hari-cb');
    const allHari    = selHari.length === allHariCbs.length;
    document.getElementById('hari-btn').textContent = allHari ? 'Semua Hari ▾' : selHari.length + ' hari ▾';
    document.getElementById('hari-all').checked = allHari;

    const selLokasi    = Array.from(document.querySelectorAll('.lokasi-cb:checked')).map(c => c.value);
    const allLokasiCbs = document.querySelectorAll('.lokasi-cb');
    const allLokasi    = selLokasi.length === allLokasiCbs.length;
    document.getElementById('lokasi-btn').textContent = allLokasi ? 'Semua Lokasi ▾' : selLokasi.length + ' dipilih ▾';
    document.getElementById('lokasi-all').checked = allLokasi;

    const filtered = allLocations.filter(loc =>
        (allHari   || selHari.includes(loc.hari)) &&
        (!fWilayah || loc.wilayah === fWilayah) &&
        (!fTim     || loc.tim === fTim) &&
        (allLokasi || selLokasi.includes(loc.pengambilan_dari))
    );
    buildMarkers(filtered);
    updateCount(filtered.length);
    refreshGrid(filtered);
}

function resetSolaria() {
    document.getElementById('filter-wilayah').value = '';
    if (document.getElementById('filter-tim')) document.getElementById('filter-tim').value = '';
    document.getElementById('addressSearch').value = '';
    document.getElementById('autocompleteList').style.display = 'none';
    document.querySelectorAll('.hari-cb,.lokasi-cb').forEach(c => c.checked = true);
    document.getElementById('hari-all').checked = true;
    document.getElementById('lokasi-all').checked = true;
    document.getElementById('hari-btn').textContent = 'Semua Hari ▾';
    document.getElementById('lokasi-btn').textContent = 'Semua Lokasi ▾';
    buildMarkers(allLocations);
    updateCount(allLocations.length);
    refreshGrid(allLocations);
}

// --- Bank Sumut filters ---
function applyBSFilters() {
    const fKab  = document.getElementById('filter-kab').value;
    const fZona = document.getElementById('filter-zona').value;
    const filtered = allBankSumut.filter(loc =>
        (!fKab  || loc.kab_kota === fKab) &&
        (!fZona || loc.zona === fZona)
    );
    buildBankSumutMarkers(filtered);
    document.getElementById('bs-count').textContent = filtered.length + ' ATM ditampilkan';
    fitMapToMarkers(bsMarkers);
}

function resetBankSumut() {
    document.getElementById('filter-kab').value = '';
    document.getElementById('filter-zona').value = '';
    buildBankSumutMarkers(allBankSumut);
    document.getElementById('bs-count').textContent = allBankSumut.length + ' ATM ditampilkan';
    fitMapToMarkers(bsMarkers);
}

function updateCount(n) {
    document.getElementById('marker-count').textContent = n + ' lokasi ditampilkan';
}

function filterAddresses() {
    const input = document.getElementById("addressSearch").value.toLowerCase();
    const list  = document.getElementById("autocompleteList");
    if (!input) { list.style.display = 'none'; return; }
    list.style.display = 'block';
    list.innerHTML = '';
    const seen = new Set();
    allLocations.forEach((loc, idx) => {
        if (loc.pengambilan_dari.toLowerCase().includes(input) && !seen.has(loc.pengambilan_dari)) {
            seen.add(loc.pengambilan_dari);
            const d = document.createElement('div');
            d.className = 'autocomplete-suggestion';
            d.textContent = loc.pengambilan_dari;
            d.onclick = () => {
                map.setCenter({ lat: parseFloat(loc.latitude), lng: parseFloat(loc.longitude) });
                map.setZoom(16);
                google.maps.event.trigger(markers[idx], 'click');
                list.style.display = 'none';
                document.getElementById('addressSearch').value = loc.pengambilan_dari;
            };
            list.appendChild(d);
        }
    });
}

// jqGrid
function refreshGrid(data) {
    const rows = data.map((loc, i) => ({
        id: loc.id,
        no: i + 1,
        hari: loc.hari,
        pengambilan_dari: loc.pengambilan_dari,
        latitude: loc.latitude,
        longitude: loc.longitude,
        wilayah: loc.wilayah,
        tim: loc.tim || '-'
    }));
    try {
        jQuery("#grid").jqGrid('clearGridData').jqGrid('setGridParam', { data: rows }).trigger('reloadGrid');
    } catch(e) {}
}

jQuery(document).ready(function($) {
    const rows = allLocations.map((loc, i) => ({
        id: loc.id,
        no: i + 1,
        hari: loc.hari,
        pengambilan_dari: loc.pengambilan_dari,
        latitude: loc.latitude,
        longitude: loc.longitude,
        wilayah: loc.wilayah,
        tim: loc.tim || '-'
    }));

    $("#grid").jqGrid({
        datatype: "local",
        data: rows,
        colNames: ['No', 'Hari', 'Pengambilan Dari', 'Latitude', 'Longitude', 'Wilayah', 'Tim'],
        colModel: [
            { name: 'no',               index: 'no',               width: 40,  align: 'center' },
            { name: 'hari',             index: 'hari',             width: 80,
              formatter: function(v) {
                const c = hariColors[v] || '#888';
                return `<span class="badge-hari" style="background:${c}">${v}</span>`;
              }
            },
            { name: 'pengambilan_dari', index: 'pengambilan_dari', width: 200 },
            { name: 'latitude',         index: 'latitude',         width: 130, align: 'right' },
            { name: 'longitude',        index: 'longitude',        width: 130, align: 'right' },
            { name: 'wilayah',          index: 'wilayah',          width: 150 },
            { name: 'tim',              index: 'tim',              width: 100 }
        ],
        rowNum: 20,
        rowList: [20, 50, 100, 320],
        pager: '#pager',
        sortname: 'no',
        sortorder: 'asc',
        viewrecords: true,
        caption: 'Data Geolokasi Solaria',
        autowidth: true,
        height: 'auto',
        onSelectRow: function(rowid) {
            const row = $(this).jqGrid('getRowData', rowid);
            const loc = allLocations.find(l => l.pengambilan_dari === row.pengambilan_dari && l.hari === row.hari);
            if (loc) {
                map.setCenter({ lat: parseFloat(loc.latitude), lng: parseFloat(loc.longitude) });
                map.setZoom(15);
            }
        }
    });

    $("#searchBox").on("keyup", function() {
        const val = $(this).val().toLowerCase();
        const filtered = allLocations.filter(loc =>
            loc.pengambilan_dari.toLowerCase().includes(val) ||
            loc.hari.toLowerCase().includes(val) ||
            loc.wilayah.toLowerCase().includes(val) ||
            (loc.tim && loc.tim.toLowerCase().includes(val))
        );
        refreshGrid(filtered);
    });
});
</script>

<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyChYzU3olED4yJKuMBuNvzDkngl0uihjmw&callback=initMap" async defer></script>

</body>
</html>
<?php
function getWilayahEmoji($symbol) {
    $map = [
        'circle'   => '●',
        'square'   => '■',
        'triangle' => '▲',
        'diamond'  => '◆',
        'star'     => '★',
        'pentagon' => '⬠',
        'hexagon'  => '⬡',
        'cross'    => '✚',
    ];
    return $map[$symbol] ?? '●';
}

function getWilayahAbbr($wilayah) {
    // Take first letters of each word, max 3 chars
    $words = preg_split('/\s+/', trim($wilayah));
    $abbr = '';
    foreach ($words as $w) {
        $abbr .= strtoupper(substr($w, 0, 1));
        if (strlen($abbr) >= 3) break;
    }
    return $abbr ?: '?';
}
?>
