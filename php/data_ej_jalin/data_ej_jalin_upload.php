<?php

$p_vendor = '';
if(isset($_REQUEST['vendor']))
    $p_vendor = $_REQUEST['vendor'];

$p_tanggal_ej = date('Y-m-d');
if(isset($_REQUEST['tanggal_ej']))
    $p_tanggal_ej = $_REQUEST['tanggal_ej'];

?>
<html>

<head>
    <title>SIM [Upload EJ Jalin]</title>
    <link rel="stylesheet" type="text/css" href="../style/style.css">
    <link rel="stylesheet" type="text/css" href="../style/tooltips.css">
    <script language="JavaScript" src="../script/tooltips.js"></script>
    <script language="javascript" src="../script/tools.js"></script>
    <script language="JavaScript">

        function cek_form() {
            var p_file = document.upload_jalin.p_file.value;
            var vendorCode = document.upload_jalin.vendorCode.value;
            var ejDate = document.upload_jalin.ejDate.value;

            if (p_file.length == 0) {
                alert("File tidak boleh kosong");
                document.upload_jalin.p_file.focus()
                return false;
            }

            if (vendorCode.length == 0) {
                alert("Vendor tidak boleh kosong");
                return false;
            }

            if (ejDate.length == 0) {
                alert("Tanggal EJ tidak boleh kosong");
                return false;
            }

        }

        function panggil(elem) {
            var lain = new Array('p_file');

            for (i = 0; i < lain.length; i++) {
                if (lain[i] == elem) {
                    document.getElementById(elem).style.background = '#4cff15';
                } else {
                    document.getElementById(lain[i]).style.background = '#FFFFFF';
                }
            }
        }

        function makeFileList() {
			var input = document.getElementById("p_file");
			var ul = document.getElementById("fileList");
			while (ul.hasChildNodes()) {
				ul.removeChild(ul.firstChild);
			}
			for (var i = 0; i < input.files.length; i++) {
				var li = document.createElement("li");
				li.innerHTML = input.files[i].name;
				ul.appendChild(li);
			}
			if(!ul.hasChildNodes()) {
				var li = document.createElement("li");
				li.innerHTML = 'Tidak ada file dipilih';
				ul.appendChild(li);
			}
		}

    </script>
</head>

<body topmargin="0" leftmargin="0" marginheight="0" marginwidth="0" style="background-color:#dcdfc4"
    onload="document.getElementById('p_file').focus()">
    <table border="0" cellpadding="0" cellspacing="0" width="100%">
        <tr height="58">
            <td width="28" background="../images/default/bgpop_01.jpg">&nbsp;</td>
            <td width="*" background="../images/default/bgpop_02a.jpg">
                <div align="center" style="color:#FFFFFF; font-size:16px; font-weight:bold">
                    .: Upload EJ Jalin :.
                </div>
            </td>
            <td width="28" background="../images/default/bgpop_03.jpg">&nbsp;</td>
        </tr>
        <tr height="150">
            <td width="28" background="../images/default/bgpop_04a.jpg">&nbsp;</td>
            <td width="0" style="background-color:#FFFFFF">
                <!-- CONTENT GOES HERE //--->
                <form action="data_ej_jalin_upload_proses_v2.php" method="post" name="upload_jalin" onSubmit="return cek_form()" enctype="multipart/form-data">
                    <input type="hidden" name="vendorCode" id="vendorCode" value="<?php echo $p_vendor?>">
                    <input type="hidden" name="ejDate" id="ejDate" value="<?php echo $p_tanggal_ej?>">
                    <table border="0" width="95%" cellpadding="2" cellspacing="2" align="center">
                        <!-- TABLE CONTENT -->
                        <tr>
                            <td width="20%"><strong>File EJ</strong></td>
                            <td>
                                <input type="file" name="p_file[]" id="p_file" accept=".txt" onFocus="panggil('p_file')" multiple="" onChange="makeFileList();">
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <ul id="fileList"><li>Tidak ada file dipilih</li></ul>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <div align="center">
                                    <input type="submit" value="Simpan" name="simpan" id="simpan" class="but"
                                        onFocus="panggil('simpan')">&nbsp;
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