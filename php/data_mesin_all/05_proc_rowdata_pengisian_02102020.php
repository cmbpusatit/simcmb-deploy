<?php

$q="SELECT min(id) id, min(nama_file) nama_file,remark,txt from data_struk_atm_rowdata_test WHERE cabang='$cabang' and (txt LIKE '%PENGISIAN%' or txt LIKE '%REPLENISHMENT%')";
$sql=$koneksi->query($q);
$data=mysqli_fetch_array($sql);
$txt=$data['txt'];
$v_id=$data['id'];
$v_idm6=$v_id-6;
$v_idm3=$v_id-3;
$v_idm2=$v_id-2;
$v_idm7=$v_id-7;
$v_idm1=$v_id-1;
$v_idp1=$v_id+1;
$v_nama_file=$data['nama_file'];
$v_remark=$data['remark'];
if($v_nama_file!==NULL){
	if($txt=='         PENGISIAN KAS ATM'){
		$v_id_atm=GetValue("data_struk_atm_rowdata_test","SUBSTR(txt,25,8)","cabang='$cabang' and id='$v_idm7'");
		$v_tanggal=GetValue("data_struk_atm_rowdata_test","CONCAT('20',substr(substr(txt,1,8),7,2),'-',substr(substr(txt,1,8),1,2),'-',substr(substr(txt,1,8),4,2))","cabang='$cabang' and id='$v_idm7'");
		$v_tanggal_trans=GetValue("data_struk_atm_rowdata_test","SUBSTR(txt,1,8)","cabang='$cabang' and id='$v_idm7'");
		$v_waktu=GetValue("data_struk_atm_rowdata_test","CONCAT('20',substr(substr(txt,1,8),7,2),'-',substr(substr(txt,1,8),1,2),'-',substr(substr(txt,1,8),4,2),' ',trim(substr(txt,14,5)))","cabang='$cabang' and id='$v_idm7'");

		$v_nominal_pengisian=GetValue("data_struk_atm_rowdata_test","replace(trim(substr(txt,23,11)),',','')*1","cabang='$cabang' and id='$v_idm3'");
		if($v_nominal_pengisian==0)
			$v_nominal_pengisian=GetValue("data_struk_atm_rowdata_test","replace(trim(substr(txt,23)),',','')*1","cabang='$cabang' and id='$v_idm2'");

	}elseif($txt=='   JUMLAH PENGISIAN'){

		$v_id_atm=GetValue("data_struk_atm_rowdata_test","SUBSTR(txt,25,8)","cabang='$cabang' and id='$v_idm3'");
		$v_tanggal=GetValue("data_struk_atm_rowdata_test","CONCAT('20',substr(substr(txt,1,8),7,2),'-',substr(substr(txt,1,8),1,2),'-',substr(substr(txt,1,8),4,2))","cabang='$cabang' and id='$v_idm3'");
		$v_tanggal_trans=GetValue("data_struk_atm_rowdata_test","SUBSTR(txt,1,8)","cabang='$cabang' and id='$v_idm3'");
		$v_waktu=GetValue("data_struk_atm_rowdata_test","CONCAT('20',substr(substr(txt,1,8),7,2),'-',substr(substr(txt,1,8),1,2),'-',substr(substr(txt,1,8),4,2),' ',trim(substr(txt,14,5)))","cabang='$cabang' and id='$v_idm3'");
		$v_record=$v_id;
		$v_nominal_pengisian=GetValue("data_struk_atm_rowdata_test","trim(substr(txt,10))*1","cabang='$cabang' and id='$v_idp1'");

	}else{
		$v_id_atm=GetValue("data_struk_atm_rowdata_test","SUBSTR(txt,25,8)","cabang='$cabang' and id='$v_idm3'");
		$v_tanggal=GetValue("data_struk_atm_rowdata_test","CONCAT('20',substr(substr(txt,1,8),7,2),'-',substr(substr(txt,1,8),1,2),'-',substr(substr(txt,1,8),4,2))","cabang='$cabang' and id='$v_idm3'");
		$v_tanggal_trans=GetValue("data_struk_atm_rowdata_test","SUBSTR(txt,1,8)","cabang='$cabang' and id='$v_idm3'");
		$v_waktu=GetValue("data_struk_atm_rowdata_test","CONCAT('20',substr(substr(txt,1,8),7,2),'-',substr(substr(txt,1,8),1,2),'-',substr(substr(txt,1,8),4,2),' ',trim(substr(txt,14,5)))","cabang='$cabang' and id='$v_idm3'");
		$v_record=$v_id;
		$v_nominal_pengisian=GetValue("data_struk_atm_rowdata_test","trim(substr(txt,10))*1","cabang='$cabang' and id='$v_idp1'");
		if($txt=='   TOTAL REPLENISHMENT')
			$v_nominal_pengisian=GetValue("data_struk_atm_rowdata_test","trim(substr(txt,13))*1","cabang='$cabang' and id='$v_idp1'");
	}

	if($v_id_atm==null){

		$v_record=GetValue("data_struk_atm_rowdata_test","min(id)","cabang='$cabang' and txt LIKE '%DENOMINATION%'");
		$v_nama_file=GetValue("data_struk_atm_rowdata_test","min(nama_file)","cabang='$cabang' and txt LIKE '%DENOMINATION%'");

		$v_record2=int($v_record*1)-4;
		$v_record3=$v_record*1;
		$v_record4=$v_record3+1;
		$v_record5=$v_record3+3;

		$v_id_atm=GetValue("data_struk_atm_rowdata_test","concat('S1',substr(txt,6,6))","cabang='$cabang' and id='$v_record2'");
		$v_tanggal=GetValue("data_struk_atm_rowdata_test","concat(substr(substr(txt,13,14),1,4),'-',substr(substr(txt,13,14),5,2),'-',substr(substr(txt,13,14),7,2))","cabang='$cabang' and id='$v_record2'");
		$v_waktu=GetValue("data_struk_atm_rowdata_test","concat(substr(substr(txt,13,14),9,2),':',substr(substr(txt,13,14),11,2))","cabang='$cabang' and id='$v_record2'");

		$v_waktu=$v_tanggal.' '.$v_waktu;
		$v_tanggal_trans=$v_tanggal;
		$n_denom=GetValue("data_struk_atm_rowdata_test","replace(substr(txt,18,6),'K','000')*1","cabang='$cabang' and id='$v_record3'");
		$n_dispensed=GetValue("data_struk_atm_rowdata_test","substr(txt,17,6)*1","cabang='$cabang' and id='$v_record4'");
		$n_remaining=GetValue("data_struk_atm_rowdata_test","substr(txt,17,6)*1","cabang='$cabang' and id='$v_record5'");
		$v_nominal_pengisian=int($n_dispensed+$n_remaining)*$n_denom;

	}

	if($v_tanggal =='20LA-  -JU'){
		$v_tanggal=GetValue("data_struk_atm_rowdata_test","CONCAT('20',substr(substr(txt,1,8),7,2),'-',substr(substr(txt,1,8),1,2),'-',substr(substr(txt,1,8),4,2))","cabang='$cabang' and id='$v_idm7'");
		$v_id_atm=GetValue("data_struk_atm_rowdata_test","SUBSTR(txt,25,8)","cabang='$cabang' and id='$v_idm7'");
		$v_tanggal_trans=GetValue("data_struk_atm_rowdata_test","SUBSTR(txt,1,8)","cabang='$cabang' and id='$v_idm7'");
		$v_waktu=GetValue("data_struk_atm_rowdata_test","CONCAT('20',substr(substr(txt,1,8),7,2),'-',substr(substr(txt,1,8),1,2),'-',substr(substr(txt,1,8),4,2),' ',trim(substr(txt,14,5)))","cabang='$cabang' and id='$v_idm7'");
		$v_record=$v_id;
		$v_nominal_pengisian=GetValue("data_struk_atm_rowdata_test","trim(replace(substr(txt,22),',',''))*1","cabang='$cabang' and id='$v_idm2'");
	}

	$v_id_atm='S1'.SUBSTR($v_id_atm,3);

	$sql5="delete from data_struk_atm_pengisian where id_atm='$v_id_atm' and record='$v_record'";
	$koneksi->query($sql5);
	$sql2 = "insert into data_struk_atm_pengisian
				set
				id_proses='$id_proses',
				cabang='$cabang',
				nama_file='$v_nama_file',
				tanggal='$v_tanggal',
				id_atm='$v_id_atm',
				tanggal_trans='$v_tanggal_trans',
				waktu='$v_waktu',
				record='$v_record',
				nominal_pengisian='$v_nominal_pengisian',
				remark='$v_remark',
				created_by='-',
				created_date=sysdate()";

	$koneksi->query($sql2);
}
?>