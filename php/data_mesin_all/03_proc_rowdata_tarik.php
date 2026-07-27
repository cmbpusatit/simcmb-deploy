<?php

$q="SELECT id, nama_file, 
case 
when txt LIKE '%PENARIKAN  RP%' then 'PENARIKAN'  
when txt LIKE '%PENARIKAN TUNAI RP%' then 'PENARIKAN TUNAI'
when txt like '%CASH ADVANCE%' then 'CASH ADVANCE'
when txt like '%CASH ADVANCE RP%' then 'CASH ADVANCE'
when txt like '%CASH ADVANCE  RP%' then 'CASH ADVANCE'
else 'WITHDRAWAL' end remark
 FROM data_struk_atm_rowdata 
 WHERE id_proses='$id_proses' AND cabang='$cabang' and ((txt LIKE '%PENARIKAN  RP%') 
 OR (txt LIKE '%WITHDRAWAL RP%') 
 OR (txt LIKE '%CASH ADVANCE  RP%')
 OR (txt LIKE '%CASH ADVANCE RP%')  
 OR (txt LIKE '%PENARIKAN TUNAI RP%'))";
$sql=mysqli_query($koneksi,$q);
while($data=mysqli_fetch_assoc($sql)){
	$v_id=$data['id'];
	$v_idm2=$v_id-2;
	$v_idm4=$v_id-4;
	$v_idm5=$v_id-5;
	$v_idm1=$v_id-1;
	$v_nama_file=$data['nama_file'];
	$v_remark=$data['remark'];
	$v_id_atm=GetValue_New($koneksi,"data_struk_atm_rowdata","SUBSTR(txt,25,8)","id_proses='$id_proses' and cabang='$cabang' and id='$v_idm4'");
	$v_tanggal=GetValue_New($koneksi,"data_struk_atm_rowdata","CONCAT('20',substr(substr(txt,1,8),7,2),'-',substr(substr(txt,1,8),1,2),'-',substr(substr(txt,1,8),4,2))","id_proses='$id_proses' and cabang='$cabang' and id='$v_idm4'");
	$v_tanggal_trans=GetValue_New($koneksi,"data_struk_atm_rowdata","SUBSTR(txt,1,8)","id_proses='$id_proses' and cabang='$cabang' and id='$v_idm4'");
	$v_waktu=GetValue_New($koneksi,"data_struk_atm_rowdata","CONCAT('20',substr(substr(txt,1,8),7,2),'-',substr(substr(txt,1,8),1,2),'-',substr(substr(txt,1,8),4,2),' ',trim(substr(txt,14,5)))","id_proses='$id_proses' and cabang='$cabang' and id='$v_idm4'");
	$v_record=GetValue_New($koneksi,"data_struk_atm_rowdata","SUBSTR(txt,13,4)","id_proses='$id_proses' and cabang='$cabang' and id='$v_idm1'");
	$v_nominal_penarikan=GetValue_New($koneksi,"data_struk_atm_rowdata","replace(replace(SUBSTR(txt,20),',',''),'.','')/100","id_proses='$id_proses' and cabang='$cabang' and id='$v_id'");

	if($v_id_atm=='' || $v_id_atm==null){

		$v_id_atm=GetValue_New($koneksi,"data_struk_atm_rowdata","SUBSTR(txt,25,8)","id_proses='$id_proses' and cabang='$cabang' and id='$v_idm5'");
		$v_tanggal=GetValue_New($koneksi,"data_struk_atm_rowdata","CONCAT('20',substr(substr(txt,1,8),7,2),'-',substr(substr(txt,1,8),1,2),'-',substr(substr(txt,1,8),4,2))","id_proses='$id_proses' and cabang='$cabang' and id='$v_idm5'");
		$v_tanggal_trans=GetValue_New($koneksi,"data_struk_atm_rowdata","SUBSTR(txt,25,8)","id_proses='$id_proses' and cabang='$cabang' and id='$v_idm5'");
		$v_waktu=GetValue_New($koneksi,"data_struk_atm_rowdata","CONCAT('20',substr(substr(txt,1,8),7,2),'-',substr(substr(txt,1,8),1,2),'-',substr(substr(txt,1,8),4,2),' ',trim(substr(txt,14,5)))","id_proses='$id_proses' and cabang='$cabang' and id='$v_idm5'");
		$v_record=GetValue_New($koneksi,"data_struk_atm_rowdata","SUBSTR(txt,13,4)","id_proses='$id_proses' and cabang='$cabang' and id='$v_idm2'");
		$v_remark=$v_remark." KARTU";

	}

	$v_id_atm = 'S1'.SUBSTR($v_id_atm,2);

	$sql5="delete from data_struk_atm_penarikan where id_proses='$id_proses' and id_atm='$v_id_atm' and record='$v_record'";
	mysqli_query($koneksi,$sql5);
	$sql2 = "insert into data_struk_atm_penarikan
				(
				id_proses,
				cabang,
				nama_file,
				tanggal,
				id_atm,
				tanggal_trans,
				waktu,
				record,
				nominal_penarikan,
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
				'$v_nominal_penarikan',
				'$v_remark',
				'-',
				sysdate()
				)";
	mysqli_query($koneksi,$sql2);
	
}

?>