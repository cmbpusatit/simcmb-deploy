<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/theme.php");
require_once("../../include/sessioninfo.php");
OpenDb();
$s_user = $_SESSION['login'];
$G_LOGO = $_SESSION['G_LOGO'];
$g_title = "data_remaining_cash";
$g_nama_applikasi = "cmb";
$g_nama_user = $s_user;
if ($s_user == "Admin") {
  $g_nama_user = "Administrator";
}
$g_tanggal_ini = date("d") . " " . getBulanSingkat(date("m")) . " " . date("Y");
$g_hari_ini = GetHari(date("Ymd"));

$cabang = "";
if (isset($_REQUEST["cabang"]))
  $cabang = $_REQUEST["cabang"];

$tanggal_isi = "";
if (isset($_REQUEST["tanggal_isi"]))
  $tanggal_isi = $_REQUEST["tanggal_isi"];


?>
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <title>UPLOAD DATA RBC CRM 2025</title>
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
        <form method="post" id="fff" enctype="multipart/form-data" action="data_struk_atm_import_proses_crm_2025.php">
          <table class="tab" id="table" border="0" style="border-collapse:collapse" width="100%" align="center"
            bordercolor="#000000">
            <tr>
              <td>
                <h1>UPLOAD DATA RBC CRM 2025</h1>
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

                <input type=hidden id=cabang name=cabang value="<?php echo $cabang ?>">
                <input type=hidden id=tanggal_isi name=tanggal_isi value="<?php echo $tanggal_isi ?>">
              </TD>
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
  </TD>
  </TR>
  <!--End Content -->
  <script language='JavaScript'>
    Tables('table', 1, 0);
  </script>
  </TABLE>
</BODY>

</HTML>