<?php

$q="SELECT * FROM select_rowdata_penarikan_v";
// $q="SELECT id, nama_file,
// case 
// when txt LIKE '%PENARIKAN  RP%' then 'PENARIKAN'  
// when txt LIKE '%PENARIKAN TUNAI RP%' then 'PENARIKAN TUNAI'
// when txt like '%CASH ADVANCE%' then 'CASH ADVANCE'
// else 'WITHDRAWAL' end remark
//  FROM data_struk_atm_rowdata_test 
//  WHERE cabang='$cabang' and ((txt LIKE '%PENARIKAN  RP%') 
//  OR (txt LIKE '%WITHDRAWAL RP%') 
//  OR (txt LIKE '%CASH ADVANCE  RP%')
//  OR (txt LIKE '%CASH ADVANCE RP%') 
//  OR (txt LIKE '%PENARIKAN TUNAI RP%'))";
$sql=mysqli_query($koneksi,$q);
while($data=mysqli_fetch_assoc($sql)){
	$v_id=$data['id'];
	$v_idm2=$v_id-2;
	$v_idm8=$v_id-8;
	$v_idm4=$v_id-4;
	$v_idm5=$v_id-5;
	$v_idm1=$v_id-1;
	$v_nama_file=$data['nama_file'];
	$v_remark=$data['remark'];
	$v_id_atm=GetValue("data_struk_atm_rowdata_test","SUBSTR(txt,25,8)","cabang='$cabang' and id=$v_idm4");
	$v_tanggal=GetValue("data_struk_atm_rowdata_test","CONCAT('20',substr(substr(txt,1,8),7,2),'-',substr(substr(txt,1,8),1,2),'-',substr(substr(txt,1,8),4,2))","cabang='$cabang' and id=$v_idm4");
	$v_tanggal_trans=GetValue("data_struk_atm_rowdata_test","SUBSTR(txt,1,8)","cabang='$cabang' and id=$v_idm4");
	$v_waktu=GetValue("data_struk_atm_rowdata_test","CONCAT('20',substr(substr(txt,1,8),7,2),'-',substr(substr(txt,1,8),1,2),'-',substr(substr(txt,1,8),4,2),' ',trim(substr(txt,14,5)))","cabang='$cabang' and id=$v_idm4");
	$v_record=GetValue("data_struk_atm_rowdata_test","SUBSTR(txt,13,4)","cabang='$cabang' and id=$v_idm1");
	$v_txt_record=GetValue("data_struk_atm_rowdata_test","substr(txt,1,2)","cabang='$cabang' and id=$v_idm1");
	$v_txt_record_2=GetValue("data_struk_atm_rowdata_test","substr(txt,1,5)","cabang='$cabang' and id=$v_idm1");
	$v_nominal_penarikan=GetValue("data_struk_atm_rowdata_test","replace(replace(SUBSTR(txt,20),',',''),'.','')/100","cabang='$cabang' and id=$v_id");
	$v_get_txt=GetValue("data_struk_atm_rowdata_test","SUBSTR(txt,2,3)","cabang='$cabang' and id=$v_idm2");

	if($v_id_atm=='' || $v_id_atm==null){

		$v_id_atm=GetValue("data_struk_atm_rowdata_test","SUBSTR(txt,25,8)","cabang='$cabang' and id=$v_idm5");
		$v_tanggal=GetValue("data_struk_atm_rowdata_test","CONCAT('20',substr(substr(txt,1,8),7,2),'-',substr(substr(txt,1,8),1,2),'-',substr(substr(txt,1,8),4,2))","cabang='$cabang' and id=$v_idm5");
		$v_tanggal_trans=GetValue("data_struk_atm_rowdata_test","SUBSTR(txt,25,8)","cabang='$cabang' and id=$v_idm5");
		$v_waktu=GetValue("data_struk_atm_rowdata_test","CONCAT('20',substr(substr(txt,1,8),7,2),'-',substr(substr(txt,1,8),1,2),'-',substr(substr(txt,1,8),4,2),' ',trim(substr(txt,14,5)))","cabang='$cabang' and id=$v_idm5");
		// $v_record=GetValue("data_struk_atm_rowdata_test","SUBSTR(txt,13,4)","cabang='$cabang' and id='$v_idm2'");
		$v_remark=$v_remark." KARTU";

	}

	if($v_txt_record!=='RE' && $v_txt_record!=='NO'){
		$v_id_atm=GetValue("data_struk_atm_rowdata_test","SUBSTR(txt,25,8)","cabang='$cabang' and id=$v_idm5");
		$v_tanggal=GetValue("data_struk_atm_rowdata_test","CONCAT('20',substr(substr(txt,1,8),7,2),'-',substr(substr(txt,1,8),1,2),'-',substr(substr(txt,1,8),4,2))","cabang='$cabang' and id=$v_idm5");
		$v_tanggal_trans=GetValue("data_struk_atm_rowdata_test","SUBSTR(txt,1,8)","cabang='$cabang' and id=$v_idm5");
		$v_waktu=GetValue("data_struk_atm_rowdata_test","CONCAT('20',substr(substr(txt,1,8),7,2),'-',substr(substr(txt,1,8),1,2),'-',substr(substr(txt,1,8),4,2),' ',trim(substr(txt,14,5)))","cabang='$cabang' and id=$v_idm5");
		$v_record=GetValue("data_struk_atm_rowdata_test","SUBSTR(txt,13,4)","cabang='$cabang' and id=$v_idm2");

	}

	if($v_txt_record_2=='NO. K'){
		$v_id_atm=GetValue("data_struk_atm_rowdata_test","SUBSTR(txt,25,8)","cabang='$cabang' and id=$v_idm5");
		$v_tanggal=GetValue("data_struk_atm_rowdata_test","CONCAT('20',substr(substr(txt,1,8),7,2),'-',substr(substr(txt,1,8),1,2),'-',substr(substr(txt,1,8),4,2))","cabang='$cabang' and id=$v_idm5");
		$v_tanggal_trans=GetValue("data_struk_atm_rowdata_test","SUBSTR(txt,1,8)","cabang='$cabang' and id=$v_idm5");
		$v_waktu=GetValue("data_struk_atm_rowdata_test","CONCAT('20',substr(substr(txt,1,8),7,2),'-',substr(substr(txt,1,8),1,2),'-',substr(substr(txt,1,8),4,2),' ',trim(substr(txt,14,5)))","cabang='$cabang' and id=$v_idm5");
		$v_record=GetValue("data_struk_atm_rowdata_test","SUBSTR(txt,13,4)","cabang='$cabang' and id=$v_idm2");
	}

	if($v_get_txt=="NOM"){

		if($v_tanggal=="20 N-RE-OR"){
			$v_id_atm=GetValue("data_struk_atm_rowdata_test","SUBSTR(txt,25,8)","cabang='$cabang' and id=$v_idm8");
			$v_tanggal=GetValue("data_struk_atm_rowdata_test","CONCAT('20',substr(substr(txt,1,8),7,2),'-',substr(substr(txt,1,8),1,2),'-',substr(substr(txt,1,8),4,2))","cabang='$cabang' and id=$v_idm8");
			$v_tanggal_trans=GetValue("data_struk_atm_rowdata_test","SUBSTR(txt,1,8)","cabang='$cabang' and id=$v_idm8");
			$v_waktu=GetValue("data_struk_atm_rowdata_test","CONCAT('20',substr(substr(txt,1,8),7,2),'-',substr(substr(txt,1,8),1,2),'-',substr(substr(txt,1,8),4,2),' ',trim(substr(txt,14,5)))","cabang='$cabang' and id=$v_idm8");
			$v_record=GetValue("data_struk_atm_rowdata_test","SUBSTR(txt,13,4)","cabang='$cabang' and id=$v_idm5");
			$v_nominal_penarikan=GetValue("data_struk_atm_rowdata_test","replace(replace(SUBSTR(txt,17),',',''),'.','')/100","cabang='$cabang' and id=$v_idm2");
			$v_remark=$data['remark'];
		}

	}

	$v_id_atm = 'S1'.SUBSTR($v_id_atm,2);

	// $sql5="delete from data_struk_atm_penarikan where id_atm='$v_id_atm' and record=$v_record";
	$koneksi->query($sql5);
	$sql2 = "insert into data_struk_atm_penarikan
				set
				id_proses='$id_proses',
				cabang='$cabang',
				nama_file='$v_nama_file',
				tanggal='$v_tanggal',
				id_atm='$v_id_atm',
				tanggal_trans='$v_tanggal_trans',
				waktu='$v_waktu',
				record='$v_record',
				nominal_penarikan='$v_nominal_penarikan',
				remark='$v_remark',
				created_by='-',
				created_date=sysdate()";

	$koneksi->query($sql2);
	
}

?>