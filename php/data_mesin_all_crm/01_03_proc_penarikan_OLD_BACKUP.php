<?php

$q="SELECT id, nama_file,
case 
when txt LIKE '%PENARIKAN  RP%' then 'PENARIKAN'  
when txt LIKE '%PENARIKAN TUNAI RP%' then 'PENARIKAN TUNAI'
when txt like '%CASH ADVANCE%' then 'CASH ADVANCE'
when txt like '%AMOUNT    : RP%' then 'AMOUNT'
when txt like '%AMOUNT      : RP%' then 'AMOUNT NEW'
when txt like '%TARIK TUNAI%' then 'TARIK TUNAI'
else 'WITHDRAWAL' end remark
 FROM data_struk_atm_rowdata_crm_".$s_user." 
 WHERE ((txt LIKE '%PENARIKAN  RP%') 
 OR (txt LIKE '%WITHDRAWAL RP%') 
 OR (txt LIKE '%CASH ADVANCE  RP%')
 OR (txt LIKE '%CASH ADVANCE RP%') 
 OR (txt LIKE '%AMOUNT    : RP%') 
 OR (txt LIKE '%AMOUNT      : RP%') 
 OR (txt LIKE '%PENARIKAN TUNAI RP%')
 OR (txt LIKE '%TARIK TUNAI%')
 AND (txt NOT LIKE '%TARIK TUNAI VIA%'))";
$sql=mysqli_query($koneksi,$q);
while($data=mysqli_fetch_assoc($sql)){
	$v_id=$data['id'];
	$v_idm2=$v_id-2;
	$v_idm3=$v_id-3;
	$v_idm4=$v_id-4;
	$v_idm5=$v_id-5;
	$v_idm6=$v_id-6;
	$v_idm1=$v_id-1;
	$v_idm8=$v_id-8;
	$v_idm10=$v_id-10;
	$v_idm11=$v_id-11;
	$v_idm12=$v_id-12;
	$v_idm13=$v_id-13;
	$v_idm14=$v_id-14;
	$v_idm15=$v_id-15;
	$v_idm16=$v_id-16;
	$v_idm17=$v_id-17;
	$v_idm18=$v_id-18;
	$v_idm19=$v_id-19;
	$v_idm20=$v_id-20;
	$v_idm21=$v_id-21;
	$v_idm22=$v_id-22;
	$v_idm34=$v_id-34;
	$v_idm35=$v_id-35;
	$v_idm37=$v_id-37;
	$v_idp3=$v_id+3;
	$v_nama_file=$data['nama_file'];
	$v_remark=$data['remark'];

	$v_id_atm=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","SUBSTR(txt,25,9)","cabang='$cabang' and id='$v_idm4'");
	$v_tanggal=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","CONCAT('20',substr(substr(txt,2,8),7,2),'-',substr(substr(txt,2,8),1,2),'-',substr(substr(txt,2,8),4,2))","cabang='$cabang' and id='$v_idm4'");
	$v_tanggal_trans=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","SUBSTR(txt,1,9)","cabang='$cabang' and id='$v_idm4'");
	$v_waktu=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","CONCAT('20',substr(substr(txt,2,8),7,2),'-',substr(substr(txt,2,8),1,2),'-',substr(substr(txt,2,8),4,2),' ',trim(substr(txt,14,6)))","cabang='$cabang' and id='$v_idm4'");
	$v_record=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","SUBSTR(txt,13,5)","cabang='$cabang' and id='$v_idm1'");
	$v_txt_record=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","case when SUBSTR(txt,1,10) LIKE '%NO. KARTU%' then 'kartu' ELSE 'record' END cek_record","cabang='$cabang' and id='$v_idm1'");
	
	// $v_record=$v_record;
	if($v_txt_record=='kartu')
		$v_record=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","SUBSTR(txt,13,5)","cabang='$cabang' and id='$v_idm2'");
		
	$v_nominal_penarikan=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","replace(replace(SUBSTR(txt,20),',',''),'.','')/100","cabang='$cabang' and id='$v_id'");

	$v_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,16,4))*1","id < $v_id AND txt like '%IDR50%' order by id desc limit 1");
	// if($v_jumlah_50==0)
	// 	$v_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,16,4))*1","cabang='$cabang' and id='$v_idm13'");
	// if($v_jumlah_50==0)
	// 	$v_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,16,4))*1","cabang='$cabang' and id='$v_idm14'");
	// if($v_jumlah_50==0)
	// 	$v_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,16,4))*1","cabang='$cabang' and id='$v_idm15'");
	
	// $v_jumlah_100=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,31,4))*1","cabang='$cabang' and id='$v_idm18'");
	$v_jumlah_100=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,31,4))*1","id < $v_id AND txt like '%IDR100%' order by id desc limit 1");
	// if($v_jumlah_100==0)
	// 	$v_jumlah_100=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,31,4))*1","cabang='$cabang' and id='$v_idm13'");
	// if($v_jumlah_100==0)
	// 	$v_jumlah_100=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,31,4))*1","cabang='$cabang' and id='$v_idm14'");
	// if($v_jumlah_100==0)
	// 	$v_jumlah_100=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,31,4))*1","cabang='$cabang' and id='$v_idm15'");

    $v_nominal_penarikan_50=(50000*$v_jumlah_50)*1;
	$v_nominal_penarikan_100=(100000*$v_jumlah_100)*1;

	if($v_tanggal=='20SS-CA-DL' || $v_tanggal=='20  -MO-NT'){

		$v_id_atm=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","SUBSTR(txt,25,9)","cabang='$cabang' and id='$v_idm8'");
		$v_tanggal=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","CONCAT('20',substr(substr(txt,2,8),7,2),'-',substr(substr(txt,2,8),1,2),'-',substr(substr(txt,2,8),4,2))","cabang='$cabang' and id='$v_idm8'");
		$v_tanggal_trans=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","SUBSTR(txt,1,9)","cabang='$cabang' and id='$v_idm8'");
		$v_waktu=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","CONCAT('20',substr(substr(txt,2,8),7,2),'-',substr(substr(txt,2,8),1,2),'-',substr(substr(txt,2,8),4,2),' ',trim(substr(txt,14,6)))","cabang='$cabang' and id='$v_idm8'");
		$v_record=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","SUBSTR(txt,13,5)","cabang='$cabang' and id='$v_idm5'");

		$v_cek_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,16,4))*1","cabang='$cabang' and id='$v_idm17'");
		$v_cek_100=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,31,4))*1","cabang='$cabang' and id='$v_idm17'");

		if($v_cek_50<>0 || $v_cek_100<>0){
			$v_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,16,4))*1","cabang='$cabang' and id='$v_idm19'");
			$v_jumlah_100=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,31,4))*1","cabang='$cabang' and id='$v_idm19'");
			$v_nominal_penarikan_50=(50000*$v_jumlah_50)*1;
			$v_nominal_penarikan_100=(100000*$v_jumlah_100)*1;
			$v_nominal_penarikan=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","replace(replace(SUBSTR(txt,18),',',''),'.','')/100","cabang='$cabang' and id='$v_id'");
		}

		if($v_tanggal=='20ON-LO-AT'){
			$v_id_atm=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","SUBSTR(txt,25,9)","cabang='$cabang' and id='$v_idm10'");
			$v_tanggal=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","CONCAT('20',substr(substr(txt,2,8),7,2),'-',substr(substr(txt,2,8),1,2),'-',substr(substr(txt,2,8),4,2))","cabang='$cabang' and id='$v_idm10'");
			$v_tanggal_trans=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","SUBSTR(txt,1,9)","cabang='$cabang' and id='$v_idm10'");
			$v_waktu=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","CONCAT('20',substr(substr(txt,2,8),7,2),'-',substr(substr(txt,2,8),1,2),'-',substr(substr(txt,2,8),4,2),' ',trim(substr(txt,14,6)))","cabang='$cabang' and id='$v_idm10'");
			$v_record=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","SUBSTR(txt,13,5)","cabang='$cabang' and id='$v_idm6'");

			$v_cek_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,5,7))*1","cabang='$cabang' and id='$v_idm16'");
			$v_jumlah_50=0;
			$v_jumlah_100=0;
			if($v_cek_jumlah_50==50000){
				$v_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,11,3))*1","cabang='$cabang' and id='$v_idm16'");
			}elseif($v_cek_jumlah_50==100000){
				$v_jumlah_100=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,12,3))*1","cabang='$cabang' and id='$v_idm16'");
			}else{
				$v_cek_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,5,7))*1","cabang='$cabang' and id='$v_idm18'");
				if($v_cek_jumlah_50==50000){
					$v_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,11,3))*1","cabang='$cabang' and id='$v_idm18'");
				}elseif($v_cek_jumlah_50==100000){
					$v_jumlah_100=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,12,3))*1","cabang='$cabang' and id='$v_idm18'");
				}else{
					if($v_jumlah_50==0)
						$v_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,16,4))*1","cabang='$cabang' and id='$v_idm18'");
					if($v_jumlah_50==0)
						$v_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,16,4))*1","cabang='$cabang' and id='$v_idm19'");
					if($v_jumlah_50==0)
						$v_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,16,4))*1","cabang='$cabang' and id='$v_idm20'");

						
					if($v_jumlah_100==0)
						$v_jumlah_100=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,31,4))*1","cabang='$cabang' and id='$v_idm18'");
					if($v_jumlah_100==0)
						$v_jumlah_100=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,31,4))*1","cabang='$cabang' and id='$v_idm19'");
					if($v_jumlah_100==0)
						$v_jumlah_100=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,31,4))*1","cabang='$cabang' and id='$v_idm20'");
				}
			}

			if($v_tanggal=='20on-[J-r '){
				$v_id_atm=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","SUBSTR(txt,25,9)","cabang='$cabang' and id='$v_idm6'");
				$v_tanggal=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","CONCAT('20',substr(substr(txt,2,8),7,2),'-',substr(substr(txt,2,8),1,2),'-',substr(substr(txt,2,8),4,2))","cabang='$cabang' and id='$v_idm6'");
				$v_tanggal_trans=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","SUBSTR(txt,1,9)","cabang='$cabang' and id='$v_idm6'");
				$v_waktu=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","CONCAT('20',substr(substr(txt,2,8),7,2),'-',substr(substr(txt,2,8),1,2),'-',substr(substr(txt,2,8),4,2),' ',trim(substr(txt,14,6)))","cabang='$cabang' and id='$v_idm6'");
				$v_record=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","SUBSTR(txt,13,5)","cabang='$cabang' and id='$v_idm2'");

				$v_cek_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,5,7))*1","cabang='$cabang' and id='$v_idm16'");
				$v_jumlah_50=0;
				$v_jumlah_100=0;
				if($v_cek_jumlah_50==50000){
					$v_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,11,3))*1","cabang='$cabang' and id='$v_idm37'");
				}elseif($v_cek_jumlah_50==100000){
					$v_jumlah_100=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,12,3))*1","cabang='$cabang' and id='$v_idm37'");
				}else{
					$v_cek_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,5,7))*1","cabang='$cabang' and id='$v_idm20'");
					if($v_cek_jumlah_50==50000){
						$v_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,11,3))*1","cabang='$cabang' and id='$v_idm20'");
					}elseif($v_cek_jumlah_50==100000){
						$v_jumlah_100=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,12,3))*1","cabang='$cabang' and id='$v_idm20'");
					}else{
						if($v_jumlah_50==0)
							$v_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,16,4))*1","cabang='$cabang' and id='$v_idm20'");
						if($v_jumlah_50==0)
							$v_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,16,4))*1","cabang='$cabang' and id='$v_idm21'");
						if($v_jumlah_50==0)
							$v_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,16,4))*1","cabang='$cabang' and id='$v_idm22'");

							
						if($v_jumlah_100==0)
							$v_jumlah_100=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,31,4))*1","cabang='$cabang' and id='$v_idm20'");
						if($v_jumlah_100==0)
							$v_jumlah_100=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,31,4))*1","cabang='$cabang' and id='$v_idm21'");
						if($v_jumlah_100==0)
							$v_jumlah_100=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,31,4))*1","cabang='$cabang' and id='$v_idm22'");
					}
				}
			}

			$v_nominal_penarikan_50=(50000*$v_jumlah_50)*1;
			$v_nominal_penarikan_100=(100000*$v_jumlah_100)*1;
		}

	}
	
	if($v_tanggal=='20  -  -  '){
		$v_id_atm=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","SUBSTR(txt,25,9)","cabang='$cabang' and id='$v_idm5'");
		if($v_id_atm=='ULUS 04' || $v_id_atm=='')
			$v_id_atm=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","SUBSTR(txt,25,9)","cabang='$cabang' and id='$v_idm6'");

		$v_tanggal=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","CONCAT('20',substr(substr(txt,2,8),7,2),'-',substr(substr(txt,2,8),1,2),'-',substr(substr(txt,2,8),4,2))","cabang='$cabang' and id='$v_idm5'");
		$v_tanggal_trans=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","SUBSTR(txt,1,9)","cabang='$cabang' and id='$v_idm5'");
		$v_waktu=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","CONCAT('20',substr(substr(txt,2,8),7,2),'-',substr(substr(txt,2,8),1,2),'-',substr(substr(txt,2,8),4,2),' ',trim(substr(txt,14,6)))","cabang='$cabang' and id='$v_idm5'");

		$v_cek_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,5,7))*1","cabang='$cabang' and id='$v_idm11'");

		if($v_remark=='CASH ADVANCE'){

			
			if(strlen($v_record) > 4){

				$v_record=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","SUBSTR(txt,13,5)","cabang='$cabang' and id='$v_idm2'");

			}

		}

		$v_jumlah_50=0;
		$v_jumlah_100=0;
		if($v_cek_jumlah_50==50000){
			$v_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,11,3))*1","cabang='$cabang' and id='$v_idm11'");
		}elseif($v_cek_jumlah_50==100000){
			$v_jumlah_100=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,12,3))*1","cabang='$cabang' and id='$v_idm11'");
		}else{
			$v_cek_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,5,7))*1","cabang='$cabang' and id='$v_idm13'");
			if($v_cek_jumlah_50==50000){
				$v_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,11,3))*1","cabang='$cabang' and id='$v_idm13'");
			}elseif($v_cek_jumlah_50==100000){
				$v_jumlah_100=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,12,3))*1","cabang='$cabang' and id='$v_idm13'");
			}else{
				if($v_jumlah_50==0)
					$v_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,16,4))*1","cabang='$cabang' and id='$v_idm15'");
				if($v_jumlah_50==0)
					$v_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,16,4))*1","cabang='$cabang' and id='$v_idm14'");
				if($v_jumlah_50==0)
					$v_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,16,4))*1","cabang='$cabang' and id='$v_idm13'");

					
				if($v_jumlah_100==0)
					$v_jumlah_100=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,31,4))*1","cabang='$cabang' and id='$v_idm13'");
				if($v_jumlah_100==0)
					$v_jumlah_100=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,31,4))*1","cabang='$cabang' and id='$v_idm14'");
				if($v_jumlah_100==0)
					$v_jumlah_100=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,31,4))*1","cabang='$cabang' and id='$v_idm15'");
			}
		}

		if($v_tanggal=='20--'){
			$v_id_atm=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","SUBSTR(txt,25,9)","cabang='$cabang' and id='$v_idm8'");
			$v_tanggal=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","CONCAT('20',substr(substr(txt,2,8),7,2),'-',substr(substr(txt,2,8),1,2),'-',substr(substr(txt,2,8),4,2))","cabang='$cabang' and id='$v_idm8'");
			$v_tanggal_trans=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","SUBSTR(txt,1,9)","cabang='$cabang' and id='$v_idm8'");
			$v_waktu=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","CONCAT('20',substr(substr(txt,2,8),7,2),'-',substr(substr(txt,2,8),1,2),'-',substr(substr(txt,2,8),4,2),' ',trim(substr(txt,14,6)))","cabang='$cabang' and id='$v_idm8'");
			$v_record=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","SUBSTR(txt,13,5)","cabang='$cabang' and id='$v_idm4'");
			$v_cek_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,5,7))*1","cabang='$cabang' and id='$v_idm14'");

			if($v_cek_jumlah_50==50000){
				$v_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,11,3))*1","cabang='$cabang' and id='$v_idm14'");
			}elseif($v_cek_jumlah_50==100000){
				$v_jumlah_100=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,12,3))*1","cabang='$cabang' and id='$v_idm14'");
			}else{
				$v_cek_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,5,7))*1","cabang='$cabang' and id='$v_idm13'");
				if($v_cek_jumlah_50==50000){
					$v_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,11,3))*1","cabang='$cabang' and id='$v_idm13'");
				}elseif($v_cek_jumlah_50==100000){
					$v_jumlah_100=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,12,3))*1","cabang='$cabang' and id='$v_idm13'");
				}else{
					if($v_jumlah_50==0)
						$v_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,16,4))*1","cabang='$cabang' and id='$v_idm15'");
					if($v_jumlah_50==0)
						$v_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,16,4))*1","cabang='$cabang' and id='$v_idm14'");
					if($v_jumlah_50==0)
						$v_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,16,4))*1","cabang='$cabang' and id='$v_idm13'");
	
						
					if($v_jumlah_100==0)
						$v_jumlah_100=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,31,4))*1","cabang='$cabang' and id='$v_idm13'");
					if($v_jumlah_100==0)
						$v_jumlah_100=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,31,4))*1","cabang='$cabang' and id='$v_idm14'");
					if($v_jumlah_100==0)
						$v_jumlah_100=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,31,4))*1","cabang='$cabang' and id='$v_idm15'");
				}
			}
		}

		$v_nominal_penarikan_50=(50000*$v_jumlah_50)*1;
		$v_nominal_penarikan_100=(100000*$v_jumlah_100)*1;
	}
	
	if($v_tanggal=='20SI-NO- R'){
		$v_id_atm=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","SUBSTR(txt,25,9)","cabang='$cabang' and id='$v_idm8'");
		$v_tanggal=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","CONCAT('20',substr(substr(txt,2,8),7,2),'-',substr(substr(txt,2,8),1,2),'-',substr(substr(txt,2,8),4,2))","cabang='$cabang' and id='$v_idm8'");
		$v_tanggal_trans=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","SUBSTR(txt,1,9)","cabang='$cabang' and id='$v_idm8'");
		$v_waktu=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","CONCAT('20',substr(substr(txt,2,8),7,2),'-',substr(substr(txt,2,8),1,2),'-',substr(substr(txt,2,8),4,2),' ',trim(substr(txt,14,6)))","cabang='$cabang' and id='$v_idm8'");
		$v_record=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","SUBSTR(txt,13,5)","cabang='$cabang' and id='$v_idm4'");
		$v_cek_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,5,7))*1","cabang='$cabang' and id='$v_idm14'");

		if($v_cek_jumlah_50==50000){
			$v_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,11,3))*1","cabang='$cabang' and id='$v_idm14'");
		}elseif($v_cek_jumlah_50==100000){
			$v_jumlah_100=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,12,3))*1","cabang='$cabang' and id='$v_idm14'");
		}else{
			$v_cek_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,5,7))*1","cabang='$cabang' and id='$v_idm13'");
			if($v_cek_jumlah_50==50000){
				$v_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,11,3))*1","cabang='$cabang' and id='$v_idm13'");
			}elseif($v_cek_jumlah_50==100000){
				$v_jumlah_100=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,12,3))*1","cabang='$cabang' and id='$v_idm13'");
			}else{
				if($v_jumlah_50==0)
					$v_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,16,4))*1","cabang='$cabang' and id='$v_idm15'");
				if($v_jumlah_50==0)
					$v_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,16,4))*1","cabang='$cabang' and id='$v_idm14'");
				if($v_jumlah_50==0)
					$v_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,16,4))*1","cabang='$cabang' and id='$v_idm13'");

					
				if($v_jumlah_100==0)
					$v_jumlah_100=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,31,4))*1","cabang='$cabang' and id='$v_idm13'");
				if($v_jumlah_100==0)
					$v_jumlah_100=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,31,4))*1","cabang='$cabang' and id='$v_idm14'");
				if($v_jumlah_100==0)
					$v_jumlah_100=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,31,4))*1","cabang='$cabang' and id='$v_idm15'");
			}
		}

		$v_nominal_penarikan_50=(50000*$v_jumlah_50)*1;
		$v_nominal_penarikan_100=(100000*$v_jumlah_100)*1;
	}

	if($v_tanggal=='20ON-LO-AT'){

		$v_cek_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,16,4))*1","cabang='$cabang' and id='$v_idm17'");
		$v_cek_100=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,31,4))*1","cabang='$cabang' and id='$v_idm17'");

		if($v_cek_50<>0 || $v_cek_100<>0){
			$v_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,16,4))*1","cabang='$cabang' and id='$v_idm17'");
			$v_jumlah_100=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,31,4))*1","cabang='$cabang' and id='$v_idm17'");
			$v_nominal_penarikan_50=(50000*$v_jumlah_50)*1;
			$v_nominal_penarikan_100=(100000*$v_jumlah_100)*1;
			$v_record=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","SUBSTR(txt,13,5)","cabang='$cabang' and id='$v_idm3'");
			$v_id_atm=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","SUBSTR(txt,25,9)","cabang='$cabang' and id='$v_idm6'");
			$v_tanggal=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","CONCAT('20',substr(substr(txt,2,8),7,2),'-',substr(substr(txt,2,8),1,2),'-',substr(substr(txt,2,8),4,2))","cabang='$cabang' and id='$v_idm6'");
			$v_tanggal_trans=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","SUBSTR(txt,1,9)","cabang='$cabang' and id='$v_idm6'");
			$v_waktu=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","CONCAT('20',substr(substr(txt,2,8),7,2),'-',substr(substr(txt,2,8),1,2),'-',substr(substr(txt,2,8),4,2),' ',trim(substr(txt,14,6)))","cabang='$cabang' and id='$v_idm6'");
			$v_nominal_penarikan=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","replace(replace(SUBSTR(txt,19),',',''),'.','')/100","cabang='$cabang' and id='$v_id'");
		}elseif($v_cek_50==0 || $v_cek_100==0){

			$v_id_atm=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","SUBSTR(txt,25,9)","cabang='$cabang' and id='$v_idm6'");
			$v_tanggal=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","CONCAT('20',substr(substr(txt,2,8),7,2),'-',substr(substr(txt,2,8),1,2),'-',substr(substr(txt,2,8),4,2))","cabang='$cabang' and id='$v_idm6'");
			$v_tanggal_trans=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","SUBSTR(txt,1,9)","cabang='$cabang' and id='$v_idm6'");
			$v_waktu=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","CONCAT('20',substr(substr(txt,2,8),7,2),'-',substr(substr(txt,2,8),1,2),'-',substr(substr(txt,2,8),4,2),' ',trim(substr(txt,14,6)))","cabang='$cabang' and id='$v_idm6'");
			$v_record=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","SUBSTR(txt,13,5)","cabang='$cabang' and id='$v_idm2'");

			$v_cek_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,5,7))*1","cabang='$cabang' and id='$v_idm16'");
			$v_jumlah_50=0;
			$v_jumlah_100=0;
			if($v_cek_jumlah_50==50000){
				$v_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,11,3))*1","cabang='$cabang' and id='$v_idm37'");
			}elseif($v_cek_jumlah_50==100000){
				$v_jumlah_100=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,12,3))*1","cabang='$cabang' and id='$v_idm37'");
			}else{
				$v_cek_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,5,7))*1","cabang='$cabang' and id='$v_idm20'");
				if($v_cek_jumlah_50==50000){
					$v_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,11,3))*1","cabang='$cabang' and id='$v_idm20'");
				}elseif($v_cek_jumlah_50==100000){
					$v_jumlah_100=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,12,3))*1","cabang='$cabang' and id='$v_idm20'");
				}else{
					if($v_jumlah_50==0)
						$v_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,16,4))*1","cabang='$cabang' and id='$v_idm20'");
					if($v_jumlah_50==0)
						$v_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,16,4))*1","cabang='$cabang' and id='$v_idm21'");
					if($v_jumlah_50==0)
						$v_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,16,4))*1","cabang='$cabang' and id='$v_idm22'");

						
					if($v_jumlah_100==0)
						$v_jumlah_100=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,31,4))*1","cabang='$cabang' and id='$v_idm20'");
					if($v_jumlah_100==0)
						$v_jumlah_100=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,31,4))*1","cabang='$cabang' and id='$v_idm21'");
					if($v_jumlah_100==0)
						$v_jumlah_100=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,31,4))*1","cabang='$cabang' and id='$v_idm22'");
				}
			}
	
			$v_nominal_penarikan_50=(50000*$v_jumlah_50)*1;
			$v_nominal_penarikan_100=(100000*$v_jumlah_100)*1;

		}
	}

	if($v_tanggal=='20 N-RE-OR'){
		$a="20 N-RE-OR";

		$v_id_atm=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","SUBSTR(txt,25,9)","cabang='$cabang' and id='$v_idm8'");
		$v_tanggal=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","CONCAT('20',substr(substr(txt,2,8),7,2),'-',substr(substr(txt,2,8),1,2),'-',substr(substr(txt,2,8),4,2))","cabang='$cabang' and id='$v_idm8'");
		$v_tanggal_trans=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","SUBSTR(txt,1,9)","cabang='$cabang' and id='$v_idm8'");
		$v_waktu=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","CONCAT('20',substr(substr(txt,2,8),7,2),'-',substr(substr(txt,2,8),1,2),'-',substr(substr(txt,2,8),4,2),' ',trim(substr(txt,14,6)))","cabang='$cabang' and id='$v_idm8'");
		$v_record=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","SUBSTR(txt,13,5)","cabang='$cabang' and id='$v_idm4'");
		$v_nominal_penarikan=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","replace(replace(SUBSTR(txt,17),',',''),'.','')/100","cabang='$cabang' and id='$v_id'");
		$v_cek_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,5,7))*1","cabang='$cabang' and id='$v_idm14'");

		$v_jumlah_50=0;
		$v_jumlah_100=0;
		if($v_cek_jumlah_50==50000){
			$v_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,11,3))*1","cabang='$cabang' and id='$v_idm14'");
		}elseif($v_cek_jumlah_50==100000){
			$v_jumlah_100=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,12,3))*1","cabang='$cabang' and id='$v_idm14'");
		}else{
			$v_cek_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,5,7))*1","cabang='$cabang' and id='$v_idm16'");
			if($v_cek_jumlah_50==50000){
				$v_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,11,3))*1","cabang='$cabang' and id='$v_idm16'");
			}elseif($v_cek_jumlah_50==100000){
				$v_jumlah_100=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,12,3))*1","cabang='$cabang' and id='$v_idm16'");
			}
		}

		$v_nominal_penarikan_50=(50000*$v_jumlah_50)*1;
		$v_nominal_penarikan_100=(100000*$v_jumlah_100)*1;

	}

	if($v_tanggal=='20  -LO-AS'){
		$a="20  -LO-AS";
		$v_id_atm=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","SUBSTR(txt,25,9)","cabang='$cabang' and id='$v_idm6'");
		$v_tanggal=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","CONCAT('20',substr(substr(txt,2,8),7,2),'-',substr(substr(txt,2,8),1,2),'-',substr(substr(txt,2,8),4,2))","cabang='$cabang' and id='$v_idm6'");
		$v_tanggal_trans=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","SUBSTR(txt,1,9)","cabang='$cabang' and id='$v_idm6'");
		$v_waktu=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","CONCAT('20',substr(substr(txt,2,8),7,2),'-',substr(substr(txt,2,8),1,2),'-',substr(substr(txt,2,8),4,2),' ',trim(substr(txt,14,6)))","cabang='$cabang' and id='$v_idm6'");
		$v_record=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","SUBSTR(txt,13,5)","cabang='$cabang' and id='$v_idm2'");
		$v_cek_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,5,7))*1","cabang='$cabang' and id='$v_idm12'");

		$v_jumlah_50=0;
		$v_jumlah_100=0;
		if($v_cek_jumlah_50==50000){
			$v_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,11,3))*1","cabang='$cabang' and id='$v_idm12'");
		}elseif($v_cek_jumlah_50==100000){
			$v_jumlah_100=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,12,3))*1","cabang='$cabang' and id='$v_idm12'");
		}else{
			$v_cek_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,5,7))*1","cabang='$cabang' and id='$v_idm16'");
			if($v_cek_jumlah_50==50000){
				$v_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,11,3))*1","cabang='$cabang' and id='$v_idm16'");
			}elseif($v_cek_jumlah_50==100000){
				$v_jumlah_100=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,12,3))*1","cabang='$cabang' and id='$v_idm16'");
			}
		}

		$v_nominal_penarikan_50=(50000*$v_jumlah_50)*1;
		$v_nominal_penarikan_100=(100000*$v_jumlah_100)*1;
	}

	if($v_remark == 'TARIK TUNAI'){

		$v_id_atm=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","SUBSTR(txt,25,9)","cabang='$cabang' and id='$v_idm6'");
		$v_tanggal=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","CONCAT('20',substr(substr(txt,2,8),7,2),'-',substr(substr(txt,2,8),1,2),'-',substr(substr(txt,2,8),4,2))","cabang='$cabang' and id='$v_idm6'");
		$v_tanggal_trans=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","SUBSTR(txt,1,9)","cabang='$cabang' and id='$v_idm6'");
		$v_waktu=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","CONCAT('20',substr(substr(txt,2,8),7,2),'-',substr(substr(txt,2,8),1,2),'-',substr(substr(txt,2,8),4,2),' ',trim(substr(txt,14,6)))","cabang='$cabang' and id='$v_idm6'");
		$v_record=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","SUBSTR(txt,13,5)","cabang='$cabang' and id='$v_idm2'");
		$v_nominal_penarikan=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","replace(replace(SUBSTR(txt,19),',',''),'.','')/100","cabang='$cabang' and id='$v_idp3'");

		$v_cek_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,5))*1","cabang='$cabang' and id='$v_idm35'");

		$v_jumlah_50=0;
		$v_jumlah_100=0;
		if($v_cek_jumlah_50==50000){
			$v_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,11))*1","cabang='$cabang' and id='$v_idm35'");
		}elseif($v_cek_jumlah_50==100000){
			$v_jumlah_100=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,12))*1","cabang='$cabang' and id='$v_idm35'");
		}else{
			$v_cek_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,5))*1","cabang='$cabang' and id='$v_idm34'");
			if($v_cek_jumlah_50==50000){
				$v_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,11))*1","cabang='$cabang' and id='$v_idm34'");
			}elseif($v_cek_jumlah_50==100000){
				$v_jumlah_100=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,12))*1","cabang='$cabang' and id='$v_idm34'");
			}
		}

		$v_id_atm_new=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(SUBSTR(txt,25,9),1,4))","cabang='$cabang' and id='$v_idm4'");

		if($v_id_atm_new == 'S1R'){

			$v_id_atm=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","SUBSTR(txt,25,9)","cabang='$cabang' and id='$v_idm4'");
			$v_tanggal=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","CONCAT('20',substr(substr(txt,2,8),7,2),'-',substr(substr(txt,2,8),1,2),'-',substr(substr(txt,2,8),4,2))","cabang='$cabang' and id='$v_idm4'");
			$v_tanggal_trans=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","SUBSTR(txt,1,9)","cabang='$cabang' and id='$v_idm4'");
			$v_waktu=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","CONCAT('20',substr(substr(txt,2,8),7,2),'-',substr(substr(txt,2,8),1,2),'-',substr(substr(txt,2,8),4,2),' ',trim(substr(txt,14,6)))","cabang='$cabang' and id='$v_idm4'");
			$v_record=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","SUBSTR(txt,13,5)","cabang='$cabang' and id='$v_idm1'");
			$v_nominal_penarikan=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","replace(replace(SUBSTR(txt,19),',',''),'.','')/100","cabang='$cabang' and id='$v_idp3'");

			$v_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,15))*1","cabang='$cabang' and id='$v_idm15'");
			$v_jumlah_100=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,31))*1","cabang='$cabang' and id='$v_idm15'");

		}

		$v_nominal_penarikan_50=(50000*$v_jumlah_50)*1;
		$v_nominal_penarikan_100=(100000*$v_jumlah_100)*1;
	}

	// echo "baris                :".$v_id."<br>";
	// echo "id atm                :".$v_id_atm."<br>";
    // echo "tanggal               :".$v_tanggal."<br>";
    // echo "tanggal transaksi     :".$v_tanggal_trans."<br>";
    // echo "waktu                 :".$v_waktu."<br>";
    // echo "no.record             :".$v_record."<br>";
    // echo "total penarikan         :".$v_nominal_penarikan."<br>";
    // echo "keterangan            :".$v_remark."<br>";
    // echo "jumlah denom 50    	:".$v_jumlah_50."<br>";
    // echo "total penarikan denom 50   :".$v_nominal_penarikan_50."<br>";
    // echo "jumlah denom 100           :".$v_jumlah_100."<br>";
    // echo "total penarikan denom 100  :".$v_nominal_penarikan_100;
    // echo "<br><br>===================================================================<br><br>";

	// $sql5="delete from data_struk_atm_penarikan_crm where id_atm='$v_id_atm' and record='$v_record' and tanggal='$v_tanggal'";
	// mysqli_query($koneksi,$sql5);
	$sql2 = "insert into data_struk_atm_penarikan_crm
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
				jumlah_denom_50,
                nominal_penarikan_50,
                jumlah_denom_100,
                nominal_penarikan_100,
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
				'$v_jumlah_50',
				'$v_nominal_penarikan_50',
				'$v_jumlah_100',
				'$v_nominal_penarikan_100',
				'$v_remark',
				'-',
				sysdate()
				)";
	mysqli_query($koneksi,$sql2);
	
}

?>