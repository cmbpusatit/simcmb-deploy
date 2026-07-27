<?php
#proc_data_struk_atm_rowdata_spv
$pattern1 = 'ENOMINATION';
$pattern2 = 'OCATION';
$no_isi = 0;

$v_denom ='';
$v_lokasi ='';

$min_denom = "";
$min_location = "";

//echo "<br>";

for ($x = 1; $x <= $no; $x++) {
$txt = $data[$x];

   //echo $data[$x]."- ID ATM <br>";
	
if ((strpos($txt, $pattern1) == TRUE) || (strpos($txt, $pattern2) == TRUE)) {
	if (strpos($txt, $pattern1) == TRUE)
	{	
    if ($min_denom =="")
		{
		$min_denom = "1";
		//echo $data[$x]."- DENOM <br>";
		$n_denom = str_replace('K','000',substr($txt,17,6));
		$n_denom_arr = explode("|",$n_denom);
		$v_denom = $n_denom_arr[0];
		//echo $v_denom."<br>";

		}
	}

	if (strpos($txt, $pattern2) == TRUE)
	{	
		if ($min_location =="")
		{
		$min_location = "1";
		//echo $data[$x]."- LOCATION <br>";
		$v_location = substr($txt,12);
		$v_location_arr = explode("|",$v_location);
		$v_lokasi = $v_location_arr[0];
		//echo $v_lokasi."<br>";
		}
	}

	
}
}

	//	echo $v_id_atm."<br>";
	//	echo $v_nominal_pengisian."<br>";
		$v_pengisian_waktu = $v_waktu;
	//	echo $v_pengisian_waktu."<br>";

$sql = "select ifnull(sum(nominal_penarikan),0) nominal_penarikan, max(waktu) waktu from data_struk_atm_penarikan where id_proses='$id_proses' AND waktu > '$v_pengisian_waktu'";
$rs= mysqli_query($koneksi,$sql);
while ($row = mysqli_fetch_array($rs))
{
$v_penarikan_nominal = $row['nominal_penarikan'];
$v_penarikan_end = $row['waktu'];
}


		//echo $v_penarikan_nominal."<br>";
		//echo $v_penarikan_end."<br>";
   $updated_date  = date("Y-m-d H:i:s");   

   $sql2="update data_struk_atm_ej_recon  set 
	id_atm = '$v_id_atm' ,
	denom = '$v_denom',
	lokasi = '$v_lokasi',
	pengisian_waktu = '$v_pengisian_waktu' ,
	pengisian_nominal = '$v_nominal_pengisian',
	penarikan_nominal = '$v_penarikan_nominal',
	penarikan_start = '$v_pengisian_waktu',
	penarikan_end = '$v_penarikan_end',
	status = 'DONE',
	updated_date = '$updated_date'
	where id_proses='$id_proses'";
   mysqli_query($koneksi,$sql2);

//echo "<br>selesai 05_proc_data_struk_atm_rowdata_pengisian";
?>