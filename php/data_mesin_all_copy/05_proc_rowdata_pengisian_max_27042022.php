<?php
$q212="SELECT max(id) id, max(nama_file) nama_file,max(remark) remark,max(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r',''))) txt from data_struk_atm_rowdata_test_".$s_user." WHERE cabang='$cabang' and (txt LIKE '%PENGISIAN%' or txt LIKE '%REPLENISHMENT%')";
$sql212=$koneksi->query($q212);
$data212=mysqli_fetch_array($sql212);
$txt=$data212['txt'];
$v_id=$data212['id'];
$v_idm6=$v_id-6;
$v_idm5=$v_id-5;
$v_idm3=$v_id-3;
$v_idm2=$v_id-2;
$v_idm7=$v_id-7;
$v_idm1=$v_id-1;
$v_idp1=$v_id+1;
$v_nama_file=$data212['nama_file'];
$v_remark=$data212['remark'];
$v_record = $v_id;
if($v_nama_file!==NULL){
	if($txt=='         PENGISIAN KAS ATM'){
		$v_id_atm=GetValue("data_struk_atm_rowdata_test_".$s_user."","SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),25,8)","cabang='$cabang' and id='$v_idm7'");
		$v_tanggal=GetValue("data_struk_atm_rowdata_test_".$s_user."","CONCAT('20',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),7,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),1,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),4,2))","cabang='$cabang' and id='$v_idm7'");
		$v_tanggal_trans=GetValue("data_struk_atm_rowdata_test_".$s_user."","SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8)","cabang='$cabang' and id='$v_idm7'");
		$v_waktu=GetValue("data_struk_atm_rowdata_test_".$s_user."","CONCAT('20',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),7,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),1,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),4,2),' ',trim(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),14,5)))","cabang='$cabang' and id='$v_idm7'");

		$v_nominal_pengisian=GetValue("data_struk_atm_rowdata_test_".$s_user."","replace(trim(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),23,11)),',','')*1","cabang='$cabang' and id='$v_idm3'");
		if($v_nominal_pengisian==0)
			$v_nominal_pengisian=GetValue("data_struk_atm_rowdata_test_".$s_user."","replace(trim(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),23)),',','')*1","cabang='$cabang' and id='$v_idm2'");

	}elseif($txt=='PENGISIAN KAS ATM'){
		$v_id_atm=GetValue("data_struk_atm_rowdata_test_".$s_user."","SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),25,8)","cabang='$cabang' and id='$v_idm7'");
		$v_tanggal=GetValue("data_struk_atm_rowdata_test_".$s_user."","CONCAT('20',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),7,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),1,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),4,2))","cabang='$cabang' and id='$v_idm7'");
		$v_tanggal_trans=GetValue("data_struk_atm_rowdata_test_".$s_user."","SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8)","cabang='$cabang' and id='$v_idm7'");
		$v_waktu=GetValue("data_struk_atm_rowdata_test_".$s_user."","CONCAT('20',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),7,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),1,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),4,2),' ',trim(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),14,5)))","cabang='$cabang' and id='$v_idm7'");

		$v_nominal_pengisian=GetValue("data_struk_atm_rowdata_test_".$s_user."","replace(trim(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),20,11)),',','')*1","cabang='$cabang' and id='$v_idm3'");
		if($v_nominal_pengisian==0)
			$v_nominal_pengisian=GetValue("data_struk_atm_rowdata_test_".$s_user."","replace(trim(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),20)),',','')*1","cabang='$cabang' and id='$v_idm2'");

	}elseif($txt=='   JUMLAH PENGISIAN'){

		$v_id_atm=GetValue("data_struk_atm_rowdata_test_".$s_user."","SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),25,8)","cabang='$cabang' and id='$v_idm3'");
		$v_tanggal=GetValue("data_struk_atm_rowdata_test_".$s_user."","CONCAT('20',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),7,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),1,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),4,2))","cabang='$cabang' and id='$v_idm3'");
		$v_tanggal_trans=GetValue("data_struk_atm_rowdata_test_".$s_user."","SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8)","cabang='$cabang' and id='$v_idm3'");
		$v_waktu=GetValue("data_struk_atm_rowdata_test_".$s_user."","CONCAT('20',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),7,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),1,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),4,2),' ',trim(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),14,5)))","cabang='$cabang' and id='$v_idm3'");
		$v_record=$v_id;
		$v_nominal_pengisian=GetValue("data_struk_atm_rowdata_test_".$s_user."","trim(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),10))*1","cabang='$cabang' and id='$v_idp1'");

	}elseif($txt=='JUMLAH PENGISIAN'){

		$v_id_atm=GetValue("data_struk_atm_rowdata_test_".$s_user."","SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),25,8)","cabang='$cabang' and id='$v_idm5'");
		$v_tanggal=GetValue("data_struk_atm_rowdata_test_".$s_user."","CONCAT('20',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),7,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),1,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),4,2))","cabang='$cabang' and id='$v_idm5'");
		$v_tanggal_trans=GetValue("data_struk_atm_rowdata_test_".$s_user."","SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8)","cabang='$cabang' and id='$v_idm5'");
		$v_waktu=GetValue("data_struk_atm_rowdata_test_".$s_user."","CONCAT('20',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),7,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),1,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),4,2),' ',trim(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),14,5)))","cabang='$cabang' and id='$v_idm5'");
		$v_record=$v_id;
		$v_nominal_pengisian=GetValue("data_struk_atm_rowdata_test_".$s_user."","trim(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),6))*1","cabang='$cabang' and id='$v_idm1'");

	}else{
		$v_id_atm=GetValue("data_struk_atm_rowdata_test_".$s_user."","SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),25,8)","cabang='$cabang' and id='$v_idm3'");
		$v_tanggal=GetValue("data_struk_atm_rowdata_test_".$s_user."","CONCAT('20',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),7,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),1,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),4,2))","cabang='$cabang' and id='$v_idm3'");
		$v_tanggal_trans=GetValue("data_struk_atm_rowdata_test_".$s_user."","SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8)","cabang='$cabang' and id='$v_idm3'");
		$v_waktu=GetValue("data_struk_atm_rowdata_test_".$s_user."","CONCAT('20',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),7,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),1,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),4,2),' ',trim(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),14,5)))","cabang='$cabang' and id='$v_idm3'");
		$v_record=$v_id;
		$v_nominal_pengisian=GetValue("data_struk_atm_rowdata_test_".$s_user."","trim(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),10))*1","cabang='$cabang' and id='$v_idp1'");
		if($txt=='   TOTAL REPLENISHMENT')
			$v_nominal_pengisian=GetValue("data_struk_atm_rowdata_test_".$s_user."","trim(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),13))*1","cabang='$cabang' and id='$v_idp1'");
	}

	if($v_id_atm==null){

		$v_record=GetValue("data_struk_atm_rowdata_test_".$s_user."","max(id)","cabang='$cabang' and txt LIKE '%DENOMINATION%'");
		$v_nama_file=GetValue("data_struk_atm_rowdata_test_".$s_user."","max(nama_file)","cabang='$cabang' and txt LIKE '%DENOMINATION%'");

		$v_record2=($v_record*1)-4;
		$v_record3=$v_record*1;
		$v_record4=$v_record3+1;
		$v_record5=$v_record3+3;

		$v_id_atm=GetValue("data_struk_atm_rowdata_test_".$s_user."","concat('S1',substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),6,6))","cabang='$cabang' and id='$v_record2'");
		$v_tanggal=GetValue("data_struk_atm_rowdata_test_".$s_user."","concat(substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),13,14),1,4),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),13,14),5,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),13,14),7,2))","cabang='$cabang' and id='$v_record2'");
		$v_waktu=GetValue("data_struk_atm_rowdata_test_".$s_user."","concat(substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),13,14),9,2),':',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),13,14),11,2))","cabang='$cabang' and id='$v_record2'");

		$v_waktu=$v_tanggal.' '.$v_waktu;
		$v_tanggal_trans=$v_tanggal;
		$n_denom=GetValue("data_struk_atm_rowdata_test_".$s_user."","replace(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),18,6),'K','000')*1","cabang='$cabang' and id='$v_record3'");
		$n_dispensed=GetValue("data_struk_atm_rowdata_test_".$s_user."","substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),17,6)*1","cabang='$cabang' and id='$v_record4'");
		$n_remaining=GetValue("data_struk_atm_rowdata_test_".$s_user."","substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),17,6)*1","cabang='$cabang' and id='$v_record5'");
		$v_nominal_pengisian=($n_dispensed+$n_remaining)*$n_denom;

	}

	if($v_tanggal =='20LA-  -JU'){
		$v_tanggal=GetValue("data_struk_atm_rowdata_test_".$s_user."","CONCAT('20',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),7,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),1,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),4,2))","cabang='$cabang' and id='$v_idm7'");
		$v_id_atm=GetValue("data_struk_atm_rowdata_test_".$s_user."","SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),25,8)","cabang='$cabang' and id='$v_idm7'");
		$v_tanggal_trans=GetValue("data_struk_atm_rowdata_test_".$s_user."","SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8)","cabang='$cabang' and id='$v_idm7'");
		$v_waktu=GetValue("data_struk_atm_rowdata_test_".$s_user."","CONCAT('20',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),7,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),1,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),4,2),' ',trim(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),14,5)))","cabang='$cabang' and id='$v_idm7'");
		$v_record=$v_id;
		$v_nominal_pengisian=GetValue("data_struk_atm_rowdata_test_".$s_user."","trim(replace(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),22),',',''))*1","cabang='$cabang' and id='$v_idm2'");
	}

	if($v_nominal_pengisian==0){
		$txt=$data212['txt'];
		$v_id=$data212['id']-2;
		$v_idm6=$v_id-6;
		$v_idm3=$v_id-3;
		$v_idm2=$v_id-2;
		$v_idm7=$v_id-7;
		$v_idm1=$v_id-1;
		$v_idp1=$v_id+1;
		$v_nama_file=$data212['nama_file'];
		$v_remark=$data212['remark'];

		if($txt=='         PENGISIAN KAS ATM'){
			$v_id_atm=GetValue("data_struk_atm_rowdata_test_".$s_user."","SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),25,8)","cabang='$cabang' and id='$v_idm7'");
			$v_tanggal=GetValue("data_struk_atm_rowdata_test_".$s_user."","CONCAT('20',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),7,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),1,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),4,2))","cabang='$cabang' and id='$v_idm7'");
			$v_tanggal_trans=GetValue("data_struk_atm_rowdata_test_".$s_user."","SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8)","cabang='$cabang' and id='$v_idm7'");
			$v_waktu=GetValue("data_struk_atm_rowdata_test_".$s_user."","CONCAT('20',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),7,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),1,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),4,2),' ',trim(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),14,5)))","cabang='$cabang' and id='$v_idm7'");
	
			$v_nominal_pengisian=GetValue("data_struk_atm_rowdata_test_".$s_user."","replace(trim(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),23,11)),',','')*1","cabang='$cabang' and id='$v_idm3'");
			if($v_nominal_pengisian==0)
				$v_nominal_pengisian=GetValue("data_struk_atm_rowdata_test_".$s_user."","replace(trim(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),23)),',','')*1","cabang='$cabang' and id='$v_idm2'");
	
		}elseif($txt=='   JUMLAH PENGISIAN'){
	
			$v_id_atm=GetValue("data_struk_atm_rowdata_test_".$s_user."","SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),25,8)","cabang='$cabang' and id='$v_idm3'");
			$v_tanggal=GetValue("data_struk_atm_rowdata_test_".$s_user."","CONCAT('20',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),7,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),1,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),4,2))","cabang='$cabang' and id='$v_idm3'");
			$v_tanggal_trans=GetValue("data_struk_atm_rowdata_test_".$s_user."","SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8)","cabang='$cabang' and id='$v_idm3'");
			$v_waktu=GetValue("data_struk_atm_rowdata_test_".$s_user."","CONCAT('20',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),7,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),1,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),4,2),' ',trim(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),14,5)))","cabang='$cabang' and id='$v_idm3'");
			$v_record=$v_id;
			$v_nominal_pengisian=GetValue("data_struk_atm_rowdata_test_".$s_user."","trim(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),10))*1","cabang='$cabang' and id='$v_idp1'");
	
		}else{
			$v_id_atm=GetValue("data_struk_atm_rowdata_test_".$s_user."","SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),25,8)","cabang='$cabang' and id='$v_idm3'");
			$v_tanggal=GetValue("data_struk_atm_rowdata_test_".$s_user."","CONCAT('20',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),7,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),1,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),4,2))","cabang='$cabang' and id='$v_idm3'");
			$v_tanggal_trans=GetValue("data_struk_atm_rowdata_test_".$s_user."","SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8)","cabang='$cabang' and id='$v_idm3'");
			$v_waktu=GetValue("data_struk_atm_rowdata_test_".$s_user."","CONCAT('20',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),7,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),1,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),4,2),' ',trim(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),14,5)))","cabang='$cabang' and id='$v_idm3'");
			$v_record=$v_id;
			$v_nominal_pengisian=GetValue("data_struk_atm_rowdata_test_".$s_user."","trim(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),10))*1","cabang='$cabang' and id='$v_idp1'");
			if($txt=='   TOTAL REPLENISHMENT')
				$v_nominal_pengisian=GetValue("data_struk_atm_rowdata_test_".$s_user."","trim(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),13))*1","cabang='$cabang' and id='$v_idp1'");
		}
	
		if($v_id_atm==null){
	
			$v_record=GetValue("data_struk_atm_rowdata_test_".$s_user."","max(id)","cabang='$cabang' and txt LIKE '%DENOMINATION%'");
			$v_nama_file=GetValue("data_struk_atm_rowdata_test_".$s_user."","max(nama_file)","cabang='$cabang' and txt LIKE '%DENOMINATION%'");
	
			$v_record2=($v_record*1)-4;
			$v_record3=$v_record*1;
			$v_record4=$v_record3+1;
			$v_record5=$v_record3+3;
	
			$v_id_atm=GetValue("data_struk_atm_rowdata_test_".$s_user."","concat('S1',substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),6,6))","cabang='$cabang' and id='$v_record2'");
			$v_tanggal=GetValue("data_struk_atm_rowdata_test_".$s_user."","concat(substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),13,14),1,4),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),13,14),5,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),13,14),7,2))","cabang='$cabang' and id='$v_record2'");
			$v_waktu=GetValue("data_struk_atm_rowdata_test_".$s_user."","concat(substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),13,14),9,2),':',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),13,14),11,2))","cabang='$cabang' and id='$v_record2'");
	
			$v_waktu=$v_tanggal.' '.$v_waktu;
			$v_tanggal_trans=$v_tanggal;
			$n_denom=GetValue("data_struk_atm_rowdata_test_".$s_user."","replace(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),18,6),'K','000')*1","cabang='$cabang' and id='$v_record3'");
			$n_dispensed=GetValue("data_struk_atm_rowdata_test_".$s_user."","substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),17,6)*1","cabang='$cabang' and id='$v_record4'");
			$n_remaining=GetValue("data_struk_atm_rowdata_test_".$s_user."","substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),17,6)*1","cabang='$cabang' and id='$v_record5'");
			$v_nominal_pengisian=($n_dispensed+$n_remaining)*$n_denom;
	
		}
	
		if($v_tanggal =='20LA-  -JU'){
			$v_tanggal=GetValue("data_struk_atm_rowdata_test_".$s_user."","CONCAT('20',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),7,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),1,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),4,2))","cabang='$cabang' and id='$v_idm7'");
			$v_id_atm=GetValue("data_struk_atm_rowdata_test_".$s_user."","SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),25,8)","cabang='$cabang' and id='$v_idm7'");
			$v_tanggal_trans=GetValue("data_struk_atm_rowdata_test_".$s_user."","SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8)","cabang='$cabang' and id='$v_idm7'");
			$v_waktu=GetValue("data_struk_atm_rowdata_test_".$s_user."","CONCAT('20',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),7,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),1,2),'-',substr(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),1,8),4,2),' ',trim(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),14,5)))","cabang='$cabang' and id='$v_idm7'");
			$v_record=$v_id;
			$v_nominal_pengisian=GetValue("data_struk_atm_rowdata_test_".$s_user."","trim(replace(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),22),',',''))*1","cabang='$cabang' and id='$v_idm2'");
		}

	}

	// $v_id_atm='S1'.SUBSTR($v_id_atm,3);

	$sql5s="delete from data_struk_atm_pengisian_max where id_atm='$v_id_atm' and record='$v_record'";
	$koneksi->query($sql5s);
	$sql2s = "insert into data_struk_atm_pengisian_max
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

	$koneksi->query($sql2s);
}
?>