<?php
$q = "SELECT 
'ATM' type,
trim(txt) text,
(SPLIT_STRING(txt, 'CARDS CAPTURED ', 2)*1) jumlah
FROM 
data_struk_atm_rowdata_test_" . $s_user . "
WHERE 
txt like '%CARDS CAPTURED%'
order by
id
desc
limit 1";
$sql = mysqli_query($koneksi, $q);

$v_id_mesin = "S1" . GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "max(SUBSTR(txt,22,6))", "txt LIKE '%[05pMACHINE NO: %'");
if ($v_id_mesin == 'S1') {
	$v_id_mesin = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "min(id)", "txt LIKE '%TANGGAL      WAKTU      TERMINAL%'");
	$v_id_mesinp1 = $v_id_mesin + 1;
	$v_id_mesin = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "trim(substr(txt,25))", "id='$v_id_mesinp1'");
}

$v_denom = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "max(trim(substr(txt,17,6)))*1", "txt LIKE '%DENOMINATION     %'");
$v_lokasi = GetValue("data_struk_atm_rowdata_test_" . $s_user . "", "max(trim(substr(txt,12)))", "txt LIKE '%LOKASI      %'");
$i = 0;
while ($data = mysqli_fetch_assoc($sql)) {
	$v_id_proses = $id_proses;
	$v_type = $data['type'];
	$v_text = $data['text'];
	$v_jumlah = $data['jumlah'];

	$sql2 = "insert into log_kartu_tertelan
	set
	proses_id='$v_id_proses',
	type_mesin='$v_type',
	id_mesin='$v_id_mesin',
	denom='$v_denom',
	lokasi='$v_lokasi',
	text_ej='$v_text',
	jumlah='$v_jumlah'";
	$rs = $koneksi->query($sql2);
	if ($rs) {
		$i += 1;
	}

}

// if($i==0){
// 	echo "Gagal Insert Data Log Aktivitas Mesin"; 
// 	die;
// }else{

// }