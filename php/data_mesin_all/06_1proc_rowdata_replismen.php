<?php

$v_id=GetValue_New($koneksi,"data_struk_atm_rowdata","min(id)","cabang='$cabang' and txt LIKE '%REPLENISHMENT%'");
$v_idm6=$v_id-6;
$v_idm3=$v_id-3;
$v_idp1=$v_id+1;
$v_nama_file=GetValue_New($koneksi,"data_struk_atm_rowdata","min(nama_file)","cabang='$cabang' and txt LIKE '%REPLENISHMENT%'");
if($v_nama_file!==NULL){
$v_remark=GetValue_New($koneksi,"data_struk_atm_rowdata","remark","cabang='$cabang' and txt LIKE '%REPLENISHMENT%'");
$txt=GetValue_New($koneksi,"data_struk_atm_rowdata","txt","cabang='$cabang' and txt LIKE '%REPLENISHMENT%'");
$v_id_atm=GetValue_New($koneksi,"data_struk_atm_rowdata","SUBSTR(txt,25,8)","cabang='$cabang' and id='$v_idm3'");
$v_tanggal=GetValue_New($koneksi,"data_struk_atm_rowdata","CONCAT('20',substr(substr(txt,1,8),7,2),'-',substr(substr(txt,1,8),1,2),'-',substr(substr(txt,1,8),4,2))","cabang='$cabang' and id='$v_idm3'");
$v_tanggal_trans=GetValue_New($koneksi,"data_struk_atm_rowdata","SUBSTR(txt,1,8)","cabang='$cabang' and id='$v_idm3'");
$v_waktu=GetValue_New($koneksi,"data_struk_atm_rowdata","CONCAT('20',substr(substr(txt,1,8),7,2),'-',substr(substr(txt,1,8),1,2),'-',substr(substr(txt,1,8),4,2),' ',trim(substr(txt,14,5)))","cabang='$cabang' and id='$v_idm3'");
$v_record=$v_id;
$v_nominal_pengisian=GetValue_New($koneksi,"data_struk_atm_rowdata","trim(substr(txt,13))*1","cabang='$cabang' and id='$v_idp1'");

if($v_id_atm==null){

	$v_record=GetValue_New($koneksi,"data_struk_atm_rowdata","min(id)","cabang='$cabang' and txt LIKE '%DENOMINATION%'");
	$v_nama_file=GetValue_New($koneksi,"data_struk_atm_rowdata","min(nama_file)","cabang='$cabang' and txt LIKE '%DENOMINATION%'");

	$v_record2=int($v_record*1)-4;
	$v_record3=$v_record*1;
	$v_record4=$v_record3+1;
	$v_record5=$v_record3+3;

	$v_id_atm=GetValue_New($koneksi,"data_struk_atm_rowdata","concat('S1',substr(txt,6,6))","cabang='$cabang' and id='$v_record2'");
	$v_tanggal=GetValue_New($koneksi,"data_struk_atm_rowdata","concat(substr(substr(txt,13,14),1,4),'-',substr(substr(txt,13,14),5,2),'-',substr(substr(txt,13,14),7,2))","cabang='$cabang' and id='$v_record2'");
	$v_waktu=GetValue_New($koneksi,"data_struk_atm_rowdata","concat(substr(substr(txt,13,14),9,2),':',substr(substr(txt,13,14),11,2))","cabang='$cabang' and id='$v_record2'");

	$v_waktu=$v_tanggal.' '.$v_waktu;
	$v_tanggal_trans=$v_tanggal;
	$n_denom=GetValue_New($koneksi,"data_struk_atm_rowdata","replace(substr(txt,18,6),'K','000')*1","cabang='$cabang' and id='$v_record3'");
	$n_dispensed=GetValue_New($koneksi,"data_struk_atm_rowdata","substr(txt,17,6)*1","cabang='$cabang' and id='$v_record4'");
	$n_remaining=GetValue_New($koneksi,"data_struk_atm_rowdata","substr(txt,17,6)*1","cabang='$cabang' and id='$v_record5'");
	$v_nominal_pengisian=int($n_dispensed+$n_remaining)*$n_denom;

}

if($v_tanggal =='20LA-  -JU'){
	$v_tanggal=GetValue_New($koneksi,"data_struk_atm_rowdata","CONCAT('20',substr(substr(txt,1,8),7,2),'-',substr(substr(txt,1,8),1,2),'-',substr(substr(txt,1,8),4,2))","cabang='$cabang' and id='".int($v_id-7)."'");
	$v_id_atm=GetValue_New($koneksi,"data_struk_atm_rowdata","SUBSTR(txt,25,8)","cabang='$cabang' and id='".int($v_id-7)."'");
	$v_tanggal_trans=GetValue_New($koneksi,"data_struk_atm_rowdata","SUBSTR(txt,1,8)","cabang='$cabang' and id='".int($v_id-7)."'");
	$v_waktu=GetValue_New($koneksi,"data_struk_atm_rowdata","CONCAT('20',substr(substr(txt,1,8),7,2),'-',substr(substr(txt,1,8),1,2),'-',substr(substr(txt,1,8),4,2),' ',trim(substr(txt,14,5)))","cabang='$cabang' and id='".int($v_id-7)."'");
	$v_record=$v_id;
	$v_nominal_pengisian=GetValue_New($koneksi,"data_struk_atm_rowdata","trim(replace(substr(txt,22),',',''))*1","cabang='$cabang' and id='".int($v_id-2)."'");
}

$v_id_atm='S1'.SUBSTR($v_id_atm,3);

$sql5="delete from data_struk_atm_pengisian where id_atm='$v_id_atm' and record='$v_record'";
mysqli_query($koneksi,$sql5);
echo $sql2 = "insert into data_struk_atm_pengisian
			(
			id_proses,
			cabang,
			nama_file,
			tanggal,
			id_atm,
			tanggal_trans,
			waktu,
			record,
			nominal_pengisian,
			remark,
			created_by,
			created_date
			)
			values
			(
			'$id_proses',
			'$cabang',
			'$v_nama_file',
			'$v_tanggal',
			'$v_id_atm',
			'$v_tanggal_trans',
			'$v_waktu',
			'$v_record',
			'$v_nominal_pengisian',
			'$v_remark',
			'-',
			sysdate())";

mysqli_query($koneksi,$sql2);
}
?>