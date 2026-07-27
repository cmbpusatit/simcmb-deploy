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

$p_xfoc = '';
if(isset($_REQUEST['xfoc']))
    $p_xfoc = $_REQUEST['xfoc'];

$p_wJournal = '';
if(isset($_REQUEST['wJournal']))
    $p_wJournal = $_REQUEST['wJournal'];

$p_val = '';
if(isset($_REQUEST['val']))
    $p_val = $_REQUEST['val'];

$p_op = '';
if(isset($_REQUEST['op']))
    $p_op = $_REQUEST['op'];

if($p_op == 'ubah_status')
{
    $col = 'wJournalStart';
    $col2 = 'wJournalEnd';
    $pref = '>=';
    $pref2 = '<=';
    if($p_val == 'END')
    {
        $col = 'wJournalEnd';
        $col2 = 'wJournalStart';
        $pref = '<=';
        $pref2 = '>=';
    }

    $q = "UPDATE tJalinHeaderV2 SET $col = '$p_wJournal' WHERE processID = '$p_xid'";
    $sql = $koneksi->query($q);

    $hitungW = GetValue2024("tJalinWithdrawalV2 a, tJalinHeaderV2 b", "sum(a.sum_value) wSumAmount", "a.processID = b.processID and journalTime $pref $col and journalTime $pref2 $col2 AND a.processID = '$p_xid'");

    $q2 = "UPDATE tJalinHeaderV2 SET wSumAmount = '$hitungW[wSumAmount]' WHERE processID = '$p_xid'";
    $sql2 = $koneksi->query($q2);

    if($sql)
    {
        ?>
        <script language="JavaScript">   
         opener.refresh();   
         window.close();   
        </script>   
        <?php
    }
}

?>
<html>

<head>
    <title>SIM [Withdrawal EJ Jalin]</title>
    <script src="../script/SpryValidationSelect.js" type="text/javascript"></script>
    <link href="../script/SpryValidationSelect.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" type="text/css" href="../style/style.css">
    <link rel="stylesheet" type="text/css" href="../style/tooltips.css">
    <script language="javascript" src="../script/tooltips.js"></script>
    <script language="javascript" src="../script/tables.js"></script>
    <script language="javascript" src="../script/tools.js"></script>
    <script language="JavaScript">

        function ubah_status(xid2){
            const xid = '<?=$p_xid?>';
            document.location.href = "data_ej_jalin_v2_withdrawal.php?xid=" + xid +
            "&xid2=" + xid2+"&xfoc=status"+xid2
        }

        function setStatus(xid, wJournal, val){
            document.location.href = "data_ej_jalin_v2_withdrawal.php?xid=" + xid +
            "&wJournal=" + wJournal+"&val="+val+"&op=ubah_status"
        }

    </script>
</head>

<body topmargin="0" leftmargin="0" marginheight="0" marginwidth="0" style="background-color:#dcdfc4"
    onload="document.getElementById('<?=$p_xfoc?>').focus()">
    <table border="0" cellpadding="0" cellspacing="0" width="100%">
        <tr height="58">
            <td width="28" background="../images/default/bgpop_01.jpg">&nbsp;</td>
            <td width="*" background="../images/default/bgpop_02a.jpg">
                <div align="center" style="color:#FFFFFF; font-size:16px; font-weight:bold">
                    .: Withdrawal EJ Jalin :.
                </div>
            </td>
            <td width="28" background="../images/default/bgpop_03.jpg">&nbsp;</td>
        </tr>
        <tr height="150">
            <td width="28" background="../images/default/bgpop_04a.jpg">&nbsp;</td>
            <td width="0" style="background-color:#FFFFFF">
                <!-- CONTENT GOES HERE //--->
                <table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%"
                align="center" bordercolor="#000000" cellpadding="3" cellspacing="0">
                    <tr height="30" align="center" class="header">
                        <td align="center" background="../style/style/formbg2.gif">No.</td>
                        <td align="center" background="../style/style/formbg2.gif">File_Name</td>
                        <td align="center" background="../style/style/formbg2.gif">Trace_Number</td>
                        <td align="center" background="../style/style/formbg2.gif">Journal_Time</td>
                        <td align="center" background="../style/style/formbg2.gif">Text</td>
                        <td align="center" background="../style/style/formbg2.gif">Value_1</td>
                        <td align="center" background="../style/style/formbg2.gif">Value_2</td>
                        <td align="center" background="../style/style/formbg2.gif">Value_3</td>
                        <td align="center" background="../style/style/formbg2.gif">Value_4</td>
                        <td align="center" background="../style/style/formbg2.gif">Total_Value</td>
                        <td align="center" background="../style/style/formbg2.gif">Rupiah</td>
                        <td align="center" background="../style/style/formbg2.gif"></td>
                    </tr>
                    <?php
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
                    a.value_1 ,
                    a.value_2 ,
                    a.value_3 ,
                    a.value_4 ,
                    a.sum_value value ,
                    b.wJournalStart start_dt ,
                    b.wJournalEnd end_dt ,
                    (b.denomination*a.sum_value) rupiah
                    FROM
                    tJalinWithdrawalV2 a
                    LEFT JOIN tJalinHeaderV2 b ON a.processID = b.processID
                    WHERE
                    a.processID = '$p_xid'
                    ORDER BY
                    journalTime";
                    $sql = $koneksi->query($q);

                    $no = 1;
                    $sum_value = 0;
                    $sum_value_1 = 0;
                    $sum_value_2 = 0;
                    $sum_value_3 = 0;
                    $sum_value_4 = 0;
                    $sum_rupiah = 0;
                    
                    $sum_value_ok = 0;
                    $sum_value_1_ok = 0;
                    $sum_value_2_ok = 0;
                    $sum_value_3_ok = 0;
                    $sum_value_4_ok = 0;
                    $sum_rupiah_ok = 0;
                    while($row = mysqli_fetch_array($sql)){

                        $css_bg = ($row['journalTime'] < $row['start_dt'] || $row['journalTime'] > $row['end_dt'] ? 'style="background-color:red !important"' : '');

                        if($row['journalTime'] >= $row['start_dt'] && $row['journalTime'] <= $row['end_dt'])
                        {
                            $sum_value_ok = $sum_value_ok + $row['value'];
                            $sum_value_1_ok = $sum_value_1_ok + $row['value_1'];
                            $sum_value_2_ok = $sum_value_2_ok + $row['value_2'];
                            $sum_value_3_ok = $sum_value_3_ok + $row['value_3'];
                            $sum_value_4_ok = $sum_value_4_ok + $row['value_4'];
                            $sum_rupiah_ok = $sum_rupiah_ok + $row['rupiah'];
                        }


                        ?>
                        <tr height="25">
                            <td><?=$no++?></td>
                            <td><?=$row['fileName']?></td>
                            <td <?=$css_bg?>><?=$row['traceNumber']?>&nbsp;
                                <?php
                                if($p_xid2 == $row['contentID']){
                                ?>
                                <select name="status" onchange="setStatus(<?=$row['processID']?>, '<?=$row['journalTime']?>', this.value)" id="status<?=$row['contentID']?>">
                                    <option value="">--Pilih--</option>
                                    <option value="START">START</option>
                                    <option value="END">END</option>
                                </select>
                                <?php
                                }
                                else
                                {
                                ?>
                                <a href="javascript:ubah_status('<?php echo $row["contentID"] ?>')"><img
                                src="../images/ico/ubah.png" border="0"
                                onMouseOver="showhint('Ubah Data !', this, event, '80px')" /></a>
                                <?php
                                }
                                ?>

                            </td>
                            <td><?=date('d M Y H:i:s', strtotime($row['journalTime']))?></td>
                            <td><?=$row['text']?></td>
                            <td><?=$row['value_1']?></td>
                            <td><?=$row['value_2']?></td>
                            <td><?=$row['value_3']?></td>
                            <td><?=$row['value_4']?></td>
                            <td><?=$row['value']?></td>
                            <td align="right"><?=number_format($row['rupiah'])?></td>
                        </tr>
                        <?php

                        $sum_value = $sum_value + $row['value'];
                        $sum_value_1 = $sum_value_1 + $row['value_1'];
                        $sum_value_2 = $sum_value_2 + $row['value_2'];
                        $sum_value_3 = $sum_value_3 + $row['value_3'];
                        $sum_value_4 = $sum_value_4 + $row['value_4'];
                        $sum_rupiah = $sum_rupiah + $row['rupiah'];
                    }
                    ?>
                    <tr class="header">
                        <th colspan="5" align="right" background="../style/style/formbg2.gif">Total OK</th>
                        <td background="../style/style/formbg2.gif"><?=$sum_value_1_ok?></td>
                        <td background="../style/style/formbg2.gif"><?=$sum_value_2_ok?></td>
                        <td background="../style/style/formbg2.gif"><?=$sum_value_3_ok?></td>
                        <td background="../style/style/formbg2.gif"><?=$sum_value_4_ok?></td>
                        <td background="../style/style/formbg2.gif"><?=$sum_value_ok?></td>
                        <td background="../style/style/formbg2.gif"><?=number_format($sum_rupiah_ok)?></td>
                    </tr>
                    <tr class="header">
                        <th colspan="5" align="right" background="../style/style/formbg2.gif">Total All</th>
                        <td background="../style/style/formbg2.gif"><?=$sum_value_1?></td>
                        <td background="../style/style/formbg2.gif"><?=$sum_value_2?></td>
                        <td background="../style/style/formbg2.gif"><?=$sum_value_3?></td>
                        <td background="../style/style/formbg2.gif"><?=$sum_value_4?></td>
                        <td background="../style/style/formbg2.gif"><?=$sum_value?></td>
                        <td background="../style/style/formbg2.gif"><?=number_format($sum_rupiah)?></td>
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
    <script language='JavaScript'>
        Tables('table', 1, 0);
    </script>
</body>

</html>