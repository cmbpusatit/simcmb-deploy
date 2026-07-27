<?php
	$db_host='localhost';
	$db_user='cmb';
	$db_pass='Cmb#2020';
	$db_name='cmb_admin2';
	$koneksi = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

	date_default_timezone_set('Asia/Jakarta');

	Function GetValue_New($koneksi2,$tablename, $column, $where) {
		$sql = "SELECT $column FROM $tablename WHERE $where";
		$result_get_value = mysqli_query($koneksi2, $sql);
		$row_get_value = mysqli_fetch_row($result_get_value);
		$cValue = $row_get_value[0];
		return $cValue;
	}

	Function GetValue($tablename, $column, $where) {
		global $db_host;
		global $db_user;
		global $db_pass;
		global $db_name;
		$koneksi2 = mysqli_connect($db_host,$db_user,$db_pass,$db_name);
		$sql = "SELECT $column FROM $tablename WHERE $where";
		$result_get_value = mysqli_query($koneksi2, $sql);
		$row_get_value = mysqli_fetch_row($result_get_value);
		$cValue = $row_get_value[0];
		return $cValue;
		mysqli_close($koneksi2);
	}


	$q="select distinct id_proses from data_struk_atm_penarikan order by id_proses";
	$sql=$koneksi->query($q);
	while($d=mysqli_fetch_array($sql)){
		$id_proses = $d['id_proses'];

		$v_id_atm=GetValue("data_struk_atm_penarikan","ifnull(min(id_atm),max(id_atm))","id_proses=$id_proses");
		$v_pengisian_waktu=GetValue("data_struk_atm_pengisian","min(waktu)","id_proses=$id_proses");
		$v_pengisian_waktu_max=GetValue("data_struk_atm_pengisian_max","min(waktu)","id_proses=$id_proses");

		$add_sql_waktu=" and waktu < '$v_pengisian_waktu_max'";
		if(GetValue("data_struk_atm_pengisian_max","COUNT(1)","id_proses=$id_proses and id_atm='$v_id_atm'") == 0){
			$add_sql_waktu="";
		}
		
		if($v_pengisian_waktu == $v_pengisian_waktu_max){
			$add_sql_waktu="";
		}

		$v_pengisian_nominal=GetValue("data_struk_atm_pengisian","min(nominal_pengisian)","id_proses=$id_proses");
		$v_penarikan_nominal=GetValue("data_struk_atm_penarikan","min(nominal_penarikan)","id_proses=$id_proses");
		$v_penarikan_start=GetValue("data_struk_atm_penarikan","min(waktu)","id_proses=$id_proses and waktu > '$v_pengisian_waktu'");
		$v_penarikan_end=GetValue("data_struk_atm_penarikan","max(waktu)","id_proses=$id_proses $add_sql_waktu");

		$tanggal_isi=GetValue("data_struk_atm_penarikan","max(tanggal)","id_proses='$id_proses'");
		$cabang=GetValue("(
			select
			b.db,
			a.id_atm
			from
			db_wilayah_mesin_2021_v a,
			data_cabang b
			where
			trim(upper(a.nama_cabang)) = trim(upper(b.nama_cabang))
			UNION
			select
			b.db,
			a.terminal_id id_atm
			from
			data_mesin_2023 a,
			data_cabang b
			where
			trim(a.flm_vendor) = trim(b.vendor)
		) aa","aa.db","trim(aa.id_atm) = '$v_id_atm'");
		
		$cabang_new=GetValue("(
			select
			b.db_2 db,
			a.id_atm
			from
			db_wilayah_mesin_2021_v a,
			data_cabang b
			where
			trim(upper(a.nama_cabang)) = trim(upper(b.nama_cabang))
			UNION
			select
			b.db_2 db,
			a.terminal_id id_atm
			from
			data_mesin_2023 a,
			data_cabang b
			where
			trim(a.flm_vendor) = trim(b.vendor)
		) aa","aa.db","trim(aa.id_atm) = '$v_id_atm'");

		$v_denom=GetValue("(select
		id_atm,
		(denom*1) denom,
		lokasi
		from
		$cabang_new.data_mesin
		UNION
		select
		terminal_id,
		replace(denomination_1,',','')*1 denom,
		terminal_location lokasi
		from
		data_mesin_2023) aa","aa.denom","trim(aa.id_atm) = '$v_id_atm'");

		$v_lokasi=GetValue("(select
		id_atm,
		(denom*1) denom,
		lokasi
		from
		$cabang_new.data_mesin
		UNION
		select
		terminal_id,
		replace(denomination_1,',','')*1 denom,
		terminal_location lokasi
		from
		data_mesin_2023) aa","aa.lokasi","trim(aa.id_atm) = '$v_id_atm'");
		
		$created_date  = date("Y-m-d H:i:s");   
		$updated_date  = date("Y-m-d H:i:s");   
	
		$sql2="insert into data_struk_atm_ej_recon  set 
			id_proses='$id_proses',
			cabang='$cabang', 
			tanggal_ej='$tanggal_isi',
			id_atm = '$v_id_atm',
			denom = '$v_denom',
			lokasi = '$v_lokasi',
			pengisian_waktu = '$v_pengisian_waktu' ,
			pengisian_nominal = '$v_pengisian_nominal',
			penarikan_nominal = '$v_penarikan_nominal',
			penarikan_start = '$v_penarikan_start',
			penarikan_end = '$v_penarikan_end',
			status = 'DONE',
			created_by = 'developer',
			created_date = '$created_date',
			updated_date = '$updated_date'";
		mysqli_query($koneksi,$sql2);

		$sql3 = "call proc_data_struk_atm_ej_recon_nominal('$id_proses')";
		mysqli_query($koneksi,$sql3);

	}

?>