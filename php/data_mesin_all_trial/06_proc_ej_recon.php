<?php

	$v_id_atm=GetValue_New($koneksi,"data_struk_atm_penarikan","min(id_atm)","id_proses='$id_proses'");
	$v_denom=GetValue_New($koneksi,"data_struk_atm_rowdata","min(replace(substr(txt,18,6),'K','000')*1)","id_proses='$id_proses' AND txt LIKE '%DENOMINATION%'");
	$v_lokasi=GetValue_New($koneksi,"data_struk_atm_rowdata","min(substr(txt,13))","id_proses='$id_proses' AND txt LIKE '%LOCATION%'");
	$v_pengisian_waktu=GetValue_New($koneksi,"data_struk_atm_pengisian","min(waktu)","id_proses='$id_proses'");
	$v_pengisian_nominal=GetValue_New($koneksi,"data_struk_atm_pengisian","min(nominal_pengisian)","id_proses='$id_proses'");
	$v_penarikan_nominal=GetValue_New($koneksi,"data_struk_atm_penarikan","min(nominal_pengisian)","id_proses='$id_proses' and waktu > '$v_pengisian_waktu'");
	$v_penarikan_start=GetValue_New($koneksi,"data_struk_atm_penarikan","min(waktu)","id_proses='$id_proses' and waktu > '$v_pengisian_waktu'");
	$v_penarikan_end=GetValue_New($koneksi,"data_struk_atm_penarikan","MAX(waktu)","id_proses='$id_proses'");
	
	$updated_date  = date("Y-m-d H:i:s");   

	$sql2="update data_struk_atm_ej_recon  set 
		id_atm = '$v_id_atm',
		denom = '$v_denom',
		lokasi = '$v_lokasi',
		pengisian_waktu = '$v_pengisian_waktu' ,
		pengisian_nominal = '$v_nominal_pengisian',
		penarikan_nominal = '$v_penarikan_nominal',
		penarikan_start = '$v_penarikan_start',
		penarikan_end = '$v_penarikan_end',
		status = 'DONE',
		updated_date = '$updated_date'
		where id_proses='$id_proses'";
	mysqli_query($koneksi,$sql2);

?>