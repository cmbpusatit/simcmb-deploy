<?php

$f_kode_valuta = 'All';
if (isset($_REQUEST['f_kode_valuta']))
    $f_kode_valuta = $_REQUEST['f_kode_valuta'];

?>
<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="pragma" content="no-cache">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Master Denom Valuta</title>

    <?php include('master_denom_valuta_css.php')?>
    
</head>

<body>

    <!-- dialog view -->
    <div id="dialog-view" title="Detail Data" style="display:none;">
        <table border="0" width="100%" cellpadding="2" cellspacing="2" align="center">
            <tr>
                <td width="25%"><strong>Kode Valuta</strong></td>
                <td width="2%">:</td>
                <td><span id="v_kode_valuta"></span></td>
            </tr>
            <tr>
                <td width="25%"><strong>Denom Nama</strong></td>
                <td width="2%">:</td>
                <td><span id="v_denom_nama"></span></td>
            </tr>
            <tr>
                <td width="25%"><strong>Denom</strong></td>
                <td width="2%">:</td>
                <td><span id="v_denom"></span></td>
            </tr>
            <tr>
                <td width="25%"><strong>Created By</strong></td>
                <td width="2%">:</td>
                <td><span id="v_created_by"></span></td>
            </tr>
            <tr>
                <td width="25%"><strong>Created At</strong></td>
                <td width="2%">:</td>
                <td><span id="v_created_at"></span></td>
            </tr>
            <tr>
                <td width="25%"><strong>Updated By</strong></td>
                <td width="2%">:</td>
                <td><span id="v_updated_by"></span></td>
            </tr>
            <tr>
                <td width="25%"><strong>Updated At</strong></td>
                <td width="2%">:</td>
                <td><span id="v_updated_at"></span></td>
            </tr>
        </table>
    </div>

    <!-- dialog form -->
    <div id="dialog-form" title="Form Input" style="display:none;">
        <form id="popupForm" name="popupForm" method="post" enctype="multipart/form-data">
            <table border="0" width="95%" cellpadding="2" cellspacing="2" align="center">
                <!-- TABLE CONTENT -->
                <input type="hidden" name="p_id" id="p_id" value="">
                <tr>
                    <td><strong>Kode Valuta</strong></td>
                    <td>
                        <select name="p_kode_valuta" id="p_kode_valuta" class="chosen-select" size="30"
                            onKeyPress="return focusNext('p_denom_nama', event)" onFocus="panggil('p_kode_valuta')"></select>
                    </td>
                </tr>
                <tr>
                    <td><strong>Denom Nama</strong></td>
                    <td><input type="text" name="p_denom_nama" id="p_denom_nama" value="" maxlength="100" size="30"
                            onKeyPress="return focusNext('p_denom', event)" onFocus="panggil('p_denom_nama')" autocomplete="off"
                            style="width:100%"></td>
                </tr>
                <tr>
                    <td><strong>Denom</strong></td>
                    <td><input type="number" name="p_denom" id="p_denom" value="" maxlength="20" size="30"
                            onKeyPress="return focusNext('p_nik', event)" onFocus="panggil('p_denom')" autocomplete="off"
                            style="width:100%">
                    </td>
                </tr>
            </table>
        </form>
    </div>

    <!-- dialog upload -->
    <div id="dialog-upload" title="Upload" style="display:none;">
        <form id="popupUpload" name="popupUpload" method="post" enctype="multipart/form-data">
            <table border="0" width="100%" cellpadding="2" cellspacing="2" align="center">
                <!-- TABLE CONTENT -->
                <tr>
                    <td><strong>Upload Denom Valuta</strong></td>
                </tr>
                <tr>
                    <td width="30%">
                        <input type="file" name="p_upload_denom" id="p_upload_denom" value="" maxlength="100" size="25"
                            onKeyPress="return focusNext('p_upload_header', event)" onFocus="panggil('p_upload_denom')"
                            autocomplete="off">
                        <hr>
                        <table cellpadding="0" cellspacing="0">
                            <tr>
                                <th colspan="2">++ Panduan Upload Denom Valuta ++</th>
                            </tr>
                            <tr>
                                <th colspan="2">&nbsp;</th>
                            </tr>
                            <tr>
                                <td valign="top" style="font-weight: bold;">1.)&nbsp;</td>
                                <td>
                                    Download template <i><a href="download_template.php" target="_blank" style="color: darkRed;">klik disini</a></i>
                                </td>
                            </tr>
                            <tr>
                                <td valign="top" style="font-weight: bold;">2.)&nbsp;</td>
                                <td>
                                    Sesuaikan data pada kolom "<b>Denom Nama</b>" dan "<b>Denom</b>" dengan tetap memperhatikan kolom "<b>Kode Valuta</b>" sebagai induk dari data denom tersebut
                                </td>
                            </tr>
                            <tr>
                                <td valign="top" style="font-weight: bold;">3.)&nbsp;</td>
                                <td>
                                    Simpan dan upload file tersebut ke menu ini pada field "<b>Upload Denom Valuta</b>"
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
                                        <font size="4" face="Verdana, Arial, Helvetica, sans-serif" color="Gray">Master Denom Valuta</font>
                                    </td>
                                </tr>
                                <tr>
                                    <td align="left">
                                        <a href="../../01master.php?modul=C">
                                            <font size="1" color="#000000"><b>CIT</b></font>
                                        </a>&nbsp;>&nbsp;
                                        <font size="1" color="#000000"><b>Master Denom Valuta</b></font>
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
                                            action="master_denom_valuta_index.php">
                                            <table width="100%">
                                                <tr>
                                                    <td width="30%" align="right"><strong>Kode Valuta</strong></td>
                                                    <td width="30%" colspan="2">
                                                        <select name="f_kode_valuta" id="f_kode_valuta"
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
    
    <?php include('master_denom_valuta_js.php')?>

</body>

</html>