<?php

$MACHINE = GetValue2024("(
    WITH rTID AS (
        SELECT  
            DISTINCT 
            processID,
            COALESCE(SPLIT_STRING(`text`, UPPER('tid='), 2), '-') AS txt
        FROM 
            tJalinContentV2
        WHERE 
            processID = '$processId'
            AND LOWER(`text`) LIKE '%tid=%'
    ),
    rDenom AS (
        SELECT  
            DISTINCT 
            processID,
            COALESCE(SPLIT_STRING(`text`, UPPER('replenishment_denomination100_to_show_with_thousands='), 2), 0) AS txt
        FROM 
            tJalinContentV2
        WHERE 
            processID = '$processId'
            AND LOWER(`text`) LIKE '%replenishment_denomination100_to_show_with_thousands=%'
    ),
    rLokasi AS (
        SELECT  
            DISTINCT 
            processID,
            COALESCE(SPLIT_STRING(`text`, UPPER('description='), 2), '-') AS txt
        FROM 
            tJalinContentV2
        WHERE 
            processID = '$processId'
            AND LOWER(`text`) LIKE '%description=%'
    )
    SELECT 
        a.txt AS TID,
        REPLACE(b.txt, '.', '')*1 AS DENOMINATION,
        c.txt AS LOCATION
    FROM 
        rTID a
    JOIN 
        rDenom b ON a.processID = b.processID
    JOIN 
        rLokasi c ON b.processID = c.processID
) a", "TID, DENOMINATION, LOCATION", "1=1");

$TRX = GetValue2024("(
    WITH dReplenish AS (
        SELECT 
            processID,
            traceNumber AS repTraceNumber,
            journalTime AS repJournalTime,
            value AS repAmount
        FROM 
            tJalinReplenishV2
        WHERE 
            processID = '$processId'
        ORDER BY 
            repJournalTime
    ),
    dReturn AS (
        SELECT 
            processID,
            traceNumber AS retTraceNumber,
            journalTime AS retJournalTime,
            value AS retAmount
        FROM 
            tJalinReturnV2
        WHERE 
            processID = '$processId'
        ORDER BY 
            retJournalTime
    ),
    dWithdrawal AS (
        SELECT 
            processID,
            traceNumber AS wTraceNumber,
            journalTime AS wJournalTime,
            sum_value AS wSumAmount
        FROM 
            tJalinWithdrawalV2
        WHERE 
            processID = '$processId'
        ORDER BY 
            journalTime
    )
    SELECT 
        a.processID,
        MIN(a.repTraceNumber) AS repTraceNumber,
        MIN(a.repJournalTime) AS repJournalTime,
        REPLACE(MIN(a.repAmount), '.', '')*1 AS repAmount,
        MAX(b.retTraceNumber) AS retTraceNumber,
        MAX(b.retJournalTime) AS retJournalTime,
        REPLACE(MIN(b.retAmount), '.', '')*1 AS retAmount,
        MIN(c.wJournalTime) AS wJournalStart,
        MAX(c.wJournalTime) AS wJournalEnd,
        SUM(c.wSumAmount) AS wSumAmount
    FROM 
        dReplenish a
    LEFT JOIN 
        dReturn b ON a.processID = b.processID
    LEFT JOIN 
        dWithdrawal c ON a.processID = c.processID
    WHERE 
        (
        c.wJournalTime > (SELECT MIN(repJournalTime) FROM dReplenish order by repJournalTime asc)
        )
    GROUP BY 
        a.processID
) a", "repTraceNumber, repJournalTime, repAmount, retTraceNumber, retJournalTime, retAmount, wJournalStart, wJournalEnd, wSumAmount", "1=1");

//potong penarikan
$max_pengisian = GetValue("tJalinReplenishV2", "MAX(journalTime)", "processID = '$processId' ORDER BY journalTime");

$wJournalStart = $TRX['wJournalStart'];
$wJournalEnd = $TRX['wJournalEnd'];
$wSumAmount = $TRX['wSumAmount'];
if($TRX['repJournalTime'] < $max_pengisian){
    $getWithdrwal = GetValue2024("(SELECT 
            processID,
            traceNumber AS wTraceNumber,
            journalTime AS wJournalTime,
            sum_value AS wSumAmount
        FROM 
            tJalinWithdrawalV2
        WHERE 
            processID = '$processId'
        ORDER BY 
            journalTime) a", "MIN(a.wJournalTime) wJournalStart, MAX(a.wJournalTime) wJournalEnd, SUM(a.wSumAmount) wSumAmount", "(a.wJournalTime between '$TRX[repJournalTime]' AND '$max_pengisian')");

    $wJournalStart = $getWithdrwal['wJournalStart'];
    $wJournalEnd = $getWithdrwal['wJournalEnd'];
    $wSumAmount = $getWithdrwal['wSumAmount'];
}

$updatedAt = date("Y-m-d H:i:s");

$updateHeader = $koneksi->query("UPDATE tJalinHeaderV2
SET
TID = '$MACHINE[TID]',
location = '$MACHINE[LOCATION]',
denomination = '$MACHINE[DENOMINATION]',
repTraceNumber = '$TRX[repTraceNumber]',
repJournalTime = '$TRX[repJournalTime]',
repAmount = '$TRX[repAmount]',
retTraceNumber = '$TRX[retTraceNumber]',
retJournalTime = '$TRX[retJournalTime]',
retAmount = '$TRX[retAmount]',
wJournalStart = '$wJournalStart',
wJournalEnd = '$wJournalEnd',
wSumAmount = '$wSumAmount',
updatedBy = '$createdBy',
updatedAt = '$updatedAt',
startUpload = '$startTime',
endUpload = '$endTime'
WHERE
processID = '$processId'");



