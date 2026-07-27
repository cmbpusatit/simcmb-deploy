<?php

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
    <title>Master Nasabah</title>

    <?php include('master_nasabah_css.php'); ?>
    
</head>

<body>

    <!-- dialog input -->
    <div id="dialog-input" title="Input Detail Data" style="display:none;">
        <form id="popupForm3" name="popupForm3" method="post" enctype="multipart/form-data">
            <input type="hidden" name="p_id3" id="p_id3" value="">
            <table border="0" width="100%" cellpadding="2" cellspacing="2" align="center">
                <tr>
                    <td><strong>Nama</strong></td>
                    <td>
                        <input type="text" name="p_nama3" id="p_nama3" value="" maxlength="100" size="25"
                            onKeyPress="return focusNext('p_lokasi3', event)" onFocus="panggil('p_nama3')"
                            autocomplete="off" required="">
                    </td>
                    &nbsp;
                    <td><strong>Lokasi</strong></td>
                    <td>
                        <input type="text" name="p_lokasi3" id="p_lokasi3" value="" maxlength="100" size="25"
                            onKeyPress="return focusNext('p_submit3', event)" onFocus="panggil('p_lokasi3')"
                            autocomplete="off" required="">
                    </td>
                    <td><strong>Fee Invoice (Rp.)</strong></td>
                    <td>
                        <input type="number" name="p_fee_invoice3" id="p_fee_invoice3" value="" maxlength="100" size="25"
                            onKeyPress="return focusNext('p_submit3', event)" onFocus="panggil('p_fee_invoice3')"
                            autocomplete="off" required="">
                    </td>
                    <td>
                        <input type="button" name="p_submit3" id="p_submit3" value="S I M P A N" onclick="submit_detail()" />
                    </td>
                </tr>
                <tr>
                    <td colspan="7"><hr></td>
                </tr>
                <tr>
                    <td colspan="7" align="center"><h4>Sub Nasabah</h4></td>
                </tr>
                <tr>
                    <td colspan="7">
                        <input type="text" id="searchBox3" placeholder="Search..."
                                    style="margin-bottom: 10px; padding: 5px; width: 200px;">
                        <table id="grid3"></table>
                        <div id="pager3"></div>
                    </td>
                </tr>
            </table>
        </form>
    </div>
    
    <!-- dialog view -->
    <div id="dialog-view" title="Detail Data" style="display:none;">
        <table border="0" width="100%" cellpadding="2" cellspacing="2" align="center">
            <tr>
                <td><strong>Jenis</strong></td>
                <td width="2%">:</td>
                <td><span id="v_jenis"></span></td>
                <td><strong>Kode Vendor</strong></td>
                <td width="2%">:</td>
                <td><span id="v_kode_vendor"></span></td>
            </tr>
            <tr>
                <td><strong>Nama</strong></td>
                <td width="2%">:</td>
                <td><span id="v_nama"></span></td>
                <td><strong>Lokasi</strong></td>
                <td width="2%">:</td>
                <td><span id="v_lokasi"></span></td>
            </tr>
            <tr>
                <td><strong>No. SPK</strong></td>
                <td width="2%">:</td>
                <td><span id="v_spk_no"></span></td>
                <td><strong>SPK File</strong></td>
                <td width="2%">:</td>
                <td><span id="v_spk_file"></span></td>
            </tr>
            <tr>
                <td><strong>Berlaku Mulai</strong></td>
                <td width="2%">:</td>
                <td><span id="v_berlaku_mulai"></span></td>
                <td><strong>Berlaku Sampai</strong></td>
                <td width="2%">:</td>
                <td><span id="v_berlaku_sampai"></span></td>
            </tr>
            <tr>
                <td><strong>Premi CIT (%)</strong></td>
                <td width="2%">:</td>
                <td><span id="v_premi_cit"></span></td>
                <td><strong>Premi CIS (%)</strong></td>
                <td width="2%">:</td>
                <td><span id="v_premi_cis"></span></td>
            </tr>
            <tr>
                <td><strong>Fee Over Limit (Rp.)</strong></td>
                <td width="2%">:</td>
                <td><span id="v_fee_ol"></span></td>
                <td><strong>Fee Invoice (Rp.)</strong></td>
                <td width="2%">:</td>
                <td><span id="v_fee_invoice"></span></td>
            </tr>
            <tr>
                <td><strong>Jasa Simpan</strong></td>
                <td width="2%">:</td>
                <td><span id="v_jasa_simpan"></span></td>
                <td><strong>Harga Jasa Simpan (Rp.)</strong></td>
                <td width="2%">:</td>
                <td><span id="v_harga_jasa_simpan"></span></td>
            </tr>
            <tr>
                <td><strong>Harga Fix (Rp.)</strong></td>
                <td width="2%">:</td>
                <td><span id="v_harga_fix"></span></td>
                <td><strong>Keterangan</strong></td>
                <td width="2%">:</td>
                <td><span id="v_keterangan"></span></td>
            </tr>
            <!-- <tr>
                <td><strong>Valas</strong></td>
                <td width="2%">:</td>
                <td><span id="v_valas"></span></td>
                <td></td>
                <td width="2%"></td>
                <td></td>
            </tr> -->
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
                <td colspan="6" align="center"><h4>Sub Nasabah</h4></td>
            </tr>
            <tr>
                <td colspan="6">
                    <input type="text" id="searchBox2" placeholder="Search..."
                                style="margin-bottom: 10px; padding: 5px; width: 200px;">
                    <table id="grid2"></table>
                    <div id="pager2"></div>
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
                <tr>
                    <td><strong>Jenis</strong></td>
                    <td width="30%">
                        <select name="p_jenis" id="p_jenis" class="chosen-select" size="30"
                            onKeyPress="return focusNext('p_kode_vendor', event)" onFocus="panggil('p_jenis')"
                            required=""></select>
                    </td>
                    <td><strong>Kode Vendor</strong></td>
                    <td width="30%">
                        <select name="p_kode_vendor[]" id="p_kode_vendor" class="chosen-select" size="30" multiple
                            onKeyPress="return focusNext('p_nama', event)" onFocus="panggil('p_kode_vendor')"
                            required=""></select>
                    </td>
                </tr>
                <tr>
                    <td><strong>Nama</strong></td>
                    <td width="30%">
                        <input type="text" name="p_nama" id="p_nama" value="" maxlength="100" size="30"
                            onKeyPress="return focusNext('p_lokasi', event)" onFocus="panggil('p_nama')"
                            autocomplete="off" required="">
                    </td>
                    &nbsp;
                    <td><strong>Lokasi</strong></td>
                    <td width="30%">
                        <input type="text" name="p_lokasi" id="p_lokasi" value="" maxlength="100" size="30"
                            onKeyPress="return focusNext('p_spk_no', event)" onFocus="panggil('p_lokasi')"
                            autocomplete="off" required="">
                    </td>
                </tr>
                <tr>
                    <td><strong>No. SPK</strong></td>
                    <td width="30%">
                        <input type="text" name="p_spk_no" id="p_spk_no" value="" maxlength="100" size="30"
                            onKeyPress="return focusNext('p_spk_file', event)" onFocus="panggil('p_spk_no')"
                            autocomplete="off" required="">
                    </td>
                    &nbsp;
                    <td><strong>SPK File</strong></td>
                    <td width="30%">
                        <div id="existing_file_info" style="display:none; margin-bottom:5px; color:#666;">
                            File saat ini: <span id="current_file_name"></span>
                            <a href="#" id="current_file_link" target="_blank">Lihat File</a>
                        </div>
                        <input type="file" name="p_spk_file" id="p_spk_file" value="" maxlength="100" size="25"
                            onKeyPress="return focusNext('p_berlaku_mulai', event)" onFocus="panggil('p_spk_file')"
                            autocomplete="off">
                        <input type="hidden" name="existing_spk_file" id="existing_spk_file" value="">
                        <div style="font-size:11px; color:#888;">Kosongkan jika tidak ingin mengubah file</div>
                    </td>
                </tr>
                <tr>
                    <td><strong>Berlaku Mulai</strong></td>
                    <td width="30%">
                        <input type="date" name="p_berlaku_mulai" id="p_berlaku_mulai" value="<?= date('Y-m-d') ?>"
                            maxlength="100" size="30" onKeyPress="return focusNext('p_berlaku_sampai', event)"
                            onFocus="panggil('p_berlaku_mulai')" autocomplete="off" required="">
                    </td>
                    &nbsp;
                    <td><strong>Berlaku Sampai</strong></td>
                    <td width="30%">
                        <input type="date" name="p_berlaku_sampai" id="p_berlaku_sampai" value="<?= date('Y-m-d') ?>"
                            maxlength="100" size="30" onKeyPress="return focusNext('p_premi_cit', event)"
                            onFocus="panggil('p_berlaku_sampai')" autocomplete="off" required="">
                    </td>
                </tr>
                <tr>
                    <td><strong>Premi CIT (%)</strong></td>
                    <td width="30%">
                        <input type="number" name="p_premi_cit" id="p_premi_cit" value="" maxlength="100" size="30"
                            onKeyPress="return focusNext('p_premi_cis', event)" onFocus="panggil('p_premi_cit')"
                            autocomplete="off" required="" step="any">
                    </td>
                    &nbsp;
                    <td><strong>Premi CIS (%)</strong></td>
                    <td width="30%">
                        <input type="number" name="p_premi_cis" id="p_premi_cis" value="" maxlength="100" size="30"
                            onKeyPress="return focusNext('p_fee_ol', event)" onFocus="panggil('p_premi_cis')"
                            autocomplete="off" required="" step="any">
                    </td>
                </tr>
                <tr>
                    <td><strong>Fee Over Limit (Rp.)</strong></td>
                    <td width="30%">
                        <input type="number" name="p_fee_ol" id="p_fee_ol" value="" maxlength="100" size="30"
                            onKeyPress="return focusNext('p_fee_invoice', event)" onFocus="panggil('p_fee_ol')"
                            autocomplete="off" required="" step="any">
                    </td>
                    &nbsp;
                    <td><strong>Fee Invoice (Rp.)</strong></td>
                    <td width="30%">
                        <input type="number" name="p_fee_invoice" id="p_fee_invoice" value="" maxlength="100" size="30"
                            onKeyPress="return focusNext('p_jasa_simpan', event)" onFocus="panggil('p_fee_invoice')"
                            autocomplete="off" required="" step="any">
                    </td>
                </tr>
                <tr>
                    <td><strong>Jasa Simpan</strong></td>
                    <td width="30%">
                        <select name="p_jasa_simpan" id="p_jasa_simpan"
                            onKeyPress="return focusNext('p_harga_jasa_simpan', event)" onFocus="panggil('p_jasa_simpan')"
                            required="">
                            <option value="TIDAK">TIDAK</option>
                            <option value="YA">YA</option>
                        </select>
                    </td>
                    &nbsp;
                    <td><strong>Harga Jasa Simpan (Rp.)</strong></td>
                    <td width="30%">
                        <input type="number" name="p_harga_jasa_simpan" id="p_harga_jasa_simpan" value="" maxlength="100" size="30"
                            onKeyPress="return focusNext('p_harga_fix', event)" onFocus="panggil('p_harga_jasa_simpan')"
                            autocomplete="off" step="any">
                    </td>
                </tr>
                <tr>
                    <td><strong>Harga Fix (Rp.)</strong></td>
                    <td width="30%">
                        <input type="number" name="p_harga_fix" id="p_harga_fix" value="" maxlength="100" size="30"
                            onKeyPress="return focusNext('p_keterangan', event)" onFocus="panggil('p_harga_fix')"
                            autocomplete="off" step="any">
                    </td>
                    &nbsp;
                    <td><strong>Keterangan</strong></td>
                    <td width="30%">
                        <textarea name="p_keterangan" id="p_keterangan" maxlength="500" rows="3" cols="30"
                            onKeyPress="return focusNext('p_submit', event)" onFocus="panggil('p_keterangan')"
                            autocomplete="off"></textarea>
                    </td>
                </tr>
                <!-- <tr>
                    <td><strong>Valas</strong></td>
                    <td width="30%">
                        <select name="p_valas" id="p_valas"
                            onKeyPress="return focusNext('p_valas', event)" onFocus="panggil('p_valas')"
                            required="">
                            <option value="0">TIDAK</option>
                            <option value="1">YA</option>
                        </select>
                    </td>
                    &nbsp;
                    <td></td>
                    <td width="30%">
                    </td>
                </tr> -->
                <input type="hidden" name="p_valas" value="0"/>
            </table>
        </form>
    </div>
    
    <!-- dialog upload -->
    <div id="dialog-upload" title="Upload" style="display:none;">
        <form id="popupUpload" name="popupUpload" method="post" enctype="multipart/form-data">
            <table border="0" width="100%" cellpadding="2" cellspacing="2" align="center">
                <!-- TABLE CONTENT -->
                <tr>
                    <td><strong>Upload Nasabah Header</strong></td>
                    <td align="center">&nbsp;</td>
                    <td><strong>Upload Nasabah Detail</strong></td>
                </tr>
                <tr>
                    <td width="30%">
                        <input type="file" name="p_upload_header" id="p_upload_header" value="" maxlength="100" size="25"
                            onKeyPress="return focusNext('p_upload_detail', event)" onFocus="panggil('p_upload_header')"
                            autocomplete="off">
                        <br>
                        <hr>
                        <table cellpadding="0" cellspacing="0">
                            <tr>
                                <th colspan="2">++ Panduan Upload Nasabah Header ++</th>
                            </tr>
                            <tr>
                                <th colspan="2">&nbsp;</th>
                            </tr>
                            <tr>
                                <td valign="top" style="font-weight: bold;">1.)&nbsp;</td>
                                <td>
                                    Download template <i><a href="download_template_header.php" target="_blank" style="color: darkRed;">klik disini</a></i>
                                </td>
                            </tr>
                            <tr>
                                <td valign="top" style="font-weight: bold;">2.)&nbsp;</td>
                                <td>
                                    Input data di file template tersebut dengan memperhatikan kolom "<b>Jenis ID</b>", "<b>Jenis Nama</b>" dan "<b>Kode Vendor</b>", untuk "<b>Jenis ID</b>" dan "<b>Jenis Nama</b>" bisa dilihat pada menu "<b>C.01 Master Jenis</b>" dan "<b>Kode Vendor</b>" pada menu "<b>C.02 Master Vendor</b>"
                                </td>
                            </tr>
                            <tr>
                                <td valign="top" style="font-weight: bold;">3.)&nbsp;</td>
                                <td>
                                    Simpan dan upload file tersebut ke menu ini pada field "<b>Upload Nasabah Header</b>"
                                </td>
                            </tr>
                        </table>
                    </td>
                    <td align="center"><b>Atau</b></td>
                    <td width="30%">
                        <input type="file" name="p_upload_detail" id="p_upload_detail" value="" maxlength="100" size="25"
                            onKeyPress="return focusNext('p_upload_header', event)" onFocus="panggil('p_upload_detail')"
                            autocomplete="off">
                        <hr>
                        <table cellpadding="0" cellspacing="0">
                            <tr>
                                <th colspan="2">++ Panduan Upload Nasabah Detail ++</th>
                            </tr>
                            <tr>
                                <th colspan="2">&nbsp;</th>
                            </tr>
                            <tr>
                                <td valign="top" style="font-weight: bold;">1.)&nbsp;</td>
                                <td>
                                    Download template <i><a href="download_template_detail.php" target="_blank" style="color: darkRed;">klik disini</a></i>
                                </td>
                            </tr>
                            <tr>
                                <td valign="top" style="font-weight: bold;">2.)&nbsp;</td>
                                <td>
                                    Sesuaikan data pada kolom "<b>Nama</b>", "<b>Lokasi</b>" dan "<b>Fee Invoice (Rp.)</b>" dengan tetap memperhatikan kolom "<b>Nasabah ID</b>" dan "<b>Nasabah Nama</b>" sebagai induk dari data detail tersebut
                                </td>
                            </tr>
                            <tr>
                                <td valign="top" style="font-weight: bold;">3.)&nbsp;</td>
                                <td>
                                    Simpan dan upload file tersebut ke menu ini pada field "<b>Upload Nasabah Detail</b>"
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </form>
    </div>

    <!-- dialog confirm -->
    <div id="dialog-confirm" title="Konfirmasi" style="display:none;">
        <p id="dialog-text">..</p>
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
                                        <font size="4" face="Verdana, Arial, Helvetica, sans-serif" color="Gray">Master
                                            Nasabah</font>
                                    </td>
                                </tr>
                                <tr>
                                    <td align="left">
                                        <a href="../../01master.php?modul=C">
                                            <font size="1" color="#000000"><b>CIT</b></font>
                                        </a>&nbsp;>&nbsp;
                                        <font size="1" color="#000000"><b>Master Nasabah</b></font>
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
                                            action="master_nasabah_index.php">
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
                                            </table>
                                        </form>
                                    </td>
                                    <td align="right">
                                        <a href="#" onClick="refresh()"><img src="../images/ico/refresh.png" border="0"
                                                onMouseOver="showhint('Refresh!', this, event, '50px')" />&nbsp;Refresh</a>

                                        <!-- &nbsp;<a href="JavaScript:excel()"><img src="../images/ico/excel.png" border="0" onMouseOver="showhint('Export Excel!', this, event, '50px')" />&nbsp;Excel</a> -->

                                        &nbsp;<a href="JavaScript:tambah()"><img src="../images/ico/tambah.png"
                                                border="0"
                                                onMouseOver="showhint('Tambah!', this, event, '50px')" />&nbsp;Tambah</a>&nbsp;
                                        
                                        &nbsp;<a href="JavaScript:upload()"><img src="../images/ico/upload.png"
                                                border="0"
                                                onMouseOver="showhint('Upload!', this, event, '50px')" />&nbsp;Upload</a>&nbsp;
                                    </td>
                                </tr>
                            </table>
                            <br />
                            <input type="text" id="searchBox" placeholder="Search..."
                                style="margin-bottom: 10px; padding: 5px; width: 200px;">
                            <table id="grid"></table>
                            <div id="pager"></div>
                        </td>
                    </tr>
                </table>

            </td>
        </tr>
    </table>

    <?php include('master_nasabah_js.php'); ?>

</body>

</html>