<?php
#proc_data_struk_atm_rowdata_spv
$pattern1 = 'MOUNT    : RP';

for ($x = 1; $x <= $no; $x++) {
$txt = $data[$x];


$v_id = "";
$v_nama_file  = "";
$v_tanggal  = "";
$v_id_atm   = "";
$v_tanggal_trans   = "";
$v_waktu   = "";
$v_record   = "";
$v_nominal_penarikan   = "";
$v_remark   = "";

   //echo $data[$x]."- ID ATM <br>";
	

if (strpos($txt, $pattern1) == TRUE) {
//   echo $data[$x]."- ID ATM <br>";
    $v_remark ="WITHDRAWAL";
	if (strpos($txt, 'MOUNT    : RP') == TRUE) {$v_remark ="AMOUNT";}
	
   $v_tanggal = '20'.substr(substr($data[$x-6],0,8),6,2).'-'.substr(substr($data[$x-6],0,8),0,2).'-'.substr(substr($data[$x-6],0,8),3,2);

   $v_id_atm = SUBSTR($data[$x-6],24,8);
   $v_tanggal_trans = SUBSTR($data[$x-6],0,8);
   $v_waktu = '20'.substr(substr($data[$x-6],0,8),6,2).'-'.substr(substr($data[$x-6],0,8),0,2).'-'.substr(substr($data[$x-6],0,8),3,2).' '.trim(substr($data[$x-6],13,5));
   $v_record = SUBSTR($data[$x-3],12,4);
   
   $v_nominal_penarikan_arr = explode("|",SUBSTR($data[$x],19));
   $v_nominal_penarikan = str_replace('.','',$v_nominal_penarikan_arr[0]);
   $v_nominal_penarikan = str_replace(',','',$v_nominal_penarikan);
   
   
   $v_nominal_penarikan = $v_nominal_penarikan/100;
//   echo "<br>jp-".$v_nominal_penarikan;
   
   $v_id_atm = 'S1'.SUBSTR($v_id_atm,2);
   $v_nama_file = $nama_file[$x];

   $sql="delete from data_struk_atm_penarikan where id_atm='$v_id_atm' and record='$v_record'";
   mysqli_query($koneksi,$sql);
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
} 
//echo "<br>selesai 04_proc_data_struk_atm_rowdata_amount";
?>