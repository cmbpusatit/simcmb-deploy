<?php
#proc_data_struk_atm_rowdata_spv
$pattern = '05pMACHINE NO';

for ($x = 1; $x <= $no; $x++) {
$txt = $data[$x];

$v_id ="";
$v_nama_file ="";
$v_id_atm ="";
$v_tanggal  ="";
$v_waktu  ="";
$v_cassete ="";
$v_rejected ="";
$v_remaining ="";
$v_dispensed ="";
$v_total ="";

if (strpos($txt, $pattern) == TRUE) {
   //echo $data[$x]."- ID ATM <br>";

   $v_id_atm = "S1".substr($data[$x],21,6);
   $v_tanggal = '20'.substr(substr($data[$x+1],18,8),6,2).'-'.substr(substr($data[$x+1],18,8),0,2).'-'.substr(substr($data[$x+1],18,8),3,2);
   $v_waktu = substr($data[$x+1],18,14);
   $v_cassete = SUBSTR($data[$x+3],15,5);
   $v_rejected = SUBSTR($data[$x+4],15,5);
   $v_remaining = SUBSTR($data[$x+5],15,5);
   $v_dispensed =SUBSTR($data[$x+6],15,5);
   $v_total =SUBSTR($data[$x+7],15,5);
   $v_nama_file = $nama_file[$x];

/*   echo $v_id_atm."<br>";
   echo $v_tanggal."<br>";
   echo $v_waktu."<br>";
   echo $v_cassete."<br>";
   echo $v_rejected."<br>";
   echo $v_remaining."<br>";
   echo $v_dispensed."<br>";
   echo $v_total."<br>";
*/   
   $sql="delete from data_struk_atm_spv_fiks where id_atm='$v_id_atm' and waktu='$v_waktu'";
   mysqli_query($koneksi,$sql);
   $sql2 = "insert into data_struk_atm_spv_fiks
				(
				id_proses,
				cabang,
				id_atm,
				tanggal,
				waktu,
				cassete,
				rejected,
				remaining,
				dispensed,
				total,
				nama_file,
				created_by,
				created_date
				)
				values
				(
				'$id_proses',
				'$cabang',
				'$v_id_atm',
				'$v_tanggal',
				'$v_waktu',
				'$v_cassete',
				'$v_rejected',
				'$v_remaining',
				'$v_dispensed',
				'$v_total',
				'$v_nama_file',
				'-',
				sysdate()
				)";
   mysqli_query($koneksi,$sql2);
   
}

} 
//echo "selesai 02_proc_data_struk_atm_rowdata_spv"
?>