<?php
// Set default start date to first day of current month
$f_tgl_awal = date('Y-m-01');
if (isset($_REQUEST['f_tgl_awal']))
    $f_tgl_awal = $_REQUEST['f_tgl_awal'];

// Set default end date to today
$f_tgl_akhir = date('Y-m-d');
if (isset($_REQUEST['f_tgl_akhir']))
    $f_tgl_akhir = $_REQUEST['f_tgl_akhir'];

$f_jenis = 'All';
if (isset($_REQUEST['f_jenis']))
    $f_jenis = $_REQUEST['f_jenis'];

$f_kode_vendor = 'All';
if (isset($_REQUEST['f_kode_vendor']))
    $f_kode_vendor = $_REQUEST['f_kode_vendor'];

?>
<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="pragma" content="no-cache">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Trip CIT</title>

    <?php include('trip_cit_css.php'); ?>
    
</head>

<body>

    <!-- dialog input -->
    <div id="dialog-input" title="Input Detail Data" style="display:none;">
        <form id="popupForm3" name="popupForm3" method="post" enctype="multipart/form-data">
            <input type="hidden" name="p_id3" id="p_id3" value="">
            <table border="0" width="100%" cellpadding="2" cellspacing="2" align="center">
                <tr>
                    <td style="width: 50%;">
                        <table width="100%" cellpadding="2" cellspacing="2" align="center">
                            <tr bgcolor="#C0C0C0">
                                <td colspan="3" align="center"><h4>Valuta Asing</h4></td>
                            </tr>
                            <tr>
                                <td colspan="3">
                                   <table id="content_valas" width="100%">
                                <?php
                                    $content = '<tr>';
                                        $content .= '<th>Kode Valuta</th>';
                                        $content .= '<th style="display:none">Denom</th>';
                                        $content .= '<th>Jumlah (dalam ribuan)</th>';  // Added clarification
                                    $content .= '</tr>';
                                    echo $content;
                                ?>
                                <tr>
                                    <td align="center">
                                        <select name="p_valuta_kode3[]" id="p_valuta_kode3" class="chosen-select" size="30"
                                            onKeyPress="return focusNext('p_denom3', event)" onFocus="panggil('p_valuta_kode3')"
                                            required="" onchange="load_denom()"></select>
                                    </td>
                                    <td align="center" style="display:none">
                                        <input type="text" name="p_denom3[]" id="p_denom3" value="1#*#1" required>
                                    </td>
                                    <td align="center">
                                        <!-- Visible field with formatted display -->
                                        <input type="text" name="p_total_lembar3_display[]" class="thousand-separator" value="" 
                                            maxlength="15" size="30" autocomplete="off" required
                                            onKeyPress="return focusNext('p_submit3', event)" 
                                            onFocus="panggil('p_total_lembar3_fix_0')">
                                        
                                        <!-- Hidden field that will actually be submitted -->
                                        <input type="hidden" name="p_total_lembar3_fix[]" value="">
                                        
                                        <div style="font-size:11px; color:#666; margin-top:3px;">
                                        </div>
                                    </td>
                                </tr>
                            </table>

                            <script>
                            // Format number with dot thousand separators (Indonesian format)
                            function formatNumberWithDots(input) {
                                // Get cursor position
                                const cursorPos = input.selectionStart;
                                const origValue = input.value;
                                
                                // Remove all formatting
                                let rawValue = origValue.replace(/[^\d]/g, '');
                                
                                // Store raw value in hidden field (260000)
                                const hiddenField = input.nextElementSibling;
                                hiddenField.value = rawValue;
                                
                                // Only format if there's a value
                                if (rawValue.length > 0) {
                                    // Add thousand separators (260.000)
                                    rawValue = parseInt(rawValue, 10).toString();
                                    const formattedValue = rawValue.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                                    input.value = formattedValue;
                                    
                                    // Adjust cursor position
                                    const newPos = cursorPos + (formattedValue.length - origValue.length);
                                    input.setSelectionRange(newPos, newPos);
                                } else {
                                    input.value = '';
                                }
                            }

                            // Initialize when DOM is ready
                            document.addEventListener('DOMContentLoaded', function() {
                                const numberInputs = document.querySelectorAll('.thousand-separator');
                                
                                numberInputs.forEach(input => {
                                    // Format as user types
                                    input.addEventListener('input', function() {
                                        formatNumberWithDots(this);
                                    });
                                    
                                    // Restrict to numbers only
                                    input.addEventListener('keydown', function(e) {
                                        // Allow navigation and control keys
                                        if ([8,9,13,27,37,38,39,40,46].includes(e.keyCode) || 
                                            (e.ctrlKey && [65,67,86,88].includes(e.keyCode))) {
                                            return;
                                        }
                                        // Prevent non-numeric input
                                        if ((e.shiftKey || (e.keyCode < 48 || e.keyCode > 57)) && 
                                            (e.keyCode < 96 || e.keyCode > 105)) {
                                            e.preventDefault();
                                        }
                                    });
                                    
                                    // Format any existing value on page load
                                    if (input.value) {
                                        formatNumberWithDots(input);
                                    }
                                });
                            });

                            // Convert to raw values before form submission
                            document.querySelector('form').addEventListener('submit', function() {
                                // Hidden fields already contain raw values (260000)
                                // No additional processing needed
                                return true;
                            });
                            </script>

                                </td>
                            </tr>
                            <tr bgcolor="#C0C0C0">
                                <td colspan="3" align="center"><h4>Valuta IDR</h4></td>
                            </tr>
                            <tr>
                                <td colspan="3" id="content_valuta_idr">
                                </td>
                            </tr>
                            <tr>
                                <td colspan="3" align="center">
                                    <br>
                                    <input type="button" name="p_submit3" id="p_submit3" value="S I M P A N" onclick="submit_detail()" />
                                    <input type="button" id="p_add_field3" value="Tambah Field Valas" onclick="add_valas()" />
                                    <input type="button" id="p_remove_field3" value="Hapus Field Valas" onclick="remove_valas()" style="display: none;" />
                                    <input type="button" id="p_close3" value="Tutup" onclick="$('#dialog-input').dialog('close');" />
                                </td>
                            </tr>
                        </table>
                    </td>
                    <td style="width: 50%;">
                        <table width="100%" cellpadding="2" cellspacing="2" align="center">
                                 <!-- Header Information Grid -->
                                <tr>
                                    <td>
                                        <table id="grid5"></table>
                                    </td>
                                </tr>
                            <tr bgcolor="#C0C0C0">
                                <td align="center"><h4>Angkutan</h4></td>
                            </tr>
                            <tr>
                                <td>
                                    <input type="text" id="searchBox3" placeholder="Search..."
                                                style="margin-bottom: 10px; padding: 5px; width: 200px;">
                                    <table id="grid3" class="main-table3"></table>
                                    <div id="pager3"></div>
                                    <br>
                                    <input type="text" id="searchBox4" placeholder="Search..."
                                                style="margin-bottom: 10px; padding: 5px; width: 200px;">
                                    <table id="grid4" class="main-table4"></table>
                                    <div id="pager4"></div>
                                    <br>
                                    <h4>*) Total nominal (Rp.) valuta asing adalah (Total lembar * (Kurs Tengah pada saat tanggal OR))</h4>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </form>
    </div>
    
    <!-- dialog view -->
    <div id="dialog-view" title="Detail Data" style="display:none;">
        <table border="0" width="100%" cellpadding="2" cellspacing="2" align="center">
            <tr>
                <td><strong>Tanggal</strong></td>
                <td width="2%">:</td>
                <td><span id="v_tanggal"></span></td>
                <td><strong>Nomor OR</strong></td>
                <td width="2%">:</td>
                <td><span id="v_nomor_or"></span></td>
            </tr>
            <tr>
                <td><strong>Jenis</strong></td>
                <td width="2%">:</td>
                <td><span id="v_jenis"></span></td>
                <td><strong>Kode Vendor</strong></td>
                <td width="2%">:</td>
                <td><span id="v_kode_vendor"></span></td>
            </tr>
            <tr>
                <td><strong>Nasabah</strong></td>
                <td width="2%">:</td>
                <td><span id="v_nasabah"></span></td>
                <td><strong>Tujuan</strong></td>
                <td width="2%">:</td>
                <td><span id="v_tujuan"></span></td>
            </tr>
            <tr>
                <td><strong>Petugas</strong></td>
                <td width="2%">:</td>
                <td><span id="v_petugas"></span></td>
                <td><strong>Pengawal</strong></td>
                <td width="2%">:</td>
                <td><span id="v_pengawal"></span></td>
            </tr>
            <tr>
                <td><strong>Driver</strong></td>
                <td width="2%">:</td>
                <td><span id="v_driver"></span></td>
                <td><strong>Kendaraan</strong></td>
                <td width="2%">:</td>
                <td><span id="v_kendaraan"></span></td>
            </tr>
            <tr>
                <td><strong>Keterangan</strong></td>
                <td width="2%">:</td>
                <td><span id="v_keterangan"></span></td>
                <td><strong>Tgl. Kurs</strong></td>
                <td width="2%">:</td>
                <td><span id="v_tanggal_kurs"></span></td>
            </tr>
           <tr>
                <td><strong>Ditagihkan ke</strong></td>
                <td width="2%">:</td>
                <td colspan="4"><span id="v_tagih_ke">-</span></td>
            </tr>
            <input type="hidden" id="p_tagih_ke" name="p_tagih_ke">
            <tr>
                <td><strong>Created By</strong></td>
                <td width="2%">:</td>
                <td><span id="v_created_by"></span></td>
                <td><strong>Created At</strong></td>
                <td width="2%">:</td>
                <td><span id="v_created_at"></span></td>
            </tr>
            <tr>
                <td><strong>Updated By</strong></td>
                <td width="2%">:</td>
                <td><span id="v_updated_by"></span></td>
                <td><strong>Updated At</strong></td>
                <td width="2%">:</td>
                <td><span id="v_updated_at"></span></td>
            </tr>
            <tr>
                <td colspan="6"><hr></td>
            </tr>
            <tr>
                <td colspan="6" align="center"><h4>Angkutan</h4></td>
            </tr>
            <tr>
                <td colspan="6">
                    <input type="text" id="searchBox2" placeholder="Search..."
                                style="margin-bottom: 10px; padding: 5px; width: 200px;">
                    <table id="grid2" class="main-table2"></table>
                    <div id="pager2"></div>
                </td>
            </tr>
            <tr>
                <td colspan="6"><hr></td>
            </tr>
            <tr>
                <td colspan="6" align="center"><h4>Valuta Asing</h4></td>
            </tr>
            <tr>
                <td colspan="6">
                    <table id="grid6" class="main-table6"></table>
                    <div id="pager6"></div>
                </td>
            </tr>
        </table>
    </div>

    <!-- dialog form -->
    <div id="dialog-form" title="Form Input" style="display:none;">
        <form id="popupForm" name="popupForm" method="post" enctype="multipart/form-data">
            <table border="0" width="100%" cellpadding="2" cellspacing="2" align="center">
                <!-- TABLE CONTENT -->
                <input type="hidden" name="p_id" id="p_id" value="">
                <input type="hidden" name="p_nomor_or_old" id="p_nomor_or_old" value="">
                <tr>
                    <td><strong>Jenis</strong></td>
                    <td width="30%">
                        <select name="p_jenis" id="p_jenis" class="chosen-select" size="30"
                            onKeyPress="return focusNext('p_kode_vendor', event)" onFocus="panggil('p_jenis')"
                            required="" onchange="load_detail()"></select>
                    </td>
                    <td><strong>Kode Vendor</strong></td>
                    <td width="30%">
                        <select name="p_kode_vendor" id="p_kode_vendor" class="chosen-select" size="30"
                            onKeyPress="return focusNext('p_nasabah', event)" onFocus="panggil('p_kode_vendor')"
                            required="" onchange="load_detail()"></select>
                    </td>
                </tr>
                <tr>
                    <td><strong>Nasabah</strong></td>
                    <td width="30%">
                        <select name="p_nasabah" id="p_nasabah" class="chosen-select" size="30"
                            onKeyPress="return focusNext('p_tujuan', event)" onFocus="panggil('p_nasabah')"
                            required=""></select>
                    </td>
                    <td><strong>Tujuan</strong></td>
                    <td width="30%">
                        <select name="p_tujuan" id="p_tujuan" class="chosen-select" size="30"
                            onKeyPress="return focusNext('p_petugas', event)" onFocus="panggil('p_tujuan')"
                            required=""></select>
                    </td>
                </tr>
                <tr>
                    <td><strong>Tanggal</strong></td>
                    <td width="30%">
                        <input type="date" name="p_tanggal" id="p_tanggal" value="<?=date('Y-m-d')?>" maxlength="100" size="30"
                            onKeyPress="return focusNext('p_nomor_or', event)" onFocus="panggil('p_tanggal')"
                            autocomplete="off" required="">
                    </td>
                    &nbsp;
                    <td><strong>Nomor OR</strong></td>
                    <td width="30%">
                        <input type="text" name="p_nomor_or" id="p_nomor_or" value="" maxlength="100" size="30"
                            onKeyPress="return focusNext('p_jenis', event)" onFocus="panggil('p_nomor_or')"
                            autocomplete="off" required="">
                    </td>
                </tr>
                <tr>
                    <td><strong>Petugas</strong></td>
                    <td width="30%">
                        <select name="p_petugas" id="p_petugas" class="chosen-select" size="30"
                            onKeyPress="return focusNext('p_pengawal', event)" onFocus="panggil('p_petugas')"
                            required=""></select>
                    </td>
                    <td><strong>Pengawal</strong></td>
                    <td width="30%">
                        <input type="text" name="p_pengawal" id="p_pengawal" value="" maxlength="100" size="30"
                                onKeyPress="return focusNext('p_driver', event)" onFocus="panggil('p_pengawal')"
                                autocomplete="off" required="">
                    </td>
                </tr>
                <tr>
                    <td><strong>Driver</strong></td>
                    <td width="30%">
                        <select name="p_driver" id="p_driver" class="chosen-select" size="30"
                            onKeyPress="return focusNext('p_kendaraan_nama', event)" onFocus="panggil('p_driver')"
                            required=""></select>
                    </td>
                    <td><strong>Nama Kendaraan</strong></td>
                    <td width="30%">
                        <input type="text" name="p_kendaraan_nama" id="p_kendaraan_nama" value="Grand-Max" maxlength="100" size="30"
                            onKeyPress="return focusNext('p_kendaraan_nopol', event)" onFocus="panggil('p_kendaraan_nama')"
                            autocomplete="off" required="">
                    </td>
                </tr>
                <tr>
                    <td><strong>Nopol Kendaraan</strong></td>
                    <td width="30%">
                        <input type="text" name="p_kendaraan_nopol" id="p_kendaraan_nopol" value="" maxlength="100" size="30"
                            onKeyPress="return focusNext('p_dari', event)" onFocus="panggil('p_kendaraan_nopol')"
                            autocomplete="off" required="">
                    </td>
                    <td valign="top"><strong>Ditagihkan Ke</strong></td>
                    <td><select name="p_dari" id="p_dari" class="chosen-select" size="30"
                            onKeyPress="return focusNext('p_keterangan', event)" onFocus="panggil('p_dari')"
                            required=""></select></tr></td>
                </tr>
                <tr>
                    <td valign="top"><strong>Keterangan</strong></td>
                    <td><textarea name="p_keterangan" id="p_keterangan" rows="3" cols="40"
                            onKeyPress="return focusNext('p_keterangan', event)"
                            onFocus="panggil('p_keterangan')"></textarea></td>
                </tr>
            </table>
        </form>
    </div>

    <!-- dialog confirm -->
    <div id="dialog-confirm" title="Konfirmasi" style="display:none;">
        <p id="dialog-text">..</p>
    </div>

    <!-- dialog upload laju 1 -->
    <div id="dialog-upload-laju1" title="Upload Trip Laju 1" style="display:none;">
        <form id="uploadForm" enctype="multipart/form-data">
            <table border="0" width="100%" cellpadding="5" cellspacing="2">
                <tr>
                    <td colspan="2">
                        <p style="color: #666; font-size: 12px;">
                            Upload file Excel dengan format template Trip Laju 1.<br>
                            <a href="Template SIM CIT LAJU 1.xlsx" download>Download Template</a>
                        </p>
                    </td>
                </tr>
                <tr>
                    <td width="30%"><strong>Pilih File Excel</strong></td>
                    <td>
                        <input type="file" name="excel_file" id="excel_file" accept=".xlsx,.xls" required>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <div id="upload_progress" style="display:none; margin-top:10px;">
                            <div style="background:#f0f0f0; padding:10px; border-radius:5px;">
                                <div id="progress_text">Uploading...</div>
                                <div style="background:#ddd; height:20px; border-radius:3px; margin-top:5px;">
                                    <div id="progress_bar" style="background:#4CAF50; height:100%; width:0%; border-radius:3px; transition:width 0.3s;"></div>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
            </table>
        </form>
    </div>

    <table border="0" width="100%" height="100%">
        <tr>
            <td align="center" valign="top">

                <table border="0" width="100%" align="center">
                    <tr>
                        <td align="left" valign="top">

                            <table border="0" width="95%" align="center">
                                <tr>
                                    <td align="left">
                                        <font size="4" face="Verdana, Arial, Helvetica, sans-serif"
                                            style="background-color:#133959">&nbsp;</font>&nbsp;
                                        <font size="4" face="Verdana, Arial, Helvetica, sans-serif" color="Gray">Trip CIT</font>
                                    </td>
                                </tr>
                                <tr>
                                    <td align="left">
                                        <a href="../../01master.php?modul=C">
                                            <font size="1" color="#000000"><b>CIT</b></font>
                                        </a>&nbsp;>&nbsp;
                                        <font size="1" color="#000000"><b>Trip CIT</b></font>
                                    </td>
                                </tr>
                                <tr>
                                    <td align="left">&nbsp;</td>
                                </tr>
                            </table>

                            <table border="0" width="100%" align="center">
                                <tr>
                                    <td style="width:50%">
                                        <form id="filterForm" name="filterForm" method="post"
                                            action="trip_cit_index.php">
                                            <table width="100%">
                                                <tr>
                                                    <td width="30%" align="right"><strong>Jenis</strong></td>
                                                    <td width="30%" colspan="2">
                                                        <select name="f_jenis" id="f_jenis" class="chosen-select"
                                                            onchange="this.form.submit()">
                                                        </select>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td width="30%" align="right"><strong>Kode Vendor</strong></td>
                                                    <td width="30%" colspan="2">
                                                        <select name="f_kode_vendor" id="f_kode_vendor"
                                                            class="chosen-select" onchange="this.form.submit()">
                                                        </select>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td width="30%" align="right"><strong>Periode</strong></td>
                                                    <td width="30%" colspan="2">
                                                        <input type="date" name="f_tgl_awal" id="f_tgl_awal" value="<?=$f_tgl_awal?>" maxlength="100" size="20"
                                                        autocomplete="off" required="" onchange="this.form.submit()">
                                                        s/d
                                                        <input type="date" name="f_tgl_akhir" id="f_tgl_akhir" value="<?=$f_tgl_akhir?>" maxlength="100" size="20"
                                                        autocomplete="off" required="" onchange="this.form.submit()">
                                                    </td>
                                                </tr>
                                            </table>
                                        </form>
                                    </td>
                                    <td align="right">

                                        <a href="#" onClick="refresh()"><img src="../images/ico/refresh.png" border="0"
                                                onMouseOver="showhint('Refresh!', this, event, '50px')" />Refresh</a>

                                        <!-- &nbsp;<a href="JavaScript:excel()"><img src="../images/ico/excel.png" border="0" onMouseOver="showhint('Export Excel!', this, event, '50px')" />&nbsp;Excel</a> -->

                                        &nbsp;<a href="JavaScript:tambah()"><img src="../images/ico/tambah.png"
                                                border="0"
                                                onMouseOver="showhint('Tambah!', this, event, '50px')" />Tambah</a>
                                        &nbsp;<a href="JavaScript:upload_laju1()"><img src="../images/ico/tambah.png"
                                                border="0"
                                                onMouseOver="showhint('Upload Trip Laju 1!', this, event, '80px')" />Upload Laju 1</a>
                                        <!-- &nbsp;
                                        <a href="trip_cit_report.php" target="_blank"><img src="../images/ico/print.png" border="0"
                                        onMouseOver="showhint('Laporan CIT!', this, event, '50px')" />Laporan CIT</a> -->
                                    </td>
                                </tr>
                            </table>
                            <br />
                            <input type="text" id="searchBox" placeholder="Search..."
                                style="margin-bottom: 10px; padding: 5px; width: 200px;">
                            <table id="grid" class="main-table"></table>
                            <div id="pager"></div>
                        </td>
                    </tr>
                </table>

            </td>
        </tr>
    </table>

    <?php include('trip_cit_js.php'); ?>

</body>

</html>