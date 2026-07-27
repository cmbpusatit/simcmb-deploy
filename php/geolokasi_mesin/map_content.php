<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/theme.php");
require_once("../../include/sessioninfo.php");

$p_id = "";
if (isset($_REQUEST["p_id"]))
    $p_id = $_REQUEST["p_id"];

$p_name = "";
if (isset($_REQUEST["p_name"]))
    $p_name = $_REQUEST["p_name"];

$p_vendor = "ALL";
if (isset($_REQUEST["p_vendor"]))
    $p_vendor = $_REQUEST["p_vendor"];

$sql = "SELECT
    distinct
    id,
    name,
    lokasi,
    alamat,
    latitude,
    longitude,
    keterangan,
    vendor
FROM
    tMapContent
WHERE
    (latitude is not null and longitude is not null)";

if($p_vendor != '' && $p_vendor != 'ALL')
{
    $sql.=" and vendor = '$p_vendor'";
}

$result = $koneksi->query($sql);

$locations = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $locations[] = $row;
    }
}

$firstLat   = $locations[0]['latitude'];
$firstLong  = $locations[0]['longitude'];
$koneksi->close();
?>
<html>

<head>
    <title>Map Content</title>
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyChYzU3olED4yJKuMBuNvzDkngl0uihjmw" async defer></script>
    <!-- CSS Select2 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- JS Select2 -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

    <link rel="stylesheet" type="text/css" href="../style/style.css">

    <style>
        #map {
            height: 500px;
            width: 100%;
        }

        .autocomplete-suggestions {
            border: 1px solid #fff;
            max-height: 150px;
            overflow-y: auto;
            background: #fff;
            position: absolute;
            width: 250px;
            z-index: 1000;
        }

        .autocomplete-suggestion {
            padding: 10px;
            cursor: pointer;
        }

        .autocomplete-suggestion:hover {
            background-color: #f0f0f0;
        }

        .select2 {
            width: 100% !important
        }
    </style>
</head>

<body onload="initMap()">
    <table width="100%" border="0" height="100%">
        <tr>
            <td align="center" valign="top">
                <table border="0" width="100%">
                    <!-- TABLE TITLE -->
                    <tr>
                        <td width="50%" align="left" valign="top">
                            <table>
                                <tr id="legends">
                                </tr>
                            </table>
                        </td>
                        <td width="50%" align="right" valign="top">
                            <div align="right">
                                <font size="4" face="Verdana, Arial, Helvetica, sans-serif"
                                    style="background-color:#133959">&nbsp;</font>&nbsp;<font size="4"
                                    face="Verdana, Arial, Helvetica, sans-serif" color="Gray">Maps</font>
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td align="left" valign="top">
                            <br>
                            <em><a href="javascript:void(0)">Last updated: <?php echo GetValue("crontabLog", "created_date", "jenis = 'MAP_CONTENT_FINAL'")?></a></em>
                        </td>
                        <td align="right" valign="top"><a href="javascript:void(0)">
                                <font size="1" color="#000000"><b>Geolokasi Mesin</b></font>
                            </a>&nbsp>&nbsp <font size="1" color="#000000"><b>Maps</b></font>
                        </td>
                    </tr>

                </table>
                <table border="0" cellpadding="0" cellspacing="0" width="100%" align="center">
                    <!-- TABLE LINK -->
                    <tr>
                        <td align="right">
                            <a href="map_content.php?dt=<?php echo date('YmdHis')?>"><img src="../images/ico/refresh.png" border="0"/>&nbsp;Refresh</a>&nbsp;&nbsp;
                            <!-- <a href="javascript:void(0)"><img src="../images/ico/base.gif" style="width: 16px;height: 16px;" border="0"/>&nbsp;Main Menu</a> -->
                        </td>
                    </tr>
                </table>
                <table border="0" width="100%">
                    <tr>
                        <td width="20%">
                            Titik Awal<br>
                            <select id="start">
                                <option value="">Pilih titik awal</option>
                                <?php foreach ($locations as $location) : ?>
                                    <option value="<?php echo $location['latitude'] . ',' . $location['longitude']; ?>">
                                        <?php echo $location['name']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                        <td width="20%">
                            Titik Akhir<br>
                            <select id="end">
                                <option value="">Pilih titik akhir</option>
                                <?php foreach ($locations as $location) : ?>
                                    <option value="<?php echo $location['latitude'] . ',' . $location['longitude']; ?>">
                                        <?php echo $location['name']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                        <!-- <td width="20%">
                            Kendaraan<br>
                            <select id="vehicle">
                                <option value="DRIVING">Mobil</option>
                                <option value="TWO_WHEELER">Motor</option>
                            </select>
                        </td> -->
                        <td>
                            <input type="hidden" id="vehicle" value="DRIVING"/>
                            &nbsp;
                            <br>
                            <button onclick="calculateRoute()" class="but" style="cursor: pointer !important;"><img src="../images/ico/ujian.png" border="0"/>&nbsp;Hitung Jarak</button>
                            <button onclick="showRoute()" class="but" style="cursor: pointer !important;"><img src="../images/ico/lihat.png" border="0"/>&nbsp;Lihat Rute Di Google Maps</button>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="4">
                            <p id="routeInfo" style="font-size: 18px;"></p>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="4">
                            <input type="hidden" name="machineSearch" id="machineSearch" value="<?=$p_name?>" />
                            <div id="map"></div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
    <script>
        let map, infoWindow;
        let markers = [];

        function main_menu(){
            document.location.href="geolokasi_mesin_report_view.php";
        }

        function initMap() 
        {
            const centerCoords = { lat: <?=$firstLat?>, lng: <?=$firstLong?> };

            // Inisialisasi Google Maps
            map = new google.maps.Map(document.getElementById("map"), {
                center: centerCoords,
                zoom: 12,
                fullscreenControl: true
            });

            // Inisialisasi Info Window
            infoWindow = new google.maps.InfoWindow();

            // Daftar warna yang didukung oleh URL ikon marker Google Maps
            const googleMarkerColors = ["red", "blue", "green", "yellow", "purple", "orange", "pink"];

            // Fungsi untuk menghasilkan warna vendor dari daftar warna yang didukung oleh Google Maps
            const generateColorForVendor = (vendor) => {
                let hash = 0;
                for (let i = 0; i < vendor.length; i++) {
                    hash = vendor.charCodeAt(i) + ((hash << 5) - hash);
                }
                // Pilih warna dari daftar googleMarkerColors berdasarkan hash
                return googleMarkerColors[Math.abs(hash) % googleMarkerColors.length];
            };

            let p_vendor = "<?php echo $p_vendor?>";

            $.ajax({
                url: 'getLocations.php', // Ganti dengan URL endpoint Anda
                method: 'GET',
                dataType: 'json',
                data: {p_vendor:p_vendor},
                success: function(locations) {
                    // Tempatkan marker untuk setiap lokasi di map
                    let iconVendor = [];  // array untuk menyimpan ikon vendor
                    const legends = document.getElementById("legends");  // elemen div untuk menampilkan ikon vendor
                    const addedVendors = new Set();  
                    locations.forEach((location) => {
                        const vendorColor = generateColorForVendor(location.vendor);
                        const iconUrl = `https://maps.google.com/mapfiles/ms/icons/${vendorColor}-dot.png`;

                        // Hanya tambahkan ke legends jika vendor belum ada di Set
                        if (!addedVendors.has(location.vendor)) {
                            iconVendor.push({ vendor: location.vendor, icon: iconUrl });
                            addedVendors.add(location.vendor);

                            // Tambahkan ikon vendor ke td legends
                            legends.innerHTML += `
                                <td class="legend-item">
                                    <img src="${iconUrl}" alt="${location.vendor} icon" style="width: 20px; height: 20px;">
                                    <span>${location.vendor}</span>
                                </td>
                            `;
                        }

                        const marker = new google.maps.Marker({
                            position: { lat: parseFloat(location.latitude), lng: parseFloat(location.longitude) },
                            map,
                            title: location.name,
                            icon: iconUrl // Ikon marker asli dengan variasi warna
                        });

                        // Tampilkan info window dengan detail lokasi
                        marker.addListener("click", () => {
                            const googleMapsUrl = `https://www.google.com/maps?q=${location.latitude},${location.longitude}`;

                            let locTxt = ""
                            let vendorTxt = ""

                            if (location.lokasi !== "" && location.lokasi !== "Kantor Pusat") {
                                locTxt = `<br><strong>${location.lokasi}</strong>`;
                            }

                            if (location.vendor !== "" && location.vendor !== "Kantor Pusat") {
                                vendorTxt = `<br><strong>${location.vendor}</strong>`;
                            }

                            infoWindow.setContent(`
                                <strong>${location.name}</strong>
                                ${locTxt}
                                ${vendorTxt}
                                <br>${location.alamat}
                                <br><strong>Keterangan: ${location.keterangan}</strong>
                                <br><a href="${googleMapsUrl}" target="_blank" style="color:blue;font-weight:400">Tampilkan di Google Maps</a>
                            `);
                            infoWindow.open(map, marker);
                        });

                        // Tambahkan marker ke array marker
                        markers.push({ marker, location });

                        toMachine()
                    });
                },
                error: function(error) {
                    console.error("Error fetching locations: ", error);
                }
            });

            // Inisialisasi Directions Service dan Renderer untuk rute
            directionsService = new google.maps.DirectionsService();
            directionsRenderer = new google.maps.DirectionsRenderer();
            directionsRenderer.setMap(map);
        }

        function toMachine() {

            const mesin = document.getElementById("machineSearch").value.toLowerCase();

            if (markers.length === 0 || !mesin) {
                return;
            }

            const foundMarker = markers.find(({ location }) => location.name.toLowerCase() === mesin);

            if (foundMarker) {
                const { marker } = foundMarker;
                map.setCenter(marker.getPosition());
                map.setZoom(15);
                google.maps.event.trigger(marker, "click");
            } else {
                console.warn("Location not found:", mesin); // Log jika lokasi tidak ditemukan
            }
        }

        function calculateRoute() {
            const startValue = document.getElementById("start").value;
            const endValue = document.getElementById("end").value;
            const vehicleType = document.getElementById("vehicle").value; // Ambil pilihan kendaraan

            if (startValue && endValue && startValue !== endValue) {
                const [startLat, startLng] = startValue.split(',');
                const [endLat, endLng] = endValue.split(',');

                const startPoint = new google.maps.LatLng(parseFloat(startLat), parseFloat(startLng));
                const endPoint = new google.maps.LatLng(parseFloat(endLat), parseFloat(endLng));

                const request = {
                    origin: startPoint,
                    destination: endPoint,
                    travelMode: google.maps.TravelMode[vehicleType], // Gunakan pilihan kendaraan dari dropdown
                };

                // Hitung rute menggunakan Directions Service
                directionsService.route(request, (result, status) => {
                    if (status == google.maps.DirectionsStatus.OK) {
                        directionsRenderer.setDirections(result);

                        // Ambil jarak dan waktu tempuh dari rute
                        const route = result.routes[0];

                        console.log(route.legs[0])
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


        function showRoute() 
        {
            const startValue = document.getElementById("start").value;
            const endValue = document.getElementById("end").value;
            const vehicleType = document.getElementById("vehicle").value; 

            if (startValue && endValue && startValue !== endValue) {
                const [startLat, startLng] = startValue.split(',');
                const [endLat, endLng] = endValue.split(',');
                const t = new Date().getTime();

                // Membangun URL untuk Google Maps
                const googleMapsUrl = `https://www.google.com/maps/dir/?api=1&origin=${startLat},${startLng}&destination=${endLat},${endLng}&travelmode=${vehicleType}&t=${t}`;

                // Arahkan pengguna ke URL Google Maps
                window.open(googleMapsUrl, '_blank');
            } else {
                alert("Pilih titik awal dan akhir yang berbeda.");
            }
        }
    </script>
    <script>
        $(document).ready(function() {
            $('#start').select2();
            $('#end').select2();
            // $('#vehicle').select2();
        });
    </script>
</body>

</html>