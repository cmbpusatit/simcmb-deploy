<?php

$q="SELECT id, nama_file, 
case 
when txt LIKE '%AMOUNT    : RP%' then 'AMOUNT'  
when txt LIKE '%AMOUNT      : RP%' then 'AMOUNT NEW'  
when txt LIKE '%PENARIKAN TUNAI RP%' then 'PENARIKAN TUNAI'
when txt like '%CASH ADVANCE  RP%' then 'CASH ADVANCE'
when txt like '%TARIK TUNAI BERHASIL%' then 'TARIK TUNAI'
else 'WITHDRAWAL' end remark
 FROM data_struk_atm_rowdata_test_".$s_user." 
 WHERE cabang='$cabang' and (txt LIKE '%AMOUNT    : RP%' or txt LIKE '%AMOUNT      : RP%' OR txt like '%TARIK TUNAI BERHASIL%')";
 
$sql=$koneksi->query($q);
$koneksi->begin_transaction();
while($data=mysqli_fetch_array($sql)){
	$v_id=$data['id'];
	$v_idm8=$v_id-8;
	$v_idm7=$v_id-7;
	$v_idm6=$v_id-6;
	$v_idm3=$v_id-3;
	$v_idm1=$v_id-1;
	$v_idm4=$v_id-4;
	$v_idm5=$v_id-5;
	$v_idp3=$v_id+3;
	$v_nama_file=$data['nama_file'];
	$v_remark=$data['remark'];
	$v_id_atm=GetValue("data_struk_atm_rowdata_test_".$s_user."","SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),25,8)","cabang='$cabang' and id='$v_idm6'");
	$v_tanggal=GetValue("data_struk_atm_rowdata_test_".$s_user."","CONCAT('20',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),7,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),1,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),4,2))","cabang='$cabang' and id='$v_idm6'");
	$v_tanggal_trans=GetValue("data_struk_atm_rowdata_test_".$s_user."","SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8)","cabang='$cabang' and id='$v_idm6'");
	$v_waktu=GetValue("data_struk_atm_rowdata_test_".$s_user."","CONCAT('20',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),7,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),1,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),4,2),' ',trim(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),14,5)))","cabang='$cabang' and id='$v_idm6'");
	$v_record=GetValue("data_struk_atm_rowdata_test_".$s_user."","SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),13,4)","cabang='$cabang' and id='$v_idm3'");
	$v_nominal_penarikan=GetValue("data_struk_atm_rowdata_test_".$s_user."","replace(replace(SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),16),',',''),'.','')/100","cabang='$cabang' and id='$v_id'");
	$v_id_atm='S1'.SUBSTR($v_id_atm,3);

	if($v_remark == 'AMOUNT NEW'){
		$v_nominal_penarikan=GetValue("data_struk_atm_rowdata_test_".$s_user."","replace(replace(SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),18),',',''),'.','')/100","cabang='$cabang' and id='$v_id'");
	}
	
	if($v_remark == 'TARIK TUNAI'){
		$v_id_atm=GetValue("data_struk_atm_rowdata_test_".$s_user."","SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),25,8)","cabang='$cabang' and id='$v_idm4'");
		$v_tanggal=GetValue("data_struk_atm_rowdata_test_".$s_user."","CONCAT('20',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),7,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),1,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),4,2))","cabang='$cabang' and id='$v_idm4'");
		$v_tanggal_trans=GetValue("data_struk_atm_rowdata_test_".$s_user."","SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8)","cabang='$cabang' and id='$v_idm4'");
		$v_waktu=GetValue("data_struk_atm_rowdata_test_".$s_user."","CONCAT('20',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),7,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),1,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),4,2),' ',trim(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),14,5)))","cabang='$cabang' and id='$v_idm4'");
		$v_record=GetValue("data_struk_atm_rowdata_test_".$s_user."","SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),13,4)","cabang='$cabang' and id='$v_idm1'");
		$v_nominal_penarikan=GetValue("data_struk_atm_rowdata_test_".$s_user."","replace(replace(SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),18),',',''),'.','')/100","cabang='$cabang' and id='$v_idp3'");
	}

	if($v_record=='UL'){
		$v_record=GetValue("data_struk_atm_rowdata_test_".$s_user."","SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),13,4)","cabang='$cabang' and id='$v_idm5'");
	}

	if($v_tanggal=='20ON-LO-AT'){
		$v_id_atm=GetValue("data_struk_atm_rowdata_test_".$s_user."","SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),25,8)","cabang='$cabang' and id='$v_idm8'");
		$v_tanggal=GetValue("data_struk_atm_rowdata_test_".$s_user."","CONCAT('20',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),7,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),1,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),4,2))","cabang='$cabang' and id='$v_idm8'");
		$v_tanggal_trans=GetValue("data_struk_atm_rowdata_test_".$s_user."","SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8)","cabang='$cabang' and id='$v_idm8'");
		$v_waktu=GetValue("data_struk_atm_rowdata_test_".$s_user."","CONCAT('20',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),7,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),1,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),4,2),' ',trim(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),14,5)))","cabang='$cabang' and id='$v_idm8'");
	}
	
	//amount LinkAja
	// if($v_tanggal=='20  -  -  '){
	// 	$v_id_atm=GetValue("data_struk_atm_rowdata_test_".$s_user."","SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),25,8)","cabang='$cabang' and id='$v_idm7'");
	// 	$v_tanggal=GetValue("data_struk_atm_rowdata_test_".$s_user."","CONCAT('20',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),7,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),1,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),4,2))","cabang='$cabang' and id='$v_idm7'");
	// 	$v_tanggal_trans=GetValue("data_struk_atm_rowdata_test_".$s_user."","SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8)","cabang='$cabang' and id='$v_idm7'");
	// 	$v_waktu=GetValue("data_struk_atm_rowdata_test_".$s_user."","CONCAT('20',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),7,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),1,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),4,2),' ',trim(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),14,5)))","cabang='$cabang' and id='$v_idm7'");
	// 	$v_record=GetValue("data_struk_atm_rowdata_test_".$s_user."","SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),13,4)","cabang='$cabang' and id='$v_idm4'");
	// }

	// $sql5="delete from data_struk_atm_penarikan where id_atm='$v_id_atm' and record='$v_record'";
	// $koneksi->query($sql5);
	$sql2 = "insert into data_struk_atm_penarikan
				set
				id_proses='$id_proses',
				id_rowdata='$v_id',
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
// Commit transaksi
$koneksi->commit();
?>