<?php

$q="SELECT id, nama_file, 
case 
when txt LIKE '%AMOUNT%' then 'AMOUNT'  
when txt LIKE '%PENARIKAN TUNAI RP%' then 'PENARIKAN TUNAI'
when txt like '%CASH ADVANCE  RP%' then 'CASH ADVANCE'
else 'WITHDRAWAL' end remark
 FROM data_struk_atm_rowdata_test 
 WHERE cabang='$cabang' and (txt LIKE '%AMOUNT    : RP%')";
$sql=$koneksi->query($q);
while($data=mysqli_fetch_array($sql)){
	$v_id=$data['id'];
	$v_idm8=$v_id-8;
	$v_idm6=$v_id-6;
	$v_idm3=$v_id-3;
	$v_idm5=$v_id-5;
	$v_nama_file=$data['nama_file'];
	$v_remark=$data['remark'];
	$v_id_atm=GetValue("data_struk_atm_rowdata_test","SUBSTR(txt,25,8)","cabang='$cabang' and id='$v_idm6'");
	$v_tanggal=GetValue("data_struk_atm_rowdata_test","CONCAT('20',substr(substr(txt,1,8),7,2),'-',substr(substr(txt,1,8),1,2),'-',substr(substr(txt,1,8),4,2))","cabang='$cabang' and id='$v_idm6'");
	$v_tanggal_trans=GetValue("data_struk_atm_rowdata_test","SUBSTR(txt,1,8)","cabang='$cabang' and id='$v_idm6'");
	$v_waktu=GetValue("data_struk_atm_rowdata_test","CONCAT('20',substr(substr(txt,1,8),7,2),'-',substr(substr(txt,1,8),1,2),'-',substr(substr(txt,1,8),4,2),' ',trim(substr(txt,14,5)))","cabang='$cabang' and id='$v_idm6'");
	$v_record=GetValue("data_struk_atm_rowdata_test","SUBSTR(txt,13,4)","cabang='$cabang' and id='$v_idm3'");
	$v_nominal_penarikan=GetValue("data_struk_atm_rowdata_test","replace(replace(SUBSTR(txt,16),',',''),'.','')/100","cabang='$cabang' and id='$v_id'");
	$v_id_atm='S1'.SUBSTR($v_id_atm,3);

	if($v_record=='UL'){
		$v_record=GetValue("data_struk_atm_rowdata_test","SUBSTR(txt,13,4)","cabang='$cabang' and id='$v_idm5'");
	}

	if($v_tanggal=='20ON-LO-AT'){
		$v_id_atm=GetValue("data_struk_atm_rowdata_test","SUBSTR(txt,25,8)","cabang='$cabang' and id='$v_idm8'");
		$v_tanggal=GetValue("data_struk_atm_rowdata_test","CONCAT('20',substr(substr(txt,1,8),7,2),'-',substr(substr(txt,1,8),1,2),'-',substr(substr(txt,1,8),4,2))","cabang='$cabang' and id='$v_idm8'");
		$v_tanggal_trans=GetValue("data_struk_atm_rowdata_test","SUBSTR(txt,1,8)","cabang='$cabang' and id='$v_idm8'");
		$v_waktu=GetValue("data_struk_atm_rowdata_test","CONCAT('20',substr(substr(txt,1,8),7,2),'-',substr(substr(txt,1,8),1,2),'-',substr(substr(txt,1,8),4,2),' ',trim(substr(txt,14,5)))","cabang='$cabang' and id='$v_idm8'");
	}

	$sql5="delete from data_struk_atm_penarikan where id_atm='$v_id_atm' and record='$v_record'";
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