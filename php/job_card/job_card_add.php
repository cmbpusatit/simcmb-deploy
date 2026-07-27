<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/theme.php");
require_once("../../include/sessioninfo.php");
require_once("../../classes/tc_calendar.php");
$s_user = $_SESSION['login'];
$s_panggilan = $_SESSION[panggilan];
$s_unit = $_SESSION[unit];
$sub_unit = $_SESSION[sub_unit];
OpenDb();

$fokus = "tanggal";
if (isset($_REQUEST["fokus"]))
  $fokus = $_REQUEST["fokus"];

$id = "";
if (isset($_REQUEST["id"]))
  $id = $_REQUEST["id"];

$id_atm = "";
if (isset($_REQUEST["id_atm"]))
  $id_atm = $_REQUEST["id_atm"];

$vendor = "##";
if (isset($_REQUEST["vendor"]))
  $vendor = $_REQUEST["vendor"];

$vendor_ori = $vendor;

list($db_2, $vendor) = explode('##', $vendor);

$petugas_flm = "";
if (isset($_REQUEST["petugas_flm"]))
  $petugas_flm = $_REQUEST["petugas_flm"];

$tanggal = date('Y-m-d');
if (isset($_REQUEST["tanggal"]))
  $tanggal = $_REQUEST["tanggal"];

$jam_mulai = date("H:i:s");
if (isset($_REQUEST["jam_mulai"]))
  $jam_mulai = $_REQUEST["jam_mulai"];

$jam_selesai = date("H:i:s");
if (isset($_REQUEST["jam_selesai"]))
  $jam_selesai = $_REQUEST["jam_selesai"];

$file_upload = "";
if (isset($_REQUEST["file_upload"]))
  $file_upload = $_REQUEST["file_upload"];

$file_upload_foto = "";
if (isset($_REQUEST["file_upload_foto"]))
  $file_upload_foto = $_REQUEST["file_upload_foto"];

$remark = "";
if (isset($_REQUEST["remark"]))
  $remark = $_REQUEST["remark"];

$problem = "";
if (isset($_REQUEST["problem"]))
  $problem = $_REQUEST["problem"];

$security = "";
if (isset($_REQUEST["security"]))
  $security = $_REQUEST["security"];

$start_problem = date("H:i:s");
if (isset($_REQUEST["start_problem"]))
  $start_problem = $_REQUEST["start_problem"];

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

  // if($problem=="CASH HANDLER" || $problem=='GANTUNG KASET' || $problem=='PINDAH KASET' && !empty($_FILES['file_upload']['name'])){
  //   $name=$_FILES['file_upload']['name'];
  //   $nama_file=date('Ymd').str_replace(" ","_",$name);
  //   $tmp_name=$_FILES['file_upload']['tmp_name'];
  //   $nama_folder="../../upload/video/";
  //   $file_baru=$nama_folder.basename($nama_file);
  //   move_uploaded_file($tmp_name,$file_baru);

  //   $name=$_FILES['file_upload_foto']['name'];
  //   $nama_file_foto=date('Ymd').str_replace(" ","_",$name);
  //   $tmp_name=$_FILES['file_upload_foto']['tmp_name'];
  //   $nama_folder="../../upload/";
  //   $file_baru=$nama_folder.basename($nama_file_foto);
  //   move_uploaded_file($tmp_name,$file_baru);
  // }

  // Fungsi untuk kompres gamber sebelum upload
  function compressImage($source, $destination, $quality)
  {
    // mendapatkan info image
    $imgInfo = getimagesize($source);
    $mime = $imgInfo['mime'];
    // membuat image baru
    switch ($mime) {
      // proses kode memilih tipe tipe image 
      case 'image/jpeg':
        $image = imagecreatefromjpeg($source);
        break;
      case 'image/png':
        $image = imagecreatefrompng($source);
        break;
      case 'image/gif':
        $image = imagecreatefromgif($source);
        break;
      default:
        $image = imagecreatefromjpeg($source);
    }

    // Menyimpan image dengan ukuran yang baru
    imagejpeg($image, $destination, $quality);

    // Return image
    return $destination;
  }

  if (!empty($_FILES['file_upload_foto']['name'])) {
    $name = $_FILES['file_upload_foto']['name'];
    $nama_file_foto = date('Ymd') . str_replace(" ", "_", $name);
    $tmp_name = $_FILES['file_upload_foto']['tmp_name'];
    $nama_folder = "../../upload/";
    $file_baru = $nama_folder . basename($nama_file_foto);

    // Ukuran Kompresi 75 (bisa diganti dengan yang lain)
    compressImage($tmp_name, $file_baru, 30);
    // move_uploaded_file($tmp_name,$file_baru);
  }

  if (!empty($_FILES['file_upload_foto2']['name'])) {
    $name = $_FILES['file_upload_foto2']['name'];
    $nama_file_foto2 = date('Ymd') . str_replace(" ", "_", $name);
    $tmp_name = $_FILES['file_upload_foto2']['tmp_name'];
    $nama_folder = "../../upload/";
    $file_baru = $nama_folder . basename($nama_file_foto2);
    // move_uploaded_file($tmp_name,$file_baru);
    compressImage($tmp_name, $file_baru, 30);
  }

  if (!empty($_FILES['file_upload_foto3']['name'])) {
    $name = $_FILES['file_upload_foto3']['name'];
    $nama_file_foto3 = date('Ymd') . str_replace(" ", "_", $name);
    $tmp_name = $_FILES['file_upload_foto3']['tmp_name'];
    $nama_folder = "../../upload/";
    $file_baru = $nama_folder . basename($nama_file_foto3);
    // move_uploaded_file($tmp_name,$file_baru);
    compressImage($tmp_name, $file_baru, 30);
  }

  OpenDb();
  $query = "insert into job_card set   
				 tanggal = '$tanggal', 
				 petugas_flm = '$petugas_flm', 
				 id_atm = '$id_atm', 
				 vendor = '$vendor', 
				 start_problem = '$start_problem',  
				 jam_mulai = '$jam_mulai', 
				 jam_selesai = '$jam_selesai', 
				 keterangan = '$remark', 
				 problem = '$problem', 
				 file_upload_foto = '$nama_file_foto', 
				 file_upload_foto_2 = '$nama_file_foto2', 
				 file_upload_foto_3 = '$nama_file_foto3', 
				 security = '$security', 
				 created_by = '$created_by', 
				 created_date = '$created_date' ";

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
// if ($GN != "OK") 
// {    
// OpenDb();    
// $sql ="select * from job_card where id = '$id'";    
// $result =mysqli_query($koneksi,$sql);    
// while ($row = @mysqli_fetch_array($result))    
// {
//      $id = $row[id];    
//      $zona = $row[zona];    
//      $jumlah_kunci = $row[jumlah_kunci];    
//      $petugas_flm = $row[petugas_flm];    
//      $petugas_kuncen = $row[petugas_kuncen];    
//      $jam_terima = $row[jam_terima];    
//      $jam_kembali = $row[jam_kembali];    
//      $remark = $row[keterangan];  
//      $created_by = $row[created_by];  
//      $created_date = $row[created_date];  
//      $updated_by = $row[updated_by];  
//      $updated_date = $row[updated_date];  
// }    

// }    
?>
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <title>Tambah DATA JOB CARD</title>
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

  <!-- <script language="javascript">
$(function () {
  $("#petugas_flm").chosen({search_contains: true,no_results_text: "Petugas FLM Tidak Ditemukan",width:"90%"});
});
</script> -->

  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script>

  <script language="javascript">
    $(document).ready(function () {
      $('#petugas_flm').select2({ width: '90%' });
    });
    $(document).ready(function () {
      $('#id_atm').select2({ width: '90%' });
    });
    $(document).ready(function () {
      $('#vendor').select2({ width: '90%' });
    });
  </script>

  <script language="javascript">

    function BackView() {
      document.location.href = "job_card_report_view.php?tanggal=<?php echo $tanggal ?>&OK=OK";
    }

    function show_wait(areaId) {
      var x = document.getElementById("waitBox").innerHTML;
      document.getElementById(areaId).innerHTML = x;
    }
    //--  

    function focusNext(pKolom, elemName, evt) {

      var tanggal = document.form1.tanggal.value;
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
            document.location.href = "job_card_add.php?tanggal=" + tanggal;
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
      document.location.href = "job_card_add.php?tanggal=<?php echo $tanggal ?>&GN=OK";
    }

    function panggil(elem) {
      var lain = new Array('security', 'problem', 'petugas_flm', 'vendor', 'tanggal', 'jam_mulai', 'jam_selesai', 'start_problem', 'id_atm', 'file_upload', 'remark');

      for (i = 0; i < lain.length; i++) {
        if (lain[i] == elem) {
          document.getElementById(elem).style.background = '#4cff15';
        } else {
          document.getElementById(lain[i]).style.background = '#FFFFFF';
        }
      }
    }

    function cek() {
      var id_kendaraan = document.form1.id_kendaraan.value;
      var jenis_kendaraan = document.form1.jenis_kendaraan.value;
      var nomor_polisi = document.form1.nomor_polisi.value;
      var remark = document.form1.remark.value;
      if (id_kendaraan.length == 0) {
        alert("Anda Harus Mengisikan Data Untuk Id Kendaraan!");
        document.form1.id_kendaraan.focus();
        return false;
      }

      if (jenis_kendaraan.length == 0) {
        alert("Anda Harus Mengisikan Data Untuk Jenis Kendaraan!");
        document.form1.jenis_kendaraan.focus();
        return false;
      }

      if (nomor_polisi.length == 0) {
        alert("Anda Harus Mengisikan Data Untuk Nomor Polisi!");
        document.form1.nomor_polisi.focus();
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
<form id="form1" name="form1" enctype="multipart/form-data" method="post" action="job_card_add.php">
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
              <div align="center">TAMBAH DATA JOB CARD</div>
            </td>
          </tr>
          <tr>
            <td width="30%"><strong>TANGGAL</strong></td>
            <td width="70%" colspan="2"><input type="date" required="" autocomplete="off" name="tanggal" id="tanggal"
                size="30" value="<?php echo $tanggal ?>" onKeyPress="return focusNext('tanggal','tanggal',event)"
                onFocus="showhint('Tanggal Tidak Boleh Kosong !', this, event, '100px');panggil('tanggal')" /></td>
          </tr>
          <tr>
            <td width="30%"><strong>VENDOR</strong></td>
            <td width="70%" colspan="2">
              <select required="" name="vendor" id="vendor" tabindex="13"
                onKeyPress="return focusNext('vendor','vendor',event)"
                onFocus="showhint('Anda Harus Memilih VENDOR !', this, event, '100px');panggil('vendor')"
                onchange="this.form.submit()">
                <option value="" <?php echo StringIsSelected("", $vendor_ori); ?>>Pilih</option>
                <?php
                $sql = "select concat(db_2,'##',vendor) db_2, nama_cabang from data_cabang where status_rbc = 'Y' order by nama_cabang";
                $result = mysqli_query($koneksi, $sql);
                while ($row = mysqli_fetch_array($result)) {
                  ?>
                  <option value="<?php echo $row[db_2] ?>" <?php echo StringIsSelected($row[db_2], $vendor_ori); ?>>
                    <?php echo $row[nama_cabang] ?> </option>
                <?php
                }
                ?>
              </select>
            </td>
          </tr>
          <tr>
            <td width="30%"><strong>ID ATM</strong></td>
            <td width="70%" colspan="2">
              <select required="" name="id_atm" id="id_atm" tabindex="13"
                onKeyPress="return focusNext('id_atm','id_atm',event)"
                onFocus="showhint('Anda Harus Memilih ID ATM !', this, event, '100px');panggil('id_atm')">
                <option value="" <?php echo StringIsSelected("", $id_atm); ?>>Pilih</option>
                <?php
                $q = "select * from $db_2.data_mesin group by id_atm";
                $sql = $koneksi->query($q);
                while ($row = mysqli_fetch_array($sql)) {
                  ?>
                  <option value="<?php echo $row['id_atm'] ?>" <?php echo StringIsSelected($row['id_atm'], $id_atm); ?>>
                    <?php echo $row[id_atm] ?> </option>
                <?php
                }
                ?>
              </select>
            </td>
          </tr>
          <tr>
            <td width="30%"><strong>PETUGAS</strong></td>
            <td width="70%" colspan="2">
              <select required="" name="petugas_flm" id="petugas_flm" tabindex="3"
                onKeyPress="return focusNext('petugas_flm','petugas_flm',event)"
                onFocus="showhint('Anda Harus Memilih Petugas !', this, event, '100px');panggil('petugas_flm')">
                <option value="" <?php echo StringIsSelected("", $petugas_flm); ?>>Pilih</option>
                <?php
                $sql = "select * from data_pegawai order by nama_pegawai asc";
                $result = mysqli_query($koneksi, $sql);
                while ($row = mysqli_fetch_array($result)) {
                  ?>
                  <option value="<?php echo $row[id_pegawai] ?>" <?php echo StringIsSelected($row[id_pegawai], $petugas_flm); ?>><?php echo $row[nama_pegawai] . ' [ ' . $row['jabatan'] . ' ] ' ?> </option>
                <?php
                }
                ?>
              </select>
            </td>
          </tr>
          <tr>
            <td width="30%"><strong>KEGIATAN</strong></td>
            <td width="70%" colspan="2">
            <input type="text" required="" autocomplete="off" name="problem"
                id="problem" size="30" value="<?php echo $problem ?>"
                onKeyPress="return focusNext('problem','problem',event)"
                onFocus="showhint('KEGIATAN Tidak Boleh Kosong !', this, event, '100px');panggil('problem')" />
            </td>
          </tr>
          <tr>
            <td width="30%"><strong>START KEGIATAN</strong></td>
            <td width="70%" colspan="2"><input type="text" required="" autocomplete="off" name="start_problem"
                id="start_problem" size="30" value="<?php echo $start_problem ?>"
                onKeyPress="return focusNext('start_problem','start_problem',event)"
                onFocus="showhint('START KEGIATAN Tidak Boleh Kosong !', this, event, '100px');panggil('start_problem')" />
            </td>
          </tr>
          <tr>
            <td width="30%"><strong>JAM PENGERJAAN</strong></td>
            <?php
            if ($_SESSION['login'] == 'cmb_pusat1' || $_SESSION['login'] == 'developer1') {
              $jam_mulai = "";
              if (isset($_REQUEST['jam_mulai']))
                $jam_mulai = $_REQUEST['jam_mulai'];
              ?>
              <td width="70%" colspan="2"><input type="text" required="" autocomplete="off" name="jam_mulai"
                  id="jam_mulai" size="30" onKeyPress="return focusNext('jam_mulai','jam_mulai',event)"
                  onFocus="showhint('JAM PENGERJAAN Tidak Boleh Kosong !', this, event, '100px');panggil('jam_mulai')"
                  placeholder="Klik Kolom Untuk Scan QR Code" readonly="" value="<?= $jam_mulai ?>" onclick="scan_qr()" />
                <br>
                <font color=red>* Klik Kolom Jam Pengerjaan Untuk Scan QR Code</font>
              </td>
              <?php
            } else {
              ?>
              <td width="70%" colspan="2"><input type="text" required="" autocomplete="off" name="jam_mulai"
                  id="jam_mulai" size="30" value="<?php echo $jam_mulai ?>"
                  onKeyPress="return focusNext('jam_mulai','jam_mulai',event)"
                  onFocus="showhint('JAM PENGERJAAN Tidak Boleh Kosong !', this, event, '100px');panggil('jam_mulai')" />
              </td>
              <?php
            }
            ?>
          </tr>
          <tr>
            <td width="30%"><strong>JAM SELESAI</strong></td>
            <?php
            if ($_SESSION['login'] == 'cmb_pusat1' || $_SESSION['login'] == 'developer1') {
              $jam_selesai = "";
              if (isset($_REQUEST['jam_selesai']))
                $jam_selesai = $_REQUEST['jam_selesai'];
              ?>
              <td width="70%" colspan="2"><input type="text" required="" autocomplete="off" name="jam_selesai"
                  id="jam_selesai" size="30" onKeyPress="return focusNext('jam_selesai','jam_selesai',event)"
                  onFocus="showhint('JAM SELESAI Tidak Boleh Kosong !', this, event, '100px');panggil('jam_selesai')"
                  placeholder="Klik Kolom Untuk Scan QR Code" readonly="" value="<?= $jam_selesai ?>"
                  onclick="scan_qr_end()" />
                <br>
                <font color=red>* Klik Kolom Jam Selesai Untuk Scan QR Code</font>
              </td>
              <?php
            } else {
              ?>
              <td width="70%" colspan="2"><input type="text" required="" autocomplete="off" name="jam_selesai"
                  id="jam_selesai" size="30" value="<?php echo $jam_selesai ?>"
                  onKeyPress="return focusNext('jam_selesai','jam_selesai',event)"
                  onFocus="showhint('JAM SELESAI Tidak Boleh Kosong !', this, event, '100px');panggil('jam_selesai')" />
              </td>
              <?php
            }
            ?>
          </tr>
          <tr>
            <td width="30%"><strong>SECURITY</strong></td>
            <td width="70%" colspan="2"><input type="text" required="" autocomplete="off" name="security" id="security"
                size="30" value="<?php echo $security ?>" onKeyPress="return focusNext('security','remark',event)"
                onFocus="showhint('Security Tidak Boleh Kosong !', this, event, '100px');panggil('security')" /></td>
          </tr>

          <tr>
            <td><strong>Keterangan</strong></td>
            <td colspan="2"><textarea name="remark" autocomplete="off" id="remark" cols="40" rows="3"
                onKeyPress="return focusNext('remark','simpan', event)"
                onFocus="panggil('remark')"><?php echo $remark ?></textarea></td>
          </tr>

          <tr>
            <td width="30%"><strong>UPLOAD FOTO</strong></td>
            <td width="70%" colspan="2"><input type="file" autocomplete="off" name="file_upload_foto"
                id="file_upload_foto" size="30" value="<?php echo $file_upload_foto ?>"
                onKeyPress="return focusNext('file_upload_foto','file_upload_foto',event)"
                onFocus="showhint('FILE UPLOAD FOTO Tidak Boleh Kosong !', this, event, '100px');panggil('file_upload_foto')" />
            </td>
          </tr>
          <tr>
            <td width="30%"><strong>UPLOAD FOTO 2</strong></td>
            <td width="70%" colspan="2"><input type="file" autocomplete="off" name="file_upload_foto2"
                id="file_upload_foto2" size="30" value="<?php echo $file_upload_foto ?>"
                onKeyPress="return focusNext('file_upload_foto2','file_upload_foto2',event)"
                onFocus="showhint('FILE UPLOAD FOTO Tidak Boleh Kosong !', this, event, '100px');panggil('file_upload_foto2')" />
            </td>
          </tr>
          <tr>
            <td width="30%"><strong>UPLOAD FOTO 3</strong></td>
            <td width="70%" colspan="2"><input type="file" autocomplete="off" name="file_upload_foto3"
                id="file_upload_foto3" size="30" value="<?php echo $file_upload_foto3 ?>"
                onKeyPress="return focusNext('file_upload_foto3','file_upload_foto3',event)"
                onFocus="showhint('FILE UPLOAD FOTO Tidak Boleh Kosong !', this, event, '100px');panggil('file_upload_foto3')" />
            </td>
          </tr>
          <!-- <tr>  
      <td width="30%" ><strong>UPLOAD VIDEO</strong></td>  
        <td  width="70%" colspan="2"><input type="file" autocomplete="off"  name="file_upload" id="file_upload" size="30" value="<?php echo $file_upload ?>"  onKeyPress="return focusNext('file_upload','file_upload',event)" onFocus="showhint('FILE UPLOAD VIDEO Tidak Boleh Kosong !', this, event, '100px');panggil('file_upload')"/></td>  
    </tr> -->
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
<script>
  function get_p(val) {
    var tanggal = $("#tanggal").val();
    var petugas_flm = $("#petugas_flm").val();
    var id_atm = $("#id_atm").val();
    var vendor = $("#vendor").val();
    location.href = "job_card_add.php?tanggal=" + tanggal + "&petugas_flm=" + petugas_flm + "&id_atm=" + id_atm + "&vendor=" + vendor + "&problem=" + val;
  }
  function scan_qr() {
    var tanggal = $("#tanggal").val();
    var petugas_flm = $("#petugas_flm").val();
    var id_atm = $("#id_atm").val();
    var vendor = $("#vendor").val();
    var problem = $("#problem").val();
    var start_problem = $("#start_problem").val();
    newWindow("https://drc.simcmbonline.com/erp_91763574/php/job_card/job_card_scan_qr.php?tanggal=" + tanggal + "&petugas_flm=" + petugas_flm + "&id_atm=" + id_atm + "&vendor=" + vendor + "&problem=" + problem + "&start_problem=" + start_problem + "&type_qr=mulai", "TambahPegawai", "800", "400", "resizable=1,scrollbars=1,status=0,toolbar=0")
  }
  function scan_qr_end() {
    var tanggal = $("#tanggal").val();
    var petugas_flm = $("#petugas_flm").val();
    var id_atm = $("#id_atm").val();
    var vendor = $("#vendor").val();
    var problem = $("#problem").val();
    var start_problem = $("#start_problem").val();
    var jam_mulai = $("#jam_mulai").val();
    newWindow("https://drc.simcmbonline.com/erp_91763574/php/job_card/job_card_scan_qr.php?tanggal=" + tanggal + "&petugas_flm=" + petugas_flm + "&id_atm=" + id_atm + "&vendor=" + vendor + "&problem=" + problem + "&start_problem=" + start_problem + "&jam_mulai=" + jam_mulai + "&type_qr=akhir", "TambahPegawai", "800", "400", "resizable=1,scrollbars=1,status=0,toolbar=0")
  }
</script>