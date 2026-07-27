<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/sessioninfo.php");

$startTime  = date('Y-m-d H:i:s');

$createdBy  = $_SESSION['login'];  
$createdAt  = date('Y-m-d H:i:s');

$vendorCode = $_REQUEST["vendorCode"];
$ejDate     = $_REQUEST["ejDate"];
$processId  = 1;
$oksukses   = 0;
$okgagal    = 0;

// Delete content by username
$koneksi->query("DELETE FROM tJalinContentV2 WHERE createdBy = '$createdBy'");

// Insert tJalinHeaderV2
$insHeader = $koneksi->query("INSERT INTO tJalinHeaderV2 SET vendorCode = '$vendorCode', ejDate = '$ejDate', createdBy = '$createdBy', createdAt = '$createdAt'");

$processId = mysqli_insert_id($koneksi);

$values = [];

for ($i = 0; $i < count($_FILES['p_file']['name']); $i++) {
    $fileTmp    = $_FILES["p_file"]["tmp_name"][$i];  
    $fileName   = $_FILES["p_file"]["name"][$i];  
    $fileSize   = $_FILES["p_file"]["size"][$i];  
    $fileError  = $_FILES["p_file"]["error"][$i];  

    if ($fileSize > 0 && $fileError == 0) 
    {
        $fileContent = file_get_contents($fileTmp);
        $fileContent = preg_replace('/\015/', '<br>', $fileContent); 
        $fileContent = str_replace('', '', $fileContent);
        $lines = explode('<br>', $fileContent);

        foreach ($lines as $key => $value) {
            $value = trim($value);
            $value = str_replace("'", "`", $value); 
            $value = preg_replace('/[\x00-\x1F\x7F]/u', '', $value);

            if ($value === 'TID|Trace number|Participant ID|Transaction time|Journal time|Text') {
                unset($lines[$key]);
                continue; // Lanjutkan ke iterasi berikutnya
            }

            if (!empty($value)) {

                list($TID, $traceNumber, $participantID, $transactionTime, $journalTime, $text) = explode('|', $koneksi->real_escape_string($value));

                $values[] = "('$processId', '$fileName', '$TID', '$traceNumber', '$participantID', '$transactionTime', '$journalTime', '$text', '$createdBy', '$createdAt')";
            }
        }
    }
}

// Batch insert if values are present
if (count($values) > 0) {
    $batchRowdata = "INSERT INTO tJalinContentV2 (processID, fileName, TID, traceNumber, participantID, transactionTime, journalTime, text, createdBy, createdAt) VALUES " . implode(',', $values);
    if ($koneksi->query($batchRowdata)) {
        $oksukses = count($values);
    } else {
        $okgagal = count($values);
    }
}

include "tJalinReplenishV2.php";
include "tJalinReturnV2.php";
include "tJalinWithdrawalV2.php";

$endTime  = date('Y-m-d H:i:s');

include "tJalinHeaderV2.php";
?>
<html>

<head>
    <title>SIM [Proses Upload EJ Jalin]</title>
    <link rel="stylesheet" type="text/css" href="../style/style.css">
    <link rel="stylesheet" type="text/css" href="../style/tooltips.css">
    <script language="JavaScript" src="../script/tooltips.js"></script>
    <script language="javascript" src="../script/tools.js"></script>
</head>

<body topmargin="0" leftmargin="0" marginheight="0" marginwidth="0" style="background-color:#dcdfc4"
    onload="document.getElementById('p_file').focus()">
    <script language="JavaScript">   
        opener.refresh();   
    </script>
    <table border="0" cellpadding="0" cellspacing="0" width="100%">
        <tr height="58">
            <td width="28" background="../images/default/bgpop_01.jpg">&nbsp;</td>
            <td width="*" background="../images/default/bgpop_02a.jpg">
                <div align="center" style="color:#FFFFFF; font-size:16px; font-weight:bold">
                    .: Proses Upload EJ Jalin :.
                </div>
            </td>
            <td width="28" background="../images/default/bgpop_03.jpg">&nbsp;</td>
        </tr>
        <tr height="150">
            <td width="28" background="../images/default/bgpop_04a.jpg">&nbsp;</td>
            <td width="0" style="background-color:#FFFFFF">
                <!-- CONTENT GOES HERE //--->
                <table border="0" width="95%" cellpadding="2" cellspacing="2" align="center">
                    <!-- TABLE CONTENT -->
                    <tr>
                        <td width="20%"><strong>Created_By</strong></td>
                        <td>:&nbsp;<?=$createdBy?></td>
                    </tr>
                    <tr>
                        <td width="20%"><strong>Process_OK</strong></td>
                        <td>:&nbsp;<?=$oksukses?></td>
                    </tr>
                    <tr>
                        <td width="20%"><strong>Process_Failed</strong></td>
                        <td>:&nbsp;<?=$okgagal?></td>
                    </tr>
                    <tr>
                        <td width="20%"><strong>Process_Time</strong></td>
                        <td>:&nbsp;<?=$startTime . ' s/d ' . $endTime?></td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <div align="center">
                                <input type="button" value="Tutup" name="batal" class="but"
                                    onClick="window.close();">
                            </div>
                        </td>
                    </tr>
                </table>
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