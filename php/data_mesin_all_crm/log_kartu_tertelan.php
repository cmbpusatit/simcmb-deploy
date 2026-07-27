<?php
$q = "SELECT 
'CRM' type,
trim(txt) text,
(SPLIT_STRING(txt, 'RETAIN CARD COUNT : ', 2)*1) jumlah
FROM 
data_struk_atm_rowdata_crm_".$s_user."
WHERE 
txt LIKE '%RETAIN CARD COUNT :%'
order by
id
desc
limit 1";
$sql = mysqli_query($koneksi, $q);

$v_id_mesin = GetValue("data_struk_atm_rowdata_crm_".$s_user."", "max((SPLIT_STRING(txt, 'Terminal Id: ', 2)))", "txt LIKE '%Terminal Id:%'");
$v_denom = 'CRM';
$v_lokasi = GetValue("data_struk_atm_rowdata_crm_".$s_user."", "max(trim(SPLIT_STRING(txt, 'LOKASI ', 2)))", "txt LIKE '%Lokasi%'");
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