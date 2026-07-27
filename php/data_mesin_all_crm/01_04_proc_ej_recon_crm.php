<?php

	$v_id_atm=GetValue_New($koneksi,"data_struk_atm_penarikan_crm","ifnull(max(ltrim(rtrim(id_atm))),min(ltrim(rtrim(id_atm))))","ltrim(rtrim(id_atm)) is not null and id_proses='$id_proses'");
	$v_denom="100 & 50";
	// Coba ambil lokasi dari format LOKASI (CRM) atau LOCATION (English)
	$v_lokasi = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_".$s_user."",
		"min(TRIM(SUBSTRING(txt, LOCATE(' ', TRIM(txt), LOCATE(' ', TRIM(txt))) + 1)))",
		"id_proses='$id_proses' AND (txt LIKE '%LOKASI%' OR txt LIKE '%LOCATION%')");
	if (empty($v_lokasi)) {
		$v_lokasi = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_".$s_user."",
			"min(TRIM(txt))",
			"id_proses='$id_proses' AND (txt LIKE '%LOKASI%' OR txt LIKE '%LOCATION%')");
	}
	
	// $v_pengisian_waktu=GetValue_New($koneksi,"data_struk_atm_pengisian_crm","min(waktu)","id_proses='$id_proses'");
	// $v_pengisian_waktu_max=GetValue_New($koneksi,"data_struk_atm_pengisian_crm_max","min(waktu)","id_proses='$id_proses'");

	$v_pengisian = GetValue2024("(
		select
		waktu
		from
		data_struk_atm_pengisian_crm
		where
		id_proses='$id_proses'
		UNION ALL
		select
		waktu
		from
		data_struk_atm_pengisian_crm_max
		where
		id_proses='$id_proses'
	) a", "max(a.waktu) max_isi, min(a.waktu) min_isi", "1=1");

	if(count($v_pengisian) == 0)
	{
		$v_pengisian = GetValue2024("(
			select
			waktu
			from
			data_struk_atm_penarikan_crm
			where
			id_proses='$id_proses'
			UNION ALL
			select
			waktu
			from
			data_struk_atm_setoran_crm
			where
			id_proses='$id_proses'
		) a", "max(a.waktu) max_isi, min(a.waktu) min_isi", "1=1");
	}

	$v_pengisian_waktu = $v_pengisian['min_isi'];
	$v_pengisian_waktu_max = $v_pengisian['max_isi'];

	$add_sql_waktu=" and waktu < '$v_pengisian_waktu_max'";
	if(GetValue("data_struk_atm_pengisian_crm_max","COUNT(1)","id_proses='$id_proses' and ltrim(rtrim(id_atm)) = '$v_id_atm'") == 0){
		$add_sql_waktu="";
	}
	
	if($v_pengisian_waktu == $v_pengisian_waktu_max){
		$add_sql_waktu="";
	}

	$v_nominal_pengisian=GetValue_New($koneksi,"data_struk_atm_pengisian_crm","min(nominal_pengisian)","id_proses='$id_proses'");
	$v_jumlah_denom_pengisian_50=GetValue_New($koneksi,"data_struk_atm_pengisian_crm","min(jumlah_denom_50)","id_proses='$id_proses'");
	$v_jumlah_denom_pengisian_100=GetValue_New($koneksi,"data_struk_atm_pengisian_crm","min(jumlah_denom_100)","id_proses='$id_proses'");
	$v_nominal_pengisian_50=GetValue_New($koneksi,"data_struk_atm_pengisian_crm","min(nominal_pengisian_50)","id_proses='$id_proses'");
	$v_nominal_pengisian_100=GetValue_New($koneksi,"data_struk_atm_pengisian_crm","min(nominal_pengisian_100)","id_proses='$id_proses'");

	if($v_nominal_pengisian == 0 || empty($v_nominal_pengisian)){
		$v_nominal_pengisian=0;
		$v_jumlah_denom_pengisian_50=0;
		$v_jumlah_denom_pengisian_100=0;
		$v_nominal_pengisian_50=0;
		$v_nominal_pengisian_100=0;
	}

	$v_setoran_start=GetValue_New($koneksi,"data_struk_atm_setoran_crm","min(waktu)","id_proses='$id_proses' and waktu > '$v_pengisian_waktu'");
	$v_setoran_end=GetValue_New($koneksi,"data_struk_atm_setoran_crm","max(waktu)","id_proses='$id_proses' $add_sql_waktu");
	$v_setoran_nominal=GetValue_New($koneksi,"data_struk_atm_setoran_crm","sum(nominal_setoran)","id_proses='$id_proses' and (waktu between '$v_setoran_start' and '$v_setoran_end')");
	
	$v_penarikan_start=GetValue_New($koneksi,"data_struk_atm_penarikan_crm","min(waktu)","id_proses='$id_proses' and waktu > '$v_pengisian_waktu'");
	$v_penarikan_end=GetValue_New($koneksi,"data_struk_atm_penarikan_crm","max(waktu)","id_proses='$id_proses' $add_sql_waktu");
	$v_penarikan_nominal=GetValue_New($koneksi,"data_struk_atm_penarikan_crm","sum(nominal_penarikan)","id_proses='$id_proses' and (waktu between '$v_penarikan_start' and '$v_penarikan_end')");
	
	$updated_date  = date("Y-m-d H:i:s");   

	$sql2="update data_struk_atm_ej_recon_crm  set 
	id_atm = '$v_id_atm',
	denom = '$v_denom',
	lokasi = '$v_lokasi',
	pengisian_waktu = '$v_pengisian_waktu' ,
	pengisian_nominal = '$v_nominal_pengisian',
	pengisian_nominal_50 = '$v_nominal_pengisian_50',
	pengisian_nominal_100 = '$v_nominal_pengisian_100',
	jumlah_denom_pengisian_50 = '$v_jumlah_denom_pengisian_50',
	jumlah_denom_pengisian_100 = '$v_jumlah_denom_pengisian_100',
	setoran_nominal = '$v_setoran_nominal',
	setoran_start = '$v_setoran_start',
	setoran_end = '$v_setoran_end',
	penarikan_nominal = '$v_penarikan_nominal',
	penarikan_start = '$v_penarikan_start',
	penarikan_end = '$v_penarikan_end',
	status = 'DONE',
	updated_date = '$updated_date'
	where id_proses='$id_proses'";
	mysqli_query($koneksi,$sql2);

?>