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
SPLIT_STRING(`text`, upper('replenishment_amount_to_show_with_thousands='), 2) value
FROM 
tJalinContentV2
WHERE 
createdBy = '$createdBy'
and lower(`text`) like '%replenishment_amount_to_show_with_thousands%'";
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

    if(!empty($contentID))
    {
        $values[] = "('$processId', '$fileName', '$TID', '$traceNumber', '$participantID', '$transactionTime', '$journalTime', '$text', '$value')";
    }

}

// Batch insert if values are present
if (count($values) > 0) {
    $batchReplenish = "INSERT INTO tJalinReplenishV2 (processID, fileName, TID, traceNumber, participantID, transactionTime, journalTime, text, value) VALUES " . implode(',', $values);
    $insReplenish = $koneksi->query($batchReplenish);
}