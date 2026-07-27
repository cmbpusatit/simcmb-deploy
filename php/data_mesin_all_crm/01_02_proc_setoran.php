<?php

$q = "SELECT id, nama_file,
case 
when txt LIKE '%SETORAN    %' then 'SETORAN'  
when txt LIKE '%SETORAN  :%' then 'SETORAN  :'  
when txt LIKE '%DEPOSIT    RP%' then 'DEPOSIT    RP'  
when txt like '%SETOR TUNAI TANPA KARTU%' then 'SETOR TUNAI'
else 'DEPOSIT    :' end remark
 FROM data_struk_atm_rowdata_crm_" . $s_user . " 
 WHERE (
(txt LIKE '%SETORAN    %') 
OR (txt LIKE '%SETORAN  :%')
OR (txt LIKE '%SETOR TUNAI TANPA KARTU%')
)";
$sql = mysqli_query($koneksi, $q);
$total_setoran = array();
$u = 0;
while ($data = mysqli_fetch_assoc($sql)) {
	$v_id = $data['id'];
	$v_idm1 = $v_id - 1;
	$v_idm2 = $v_id - 2;
	$v_idm4 = $v_id - 4;
	$v_idm5 = $v_id - 5;
	$v_idm6 = $v_id - 6;
	$v_idm7 = $v_id - 7;
	$v_idm8 = $v_id - 8;
	$v_idm14 = $v_id - 14;
	$v_idm15 = $v_id - 15;
	$v_idm16 = $v_id - 16;
	$v_idm17 = $v_id - 17;
	$v_idm18 = $v_id - 18;
	$v_idp11 = $v_id + 11;
	$v_idp12 = $v_id + 12;
	$v_idp13 = $v_id + 13;
	$v_idp14 = $v_id + 14;
	$v_idp15 = $v_id + 15;
	$v_idp16 = $v_id + 16;
	$v_idp17 = $v_id + 17;
	$v_nama_file = $data['nama_file'];
	$v_remark = $data['remark'];
	$v_id_atm = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "SUBSTR(txt,25,9)", "cabang='$cabang' and id='$v_idm4'");
	$v_tanggal = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "CONCAT('20',substr(substr(txt,2,8),7,2),'-',substr(substr(txt,2,8),1,2),'-',substr(substr(txt,2,8),4,2))", "cabang='$cabang' and id='$v_idm4'");
	$v_tanggal_trans = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "SUBSTR(txt,2,8)", "cabang='$cabang' and id='$v_idm4'");
	$v_waktu = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "CONCAT('20',substr(substr(txt,2,8),7,2),'-',substr(substr(txt,2,8),1,2),'-',substr(substr(txt,2,8),4,2),' ',trim(substr(txt,14,6)))", "cabang='$cabang' and id='$v_idm4'");
	$v_record = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "SUBSTR(txt,13,5)", "cabang='$cabang' and id='$v_idm1'");
	$v_nominal_setoran = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "replace(replace(SUBSTR(txt,20),',',''),'.','')/100", "cabang='$cabang' and id='$v_id'");

	$v_jumlah_50 = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "trim(SUBSTR(txt,16,4))*1", "cabang='$cabang' and id='$v_idm7'");
	// if($v_jumlah_50*1 == 0){
	// 	$v_jumlah_50 = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "trim(SUBSTR(txt,16))*1", "cabang='$cabang' and id='$v_idm6'");
	// }

	$v_jumlah_100 = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "trim(SUBSTR(txt,31,4))*1", "cabang='$cabang' and id='$v_idm7'");
	// if ($v_jumlah_100 * 1 == 0) {
	// 	$v_jumlah_100 = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "trim(SUBSTR(txt,16))*1", "cabang='$cabang' and id='$v_idm6'");
	// }

	$v_nominal_setoran_50 = (50000 * $v_jumlah_50) * 1;
	$v_nominal_setoran_100 = (100000 * $v_jumlah_100) * 1;

	if ($v_tanggal == '20  -LO-AS') {
		$v_id_atm = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "SUBSTR(txt,25,9)", "cabang='$cabang' and id='$v_idm6'");
		$v_tanggal = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "CONCAT('20',substr(substr(txt,2,8),7,2),'-',substr(substr(txt,2,8),1,2),'-',substr(substr(txt,2,8),4,2))", "cabang='$cabang' and id='$v_idm6'");
		$v_tanggal_trans = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "SUBSTR(txt,2,8)", "cabang='$cabang' and id='$v_idm6'");
		$v_waktu = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "CONCAT('20',substr(substr(txt,2,8),7,2),'-',substr(substr(txt,2,8),1,2),'-',substr(substr(txt,2,8),4,2),' ',trim(substr(txt,14,6)))", "cabang='$cabang' and id='$v_idm6'");
		$v_record = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "SUBSTR(txt,13,5)", "cabang='$cabang' and id='$v_idm2'");
		$v_nominal_setoran = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "replace(replace(SUBSTR(txt,20),',',''),'.','')/100", "cabang='$cabang' and id='$v_id'");
		$v_cek_jumlah_50_txt = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "substr(txt,2,3)", "cabang='$cabang' and id='$v_idp12'");
		$v_jumlah_50 = 0;
		$v_jumlah_100 = 0;
		if ($v_cek_jumlah_50_txt == 'IDR') {
			$v_cek_jumlah_50 = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "trim(substr(txt,5,7))*1", "cabang='$cabang' and id='$v_idp12'");
			if ($v_cek_jumlah_50 == 50000) {
				$v_jumlah_50 = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "trim(substr(txt,11,3))*1", "cabang='$cabang' and id='$v_idp12'");
				$v_cek_jumlah_100 = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "trim(substr(txt,5,7))*1", "cabang='$cabang' and id='$v_idp13'");
				if ($v_cek_jumlah_100 == 100000) {
					$v_jumlah_100 = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "trim(substr(txt,12,3))*1", "cabang='$cabang' and id='$v_idp13'");
				}
			} else {
				$v_jumlah_100 = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "trim(substr(txt,12,3))*1", "cabang='$cabang' and id='$v_idp12'");
			}
		} else {
			$v_cek_jumlah_50 = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "trim(substr(txt,5,7))*1", "cabang='$cabang' and id='$v_idp11'");
			if ($v_cek_jumlah_50 == 50000) {
				$v_jumlah_50 = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "trim(substr(txt,11,3))*1", "cabang='$cabang' and id='$v_idp11'");
				$v_cek_jumlah_100 = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "trim(substr(txt,5,7))*1", "cabang='$cabang' and id='$v_idp12'");
				if ($v_cek_jumlah_100 == 100000) {
					$v_jumlah_100 = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "trim(substr(txt,12,3))*1", "cabang='$cabang' and id='$v_idp12'");
				}
			} else {
				$v_jumlah_100 = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "trim(substr(txt,12,3))*1", "cabang='$cabang' and id='$v_idp11'");
			}
		}
		$v_nominal_setoran_50 = (50000 * $v_jumlah_50) * 1;
		$v_nominal_setoran_100 = (100000 * $v_jumlah_100) * 1;
	}

	if ($v_tanggal == '20ON-LO-AT') {
		$v_id_atm = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "SUBSTR(txt,25,9)", "cabang='$cabang' and id='$v_idm6'");
		$v_tanggal = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "CONCAT('20',substr(substr(txt,2,8),7,2),'-',substr(substr(txt,2,8),1,2),'-',substr(substr(txt,2,8),4,2))", "cabang='$cabang' and id='$v_idm6'");
		$v_tanggal_trans = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "SUBSTR(txt,2,8)", "cabang='$cabang' and id='$v_idm6'");
		$v_waktu = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "CONCAT('20',substr(substr(txt,2,8),7,2),'-',substr(substr(txt,2,8),1,2),'-',substr(substr(txt,2,8),4,2),' ',trim(substr(txt,14,6)))", "cabang='$cabang' and id='$v_idm6'");
		$v_record = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "SUBSTR(txt,13,5)", "cabang='$cabang' and id='$v_idm2'");
		$v_nominal_setoran = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "replace(replace(SUBSTR(txt,20),',',''),'.','')/100", "cabang='$cabang' and id='$v_id'");
		$v_cek_jumlah_50_txt = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "substr(txt,2,3)", "cabang='$cabang' and id='$v_idp12'");
		$v_jumlah_50 = 0;
		$v_jumlah_100 = 0;
		if ($v_cek_jumlah_50_txt == 'IDR') {
			$v_cek_jumlah_50 = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "trim(substr(txt,5,7))*1", "cabang='$cabang' and id='$v_idp12'");
			if ($v_cek_jumlah_50 == 50000) {
				$v_jumlah_50 = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "trim(substr(txt,11,3))*1", "cabang='$cabang' and id='$v_idp12'");
				$v_cek_jumlah_100 = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "trim(substr(txt,5,7))*1", "cabang='$cabang' and id='$v_idp13'");
				if ($v_cek_jumlah_100 == 100000) {
					$v_jumlah_100 = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "trim(substr(txt,12,3))*1", "cabang='$cabang' and id='$v_idp13'");
				}
			} else {
				$v_jumlah_100 = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "trim(substr(txt,12,3))*1", "cabang='$cabang' and id='$v_idp12'");
			}
		} else {
			$v_cek_jumlah_50 = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "trim(substr(txt,5,7))*1", "cabang='$cabang' and id='$v_idp11'");
			if ($v_cek_jumlah_50 == 50000) {
				$v_jumlah_50 = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "trim(substr(txt,11,3))*1", "cabang='$cabang' and id='$v_idp11'");
				$v_cek_jumlah_100 = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "trim(substr(txt,5,7))*1", "cabang='$cabang' and id='$v_idp12'");
				if ($v_cek_jumlah_100 == 100000) {
					$v_jumlah_100 = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "trim(substr(txt,12,3))*1", "cabang='$cabang' and id='$v_idp12'");
				}
			} else {
				$v_jumlah_100 = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "trim(substr(txt,12,3))*1", "cabang='$cabang' and id='$v_idp11'");
			}
		}
		$v_nominal_setoran_50 = (50000 * $v_jumlah_50) * 1;
		$v_nominal_setoran_100 = (100000 * $v_jumlah_100) * 1;
	}

	if ($v_tanggal == '20I -NO-RE') {
		$v_id_atm = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "SUBSTR(txt,25,9)", "cabang='$cabang' and id='$v_idm8'");
		$v_tanggal = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "CONCAT('20',substr(substr(txt,2,8),7,2),'-',substr(substr(txt,2,8),1,2),'-',substr(substr(txt,2,8),4,2))", "cabang='$cabang' and id='$v_idm8'");
		$v_tanggal_trans = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "SUBSTR(txt,2,8)", "cabang='$cabang' and id='$v_idm8'");
		$v_waktu = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "CONCAT('20',substr(substr(txt,2,8),7,2),'-',substr(substr(txt,2,8),1,2),'-',substr(substr(txt,2,8),4,2),' ',trim(substr(txt,14,6)))", "cabang='$cabang' and id='$v_idm8'");
		$v_record = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "SUBSTR(txt,16,5)", "cabang='$cabang' and id='$v_idm4'");
		$v_nominal_setoran = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "replace(replace(SUBSTR(txt,18),',',''),'.','')*1", "cabang='$cabang' and id='$v_id'");
		$v_cek_jumlah_50_txt = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "substr(txt,2,3)", "cabang='$cabang' and id='$v_idm16'");
		$v_jumlah_50 = 0;
		$v_jumlah_100 = 0;
		if ($v_cek_jumlah_50_txt == 'IDR') {
			$v_cek_jumlah_50 = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "trim(substr(txt,5,7))*1", "cabang='$cabang' and id='$v_idm16'");
			if ($v_cek_jumlah_50 == 50000) {
				$v_jumlah_50 = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "trim(substr(txt,12,3))*1", "cabang='$cabang' and id='$v_idm16'");
				$v_cek_jumlah_100 = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "trim(substr(txt,5,7))*1", "cabang='$cabang' and id='$v_idm17'");
				if ($v_cek_jumlah_100 == 100000) {
					$v_jumlah_100 = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "trim(substr(txt,13))*1", "cabang='$cabang' and id='$v_idm17'");
				}
			} else {
				$v_jumlah_100 = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "trim(substr(txt,13))*1", "cabang='$cabang' and id='$v_idm16'");
			}
		} else {
			$v_cek_jumlah_50 = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "trim(substr(txt,5,7))*1", "cabang='$cabang' and id='$v_idm15'");
			if ($v_cek_jumlah_50 == 50000) {
				$v_jumlah_50 = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "trim(substr(txt,11,3))*1", "cabang='$cabang' and id='$v_idm15'");
				$v_cek_jumlah_100 = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "trim(substr(txt,5,7))*1", "cabang='$cabang' and id='$v_idm16'");
				if ($v_cek_jumlah_100 == 100000) {
					$v_jumlah_100 = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "trim(substr(txt,13))*1", "cabang='$cabang' and id='$v_idm16'");
				}
			} else {
				$v_jumlah_100 = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "trim(substr(txt,13))*1", "cabang='$cabang' and id='$v_idm15'");
			}
		}
		$v_nominal_setoran_50 = (50000 * $v_jumlah_50) * 1;
		$v_nominal_setoran_100 = (100000 * $v_jumlah_100) * 1;
	}

	$j_nom_set_den = $v_nominal_setoran_100 + $v_nominal_setoran_50;

	if ($v_nominal_setoran == 0 || $j_nom_set_den !== $v_nominal_setoran) {
		$v_nominal_setoran = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "replace(replace(SUBSTR(txt,17),',',''),'.','')/100", "cabang='$cabang' and id='$v_id'");
	}

	if ($v_remark == 'SETOR TUNAI') {

		$v_idp3 = ($v_id + 3);
		$v_idp4 = ($v_id + 4);
		$v_idp12 = ($v_id + 12);
		$v_idm7 = ($v_id - 7);

		$v_nominal_setoran = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "replace(replace(SUBSTR(txt,23),',',''),'.00','')*1", "cabang='$cabang' and id='$v_idp3'");
		$v_cek_jumlah_50_txt = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "substr(txt,9,6)", "cabang='$cabang' and id='$v_idm7'");
		$v_jumlah_50 = 0;
		$v_jumlah_100 = 0;

		if ($v_cek_jumlah_50_txt == '100000') {
			$v_jumlah_100 = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "substr(txt,16)*1", "cabang='$cabang' and id='$v_idm7'");
		} else {
			$v_jumlah_50 = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "substr(txt,15)*1", "cabang='$cabang' and id='$v_idm7'");
		}

		if ($v_nominal_setoran == 0) {
			$v_nominal_setoran = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "replace(replace(SUBSTR(txt,23),',',''),'.00','')*1", "cabang='$cabang' and id='$v_idp4'");

			$v_cek_jumlah_50_txt = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "substr(txt,5,6)", "cabang='$cabang' and id='$v_idp12'");
			$v_jumlah_50 = 0;
			$v_jumlah_100 = 0;

			if ($v_cek_jumlah_50_txt == '100000') {
				$v_jumlah_100 = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "substr(txt,12)*1", "cabang='$cabang' and id='$v_idp12'");
			} else {
				$v_jumlah_50 = GetValue_New($koneksi, "data_struk_atm_rowdata_crm_" . $s_user . "", "substr(txt,12)*1", "cabang='$cabang' and id='$v_idp12'");
			}
		}

		$v_nominal_setoran_50 = (50000 * $v_jumlah_50) * 1;
		$v_nominal_setoran_100 = (100000 * $v_jumlah_100) * 1;
	}

	$v_id_atm = trim($v_id_atm);
	if(substr($v_id_atm,0,3) != 'S1R') $v_id_atm = 'S1' . substr($v_id_atm,2);

	// echo "baris                :".$v_id."<br>";
	// echo "id atm                :".$v_id_atm."<br>";
	// echo "tanggal               :".$v_tanggal."<br>";
	// echo "tanggal transaksi     :".$v_tanggal_trans."<br>";
	// echo "waktu                 :".$v_waktu."<br>";
	// echo "no.record             :".$v_record."<br>";
	// echo "total setoran         :".$v_nominal_setoran."<br>";
	// echo "keterangan            :".$v_remark."<br>";
	// echo "jumlah denom 50    :".$v_jumlah_50."<br>";
	// echo "total setoran denom 50   :".$v_nominal_setoran_50."<br>";
	// echo "jumlah denom 100           :".$v_jumlah_100."<br>";
	// echo "total setoran denom 100  :".$v_nominal_setoran_100;
	// echo "<br><br>===================================================================<br><br>";

	// $sql5 = "delete from data_struk_atm_setoran_crm where id_atm='$v_id_atm' and record='$v_record' and tanggal='$v_tanggal'";
	// mysqli_query($koneksi, $sql5);
	$sql2 = "insert into data_struk_atm_setoran_crm
				(
				id_proses,
				cabang,
				nama_file,
				tanggal,
				id_atm,
				tanggal_trans,
				waktu,
				record,
				nominal_setoran,
                jumlah_denom_50,
                nominal_setoran_50,
                jumlah_denom_100,
                nominal_setoran_100,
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
				'$v_nominal_setoran',
				'$v_jumlah_50',
				'$v_nominal_setoran_50',
				'$v_jumlah_100',
				'$v_nominal_setoran_100',
				'$v_remark',
				'-',
				sysdate()
				)";
	mysqli_query($koneksi, $sql2);

	$total_setoran[$u] = $v_nominal_setoran;

	$u++;
}
?>