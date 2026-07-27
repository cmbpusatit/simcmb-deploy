<?php
//masih belum fix, kurang main if else
// $q="SELECT id,txt,
// case 
// when txt like '%Logged into Supervisor Mode%' then 'Login Supervisor'
// when txt like '%Safe Door Opened%' then 'Safe Door Open'
// when txt like '%Safe Door Closed%' then 'Safe Door Close'
// when txt like '%Safe Door : Opened%' then 'Safe Door : Open'
// when txt like '%Safe Door : Closed%' then 'Safe Door : Close'
// when txt like '%Upper Door Opened%' then 'Upper Door Open'
// when txt like '%Upper Door Closed%' then 'Upper Door Close'
// when txt like '%Enter service mode%' then 'Enter Service'
// when txt like '%Service mode exited%' then 'Exit Service'
// when txt like '%Dispenser Down%' then 'Dispenser Down'
// when txt like '%Dispenser Up%' then 'Dispenser Up'
// when txt like '%BRM%' then 'BRM'
// when txt like '%Logged out from Supervisor Mode%' then 'Logout Supervisor'
// else '' end remark
// FROM data_struk_atm_rowdata_crm_".$s_user."
// WHERE ((txt LIKE '%Logged into Supervisor Mode%') 
// OR (txt LIKE '%Safe Door Opened%')
// OR (txt LIKE '%Safe Door Closed%')
// OR (txt LIKE '%Safe Door : Opened%') 
// OR (txt LIKE '%Safe Door : Closed%')
// OR (txt LIKE '%Upper Door Opened%')
// OR (txt LIKE '%Upper Door Closed%')
// OR (txt LIKE '%Enter service mode%')
// OR (txt LIKE '%Service mode exited%')
// OR (txt LIKE '%Dispenser Down%')
// OR (txt LIKE '%Dispenser Up%')
// OR (txt LIKE '%BRM%')
// OR (txt LIKE '%Logged out from Supervisor Mode%')) ORDER BY id ASC";
// $sql=mysqli_query($koneksi,$q);

$q = "SELECT id,txt,
case 
when txt like '%BRM%' then 'BRM'
when txt like '%MAAF,%' then 'MAAF'
else '' end remark
FROM data_struk_atm_rowdata_crm_" . $s_user . "
WHERE (
(txt LIKE '%BRM%')
OR (txt LIKE '%MAAF,%')
) ORDER BY id ASC";
$sql = mysqli_query($koneksi, $q);

$i = 0;
while ($data = mysqli_fetch_assoc($sql)) {
	$v_id = $data['id'];
	$v_id_twtp1 = GetValue("data_struk_atm_rowdata_crm_" . $s_user . "", "max(id+1)", "id < $v_id AND txt LIKE '%TANGGAL      WAKTU      TERMINAL%'");
	$v_id_twtp1_p2 = $v_id_twtp1 + 2;
	$v_id_mesin = GetValue("data_struk_atm_rowdata_crm_" . $s_user . "", "SUBSTR(txt,26,8)", "id=$v_id_twtp1");
	$v_denom = 'CRM';
	$v_lokasi = GetValue("data_struk_atm_rowdata_crm_" . $s_user . "", "SUBSTR(txt,14)", "id=$v_id_twtp1_p2");
	$v_remark = $data['remark'];
	if ($v_remark == 'Exit Service' || $v_remark == 'Upper Door Open' || $v_remark == 'Enter Service' || $v_remark == 'Upper Door Close' || $v_remark == 'Safe Door Open' || $v_remark == 'Dispenser Down' || $v_remark == 'Dispenser Up' || $v_remark == 'Safe Door Close') {
		$v_txt = GetValue("data_struk_atm_rowdata_crm_" . $s_user . "", "SUBSTR(txt,26)", "id=$v_id");
		$v_jam = GetValue("data_struk_atm_rowdata_crm_" . $s_user . "", "SUBSTR(txt,18,8)", "id=$v_id");
		$v_tanggal = str_replace('/', '-', GetValue("data_struk_atm_rowdata_crm_" . $s_user . "", "SUBSTR(txt,7,10)", "id=$v_id"));
	} elseif ($v_remark == 'BRM') {
		$v_txt = GetValue("data_struk_atm_rowdata_crm_" . $s_user . "", "txt", "id=$v_id");
		$v_jam = GetValue("data_struk_atm_rowdata_crm_" . $s_user . "", "SUBSTR(txt,15,5)", "id=$v_id_twtp1");
		$v_tanggal = str_replace('/', '-', GetValue("data_struk_atm_rowdata_crm_" . $s_user . "", "SUBSTR(txt,1,10)", "id=$v_id_twtp1"));
		$v_tanggal_ex = explode('-', $v_tanggal);
		$v_bulan = $v_tanggal_ex[0];
		$v_hari = $v_tanggal_ex[1];
		$v_tahun = "20" . $v_tanggal_ex[2];
		$v_tanggal = $v_bulan . "-" . $v_hari . "-" . $v_tahun;
	} elseif ($v_remark == 'MAAF') {
		$v_txt = GetValue("data_struk_atm_rowdata_crm_" . $s_user . "", "txt", "id=$v_id");
		$v_jam = GetValue("data_struk_atm_rowdata_crm_" . $s_user . "", "SUBSTR(txt,15,5)", "id=$v_id_twtp1");
		$v_tanggal = str_replace('/', '-', GetValue("data_struk_atm_rowdata_crm_" . $s_user . "", "SUBSTR(txt,1,10)", "id=$v_id_twtp1"));
		$v_tanggal_ex = explode('-', $v_tanggal);
		$v_bulan = $v_tanggal_ex[0];
		$v_hari = $v_tanggal_ex[1];
		$v_tahun = "20" . $v_tanggal_ex[2];
		$v_tanggal = $v_bulan . "-" . $v_hari . "-" . $v_tahun;
	} else {
		$v_txt = GetValue("data_struk_atm_rowdata_crm_" . $s_user . "", "SUBSTR(txt,15)", "id=$v_id");
		$v_jam = GetValue("data_struk_atm_rowdata_crm_" . $s_user . "", "SUBSTR(txt,6,8)", "id=$v_id");
		$v_tanggal = str_replace('/', '-', GetValue("data_struk_atm_rowdata_crm_" . $s_user . "", "SUBSTR(txt,1,10)", "id=$v_id_twtp1"));
		$v_tanggal_ex = explode('-', $v_tanggal);
		$v_bulan = $v_tanggal_ex[0];
		$v_hari = $v_tanggal_ex[1];
		$v_tahun = "20" . $v_tanggal_ex[2];
		$v_tanggal = $v_bulan . "-" . $v_hari . "-" . $v_tahun;
	}

	$v_tanggal_jam = $v_tanggal . " " . $v_jam;

	$sqlnya = $koneksi->query("delete from aktivitas_mesin where id_mesin='$v_id_mesin' and tanggal_isi='$tanggal_isi' and tanggal_jam='$v_tanggal_jam' and aktivitas='$v_txt'");

	$sql2 = "insert into aktivitas_mesin
	set
	tanggal_jam='$v_tanggal_jam',
	tanggal_isi='$tanggal_isi',
	id_mesin='$v_id_mesin',
	denom='$v_denom',
	lokasi='$v_lokasi',
	aktivitas='$v_txt'";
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

?>