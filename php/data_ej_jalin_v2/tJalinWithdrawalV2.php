<?php

$q = "SELECT 
contentID ,
processID ,
fileName ,
TID ,
traceNumber ,
participantID ,
transactionTime ,
journalTime ,
text ,
SPLIT_STRING(`text`, upper('dispensed:'), 2) value
FROM 
tJalinContentV2
WHERE 
createdBy = '$createdBy'
and lower(`text`) like '%dispensed:%'";
$sql = $koneksi->query($q);

$values = [];
while($row = mysqli_fetch_array($sql))
{

    $contentID          = $row['contentID'];
    $processID          = $row['processID'];
    $fileName           = $row['fileName'];
    $TID                = $row['TID'];
    $traceNumber        = $row['traceNumber'];
    $participantID      = $row['participantID'];
    $transactionTime    = $row['transactionTime'];
    $journalTime        = $row['journalTime'];
    $text               = $row['text'];
    $value              = $row['value'];
    $value              = str_replace(' ', '', $value);
    $value              = str_replace('IDR', '', $value);
    $value              = str_replace(',00', '', $value);

    list($value_1, $value_2, $value_3, $value_4, $value_5) = explode(',', $value);

    $value_1            = explode('x', $value_1)[0];
    $value_2            = explode('x', $value_2)[0];
    $value_3            = explode('x', $value_3)[0];
    $value_4            = explode('x', $value_4)[0];
    $value_5            = explode('x', $value_5)[0];
    $total_value        = ($value_1+$value_2+$value_3+$value_4+$value_5);

    if(!empty($contentID))
    {
        $values[] = "('$processId', '$fileName', '$TID', '$traceNumber', '$participantID', '$transactionTime', '$journalTime', '$text', '$value_1', '$value_2', '$value_3', '$value_4', '$value_5', '$total_value')";
    }

}

// Batch insert if values are present
if (count($values) > 0) {
    $batchWithdrawal = "INSERT INTO tJalinWithdrawalV2 (processID, fileName, TID, traceNumber, participantID, transactionTime, journalTime, text, value_1, value_2, value_3, value_4, value_5, sum_value) VALUES " . implode(',', $values);
    $insWithdrawal = $koneksi->query($batchWithdrawal);
}