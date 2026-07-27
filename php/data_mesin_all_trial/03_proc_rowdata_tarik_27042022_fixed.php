<?php
// Debug logging removed

$q = "select
`cmb_admin2`.`data_struk_atm_rowdata_test_" . $s_user . "`.`id` AS `id`,
`cmb_admin2`.`data_struk_atm_rowdata_test_" . $s_user . "`.`nama_file` AS `nama_file`,
(case
	when (`cmb_admin2`.`data_struk_atm_rowdata_test_" . $s_user . "`.`txt` like '%PENARIKAN  RP%') then 'PENARIKAN'
	when (`cmb_admin2`.`data_struk_atm_rowdata_test_" . $s_user . "`.`txt` like '%PENARIKAN TUNAI RP%') then 'PENARIKAN TUNAI'
	when (`cmb_admin2`.`data_struk_atm_rowdata_test_" . $s_user . "`.`txt` like '%CASH ADVANCE%') then 'CASH ADVANCE'
	else 'WITHDRAWAL'
end) AS `remark`
from
`cmb_admin2`.`data_struk_atm_rowdata_test_" . $s_user . "`
where
((`cmb_admin2`.`data_struk_atm_rowdata_test_" . $s_user . "`.`txt` like '%PENARIKAN  RP%')
	or (`cmb_admin2`.`data_struk_atm_rowdata_test_" . $s_user . "`.`txt` like '%WITHDRAWAL RP%')
			or (`cmb_admin2`.`data_struk_atm_rowdata_test_" . $s_user . "`.`txt` like '%CASH ADVANCE RP%')
				or (`cmb_admin2`.`data_struk_atm_rowdata_test_" . $s_user . "`.`txt` like '%CASH ADVANCE  RP.%')
				or (`cmb_admin2`.`data_struk_atm_rowdata_test_" . $s_user . "`.`txt` like '%PENARIKAN TUNAI RP%'))";

$sql = mysqli_query($koneksi, $q);
echo "<script>console.log('SCRIPT STARTED: Processing ATM data');</script>";
$koneksi->begin_transaction();
while ($data = mysqli_fetch_assoc($sql)) {
	echo "<script>console.log('Processing record ID: " . $data['id'] . "');</script>";
	$v_id = $data['id'];
	$v_idm2 = $v_id - 2;
	$v_idm3 = $v_id - 3;
	$v_idm8 = $v_id - 8;
	$v_idm4 = $v_id - 4;
	$v_idm5 = $v_id - 5;
	$v_idm6 = $v_id - 6;
	$v_idm1 = $v_id - 1;
	$v_nama_file = $data['nama_file'];
	$v_remark = $data['remark'];
	
	// Find the correct row with date/time pattern (DDMMYY format)
	$v_id_atm = '';
	$v_tanggal = '';
	$v_tanggal_trans = '';
	$v_waktu = '';
	
	// Check multiple rows to find the one with proper date format
	for ($i = 2; $i <= 8; $i++) {
		$check_id = $v_id - $i;
		$check_text = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r',''))", "cabang='$cabang' and id=$check_id");
		
		// Check if this row contains date pattern (6 digits followed by time)
		if (preg_match('/^\d{6}\s+\d{2}:\d{2}/', $check_text)) {
			$v_tanggal_trans = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,6)", "cabang='$cabang' and id=$check_id");
			$v_tanggal = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "CONCAT('20',substr('$v_tanggal_trans',5,2),'-',substr('$v_tanggal_trans',3,2),'-',substr('$v_tanggal_trans',1,2))", "cabang='$cabang' and id=$check_id");
			$v_waktu = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "CONCAT('20',substr('$v_tanggal_trans',5,2),'-',substr('$v_tanggal_trans',3,2),'-',substr('$v_tanggal_trans',1,2),' ',trim(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),8,5)))", "cabang='$cabang' and id=$check_id");
			break;
		}
		
		// Check if this row contains ATM ID (usually after location info)
		if (strlen(trim($check_text)) == 6 && ctype_alnum(trim($check_text)) && empty($v_id_atm)) {
			$v_id_atm = trim($check_text);
		}
	}
	
	// Fallback to original logic if not found
	if (empty($v_tanggal) || empty($v_id_atm)) {
		$v_id_atm = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),25,8)", "cabang='$cabang' and id=$v_idm4");
		$v_tanggal = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "CONCAT('20',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),7,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),1,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),4,2))", "cabang='$cabang' and id=$v_idm4");
		$v_tanggal_trans = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8)", "cabang='$cabang' and id=$v_idm4");
		$v_waktu = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "CONCAT('20',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),7,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),1,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),4,2),' ',trim(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),14,5)))", "cabang='$cabang' and id=$v_idm4");
	}

	// Initialize trace and urut variables
	$v_trace = '';
	$v_urut = '';
	
	// Get the text to check for trace and urut/record patterns from multiple rows
	$v_record_text = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r',''))", "cabang='$cabang' and id=$v_idm1");
	
	// Also check nearby rows for TRACE patterns
	for ($i = 2; $i <= 8; $i++) {
		$check_id = $v_id - $i;
		$check_text = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r',''))", "cabang='$cabang' and id=$check_id");
		if (strpos($check_text, 'NO. TRACE') !== false) {
			$v_record_text = $check_text;
			$v_idm1 = $check_id;
			break;
		}
	}
	
	// Check for trace and urut/record patterns
	$safe_text = str_replace(["'", "\n", "\r"], ["\'", "", ""], $v_record_text);
	echo "<script>console.log('DEBUG: Checking text at id $v_idm1: $safe_text');</script>";
	
	if (strpos($v_record_text, 'NO. TRACE') !== false && strpos($v_record_text, 'NO. URUT') !== false) {
		// Pattern: NO. TRACE 000320 NO. URUT 4845
		$v_trace = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),11,6)", "cabang='$cabang' and id=$v_idm1");
		$v_urut = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "RIGHT(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),4)", "cabang='$cabang' and id=$v_idm1");
		$v_record = ''; // Set empty when urut is used instead of record
		echo "<script>console.log('DEBUG: Found TRACE+URUT pattern. Trace: $v_trace, Urut: $v_urut');</script>";
		echo "<script>console.log('DEBUG: ATM ID: $v_id_atm, Date: $v_tanggal, Trans Date: $v_tanggal_trans');</script>";
	} elseif (strpos($v_record_text, 'NO. TRACE') !== false && strpos($v_record_text, 'NO. RECORD') !== false) {
		// Pattern: NO. TRACE 000322 NO. RECORD. 4846
		$v_trace = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),11,6)", "cabang='$cabang' and id=$v_idm1");
		$v_record = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "RIGHT(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),4)", "cabang='$cabang' and id=$v_idm1");
		echo "<script>console.log('DEBUG: Found TRACE+RECORD pattern. Trace: $v_trace, Record: $v_record');</script>";
	} elseif (strpos($v_record_text, 'NO. URUT') !== false) {
		// Pattern: NO. URUT 4845 (standalone)
		$v_urut = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "RIGHT(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),4)", "cabang='$cabang' and id=$v_idm1");
		$v_record = ''; // Set empty when urut is used
		echo "<script>console.log('DEBUG: Found URUT pattern. Urut: $v_urut');</script>";
	} else {
		// Fallback to original logic for record
		$v_record = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "case when SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),13)*1 > 0 then SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),13,4)*1 else SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),15,4)*1 end", "cabang='$cabang' and id=$v_idm1");
		echo "<script>console.log('DEBUG: Using fallback pattern. Record: $v_record');</script>";
	}

	$v_txt_record = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,2)", "cabang='$cabang' and id=$v_idm1");
	$v_txt_record_2 = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,5)", "cabang='$cabang' and id=$v_idm1");
	$v_nominal_penarikan = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "replace(replace(SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),20),',',''),'.','')/100", "cabang='$cabang' and id=$v_id");
	$v_get_txt = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),2,3)", "cabang='$cabang' and id=$v_idm2");
	$v_get_txt_wd = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8)", "cabang='$cabang' and id=$v_idm1");

	// Additional validation - skip if data contains invalid patterns
	if (empty($v_id_atm) || $v_id_atm == 'LOKASI' || $v_id_atm == 'LOCATION' || strlen($v_id_atm) < 4) {
		// Try alternative parsing for ATM ID
		for ($i = 2; $i <= 8; $i++) {
			$check_id = $v_id - $i;
			$check_text = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r',''))", "cabang='$cabang' and id=$check_id");
			
			// Look for ATM ID pattern (alphanumeric, 4-8 characters)
			if (preg_match('/^[A-Z0-9]{4,8}$/', trim($check_text)) && !in_array(trim($check_text), ['LOKASI', 'LOCATION'])) {
				$v_id_atm = trim($check_text);
				break;
			}
		}
	}
	
	// Fix date parsing - avoid LOKASI/LOCATION in date fields
	if (strpos($v_tanggal_trans, 'LOKASI') !== false || strpos($v_tanggal_trans, 'LOCATION') !== false || empty($v_tanggal_trans) || !preg_match('/^\d{6}$/', $v_tanggal_trans)) {
		$v_tanggal_trans = '';
		$v_tanggal = '';
		$v_waktu = '';
	}

	$safe_id_atm = str_replace("'", "\'", $v_id_atm);
	$safe_tanggal = str_replace("'", "\'", $v_tanggal);
	$safe_trace = str_replace("'", "\'", $v_trace);
	$safe_record = str_replace("'", "\'", $v_record);
	$safe_urut = str_replace("'", "\'", $v_urut);
	echo "<script>console.log('Final values - ATM ID: $safe_id_atm, Date: $safe_tanggal, Trace: $safe_trace, Record: $safe_record, Urut: $safe_urut');</script>";

	// Clean data before insert
	$v_nama_file = mysqli_real_escape_string($koneksi, $v_nama_file);
	$v_tanggal = mysqli_real_escape_string($koneksi, $v_tanggal);
	$v_id_atm = mysqli_real_escape_string($koneksi, $v_id_atm);
	$v_tanggal_trans = mysqli_real_escape_string($koneksi, $v_tanggal_trans);
	$v_waktu = mysqli_real_escape_string($koneksi, $v_waktu);
	$v_record = mysqli_real_escape_string($koneksi, $v_record);
	$v_trace = mysqli_real_escape_string($koneksi, $v_trace);
	$v_urut = mysqli_real_escape_string($koneksi, $v_urut);
	$v_remark = mysqli_real_escape_string($koneksi, $v_remark);
	
	// Insert the processed data
	$insert_sql = "INSERT INTO data_struk_atm_penarikan (nama_file, tanggal, id_atm, tanggal_trans, waktu, record, trace, urut, nominal_penarikan, remark, created_by, created_date) VALUES ('$v_nama_file', '$v_tanggal', '$v_id_atm', '$v_tanggal_trans', '$v_waktu', '$v_record', '$v_trace', '$v_urut', '$v_nominal_penarikan', '$v_remark', '$s_user', NOW())";
	
	if (!mysqli_query($koneksi, $insert_sql)) {
		$error_msg = str_replace("'", "\'", $koneksi->error);
		echo "<script>console.log('SQL ERROR: $error_msg');</script>";
	}
}

$koneksi->commit();
echo "<script>console.log('SCRIPT COMPLETED: All records processed');</script>";
?>