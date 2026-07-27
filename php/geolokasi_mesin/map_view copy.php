<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/theme.php");
require_once("../../include/sessioninfo.php");

$s_user = $_SESSION['login'];

$sql = "SELECT 
	0 id,
	'Kantor Pusat' name,
	'JKT JTNR 92' lokasi,
	'Jl. Jatinegara Timur No.92, RT.4/RW.3, Bali Mester, Kecamatan Jatinegara, Kota Jakarta Timur, Daerah Khusus Ibukota Jakarta 13310' alamat,
	'-6.223176047146477' latitude ,
	'106.8676683655379' longitude ,
	'' keterangan 
FROM
	dual
UNION ALL
SELECT
	id,
	id_mesin name,
	lokasi,
	alamat,
	latitude,
	longitude,
	keterangan
FROM
	geolokasi_mesin";
$result = $koneksi->query($sql);

$locations = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $locations[] = $row;
    }
}
$koneksi->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Geolokasi Mesin</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster/dist/MarkerCluster.Default.css" />
    
    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.min.js"></script>
    <script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>
    <script src="https://unpkg.com/leaflet.markercluster/dist/leaflet.markercluster.js"></script>
</head>
<body>
    <h3>Geolokasi Mesin</h3>
    <div id="map" style="height: 500px; width: 100%;"></div>
    <br>

    <!-- Dropdown untuk memilih titik awal dan akhir -->
    <label for="start">Pilih Titik Awal:</label>
    <select id="start">
        <option value="">Pilih titik awal</option>
    </select>

    <label for="end">Pilih Titik Akhir:</label>
    <select id="end">
        <option value="">Pilih titik akhir</option>
    </select>
    
    <button onclick="updateRoute()">Tampilkan Rute</button>
    <p id="routeInfo"></p>

    <script>
        // Inisialisasi peta
        var map = L.map('map').setView([-6.223176047146477, 106.8676683655379], 10);
        
        // Tambahkan layer tile dari OpenStreetMap
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19
        }).addTo(map);

        // Buat grup marker cluster
        var markers = L.markerClusterGroup();

        // Ambil data lokasi dari PHP
        var locations = <?php echo json_encode($locations); ?>;
        var startSelect = document.getElementById("start");
        var endSelect = document.getElementById("end");

        // Tambahkan opsi ke dropdown untuk titik awal dan akhir
        locations.forEach(function(location) {
            var optionStart = document.createElement("option");
            optionStart.value = location.id;
            optionStart.text = location.name;
            startSelect.add(optionStart);

            var optionEnd = document.createElement("option");
            optionEnd.value = location.id;
            optionEnd.text = location.name;
            endSelect.add(optionEnd);

            var marker = L.marker([location.latitude, location.longitude])
                .bindPopup("<b>" + location.name + "</b><br><b>Lokasi</b>: "+location.lokasi+"<br><b>Alamat</b>: "+location.alamat+"<br><b>Latitude</b>: " + location.latitude + "<br><b>Longitude</b>: " + location.longitude+"<br><b>Keterangan</b>:"+location.keterangan);
            markers.addLayer(marker);
        });

        // Tambahkan marker cluster ke peta
        map.addLayer(markers);

        // Inisialisasi kontrol routing
        var routingControl = L.Routing.control({
            waypoints: [],
            routeWhileDragging: true,
            createMarker: function(i, waypoint, n) {
                // Tampilkan marker hanya untuk titik awal dan akhir
                var marker = L.marker(waypoint.latLng);
                marker.bindPopup(i === 0 ? "Titik Awal" : (i === n - 1 ? "Titik Akhir" : ""));
                return marker;
            }
        }).addTo(map);

        // Event listener untuk menampilkan nama rute dan waktu tempuh
        routingControl.on('routesfound', function(e) {
            var routes = e.routes;
            var summary = routes[0].summary; // Ambil rute pertama
            document.getElementById("routeInfo").innerHTML =
                "Jarak: " + (summary.totalDistance / 1000).toFixed(2) + " km, Waktu tempuh: " + 
                (summary.totalTime / 60).toFixed(2) + " menit";
        });

        // Fungsi untuk memperbarui rute berdasarkan pilihan user
        function updateRoute() {
            var startId = startSelect.value;
            var endId = endSelect.value;

            if (startId && endId && startId !== endId) {
                var startLoc = locations.find(loc => loc.id == startId);
                var endLoc = locations.find(loc => loc.id == endId);

                routingControl.setWaypoints([
                    L.latLng(startLoc.latitude, startLoc.longitude),
                    L.latLng(endLoc.latitude, endLoc.longitude)
                ]);
            } else {
                alert("Pilih titik awal dan akhir yang berbeda.");
            }
        }
    </script>
</body>
</html>
