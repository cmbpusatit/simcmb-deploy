<?php
// $v_min_pengisian_id=GetValue("data_struk_atm_rowdata_test_".$s_user."","min(id)","cabang='$cabang' and (txt LIKE '%PENGISIAN%' or txt LIKE '%REPLENISHMENT%')");
// $v_max_pengisian_id=GetValue("data_struk_atm_rowdata_test_".$s_user."","max(id)","cabang='$cabang' and (txt LIKE '%PENGISIAN%' or txt LIKE '%REPLENISHMENT%')");

// $v_min_pengisian_id = GetValue("data_struk_atm_pengisian", "record", "id_proses='$id_proses'");
// $v_max_pengisian_id = GetValue("data_struk_atm_pengisian_max", "record", "id_proses='$id_proses'");

// $v_record = GetValue2024("(
// 	select
// 	record
// 	from
// 	data_struk_atm_pengisian
// 	where
// 	id_proses='$id_proses'
// 	UNION ALL
// 	select
// 	record
// 	from
// 	data_struk_atm_pengisian_max
// 	where
// 	id_proses='$id_proses'
// ) a", "max(a.record) max_isi, min(a.record) min_isi", "1=1");

// $v_min_pengisian_id = $v_record['min_isi'];
// $v_max_pengisian_id = $v_record['max_isi'];

// if($v_min_pengisian_id == $v_max_pengisian_id)
// {
// 	$v_record = GetValue2024("(
// 		SELECT 
// 		a.id_rowdata record
// 		FROM 
// 		data_struk_atm_penarikan a
// 		JOIN data_struk_atm_ej_recon b ON a.id_proses = b.id_proses
// 		WHERE 
// 		a.id_proses = '$id_proses'
// 		AND a.waktu BETWEEN b.penarikan_start and b.penarikan_end 
// 		ORDER BY
// 		a.id_rowdata 
// 	) x", "max(x.record) max_isi, min(x.record) min_isi", "1=1");

// 	$v_min_pengisian_id = $v_record['min_isi'];
// 	$v_max_pengisian_id = $v_record['max_isi'];
// }

$v_min_pengisian_id = 0;
$v_max_pengisian_id = 0;

"-- TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')) txt,
-- replace(trim(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),32,2)),',','')*1 note_present ";

$v_during = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "count(1)", "id_proses='$id_proses' and (txt like '%POWER INTERRUPTION DURING%')");

$q = "SELECT 
id,
TRIM(txt) txt,
(REPLACE(SUBSTRING(txt, LOCATE('NOTES PRESENTED ', txt) + 15), ',', '')*1)/1000 note_present
FROM data_struk_atm_rowdata_test_" . $s_user . " 
WHERE cabang='$cabang' and (txt like '%NOTES PRESENTED%')";
$sql = $koneksi->query($q);
$koneksi->begin_transaction();
while ($data = mysqli_fetch_array($sql)) {
	$v_id = $data['id'];
	$v_txt = $data['txt'];
	$v_note_present = $data['note_present'];
	// $sql5="delete from data_struk_atm_note_present where txt='$v_txt' and note_present='$v_record'";
	// mysqli_query($koneksi,$sql5);
	$sql2 = "insert into data_struk_atm_note_present
			set
			id_proses='$id_proses',
			id_rowdata='$v_id',
			txt='$v_txt',
			note_present='$v_note_present',
			min_pengisian='$v_min_pengisian_id',
			max_pengisian='$v_max_pengisian_id',
			during='$v_during',
			created_by='-',
			created_date=sysdate()";

	$koneksi->query($sql2);
}
$koneksi->commit();

// $sqle = "call proc_data_struk_atm_ej_recon_note_present($id_proses)";
// mysqli_query($koneksi, $sqle);