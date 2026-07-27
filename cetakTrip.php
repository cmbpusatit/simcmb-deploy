<?php
require_once("include/common.php");
require_once("include/mainconfig.php");
require_once("include/db_functions.php");

session_start();

$p_tahun = $_GET['p_tahun'] ?? date('Y');
$p_bulan = $_GET['p_bulan'] ?? date('m');
$p_vendor = $_GET['p_vendor'] ?? 'All';
$p_type = $_GET['p_type'] ?? 'team';
$p_view = $_GET['p_view'] ?? null;

$kalender = CAL_GREGORIAN;
$hari = cal_days_in_month($kalender, $p_bulan, $p_tahun);

//manage session
$tool_pass = $_SESSION['s_pass'];
$isValid = 0;
if (!empty($tool_pass)) {
    $isValid = 1;
}

//judul
if ($p_type == 'team') {
    $judul = 'Trip Tim CR';
} elseif ($p_type == 'total') {
    $judul = 'Trip Pengisian';
} else {
    $judul = 'Trip Return';
}

$judul = strtoupper($judul);
?>
<html>

<head>
    <title>Cetak Trip Pengisian</title>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
    <link rel="stylesheet" href="css/report/s_style.css" type="text/css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <style>
        /* Hide the close button (X) */
        .modal-header .close {
            display: none;
        }
    </style>
</head>

<body>
    <?php
    if ($isValid == 1) {
        ?>
        <h4>REKAP <span class="judulHdr"><?php echo $judul ?></span> HARIAN BY SIM <span
                id="judulBulan"><?php echo getBulanSingkat($p_bulan) . ' ' . $p_tahun ?></span></h4>
        <br>
        <form id="form-1" onsubmit="handleSubmit(event)">
            <input type="hidden" name="p_hari" value="<?php echo $hari ?>" />
            <table>
                <tr>
                    <td>Tipe Data</td>
                    <td colspan="4">
                        <select name="p_type">
                            <option value="team" <?php echo ($p_type == 'team' ? 'selected' : '') ?>>Jumlah Team</option>
                            <option value="total" <?php echo ($p_type == 'total' ? 'selected' : '') ?>>Jumlah Pengisian
                            </option>
                            <option value="nominal" <?php echo ($p_type == 'nominal' ? 'selected' : '') ?>>Nominal Pengisian
                            </option>
                            <option value="return" <?php echo ($p_type == 'return' ? 'selected' : '') ?>>Jumlah Return</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Vendor</td>
                    <td colspan="4">
                        <select name="p_vendor">
                            <option value="all" <?php ($p_vendor == 'all' ? 'selected' : '') ?>>All</option>
                            <?php
                            $q = "select 
                                    nama_cabang,
                                    db_cabang,
                                    vendor 
                                from 
                                    database_cabang_2021_v 
                                where 
                                    db_cabang like 'cmb%'
                                order by 
                                    nama_cabang 
                                asc";
                            $sql = mysqli_query($koneksi, $q);
                            while ($row = mysqli_fetch_array($sql)) {
                                ?>
                                <option value="<?php echo $row['vendor'] ?>" <?php echo ($p_vendor == $row['vendor'] ? 'selected' : '') ?>><?php echo $row['nama_cabang'] ?></option>
                                <?php
                            }
                            ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Bulan</td>
                    <td colspan="4">
                        <select name="p_bulan">
                            <?php
                            $q = "SELECT 
                                kode,
                                nama
                                FROM 
                                adm_system
                                WHERE 
                                kategori = 'BULAN'
                                ORDER BY 
                                kode asc";
                            $sql = mysqli_query($koneksi, $q);
                            while ($row = mysqli_fetch_array($sql)) {
                                ?>
                                <option value="<?php echo $row['kode'] ?>" <?php echo ($p_bulan == $row['kode'] ? 'selected' : '') ?>><?php echo $row['nama'] ?></option>
                                <?php
                            }
                            ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Tahun</td>
                    <td colspan="4">
                        <select name="p_tahun">
                            <?php
                            for ($i = ($p_tahun - 2); $i <= $p_tahun; $i++) {
                                ?>
                                <option value="<?php echo $i ?>" <?php echo ($p_tahun == $i ? 'selected' : '') ?>><?php echo $i ?>
                                </option>
                                <?php
                            }
                            ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>
                        <input type="submit" name="p_view" value="VIEW" />
                    </td>
                    <td>
                        <a href="cetakTripXls.php?p_tahun=<?php echo $p_tahun ?>&p_bulan=<?php echo $p_bulan ?>&p_vendor=<?php echo $p_vendor ?>&p_type=<?php echo $p_type ?>"
                            target="_blank" id="ctkBtn"><button type="button">Cetak Xls</button></a>
                    </td>
                    <td>
                        <a href="cetakTrip.php"><button type="button">Reload</button></a>
                    </td>
                    <td>
                        <a href="javascript:void(0)" onclick="close_menu()"><button type="button">Keluar Sesi</button></a>
                    </td>
                </tr>
            </table>
        </form>
        <br>
        <p id="body_tb_1_2" style="display: none;"><b>Sedang memuat data...</b></p>
        <br>
        <table id="tb_1" style="border-collapse: collapse;width:100%" border="1" cellspacing="0" cellpadding="2">
            <thead>
                <tr bgcolor="#c0c0c0" style="text-align: center;font-weight:bold; font-size: 14px;">
                    <td rowspan="2" style="width:5%">NO.</td>
                    <td rowspan="2">CABANG</td>
                    <td colspan="<?php echo $hari ?>"><span class="judulHdr"><?php echo $judul ?></span></td>
                    <td rowspan="2">GRAND TOTAL</td>
                </tr>
                <tr bgcolor="#c0c0c0" style="text-align: center;font-weight:bold; font-size: 14px;">
                    <?php
                    for ($i = 1; $i <= $hari; $i++):
                        ?>
                        <td><?php echo $i ?></td>
                        <?php
                    endfor;
                    ?>
                </tr>
            </thead>
            <tbody id="body_tb_1">
                <tr onmouseenter="hoverEnter(this)" onmouseleave="hoverLeave(this)">
                    <td colspan="<?php echo ($hari + 3) ?>" style="text-align: center;font-weight:bold" id="kosongTxt">.: Klik
                        tombol "VIEW" untuk menampilkan data :.</td>
                </tr>
            </tbody>
        </table>
        <?php
    }
    ?>
    <!-- Modal -->
    <div class="modal fade" id="promptModal" tabindex="-1" role="dialog" aria-labelledby="promptModalLabel"
        aria-hidden="true" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="promptModalLabel">Enter tool password</h5>
                </div>
                <div class="modal-body">
                    <p>Please enter tool password:</p>
                    <input type="text" id="p_password" class="form-control" placeholder="Enter tool password"
                        autocomplete="off">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" id="submitBtn" disabled>Submit</button>
                </div>
            </div>
        </div>
    </div>
    <script>
        function hoverEnter(xthis) {
            // Ubah background color menjadi kuning saat mouse masuk
            xthis.style.backgroundColor = 'yellow';
            xthis.style.fontWeight = 'bold';
        }

        function hoverLeave(xthis) {
            // Kembalikan background color ke default saat mouse keluar
            xthis.style.backgroundColor = '';
            xthis.style.fontWeight = '';
        }
    </script>
    <script>

        let isValid = <?php echo $isValid ?>;

        if (isValid == 0) {
            $("#promptModal").modal('show');
        }

        // Aktifkan tombol submit hanya jika ada input
        $("#p_password").on('input', function () {
            var p_password = $(this).val();
            if (p_password) {
                $("#submitBtn").prop('disabled', false);
            } else {
                $("#submitBtn").prop('disabled', true);
            }
        });

        function submitInput() {
            var p_password = $("#p_password").val();
            if (p_password) {

                $.ajax({
                    url: 'getPassword.php',
                    type: 'POST',
                    dataType: 'json',
                    data: { p_pass: p_password },
                    success: function (response) {
                        if (!response.status) {
                            alert('Password tidak sesuai...');
                        }
                        window.location.reload();
                    },
                    error: function (xhr, status, error) {
                        alert("An error occurred:" + error);
                        window.location.reload();
                    }
                });
            }
        }

        checkValidPass()
        function checkValidPass() {
            var p_password = '<?php echo $tool_pass ?>';
            if (p_password) {

                $.ajax({
                    url: 'getPassword.php',
                    type: 'POST',
                    dataType: 'json',
                    data: { p_pass: p_password },
                    success: function (response) {
                        if (!response.status) {
                            alert('Password tidak sesuai...');
                            window.location.reload();
                        }
                    },
                    error: function (xhr, status, error) {
                        alert("An error occurred:" + error);
                    }
                });
            }
        }

        function close_menu() {
            var p_password = '<?php echo $tool_pass ?>';
            if (p_password) {

                $.ajax({
                    url: 'closeTrip.php',
                    type: 'POST',
                    dataType: 'json',
                    data: { p_pass: p_password },
                    success: function (response) {
                        window.location.reload();
                    },
                    error: function (xhr, status, error) {
                        alert("An error occurred:" + error);
                    }
                });
            }
        }

        // Handle tombol submit
        $("#submitBtn").click(function () {
            submitInput()
        });

        // Handle tekan tombol Enter di input field
        $("#p_password").keydown(function (event) {
            if (event.key === "Enter") {
                event.preventDefault(); // Mencegah form submit default
                submitInput();
            }
        });

        // Mencegah modal ditutup jika input kosong
        $('#promptModal').on('hide.bs.modal', function (e) {
            var p_password = $("#p_password").val();
            if (!p_password) {
                e.preventDefault();
                alert("You must enter tool password before closing.");
            }
        });

        function handleSubmit(event) {
            event.preventDefault(); // Mencegah form dari pengiriman otomatis

            var tbodyLoading = document.getElementById("body_tb_1_2");
            var tbodyContent = document.getElementById("body_tb_1");

            //saat loading tampilkan kosong text dulu
            tbodyContent.innerHTML = '<tr onmouseenter="hoverEnter(this)" onmouseleave="hoverLeave(this)"><td colspan="<?php echo ($hari + 3) ?>" style="text-align: center;font-weight:bold" id="kosongTxt"></td></tr>';

            var kosongTxt = document.getElementById("kosongTxt");
            var link = document.getElementById('ctkBtn');
            var judulBulan = document.getElementById('judulBulan');
            var judulHdr = $('.judulHdr');

            // Tampilkan pesan loading
            // tbodyLoading.style.display = "";

            //tampilkan di body juga
            kosongTxt.innerHTML = 'Sedang memuat data...';

            // Mengirim data form ke server
            var xhr = new XMLHttpRequest();
            xhr.open("POST", "contentTrip.php", true); // Ganti dengan URL endpoint server Anda
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

            xhr.onload = function () {
                if (xhr.status >= 200 && xhr.status < 300) {
                    // Jika permintaan berhasil
                    var response = JSON.parse(xhr.responseText);

                    // Update dengan data dari server
                    tbodyContent.innerHTML = response.html;
                    link.href = response.cetak_url;
                    judulBulan.innerText = response.judulBulan;
                    judulHdr.text(response.judulHdr)

                    // Sembunyikan pesan loading dan tampilkan konten
                    tbodyLoading.style.display = "none";
                } else {
                    console.error("Error:", xhr.statusText);
                }
            };

            xhr.onerror = function () {
                console.error("Request failed");
            };

            // Menyiapkan data form untuk dikirim
            var formData = new FormData(document.getElementById("form-1"));
            var queryString = new URLSearchParams(formData).toString();
            xhr.send(queryString);
        }
    </script>
</body>

</html>