<?php
$value = array("status","golongan", "bidang_unit", "pendidikan", "usia", "masa", "kelamin", "s_nikah", "tempat_lahir", "bpjs", "struktural_non_investasi", "fungsional_non_investasi", "gaji");
?>
KEPEGAWAIAN ASSYIFA
<select onChange="lol.location.assign('../grafik/grafik_pegawai.php?type='+this.value)">
<?foreach($value as $row){
	$va= strtoupper($row);
	if($row=="bpjs") $va = "BPJS & ANGGOTA KOPERASI & PEGAWAI ANGGOTA KOPERASI BERDASARKAN STRUKTURAL ( INVESTASI ) & REKAP PEGAWAI ANGGOTA KOPERASI BERDASARKAN FUNGSIONAL ( INVESTASI )"
	?>
	<option value="<?=$row?>"><?=$va?></option>
<?}?>
</select>
<iframe width="100%" height="500px" frameborder="0" name="lol" src="../grafik/grafik_pegawai.php?type=status"/>