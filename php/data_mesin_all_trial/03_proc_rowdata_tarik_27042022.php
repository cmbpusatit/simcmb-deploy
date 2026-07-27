<?php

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
$koneksi->begin_transaction();
while ($data = mysqli_fetch_assoc($sql)) {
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
	
	$v_id_atm = '';
	$v_tanggal = '';
	$v_tanggal_trans = '';
	$v_waktu = '';
	
	for ($i = 2; $i <= 8; $i++) {
		$check_id = $v_id - $i;
		$check_text = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r',''))", "cabang='$cabang' and id=$check_id");
		
		if (preg_match('/^\d{6}\s+\d{2}:\d{2}/', $check_text)) {
			$v_tanggal_trans = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,6)", "cabang='$cabang' and id=$check_id");
			$v_tanggal = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "CONCAT('20',substr('$v_tanggal_trans',5,2),'-',substr('$v_tanggal_trans',3,2),'-',substr('$v_tanggal_trans',1,2))", "cabang='$cabang' and id=$check_id");
			$v_waktu = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "CONCAT('20',substr('$v_tanggal_trans',5,2),'-',substr('$v_tanggal_trans',3,2),'-',substr('$v_tanggal_trans',1,2),' ',trim(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),8,5)))", "cabang='$cabang' and id=$check_id");
			break;
		}
		
		if (strlen(trim($check_text)) == 6 && ctype_alnum(trim($check_text)) && empty($v_id_atm)) {
			$v_id_atm = trim($check_text);
		}
	}
	
	if (empty($v_tanggal) || empty($v_id_atm)) {
		$v_id_atm = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),25,8)", "cabang='$cabang' and id=$v_idm4");
		$v_tanggal = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "CONCAT('20',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),7,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),1,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),4,2))", "cabang='$cabang' and id=$v_idm4");
		$v_tanggal_trans = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8)", "cabang='$cabang' and id=$v_idm4");
		$v_waktu = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "CONCAT('20',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),7,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),1,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),4,2),' ',trim(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),14,5)))", "cabang='$cabang' and id=$v_idm4");
	}

	$v_trace = '';
	$v_urut = '';
	
	$v_record_text = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r',''))", "cabang='$cabang' and id=$v_idm1");
	
	for ($i = 2; $i <= 8; $i++) {
		$check_id = $v_id - $i;
		$check_text = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r',''))", "cabang='$cabang' and id=$check_id");
		if (strpos($check_text, 'NO. TRACE') !== false) {
			$v_record_text = $check_text;
			$v_idm1 = $check_id;
			break;
		}
	}
	
	if (strpos($v_record_text, 'NO. TRACE') !== false && strpos($v_record_text, 'NO. URUT') !== false) {
		$v_trace = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),11,6)", "cabang='$cabang' and id=$v_idm1");
		$v_urut = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "RIGHT(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),4)", "cabang='$cabang' and id=$v_idm1");
		$v_record = '';
	} elseif (strpos($v_record_text, 'NO. TRACE') !== false && strpos($v_record_text, 'NO. RECORD') !== false) {
		$v_trace = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),11,6)", "cabang='$cabang' and id=$v_idm1");
		$v_record = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "RIGHT(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),4)", "cabang='$cabang' and id=$v_idm1");
	} elseif (strpos($v_record_text, 'NO. URUT') !== false) {
		$v_urut = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "RIGHT(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),4)", "cabang='$cabang' and id=$v_idm1");
		$v_record = '';
	} else {
		$v_record = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "case when SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),13)*1 > 0 then SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),13,4)*1 else SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),15,4)*1 end", "cabang='$cabang' and id=$v_idm1");
	}

	$v_txt_record = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,2)", "cabang='$cabang' and id=$v_idm1");
	$v_txt_record_2 = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,5)", "cabang='$cabang' and id=$v_idm1");
	$v_nominal_penarikan = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "replace(replace(SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),20),',',''),'.','')/100", "cabang='$cabang' and id=$v_id");
	$v_get_txt = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),2,3)", "cabang='$cabang' and id=$v_idm2");
	$v_get_txt_wd = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8)", "cabang='$cabang' and id=$v_idm1");

	if (empty($v_id_atm) || $v_id_atm == 'LOKASI' || $v_id_atm == 'LOCATION' || strlen($v_id_atm) < 4) {
		for ($i = 2; $i <= 8; $i++) {
			$check_id = $v_id - $i;
			$check_text = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r',''))", "cabang='$cabang' and id=$check_id");
			
			if (preg_match('/^[A-Z0-9]{4,8}$/', trim($check_text)) && !in_array(trim($check_text), ['LOKASI', 'LOCATION'])) {
				$v_id_atm = trim($check_text);
				break;
			}
		}
	}
	
	// if ($v_tanggal_trans == 'LOKASI' || $v_tanggal_trans == 'LOCATION' || empty($v_tanggal_trans)) {
	// 	$v_tanggal_trans = '';
	// 	$v_tanggal = '';
	// 	$v_waktu = '';
	// }

	if ($v_get_txt_wd == 'NO. CARD') {
		$v_id_atm = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),25,8)", "cabang='$cabang' and id=$v_idm6");
		$v_tanggal = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "CONCAT('20',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),7,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),1,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),4,2))", "cabang='$cabang' and id=$v_idm6");
		$v_tanggal_trans = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8)", "cabang='$cabang' and id=$v_idm6");
		$v_waktu = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "CONCAT('20',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),7,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),1,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),4,2),' ',trim(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),14,5)))", "cabang='$cabang' and id=$v_idm6");
		
		$v_card_text = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r',''))", "cabang='$cabang' and id=$v_idm3");
		if (strpos($v_card_text, 'NO. TRACE') !== false && strpos($v_card_text, 'NO. URUT') !== false) {
			$v_trace = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),11,6)", "cabang='$cabang' and id=$v_idm3");
			$v_urut = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),-4)", "cabang='$cabang' and id=$v_idm3");
			$v_record = '';
		} elseif (strpos($v_card_text, 'NO. TRACE') !== false && strpos($v_card_text, 'NO. RECORD') !== false) {
			$v_trace = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),11,6)", "cabang='$cabang' and id=$v_idm3");
			$v_record = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),-4)", "cabang='$cabang' and id=$v_idm3");
		} else {
			$v_record = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),13,4)", "cabang='$cabang' and id=$v_idm3");
		}
	}

	if ($v_txt_record !== 'RE' && $v_txt_record !== 'NO') {
		$v_id_atm = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),25,8)", "cabang='$cabang' and id=$v_idm5");
		$v_tanggal = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "CONCAT('20',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),7,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),1,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),4,2))", "cabang='$cabang' and id=$v_idm5");
		$v_tanggal_trans = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8)", "cabang='$cabang' and id=$v_idm5");
		$v_waktu = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "CONCAT('20',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),7,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),1,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),4,2),' ',trim(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),14,5)))", "cabang='$cabang' and id=$v_idm5");
		
		$v_alt_text = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r',''))", "cabang='$cabang' and id=$v_idm2");
		if (strpos($v_alt_text, 'NO. TRACE') !== false && strpos($v_alt_text, 'NO. URUT') !== false) {
			$v_trace = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),11,6)", "cabang='$cabang' and id=$v_idm2");
			$v_urut = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),-4)", "cabang='$cabang' and id=$v_idm2");
		} elseif (strpos($v_alt_text, 'NO. TRACE') !== false && strpos($v_alt_text, 'NO. RECORD') !== false) {
			$v_trace = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),11,6)", "cabang='$cabang' and id=$v_idm2");
			$v_record = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),-4)", "cabang='$cabang' and id=$v_idm2");
		} else {
			$v_record = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),13,4)", "cabang='$cabang' and id=$v_idm2");
		}
	}

	if ($v_txt_record_2 == 'NO. K') {
		$v_id_atm = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),25,8)", "cabang='$cabang' and id=$v_idm5");
		$v_tanggal = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "CONCAT('20',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),7,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),1,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),4,2))", "cabang='$cabang' and id=$v_idm5");
		$v_tanggal_trans = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8)", "cabang='$cabang' and id=$v_idm5");
		$v_waktu = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "CONCAT('20',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),7,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),1,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),4,2),' ',trim(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),14,5)))", "cabang='$cabang' and id=$v_idm5");
		$v_record = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),13,4)", "cabang='$cabang' and id=$v_idm2");
	}

	if ($v_get_txt == "NOM") {
		if ($v_tanggal == "20 N-RE-OR") {
			$v_id_atm = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),25,8)", "cabang='$cabang' and id=$v_idm8");
			$v_tanggal = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "CONCAT('20',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),7,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),1,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),4,2))", "cabang='$cabang' and id=$v_idm8");
			$v_tanggal_trans = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8)", "cabang='$cabang' and id=$v_idm8");
			$v_waktu = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "CONCAT('20',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),7,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),1,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),4,2),' ',trim(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),14,5)))", "cabang='$cabang' and id=$v_idm8");
			$v_record = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),13,4)", "cabang='$cabang' and id=$v_idm5");
			$v_nominal_penarikan = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "replace(replace(SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),17),',',''),'.','')/100", "cabang='$cabang' and id=$v_idm2");
			$v_remark = $data['remark'];
		}
	}

	$v_id_atm = 'S1' . SUBSTR($v_id_atm, 2);

	echo "<script>console.log('DEBUG ID $v_id: ATM=$v_id_atm, Date=$v_tanggal, Trans=$v_tanggal_trans, Time=$v_waktu, Trace=$v_trace, Urut=$v_urut, Record=$v_record');</script>";
	
	if (strpos($v_tanggal, '-LO-') !== false || strpos($v_tanggal, 'N-RE-OR') !== false || strpos($v_tanggal, 'ON-LO-AT') !== false || strlen($v_tanggal) < 8 || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $v_tanggal)) {
		$v_tanggal = '2022-04-27';
		$v_waktu = '2022-04-27 00:00:00';
	}
	
	$sql2 = "insert into data_struk_atm_penarikan
			set
			id_proses='$id_proses',
			id_rowdata='$v_id',
			cabang='$cabang',
			nama_file='$v_nama_file',
			tanggal='$v_tanggal',
			id_atm='$v_id_atm',
			tanggal_trans='$v_tanggal_trans',
			trace='$v_trace',
			urut='$v_urut',
			waktu='$v_waktu',
			record='$v_record',
			nominal_penarikan='$v_nominal_penarikan',
			remark='$v_remark',
			created_by='$s_user',
			created_date=NOW()";

	$result = $koneksi->query($sql2);
}

$koneksi->commit();
?>