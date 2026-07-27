<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/theme.php");
require_once("../../include/sessioninfo.php");
OpenDb();
$s_user = $_SESSION[login];
$G_LOGO = $_SESSION[G_LOGO];
$g_title = "data_remaining_cash";
$g_nama_applikasi = "cmb";
$g_nama_user = $s_user;
if ($s_user == "Admin") {
  $g_nama_user = "Administrator";
}
$g_tanggal_ini = date("d") . " " . getBulanSingkat(date("m")) . " " . date("Y");
$g_hari_ini = GetHari(date("Ymd"));

$id = "";
if (isset($_REQUEST["id"]))
  $id = $_REQUEST["id"];

$terminal_id = "";
if (isset($_REQUEST["terminal_id"]))
  $terminal_id = $_REQUEST["terminal_id"];

$id_atm = "";
if (isset($_REQUEST["id_atm"]))
  $id_atm = $_REQUEST["id_atm"];

$cabang = "";
if (isset($_REQUEST["cabang"]))
  $cabang = $_REQUEST["cabang"];

$tanggal_isi = "";
if (isset($_REQUEST["tanggal_isi"]))
  $tanggal_isi = $_REQUEST["tanggal_isi"];


$denomination = "";
if (isset($_REQUEST["denomination"]))
  $denomination = $_REQUEST["denomination"];

$flm_vendor = "";
if (isset($_REQUEST["flm_vendor"]))
  $flm_vendor = $_REQUEST["flm_vendor"];

$persen_remaining = "";
if (isset($_REQUEST["persen_remaining"]))
  $persen_remaining = $_REQUEST["persen_remaining"];

$region = "";
if (isset($_REQUEST["region"]))
  $region = $_REQUEST["region"];

$begining_cash = "";
if (isset($_REQUEST["begining_cash"]))
  $begining_cash = $_REQUEST["begining_cash"];

$location = "";
if (isset($_REQUEST["location"]))
  $location = $_REQUEST["location"];

$service_hours = "";
if (isset($_REQUEST["service_hours"]))
  $service_hours = $_REQUEST["service_hours"];

$last_withdrawal_time = "";
if (isset($_REQUEST["last_withdrawal_time"]))
  $last_withdrawal_time = $_REQUEST["last_withdrawal_time"];

$last_replenishment_time = "";
if (isset($_REQUEST["last_replenishment_time"]))
  $last_replenishment_time = $_REQUEST["last_replenishment_time"];

$posting_date = "";
if (isset($_REQUEST["posting_date"]))
  $posting_date = $_REQUEST["posting_date"];

$tanggal = "";
if (isset($_REQUEST["tanggal"]))
  $tanggal = $_REQUEST["tanggal"];

$jam = "";
if (isset($_REQUEST["jam"]))
  $jam = $_REQUEST["jam"];

$nama_file = "";
if (isset($_REQUEST["nama_file"]))
  $nama_file = $_REQUEST["nama_file"];

$set_schedule = "";
if (isset($_REQUEST["set_schedule"]))
  $set_schedule = $_REQUEST["set_schedule"];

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

$page = "";
if (isset($_REQUEST["page"]))
  $page = $_REQUEST["page"];


?>
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <title>UPLOAD DATA RBC CRM</title>
  <link rel="icon" type="image/ico" href="../../upload/<?php echo $G_LOGO ?>" />
</head>

<body onload="document.getElementById('id').focus()">
  <TABLE align=center border=0 width="98%" height="100%" cellpadding="0" cellspacing="0">
    <TR height=5>
      <TD colspan=2><img width="70px" height="30px" src="../../upload/<?php echo $G_LOGO ?>"></TD>
    </TR>
    <TR height=3 bgcolor=gray>
      <TD colspan=2></TD>
    </TR>
    <TR height=3 bgcolor=gray>
      <TD colspan=2></TD>
    </TR>
    <!-- Start Content -->
    <TR valign=top>
      <TD colspan=2 width="100%">
        <form method="post" id="fff" enctype="multipart/form-data" action="data_struk_atm_import_proses_crm_test.php">
          <table class="tab" id="table" border="0" style="border-collapse:collapse" width="100%" align="center"
            bordercolor="#000000">
            <tr>
              <td>
                <h1>UPLOAD DATA RBC CRM</h1>
                <h3>CABANG = <?php echo $cabang ?></h3>
              </td>
            </tr>
            <tr>
              <td>

                Silakan Pilih File EJ CRM: <input name="userfile[]" id="userfile" type="file" multiple=""
                  onChange="makeFileList();" required>


                <ul id="fileList">
                  <li>No Files Selected</li>
                </ul>

                <script type="text/javascript">
                  function makeFileList() {
                    var input = document.getElementById("userfile");
                    var ul = document.getElementById("fileList");
                    while (ul.hasChildNodes()) {
                      ul.removeChild(ul.firstChild);
                    }
                    for (var i = 0; i < input.files.length; i++) {
                      var li = document.createElement("li");
                      li.innerHTML = input.files[i].name;
                      ul.appendChild(li);
                    }
                    if (!ul.hasChildNodes()) {
                      var li = document.createElement("li");
                      li.innerHTML = 'No Files Selected';
                      ul.appendChild(li);
                    }
                  }
                </script>


                <input type=hidden id=id name=id value="<?php echo $id ?>">
                <input type=hidden id=id_atm name=id_atm value="<?php echo $id_atm ?>">
                <input type=hidden id=terminal_id name=terminal_id value="<?php echo $terminal_id ?>">
                <input type=hidden id=denomination name=denomination value="<?php echo $denomination ?>">
                <input type=hidden id=flm_vendor name=flm_vendor value="<?php echo $flm_vendor ?>">
                <input type=hidden id=persen_remaining name=persen_remaining value="<?php echo $persen_remaining ?>">
                <input type=hidden id=region name=region value="<?php echo $region ?>">
                <input type=hidden id=begining_cash name=begining_cash value="<?php echo $begining_cash ?>">
                <input type=hidden id=location name=location value="<?php echo $location ?>">
                <input type=hidden id=service_hours name=service_hours value="<?php echo $service_hours ?>">
                <input type=hidden id=last_withdrawal_time name=last_withdrawal_time
                  value="<?php echo $last_withdrawal_time ?>">
                <input type=hidden id=last_replenishment_time name=last_replenishment_time
                  value="<?php echo $last_replenishment_time ?>">
                <input type=hidden id=posting_date name=posting_date value="<?php echo $posting_date ?>">
                <input type=hidden id=tanggal name=tanggal value="<?php echo $tanggal ?>">
                <input type=hidden id=jam name=jam value="<?php echo $jam ?>">
                <input type=hidden id=nama_file name=nama_file value="<?php echo $nama_file ?>">
                <input type=hidden id=set_schedule name=set_schedule value="<?php echo $set_schedule ?>">
                <input type=hidden id=remark name=remark value="<?php echo $remark ?>">
                <input type=hidden id=created_by name=created_by value="<?php echo $created_by ?>">
                <input type=hidden id=created_date name=created_date value="<?php echo $created_date ?>">
                <input type=hidden id=updated_by name=updated_by value="<?php echo $updated_by ?>">
                <input type=hidden id=cabang name=cabang value="<?php echo $cabang ?>">
                <input type=hidden id=tanggal_isi name=tanggal_isi value="<?php echo $tanggal_isi ?>">
                <input type=hidden id=updated_date name=updated_date value="<?php echo $updated_date ?>">
                <input type="hidden" id="cabang2" name="cabang2" value="<?php echo $cabang ?>">
              </TD>
            </tr>
            <tr>
              <td>
                Action : <select name="st" id="st" onchange="cst()" required>
                  <option value="upload">Upload Data</option>
                  <option value="cek">Cek Isi Data</option>
                </select>
              </td>
            </tr>
            <tr>
              <td>
                <br><input name="upload" type="submit" value="Upload">
              </td>
            </tr>
          </table>
        </form>
      </TD>
    </TR>
  </table>
  </form>
  <script>
    function cst() {
      var val = document.getElementById("st").value;
      var url;
      if (val == 'cek') {
        url = 'data_struk_atm_import_proses_crm.php';
      } else {
        url = 'data_struk_atm_import_proses_crm_test.php';
      }
      document.getElementById("fff").setAttribute("action", "" + url + "");
    }
  </script>
  </TD>
  </TR>
  <!--End Content -->
  <script language='JavaScript'>
    Tables('table', 1, 0);    
  </script>
  <?php if ($page == 0) {
    $disback = "style='visibility:hidden;'";
    $disnext = "style='visibility:visible;'";
  }
  if ($page < $total & $page > 0) {
    $disback = "style='visibility:visible;'";
    $disnext = "style='visibility:visible;'";
  }
  if ($page == $total - 1 & $page > 0) {
    $disback = "style='visibility:visible;'";
    $disnext = "style='visibility:hidden;'";
  }
  if ($page == $total - 1 & $page == 0) {
    $disback = "style='visibility:hidden;'";
    $disnext = "style='visibility:hidden;'";
  }
  ?>
  </TABLE>
</BODY>

</HTML>