<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/theme.php");
require_once("../../include/sessioninfo.php");
require_once("../../classes/tc_calendar.php");
$s_user = $_SESSION[login];
$s_panggilan = $_SESSION[panggilan];
$s_unit = $_SESSION[unit];
$sub_unit = $_SESSION[sub_unit];
OpenDb();
$GN = "";
if (isset($_REQUEST["GN"]))
  $GN = $_REQUEST["GN"];


$fokus = "id_pegawai";
if (isset($_REQUEST["fokus"]))
  $fokus = $_REQUEST["fokus"];

$id_pegawai = "";
if (isset($_REQUEST["id_pegawai"]))
  $id_pegawai = $_REQUEST["id_pegawai"];

$nama_pegawai = "";
if (isset($_REQUEST["nama_pegawai"]))
  $nama_pegawai = $_REQUEST["nama_pegawai"];

$nik = "";
if (isset($_REQUEST["nik"]))
  $nik = $_REQUEST["nik"];

$no_ktp = "";
if (isset($_REQUEST["no_ktp"]))
  $no_ktp = $_REQUEST["no_ktp"];

$jabatan = "";
if (isset($_REQUEST["jabatan"]))
  $jabatan = $_REQUEST["jabatan"];

$tanggal_masuk = "";
if (isset($_REQUEST["tanggal_masuk"]))
  $tanggal_masuk = $_REQUEST["tanggal_masuk"];

$kelamin = "";
if (isset($_REQUEST["kelamin"]))
  $kelamin = $_REQUEST["kelamin"];

$vendor = "";
if (isset($_REQUEST["vendor"]))
  $vendor = $_REQUEST["vendor"];

$remark = "";
if (isset($_REQUEST["remark"]))
  $remark = $_REQUEST["remark"];

$created_by = "";
if (isset($_REQUEST["created_by"]))
  $created_by = $_REQUEST["created_by"];

$created_date = "";
if (isset($_REQUEST["created_date"]))
  $created_date = $_REQUEST["created_date"];

$updated_by = "";
if (isset($_REQUEST["updated_by"]))
  $updated_by = $_REQUEST["updated_by"];

$updated_date = "";
if (isset($_REQUEST["updated_date"]))
  $updated_date = $_REQUEST["updated_date"];

$ERROR_MSG = "";
if (isset($_REQUEST["simpan"])) {
  $created_by = $_SESSION["login"];
  $created_date = date("Y-m-d H:i:s");
  $updated_by = $_SESSION["login"];
  $updated_date = date("Y-m-d H:i:s");

  OpenDb();
  $query = "update data_pegawai  set  
				 nama_pegawai = '$nama_pegawai', 
				 nik = '$nik', 
				 no_ktp = '$no_ktp', 
				 jabatan = '$jabatan', 
				 kelamin = '$kelamin', 
				 remark = '$remark', 
				 updated_by = '$updated_by', 
				 updated_date = '$updated_date' 
		where id_pegawai = '$id_pegawai' ";


  $result = mysqli_query($koneksi, $query);
  if ($result) {
    ?>
    <script language="JavaScript">
      opener.refresh();
      window.close();   
    </script>
  <?php
  }
}
if ($GN != "OK") {
  OpenDb();
  $sql = "select * from data_pegawai_v where id_pegawai = '$id_pegawai'";
  $result = mysqli_query($koneksi, $sql);
  while ($row = @mysqli_fetch_array($result)) {
    $id_pegawai = $row[id_pegawai];
    $nama_pegawai = $row[nama_pegawai];
    $nik = $row[nik];
    $no_ktp = $row[no_ktp];
    $jabatan = $row[jabatan];
    $kelamin = $row[kelamin];
    $remark = $row[remark];
    $created_by = $row[created_by];
    $created_date = $row[created_date];
    $updated_by = $row[updated_by];
    $updated_date = $row[updated_date];
  }
}

?>
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <title>Update DATA PEGAWAI V</title>
  <link href="../../../images/assyifa.jpg" rel="shortcut icon" />
  <link rel="stylesheet" type="text/css" href="../style/style/style.css">
  <link rel="stylesheet" type="text/css" href="../style/style/tooltips.css">
  <link href="../calendar.css" rel="stylesheet" type="text/css" />
  <script language="javascript" src="../calendar.js"></script>
  <style type="text/css">
    body {
      font-size: 11px;
      font-family: "verdana";
    }

    pre {
      font-family: "verdana";
      font-size: 10px;
      background-color: #FFFFCC;
      padding: 5px 5px 5px 5px;
    }

    pre .comment {
      color: #008000;
    }

    pre .builtin {
      color: #FF0000;
    }
  </style>
  <script language="JavaScript" src="../script/script/ajax.js"></script>
  <script language="JavaScript" src="../script/script/tools.js"></script>
  <script language="JavaScript" src="../script/script/tooltips.js"></script>
  <script language="JavaScript" src="../script/script/tables.js"></script>
  <script language="javascript" src="../script/script/validasi.js"></script>

  <link rel="stylesheet" href="../select/chosen.css">
  <script language="javascript" src="../select/jquery.js"></script>
  <script src="../select/chosen.jquery.js"></script>
  <script src="../select/jquery-ui.js"></script>

  <script language="javascript">
    $(function () {
      $("#jabatan").chosen({ search_contains: true, no_results_text: "jabatan Tidak Ditemukan", width: "90%" });
      $("#vendor").chosen({ search_contains: true, no_results_text: "vendor Tidak Ditemukan", width: "90%" });
    });
  </script>



  <script language="javascript">

    function BackView() {
      document.location.href = "data_pegawai_v_report_view.php?id_pegawai=<?php echo $id_pegawai ?>&OK=OK";
    }

    function show_wait(areaId) {
      var x = document.getElementById("waitBox").innerHTML;
      document.getElementById(areaId).innerHTML = x;
    }
    //--  

    function focusNext(pKolom, elemName, evt) {

      var id_pegawai = document.form1.id_pegawai.value;
      var nama_pegawai = document.form1.nama_pegawai.value;
      var nik = document.form1.nik.value;
      var no_ktp = document.form1.no_ktp.value;
      var jabatan = document.form1.jabatan.value;
      var tanggal_masuk = document.form1.tanggal_masuk.value;
      var kelamin = document.form1.kelamin.value;
      var remark = document.form1.remark.value;
      var created_by = document.form1.created_by.value;
      var created_date = document.form1.created_date.value;
      var updated_by = document.form1.updated_by.value;
      var updated_date = document.form1.updated_date.value;

      evt = (evt) ? evt : event;
      var charCode = (evt.charCode) ? evt.charCode :
        ((evt.which) ? evt.which : evt.keyCode);
      switch (charCode) {
        case 13:  //enter 
          if (pKolom != "kode_barang") {
            document.getElementById(elemName).focus();
            return false;
          } else {
            document.location.href = "data_pegawai_v_edit.php?id_pegawai=" + id_pegawai;
            return false;
          }
          break;
        case 113: // F2 - Cetak 
          alert("F2 - Cetak")
          return false;
          break;
        case 27: // Pencarian 
          newWindow("lov_.php?flag=0", "CariData", "800", "800", "resizable=1,scrollbars=1,status=0,toolbar=0");
          return false;
          break;
        case 123:
          window.close();
          return false;
          break;
        default:
          return true;
      }
      return true;
    }
    function GetNomer() {
      document.location.href = "data_pegawai_v_edit.php?id_pegawai=<?php echo $id_pegawai ?>&GN=OK";
    }

    function panggil(elem) {
      var lain = new Array('id_pegawai', 'nama_pegawai', 'nik', 'no_ktp', 'jabatan', 'kelamin', 'remark');

      for (i = 0; i < lain.length; i++) {
        if (lain[i] == elem) {
          document.getElementById(elem).style.background = '#4cff15';
        } else {
          document.getElementById(lain[i]).style.background = '#FFFFFF';
        }
      }
    }

    function cek() {
      var id_pegawai = document.form1.id_pegawai.value;
      var nama_pegawai = document.form1.nama_pegawai.value;
      var nik = document.form1.nik.value;
      var no_ktp = document.form1.no_ktp.value;
      var jabatan = document.form1.jabatan.value;
      var tanggal_masuk = document.form1.tanggal_masuk.value;
      var kelamin = document.form1.kelamin.value;
      var remark = document.form1.remark.value;
      if (id_pegawai.length == 0) {
        alert("Anda Harus Mengisikan Data Untuk Id Pegawai!");
        document.form1.id_pegawai.focus();
        return false;
      }

      if (isNaN(id_pegawai)) {
        alert("Data Id Pegawai harus berupa bilangan!");
        document.form1.id_pegawai.focus();
        return false;
      }

      if (nama_pegawai.length == 0) {
        alert("Anda Harus Mengisikan Data Untuk Nama Pegawai!");
        document.form1.nama_pegawai.focus();
        return false;
      }

      if (nik.length == 0) {
        alert("Anda Harus Mengisikan Data Untuk Nik!");
        document.form1.nik.focus();
        return false;
      }

      if (no_ktp.length == 0) {
        alert("Anda Harus Mengisikan Data Untuk No Ktp!");
        document.form1.no_ktp.focus();
        return false;
      }

      if (jabatan.length == 0) {
        alert("Anda Harus Mengisikan Data Untuk Jabatan!");
        document.form1.jabatan.focus();
        return false;
      }


      if (kelamin.length == 0) {
        alert("Anda Harus Mengisikan Data Untuk Kelamin!");
        document.form1.kelamin.focus();
        return false;
      }

      return true;
    }  
  </script>
</head>
<!-- bgcolor="#d6d8cb" -->
<?php
echo "<body bgcolor=#d6d8cb topmargin=0 leftmargin=0 marginheight=0 marginwidth=0 onLoad=document.getElementById('" . $fokus . "').focus()>";
?>
<div id="waitBox" style="position:absolute; visibility:hidden;">
  <img src="images/movewait.gif" border="0" />Silahkan;tunggu...
</div>
<form id="form1" name="form1" enctype="multipart/form-data" method="post" action="data_pegawai_v_edit.php"
  onSubmit="return cek();">
  <input type=hidden id=GN name=GN value="OK">
  <table border="0" cellpadding="0" cellspacing="0" width="99%" align="center">
    <tr height="20">
      <td width="28" background="../../theme/green/bgpop_01.jpg"></td>
      <td width="*" background="../../theme/green/bgpop_02a.jpg"></td>
      <td width="28" background="../../theme/green/bgpop_03.jpg"></td>
    </tr>
    <tr height="150">
      <td width="28" background="../../theme/green/bgpop_04a.jpg" style="background-repeat:repeat-y"></td>
      <td width="0" style="background-color:#FFFFFF; padding:0px">
        <!-- CONTENT GOES HERE //--->
        <table border="0" width="100%" cellpadding="2" cellspacing="2" align="center">
          <!-- TABLE CONTENT -->
          <tr height="30">
            <td class="header" colspan="3">
              <div align="center">UBAH DATA PEGAWAI V</div>
            </td>
          </tr>
          <tr>
            <td width="30%"><strong>ID PEGAWAI</strong></td>
            <td width="70%" colspan="2"><input type="number" required="" autocomplete="off" size="40" name="id_pegawai"
                id="id_pegawai" size="30" value="<?php echo $id_pegawai ?>"
                onKeyPress="return focusNext('id_pegawai','id_pegawai',event)"
                onFocus="showhint('Id Pegawai Tidak Boleh Kosong !', this, event, '100px');panggil('id_pegawai')"
                readonly="" /></td>
          </tr>
          <tr>
            <td width="30%"><strong>NAMA PEGAWAI</strong></td>
            <td width="70%" colspan="2"><input type="text" required="" autocomplete="off" name="nama_pegawai"
                id="nama_pegawai" size="30" value="<?php echo $nama_pegawai ?>"
                onKeyPress="return focusNext('nama_pegawai','nama_pegawai',event)"
                onFocus="showhint('Nama Pegawai Tidak Boleh Kosong !', this, event, '100px');panggil('nama_pegawai')" />
            </td>
          </tr>
          <tr>
            <td width="30%"><strong>NIK</strong></td>
            <td width="70%" colspan="2"><input type="text" required="" autocomplete="off" name="nik" id="nik" size="30"
                value="<?php echo $nik ?>" onKeyPress="return focusNext('nik','nik',event)"
                onFocus="showhint('Nik Tidak Boleh Kosong !', this, event, '100px');panggil('nik')" /></td>
          </tr>
          <tr>
            <td width="30%"><strong>NO KTP</strong></td>
            <td width="70%" colspan="2"><input type="text" required="" autocomplete="off" name="no_ktp" id="no_ktp"
                size="30" value="<?php echo $no_ktp ?>" onKeyPress="return focusNext('no_ktp','no_ktp',event)"
                onFocus="showhint('No Ktp Tidak Boleh Kosong !', this, event, '100px');panggil('no_ktp')" /></td>
          </tr>
          <tr>
            <td width="30%"><strong>JABATAN</strong></td>
            <td width="70%" colspan="2">
              <select required="" name="jabatan" id="jabatan" tabindex="5"
                onKeyPress="return focusNext('jabatan','jabatan',event)"
                onFocus="showhint('Anda Harus Memilih Jabatan !', this, event, '100px');panggil('jabatan')">
                <option value="" <?php echo StringIsSelected("", $jabatan); ?>>Pilih</option>
                <?php
                OpenDb();
                $sql = "select * from cmb_admin2.data_unit_kerja_pusat ";
                $result = mysqli_query($koneksi, $sql);
                while ($row = mysqli_fetch_array($result)) {
                  ?>
                  <option value="<?php echo $row[unit_kerja] ?>" <?php echo StringIsSelected($row[unit_kerja], $jabatan); ?>><?php echo $row[nama_unit_kerja] ?> </option>
                <?php
                }
                CloseDb();
                ?>
              </select>
            </td>
          </tr>

          <tr>
            <td width="30%"><strong>KELAMIN</strong></td>
            <td width="70%" colspan="2"><input type="text" required="" autocomplete="off" name="kelamin" id="kelamin"
                size="30" value="<?php echo $kelamin ?>" onKeyPress="return focusNext('kelamin','kelamin',event)"
                onFocus="showhint('Kelamin Tidak Boleh Kosong !', this, event, '100px');panggil('kelamin')" /></td>
          </tr>

          <tr>
            <td><strong>Keterangan</strong></td>
            <td colspan="2"><textarea name="remark" autocomplete="off" id="remark" cols="40" rows="3"
                onKeyPress="return focusNext('remark','simpan', event)"
                onFocus="panggil('remark')"><?php echo $remark ?></textarea></td>
          </tr>
          <tr>
            <td align="left" colspan="3">
              <input type="submit" name="simpan" id="simpan" value="Simpan" class="but" onFocus="panggil('simpan')" />
              <input type="button" name="view" id="view" value="Close" class="but" onClick="window.close();" />
            </td>
          </tr>
        </table>
      </td>
      <td width="28" background="../../theme/green/bgpop_06a.jpg"></td>
    </tr>
    <tr height="28">
      <td width="28" background="../../theme/green/bgpop_07.jpg"></td>
      <td width="*" background="../../theme/green/bgpop_08a.jpg"></td>
      <td width="28" background="../../theme/green/bgpop_09.jpg"></td>
    </tr>
  </table>
</form>
</body>

</html>