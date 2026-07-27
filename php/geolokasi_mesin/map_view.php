<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/theme.php");
require_once("../../include/sessioninfo.php");

$sql = "SELECT 
	0 id,
	'Kantor Pusat' name,
	'' lokasi,
	'Jl. Jatinegara Timur No.92, RT.4/RW.3, Bali Mester, Kecamatan Jatinegara, Kota Jakarta Timur, Daerah Khusus Ibukota Jakarta 13310' alamat,
	'-6.223176047146477' latitude ,
	'106.8676683655379' longitude ,
	'' keterangan,
    '' vendor 
FROM
	dual
UNION ALL
SELECT
	vendor id,
	vendor name,
	'-' lokasi,
	alamat alamat,
	latitude ,
	longitude ,
	remark keterangan,
    vendor 
FROM
	data_cabang
WHERE
    status_rbc='Y'
    and (latitude is not null and longitude is not null)
UNION ALL
SELECT
	id,
	name,
	lokasi,
	alamat,
	latitude,
	longitude,
	keterangan,
    vendor
FROM
	v_geolokasi_mesin";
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
    <title>GEOLOKASI MESIN</title>
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyChYzU3olED4yJKuMBuNvzDkngl0uihjmw&callback=initMap" async defer></script>
    <!-- CSS Select2 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- JS Select2 -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

    <style>
        #map { height: 500px; width: 100%; }
        .autocomplete-suggestions { 
            border: 1px solid #fff; 
            max-height: 150px; 
            overflow-y: auto; 
            background: #fff; 
            position: absolute; 
            width: 250px;
            z-index: 1000;
        }
        .autocomplete-suggestion { padding: 10px; cursor: pointer; }
        .autocomplete-suggestion:hover { background-color: #f0f0f0; }
        .select2 {width: 20%!important}
    </style>
</head>
<body onload="initMap()">
    Cari Lokasi: <input type="text" id="addressSearch" placeholder="Cari Lokasi..." oninput="filterAddresses()" autocomplete="off" />
    <div id="autocompleteList" class="autocomplete-suggestions"></div>
    <br>
    <br>
    <div class="route-container">
        <label for="start">Pilih Titik Awal:</label>
        <select id="start">
            <option value="">Pilih titik awal</option>
            <?php foreach ($locations as $location) : ?>
                <option value="<?php echo $location['latitude'] . ',' . $location['longitude']; ?>">
                    <?php echo $location['name']; ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="end">Pilih Titik Akhir:</label>
        <select id="end">
            <option value="">Pilih titik akhir</option>
            <?php foreach ($locations as $location) : ?>
                <option value="<?php echo $location['latitude'] . ',' . $location['longitude']; ?>">
                    <?php echo $location['name']; ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button onclick="calculateRoute()">Hitung Jarak</button>
        <button onclick="showRoute()">Tampilkan Rute Di Google Maps</button>
        <p id="routeInfo"></p>
    </div>
    
    <div id="map"></div>

    <script>
        $(document).ready(function() {
            $('#start').select2();
            $('#end').select2();
        });
    </script>

    <script>
        let map, infoWindow;
        let markers = [];

        function initMap() {
            const centerCoords = { lat: -6.223176047146477, lng: 106.8676683655379 };

            // Inisialisasi Google Maps
            map = new google.maps.Map(document.getElementById("map"), {
                center: centerCoords,
                zoom: 12,
                fullscreenControl: true
            });

            // Inisialisasi Info Window
            infoWindow = new google.maps.InfoWindow();

            // Ambil lokasi dari PHP ke dalam array JavaScript
            const locations = <?php echo json_encode($locations); ?>;

            // Fungsi untuk menghasilkan warna marker berdasarkan nama vendor
            const generateColorForVendor = (vendor) => {
                let hash = 0;
                for (let i = 0; i < vendor.length; i++) {
                    hash = vendor.charCodeAt(i) + ((hash << 5) - hash);
                }
                // Pilih URL warna marker berdasarkan hash
                const colors = ["red", "blue", "green", "yellow", "purple", "orange"];
                return colors[Math.abs(hash) % colors.length];
            };

            // Tempatkan marker untuk setiap lokasi di map
            locations.forEach((location) => {
                const vendorColor = generateColorForVendor(location.vendor);
                
                const marker = new google.maps.Marker({
                    position: { lat: parseFloat(location.latitude), lng: parseFloat(location.longitude) },
                    map,
                    title: location.name,
                    icon: `http://maps.google.com/mapfiles/ms/icons/${vendorColor}-dot.png` // Ikon marker asli dengan variasi warna
                });

                // Tampilkan info window dengan detail lokasi
                marker.addListener("click", () => {
                    const googleMapsUrl = `https://www.google.com/maps?q=${location.latitude},${location.longitude}`;

                    let locTxt = ""
                    let vendorTxt = ""
                    
                    if (location.lokasi !== "") {
                        locTxt = `<br><strong>${location.lokasi}</strong>`;
                    }

                    if (location.vendor !== "") {
                        vendorTxt = `<br><strong>${location.vendor}</strong>`;
                    }
                    
                    infoWindow.setContent(`
                        <strong>${location.name}</strong>
                        ${locTxt}
                        ${vendorTxt}
                        <br>${location.alamat}
                        <br><strong>Keterangan: ${location.keterangan}</strong>
                        <br><a href="${googleMapsUrl}" target="_blank">Tampilkan di Google Maps</a>
                    `);
                    infoWindow.open(map, marker);
                });

                // Tambahkan marker ke array marker
                markers.push({ marker, location });
            });

            // Inisialisasi Directions Service dan Renderer untuk rute
            directionsService = new google.maps.DirectionsService();
            directionsRenderer = new google.maps.DirectionsRenderer();
            directionsRenderer.setMap(map);
        }



        // Fungsi untuk menyaring hasil pencarian
        function filterAddresses() {
            const input = document.getElementById("addressSearch").value.toLowerCase();
            const autocompleteList = document.getElementById("autocompleteList");

            // Jika input kosong, sembunyikan div autocompleteList dan keluar dari fungsi
            if (input === "") {
                autocompleteList.style.display = "none";
                return;
            }

            // Tampilkan div jika input tidak kosong
            autocompleteList.style.display = "block";
            autocompleteList.innerHTML = ""; // Kosongkan hasil setiap kali input berubah

            // Tampilkan lokasi yang cocok
            markers.forEach(({ marker, location }) => {
                if (location.name.toLowerCase().includes(input)) {
                    const suggestion = document.createElement("div");
                    suggestion.classList.add("autocomplete-suggestion");
                    suggestion.textContent = location.name;

                    // Fokus pada lokasi di map ketika diklik
                    suggestion.onclick = () => {
                        map.setCenter(marker.getPosition());
                        map.setZoom(15);
                        google.maps.event.trigger(marker, "click");
                        autocompleteList.innerHTML = ""; // Kosongkan hasil setelah memilih
                        document.getElementById("addressSearch").value = location.name; // Isi input dengan nama lokasi yang dipilih
                    };

                    autocompleteList.appendChild(suggestion);
                }
            });
        }


        function calculateRoute() {
            const startValue = document.getElementById("start").value;
            const endValue = document.getElementById("end").value;

            if (startValue && endValue && startValue !== endValue) {
                const [startLat, startLng] = startValue.split(',');
                const [endLat, endLng] = endValue.split(',');

                const startPoint = new google.maps.LatLng(parseFloat(startLat), parseFloat(startLng));
                const endPoint = new google.maps.LatLng(parseFloat(endLat), parseFloat(endLng));

                const request = {
                    origin: startPoint,
                    destination: endPoint,
                    travelMode: google.maps.TravelMode.DRIVING,
                };

                // Hitung rute menggunakan Directions Service
                directionsService.route(request, (result, status) => {
                    if (status == google.maps.DirectionsStatus.OK) {
                        directionsRenderer.setDirections(result);

                        // Ambil jarak dan waktu tempuh dari rute
                        const route = result.routes[0];
                        const distance = route.legs[0].distance.text;
                        const duration = route.legs[0].duration.text;
                        document.getElementById("routeInfo").innerHTML = 
                            `<b>Jarak</b>: ${distance}, <b>Estimasi Waktu Tempuh</b>: ${duration}`;
                    } else {
                        alert("Rute tidak dapat ditemukan.");
                    }
                });
            } else {
                alert("Pilih titik awal dan akhir yang berbeda.");
            }
        }

        function showRoute() {
            const startValue = document.getElementById("start").value;
            const endValue = document.getElementById("end").value;

            if (startValue && endValue && startValue !== endValue) {
                const [startLat, startLng] = startValue.split(',');
                const [endLat, endLng] = endValue.split(',');

                // Membangun URL untuk Google Maps
                const googleMapsUrl = `https://www.google.com/maps/dir/?api=1&origin=${startLat},${startLng}&destination=${endLat},${endLng}&travelmode=driving`;

                // Arahkan pengguna ke URL Google Maps
                window.open(googleMapsUrl, '_blank');
            } else {
                alert("Pilih titik awal dan akhir yang berbeda.");
            }
        }
    </script>
</body>
</html>
