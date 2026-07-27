<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/sessioninfo.php");

$p_xid = '';
if(isset($_REQUEST['xid']))
    $p_xid = $_REQUEST['xid'];

$p_xid = decrypt($p_xid);

$p_kode = '';
if(isset($_REQUEST['p_kode']))
    $p_kode = $_REQUEST['p_kode'];

$p_nama = '';
if(isset($_REQUEST['p_nama']))
    $p_nama = $_REQUEST['p_nama'];

$p_kurs_tengah = 0;
if(isset($_REQUEST['p_kurs_tengah']))
    $p_kurs_tengah = $_REQUEST['p_kurs_tengah'];

$prosesBY = $_SESSION['login'];
$prosesAT = date('Y-m-d H:i:s');

$q = "SELECT 
a.ID,
a.KODE,
a.NAMA,
a.KURS_TENGAH,
a.CREATED_BY,
a.CREATED_AT,
a.UPDATED_BY,
a.UPDATED_AT
FROM
cmb_cit.tKursValas a
where
a.ID = '$p_xid'";
$sql = $koneksi->query($q);
$data = mysqli_fetch_array($sql);

$title = 'Tambah';
if(!empty($data))
    $title = 'Edit';

if(isset($_REQUEST['simpan']))
{

    if(!empty($p_xid))
    {
        $q = "UPDATE cmb_cit.tKursValas
        SET
        KODE = '$p_kode',
        NAMA = '$p_nama',
        KURS_TENGAH = '$p_kurs_tengah',
        UPDATED_BY = '$prosesBY',
        UPDATED_AT = '$prosesAT'
        WHERE
        ID = '$p_xid'
        ";
    }
    else
    {
        $q = "INSERT INTO cmb_cit.tKursValas
        SET
        KODE = '$p_kode',
        NAMA = '$p_nama',
        KURS_TENGAH = '$p_kurs_tengah',
        CREATED_BY = '$prosesBY',
        CREATED_AT = '$prosesAT'
        ";
    }

    $sql = $koneksi->query($q);

    if($sql)
    {
        ?>   
        <script language="JavaScript">   
         opener.refresh();   
         window.close();   
        </script>   
        <?php
    }
    else
    {
        ?>   
        <script language="JavaScript">   
        alert('Ada kesalahan dalam proses <?=$title?>, silahkan kontak administrator SIM untuk info lebih lanjut..')
        </script>   
        <?php
    }
}

?>
<html>

<head>
    <title>SIM [Proses <?=$title?> Kurs Valas]</title>
    <script src="../script/SpryValidationSelect.js" type="text/javascript"></script>
    <link href="../script/SpryValidationSelect.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" type="text/css" href="../style/style.css">
    <link rel="stylesheet" type="text/css" href="../style/tooltips.css">
    <script language="JavaScript" src="../script/tooltips.js"></script>
    <script language="javascript" src="../script/tools.js"></script>
    <script language="JavaScript">

        function cek_form() {
            var p_kode = document.cit_cu.p_kode.value;
            var p_nama = document.cit_cu.p_nama.value;
            var p_kurs_tengah = document.cit_cu.p_kurs_tengah.value;

            if (p_kode.length == 0) {
                alert("KODE tidak boleh kosong");
                document.cit_cu.p_kode.focus()
                return false;
            }

            if (p_nama.length == 0) {
                alert("NAMA tidak boleh kosong");
                document.cit_cu.p_nama.focus()
                return false;
            }

            if (p_kurs_tengah.length == 0) {
                alert("KURS_TENGAH tidak boleh kosong");
                document.cit_cu.p_kurs_tengah.focus()
                return false;
            }

        }

        function panggil(elem) {
            var lain = new Array('p_kode', 'p_nama', 'p_kurs_tengah');

            for (i = 0; i < lain.length; i++) {
                if (lain[i] == elem) {
                    document.getElementById(elem).style.background = '#4cff15';
                } else {
                    document.getElementById(lain[i]).style.background = '#FFFFFF';
                }
            }
        }

        function lov_kurs_now() {
            newWindow('kurs_valas_lov.php', 'lov_kurs_now', '400', '600',
                'resizable=1,scrollbars=1,status=0,toolbar=0')
        }

        function set_kurs_valas(mts, tengah) {
            document.getElementById('p_kode').value = mts;
            document.getElementById('p_nama').value = mts;

            let kursInput = document.getElementById('p_kurs_tengah');
            let kursBersih = tengah.replace(/,/g, ''); // Hapus koma pemisah ribuan

            kursInput.value = parseFloat(kursBersih); // Konversi ke angka
        }


    </script>
</head>

<body topmargin="0" leftmargin="0" marginheight="0" marginwidth="0" style="background-color:#dcdfc4"
    onload="document.getElementById('p_kode').focus()">
    <table border="0" cellpadding="0" cellspacing="0" width="100%">
        <tr height="58">
            <td width="28" background="../images/default/bgpop_01.jpg">&nbsp;</td>
            <td width="*" background="../images/default/bgpop_02a.jpg">
                <div align="center" style="color:#FFFFFF; font-size:16px; font-weight:bold">
                    .: Proses <?=$title?> Kurs Valas :.
                </div>
            </td>
            <td width="28" background="../images/default/bgpop_03.jpg">&nbsp;</td>
        </tr>
        <tr height="150">
            <td width="28" background="../images/default/bgpop_04a.jpg">&nbsp;</td>
            <td width="0" style="background-color:#FFFFFF">
                <!-- CONTENT GOES HERE //--->
                <form action="kurs_valas_cu.php" method="post" name="cit_cu" onSubmit="return cek_form()" enctype="multipart/form-data">
                    <input type="hidden" name="xid" id="xid" value="<?php echo encrypt($p_xid)?>" />
                    <table border="0" width="95%" cellpadding="2" cellspacing="2" align="center">
                        <!-- TABLE CONTENT -->
                        <tr>
                            <td width="20%"><strong>KODE</strong></td>
                            <td>
                                <input type="text" name="p_kode" id="p_kode" onFocus="panggil('p_kode')" value="<?=$data['KODE']?>" autocomplete="off" />
                                <a href="javascript:lov_kurs_now()" title="Lihat Kurs Terbaru"><img src="../images/ico/cari.png" title="Lihat Kurs Terbaru"/></a>
                            </td>
                        </tr>
                        <tr>
                            <td width="20%"><strong>NAMA</strong></td>
                            <td>
                                <input type="text" name="p_nama" id="p_nama" onFocus="panggil('p_nama')" value="<?=$data['NAMA']?>" autocomplete="off" />
                            </td>
                        </tr>
                        <tr>
                            <td width="20%"><strong>KURS_TENGAH</strong></td>
                            <td>
                                <input type="number" name="p_kurs_tengah" id="p_kurs_tengah" onFocus="panggil('p_kurs_tengah')" value="<?=$data['KURS_TENGAH']?>" step="any"/>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <div align="center">
                                    <input type="submit" value="Simpan" name="simpan" id="simpan" class="but">&nbsp;
                                    <input type="button" value="Tutup" name="batal" class="but"
                                        onClick="window.close();">
                                </div>
                            </td>
                        </tr>
                    </table>
                </form>
            </td>
            <td width="28" background="../images/default/bgpop_06a.jpg">&nbsp;</td>
        </tr>
        <tr height="28">
            <td width="28" background="../images/default/bgpop_07.jpg">&nbsp;</td>
            <td width="*" background="../images/default/bgpop_08a.jpg">&nbsp;</td>
            <td width="28" background="../images/default/bgpop_09.jpg">&nbsp;</td>
        </tr>
    </table>
</body>

</html>