<?php

	$v_id_atm=GetValue("data_struk_atm_penarikan","min(id_atm)","id_proses=$id_proses");
	$v_denom=GetValue("data_struk_atm_rowdata_test","min(replace(substr(txt,18,6),'K','000')*1)","id_proses='$id_proses' AND txt LIKE '%DENOMINATION%'");
	$v_lokasi=GetValue("data_struk_atm_rowdata_test","min(substr(txt,13))","id_proses=$id_proses AND (txt LIKE '%LOCATION%' OR txt LIKE '%LOKASI%')");
	$v_pengisian_waktu=GetValue("data_struk_atm_pengisian","min(waktu)","id_proses=$id_proses");
	$v_pengisian_nominal=GetValue("data_struk_atm_pengisian","min(nominal_pengisian)","id_proses=$id_proses");
	$v_penarikan_nominal=GetValue("data_struk_atm_penarikan","min(nominal_penarikan)","id_proses=$id_proses");
	$v_penarikan_start=GetValue("data_struk_atm_penarikan","min(waktu)","id_proses=$id_proses and waktu > '$v_pengisian_waktu'");
	$v_penarikan_end=GetValue("data_struk_atm_penarikan","max(waktu)","id_proses=$id_proses");

	if($v_denom==5){
		$v_denom_id=GetValue("data_struk_atm_rowdata_test","min(id)","id_proses='$id_proses' AND txt LIKE '%DENOMINATION%'");
		$v_denom=GetValue("data_struk_atm_rowdata_test a","((select case when max(txt) like '%AMOUNT    : RP%' then replace(replace(SUBSTR(txt,16),',',''),'.','')/100 else replace(replace(SUBSTR(txt,20),',',''),'.','')/100 end from data_struk_atm_rowdata_test where id < a.id and ((txt LIKE '%PENARIKAN  RP%') 
		OR (txt LIKE '%WITHDRAWAL RP%') 
		OR (txt LIKE '%CASH ADVANCE  RP%')
		OR (txt LIKE '%CASH ADVANCE RP%') 
		OR (txt LIKE '%PENARIKAN TUNAI RP%')
		OR (txt LIKE '%AMOUNT    : RP%')))/max(substr(a.txt,32)*1))*1","a.id < '$v_denom_id' and a.txt like '%notes presented%'");
	}
	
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

	$sqle = "call proc_data_struk_atm_ej_recon_note_present($id_proses)";
	mysqli_query($koneksi,$sqle);

?>