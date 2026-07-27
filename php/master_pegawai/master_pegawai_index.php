<?php

$f_kode_vendor = 'All';
if (isset($_REQUEST['f_kode_vendor']))
    $f_kode_vendor = $_REQUEST['f_kode_vendor'];

$f_jabatan = 'All';
if (isset($_REQUEST['f_jabatan']))
    $f_jabatan = $_REQUEST['f_jabatan'];

?>
<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="pragma" content="no-cache">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Master Pegawai</title>

    <?php include('master_pegawai_css.php')?>
    
</head>

<body>

    <!-- dialog view -->
    <div id="dialog-view" title="Detail Data" style="display:none;">
        <table border="0" width="100%" cellpadding="2" cellspacing="2" align="center">
            <tr>
                <td width="25%"><strong>Kode Vendor</strong></td>
                <td width="2%">:</td>
                <td><span id="v_kode_vendor"></span></td>
            </tr>
            <tr>
                <td width="25%"><strong>Jabatan</strong></td>
                <td width="2%">:</td>
                <td><span id="v_jabatan"></span></td>
            </tr>
            <tr>
                <td width="25%"><strong>Nama</strong></td>
                <td width="2%">:</td>
                <td><span id="v_nama"></span></td>
            </tr>
            <tr>
                <td width="25%"><strong>NIP</strong></td>
                <td width="2%">:</td>
                <td><span id="v_nip"></span></td>
            </tr>
            <tr>
                <td width="25%"><strong>NIK</strong></td>
                <td width="2%">:</td>
                <td><span id="v_nik"></span></td>
            </tr>
            <tr>
                <td width="25%"><strong>No. HP</strong></td>
                <td width="2%">:</td>
                <td><span id="v_no_hp"></span></td>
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
                    <td><strong>Kode Vendor</strong></td>
                    <td>
                        <select name="p_kode_vendor" id="p_kode_vendor" class="chosen-select" size="30"
                            onKeyPress="return focusNext('p_jabatan', event)" onFocus="panggil('p_kode_vendor')"></select>
                    </td>
                </tr>
                <tr>
                    <td><strong>Jabatan</strong></td>
                    <td>
                        <select name="p_jabatan" id="p_jabatan" class="chosen-select" size="30"
                            onKeyPress="return focusNext('p_nama', event)" onFocus="panggil('p_jabatan')"></select>
                    </td>
                </tr>
                <tr>
                    <td><strong>Nama</strong></td>
                    <td><input type="text" name="p_nama" id="p_nama" value="" maxlength="100" size="30"
                            onKeyPress="return focusNext('p_nip', event)" onFocus="panggil('p_nama')" autocomplete="off"
                            style="width:100%"></td>
                </tr>
                <tr>
                    <td><strong>NIP</strong></td>
                    <td><input type="text" name="p_nip" id="p_nip" value="" maxlength="20" size="30"
                            onKeyPress="return focusNext('p_nik', event)" onFocus="panggil('p_nip')" autocomplete="off"
                            style="width:100%">
                    </td>
                </tr>
                <tr>
                    <td><strong>NIK</strong></td>
                    <td><input type="text" name="p_nik" id="p_nik" value="" maxlength="16" size="30"
                            onKeyPress="return focusNext('p_no_hp', event)" onFocus="panggil('p_nik')"
                            autocomplete="off" style="width:100%"></td>
                </tr>
                <tr>
                    <td><strong>No. HP</strong></td>
                    <td><input type="text" name="p_no_hp" id="p_no_hp" value="" maxlength="16" size="30"
                            onKeyPress="return focusNext('p_no_hp', event)" onFocus="panggil('p_no_hp')"
                            autocomplete="off" style="width:100%"></td>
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
                                            Pegawai</font>
                                    </td>
                                </tr>
                                <tr>
                                    <td align="left">
                                        <a href="../../01master.php?modul=C">
                                            <font size="1" color="#000000"><b>CIT</b></font>
                                        </a>&nbsp;>&nbsp;
                                        <font size="1" color="#000000"><b>Master Pegawai</b></font>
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
                                            action="master_pegawai_index.php">
                                            <table width="100%">
                                                <tr>
                                                    <td width="30%" align="right"><strong>Kode Vendor</strong></td>
                                                    <td width="30%" colspan="2">
                                                        <select name="f_kode_vendor" id="f_kode_vendor"
                                                            class="chosen-select" onchange="this.form.submit()">
                                                        </select>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td width="30%" align="right"><strong>Jabatan</strong></td>
                                                    <td width="30%" colspan="2">
                                                        <select name="f_jabatan" id="f_jabatan"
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
    
    <?php include('master_pegawai_js.php')?>

</body>

</html>