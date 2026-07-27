<?php
#proc_data_struk_atm_rowdata_spv
$pattern1 = 'ENGISIAN';

$no_isi = 0;

$v_id ="";
$v_nama_file ="";
$v_tanggal ="";
$v_id_atm  ="";
$v_tanggal_trans  ="";
$v_waktu  ="";
$v_record  ="";
$v_nominal_pengisian  ="";
$v_remark  ="";
$n_dispensed =0;
$n_remaining =0;
$n_denom =0;

// $data=$dataa;

for ($x = 1; $x <= $no; $x++) {
$txt = $data[$x];

   //echo $data[$x]."- ID ATM <br>";
	
if (strpos($txt, $pattern1) == TRUE) {
   
   $v_nama_file = $nama_file[$x];
   if ($no_isi == 0)
   {	 
		$no_isi = 1;  
	//	echo $data[$x]."- ID ATM <br>";

    $v_remark ="PENGISIAN";

	$v_tanggal = '20'.substr(substr($data[$x-3],0,8),6,2).'-'.substr(substr($data[$x-3],0,8),0,2).'-'.substr(substr($data[$x-3],0,8),3,2);

	$v_id_atm = SUBSTR($data[$x-3],24,8);
 //   echo $v_id_atm;
	
	$v_tanggal_trans = SUBSTR($data[$x-3],0,8);

	$v_waktu = '20'.substr(substr($data[$x-3],0,8),6,2).'-'.substr(substr($data[$x-3],0,8),0,2).'-'.substr(substr($data[$x-3],0,8),3,2).' '.trim(substr($data[$x-3],13,5));

	$v_record = $x;

	$v_nominal_penarikan_arr = explode("|",substr($data[$x+1],10));
	$v_nominal_pengisian = trim($v_nominal_penarikan_arr[0]);
	$v_nominal_pengisian = $v_nominal_pengisian * 1;

	if ($v_tanggal == '20LA-  -JU')
	{
		$txt = $data[$x-7];
		$v_tanggal = '20'.substr(substr($txt,0,8),6,2).'-'.substr(substr($txt,0,8),0,2).'-'.substr(substr($txt,0,8),3,2);
		
		$txt = $data[$x-7];
		$v_id_atm = SUBSTR($txt,24,8);
		
		$txt = $data[$x-7];
		$v_tanggal_trans = SUBSTR($txt,0,8);
		
		$txt = $data[$x-7];
		$v_waktu = '20'.substr(substr($txt,0,8),6,2).'-'.substr(substr($txt,0,8),0,2).'-'.substr(substr($txt,0,8),3,2).' '.trim(substr($txt,13,5)); 
		
	    $v_record  = $x;

		$v_nominal_penarikan_arr = explode("|",substr($data[$x-2],21));
		$v_nominal_pengisian = str_replace(".","",trim($v_nominal_penarikan_arr[0]));
		$v_nominal_pengisian = str_replace(",","",$v_nominal_pengisian);
	
	}


   }
}
}

if ($v_id_atm == "")
{
$no_isi=0;
for ($x = 1; $x <= $no; $x++) {
$txt = $data[$x];
if (strpos($txt, 'ENOMINATION') == TRUE) {

   if ($no_isi == 0)
   {	 
	$no_isi = 1;
	//echo $data[$x];;
   
   $v_nama_file = $nama_file[$x];
   
   $txt = $data[$x-4];
   $v_id_atm = 'S1'.substr($txt,5,6);
   
   $txt = $data[$x-4];
   $v_tanggal = substr(substr($txt,12,14),0,4).'-'.substr(substr($txt,12,14),4,2).'-'.substr(substr($txt,12,14),6,2);
   
   $txt = $data[$x-4];
   $v_waktu = substr(substr($txt,12,14),8,2).':'.substr(substr($txt,12,14),10,2); 
   
    $v_waktu = $v_tanggal.' '.$v_waktu;
	$v_tanggal_trans = $v_tanggal;

   $n_denom = str_replace('K','000',substr($data[$x],17,6));
	
    $txt = $data[$x+1];
	$n_dispensed = substr($txt,16,6);
	
   $txt = $data[$x+3];
   $n_remaining = substr($txt,16,6);
	
	
	$v_nominal_pengisian = ($n_dispensed+$n_remaining)*$n_denom;
   	$v_record  = $x;

   }
   }
} 
}

   $v_id_atm = 'S1'.SUBSTR($v_id_atm,2);

   $sql="delete from data_struk_atm_pengisian where id_atm='$v_id_atm' and record='$v_record'";
   mysqli_query($koneksi,$sql);
   $sql2 = "insert into data_struk_atm_pengisian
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


//echo "<br>selesai 05_proc_data_struk_atm_rowdata_pengisian";
?>