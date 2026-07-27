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

$p_xid2 = '';
if(isset($_REQUEST['xid2']))
    $p_xid2 = $_REQUEST['xid2'];

$p_filename = '';
if(isset($_REQUEST['p_filename']))
    $p_filename = $_REQUEST['p_filename'];

$p_tracenumber = '';
if(isset($_REQUEST['p_tracenumber']))
    $p_tracenumber = $_REQUEST['p_tracenumber'];

$p_participantid = '';
if(isset($_REQUEST['p_participantid']))
    $p_participantid = $_REQUEST['p_participantid'];

$p_transactiontime = '';
if(isset($_REQUEST['p_transactiontime']))
    $p_transactiontime = $_REQUEST['p_transactiontime'];

$p_journaltime = '';
if(isset($_REQUEST['p_journaltime']))
    $p_journaltime = $_REQUEST['p_journaltime'];

$p_value = '';
if(isset($_REQUEST['p_value']))
    $p_value = $_REQUEST['p_value'];

$q = "SELECT 
a.contentID ,
a.processID ,
a.fileName ,
a.TID ,
a.traceNumber ,
a.participantID ,
a.transactionTime ,
a.journalTime ,
a.text ,
a.value
FROM
tJalinReturnV2 a
where
a.processID = '$p_xid'";
$sql = $koneksi->query($q);
$data = mysqli_fetch_array($sql);

if(isset($_REQUEST['simpan']))
{

    $updatedBy = $_SESSION['login'];
    $updatedAt = date('Y-m-d H:i:s');

    $p_value = str_replace('.', '', $p_value);

    $q = "UPDATE tJalinReturnV2
        SET
        fileName = '$p_filename',
        traceNumber = '$p_tracenumber',
        participantID = '$p_participantid',
        transactionTime = '$p_transactiontime',
        journalTime = '$p_journaltime',
        value = '$p_value'
        WHERE
        processID = '$p_xid'";

    $sql = $koneksi->query($q);

    if($sql)
    {

        $getMinReturn = GetValue2024("tJalinReturnV2", "min(traceNumber) traceNumber, min(journalTime) journalTime, min(value) retAmount", "processID = '$p_xid'");

        //update header
        $q2 = "UPDATE tJalinHeaderV2 set retTraceNumber = '$getMinReturn[traceNumber]', retJournalTime = '$getMinReturn[journalTime]', retAmount = '$getMinReturn[retAmount]' WHERE processID = '$p_xid'";
        $sql2 = $koneksi->query($q2);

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
        alert('Ada kesalahan dalam proses edit, silahkan kontak administrator SIM untuk info lebih lanjut..')
        </script>   
        <?php
    }
}

?>
<html>

<head>
    <title>SIM [Return EJ Jalin]</title>
    <script src="../script/SpryValidationSelect.js" type="text/javascript"></script>
    <link href="../script/SpryValidationSelect.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" type="text/css" href="../style/style.css">
    <link rel="stylesheet" type="text/css" href="../style/tooltips.css">
    <script language="javascript" src="../script/tooltips.js"></script>
    <script language="javascript" src="../script/tables.js"></script>
    <script language="javascript" src="../script/tools.js"></script>
    <script language="JavaScript">

        function cek_form() {
            var p_filename = document.return_jalin.p_filename.value;
            var p_tracenumber = document.return_jalin.p_tracenumber.value;
            var p_participantid = document.return_jalin.p_participantid.value;
            var p_transactiontime = document.return_jalin.p_transactiontime.value;
            var p_journaltime = document.return_jalin.p_journaltime.value;
            var p_value = document.return_jalin.p_value.value;

            if (p_filename.length == 0) {
                alert("File_Name tidak boleh kosong");
                document.return_jalin.p_filename.focus()
                return false;
            }

            if (p_tracenumber.length == 0) {
                alert("Trace_Number tidak boleh kosong");
                document.return_jalin.p_tracenumber.focus()
                return false;
            }

            if (p_participantid.length == 0) {
                alert("Participant_ID tidak boleh kosong");
                document.return_jalin.p_participantid.focus()
                return false;
            }

            if (p_transactiontime.length == 0) {
                alert("Transaction_Time tidak boleh kosong");
                document.return_jalin.p_transactiontime.focus()
                return false;
            }

            if (p_journaltime.length == 0) {
                alert("Journal_Time tidak boleh kosong");
                document.return_jalin.p_journaltime.focus()
                return false;
            }
            
            if (p_value.length == 0) {
                alert("Value tidak boleh kosong");
                document.return_jalin.p_value.focus()
                return false;
            }

        }

        function panggil(elem) {
            var lain = new Array('p_filename', 'p_tracenumber', 'p_participantid', 'p_transactiontime', 'p_journaltime', 'value');

            for (i = 0; i < lain.length; i++) {
                if (lain[i] == elem) {
                    document.getElementById(elem).style.background = '#4cff15';
                } else {
                    document.getElementById(lain[i]).style.background = '#FFFFFF';
                }
            }
        }

        function edit(xid2){
            const xid = '<?=$p_xid?>';
            document.location.href = "data_ej_jalin_v2_return.php?xid=" + xid +
            "&xid2=" + xid2
        }

    </script>
</head>

<body topmargin="0" leftmargin="0" marginheight="0" marginwidth="0" style="background-color:#dcdfc4"
    onload="document.getElementById('p_filename').focus()">
    <table border="0" cellpadding="0" cellspacing="0" width="100%">
        <tr height="58">
            <td width="28" background="../images/default/bgpop_01.jpg">&nbsp;</td>
            <td width="*" background="../images/default/bgpop_02a.jpg">
                <div align="center" style="color:#FFFFFF; font-size:16px; font-weight:bold">
                    .: Return EJ Jalin :.
                </div>
            </td>
            <td width="28" background="../images/default/bgpop_03.jpg">&nbsp;</td>
        </tr>
        <tr height="150">
            <td width="28" background="../images/default/bgpop_04a.jpg">&nbsp;</td>
            <td width="0" style="background-color:#FFFFFF">
                <!-- CONTENT GOES HERE //--->
                <form action="data_ej_jalin_v2_return.php" method="post" name="return_jalin" onSubmit="return cek_form()" enctype="multipart/form-data">
                    <input type="hidden" name="xid" id="xid" value="<?php echo $p_xid?>" />
                    <input type="hidden" name="xid2" id="xid2" value="<?php echo $p_xid2?>" />
                    <input type="hidden" name="TID" id="TID" value="<?php echo $data['TID']?>" />
                    <table border="0" width="95%" cellpadding="2" cellspacing="2" align="center">
                        <!-- TABLE CONTENT -->
                        <tr>
                            <td width="20%"><strong>File_Name</strong></td>
                            <td>
                                <input type="text" name="p_filename" id="p_filename" onFocus="panggil('p_filename')" value="<?=$data['fileName']?>" />
                            </td>
                        </tr>
                        <tr>
                            <td width="20%"><strong>Trace_Number</strong></td>
                            <td>
                                <input type="number" name="p_tracenumber" id="p_tracenumber" onFocus="panggil('p_tracenumber')" value="<?=$data['traceNumber']?>" />
                            </td>
                        </tr>
                        <tr>
                            <td width="20%"><strong>Participant_ID</strong></td>
                            <td>
                                <input type="number" name="p_participantid" id="p_participantid" onFocus="panggil('p_participantid')" value="<?=$data['participantID']?>" />
                            </td>
                        </tr>
                        <tr>
                            <td width="20%"><strong>Transaction_Time</strong></td>
                            <td>
                                <input type="text" name="p_transactiontime" id="p_transactiontime" onFocus="panggil('p_transactiontime')" value="<?=$data['transactionTime']?>" />
                            </td>
                        </tr>
                        <tr>
                            <td width="20%"><strong>Journal_Time</strong></td>
                            <td>
                                <input type="text" name="p_journaltime" id="p_journaltime" onFocus="panggil('p_journaltime')" value="<?=$data['journalTime']?>" />
                            </td>
                        </tr>
                        <tr>
                            <td width="20%"><strong>Value</strong></td>
                            <td>
                                <input type="text" name="p_value" id="p_value" onFocus="panggil('p_value')" value="<?=$data['value']?>" />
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