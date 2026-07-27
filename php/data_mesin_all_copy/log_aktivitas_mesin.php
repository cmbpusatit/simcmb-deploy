<?php
$q="SELECT id,txt
FROM data_struk_atm_rowdata_test 
WHERE ((txt LIKE '%05pREJECT BIN REMOVED%') 
OR (txt LIKE '%05pREJECT BIN INSERTED%') 
OR (txt LIKE '%[05pSUPERVISOR MODE ENTRY%')
OR (txt LIKE '%[05pSUPERVISOR MODE EXIT%')
OR (txt LIKE '%05pTOP CASSETTE INSERTED%')
OR (txt LIKE '%05pTOP CASSETTE REMOVED%') 
OR (txt LIKE '%05pSECOND CASSETTE INSERTED%') 
OR (txt LIKE '%05pSECOND CASSETTE REMOVED%') 
OR (txt LIKE '%05pTHIRD CASSETTE INSERTED%') 
OR (txt LIKE '%05pTHIRD CASSETTE REMOVED%') 
OR (txt LIKE '%05pFOURTH CASSETTE REMOVED%') 
OR (txt LIKE '%05pFOURTH CASSETTE INSERTED%')) ORDER BY id ASC";
$sql=mysqli_query($koneksi,$q);

$v_id_mesin="S1".GetValue("data_struk_atm_rowdata_test","max(SUBSTR(txt,22,6))","txt LIKE '%[05pMACHINE NO: %'");
if($v_id_mesin=='S1'){
	$v_id_mesin=GetValue("data_struk_atm_rowdata_test","min(id)","txt LIKE '%TANGGAL      WAKTU      TERMINAL%'");
	$v_id_mesinp1=$v_id_mesin+1;
	$v_id_mesin=GetValue("data_struk_atm_rowdata_test","trim(substr(txt,25))","id='$v_id_mesinp1'");
}

$v_denom=GetValue("data_struk_atm_rowdata_test","max(trim(substr(txt,17,6)))*1","txt LIKE '%DENOMINATION     %'");
$v_lokasi=GetValue("data_struk_atm_rowdata_test","max(trim(substr(txt,12)))","txt LIKE '%LOKASI      %'");
$i=0;
while($data=mysqli_fetch_assoc($sql)){
	$v_id=$data['id'];
	$v_idm1=$v_id-1;
	$v_idp1=$v_id+1;
	$v_txt=$data['txt'];
    $v_tanggal_jam=GetValue("data_struk_atm_rowdata_test","REPLACE(REPLACE(SUBSTR(txt,10),'*',' '),'/','-')","id=$v_idm1");
    if($v_txt=='[05pSUPERVISOR MODE ENTRY[00p')
		$v_tanggal_jam=GetValue("data_struk_atm_rowdata_test","REPLACE(REPLACE(SUBSTR(txt,5),'*',' '),'/','-')","id=$v_idm1");

	$sqlnya=$koneksi->query("delete from aktivitas_mesin where id_mesin='$v_id_mesin' and tanggal_jam='$v_tanggal_jam' and aktivitas='$v_txt'");

	$sql2 = "insert into aktivitas_mesin
	set
	tanggal_jam='$v_tanggal_jam',
	id_mesin='$v_id_mesin',
	denom='$v_denom',
	lokasi='$v_lokasi',
	aktivitas='$v_txt'";
	$rs=$koneksi->query($sql2);
	if($rs){
		$i+=1;
	}

}

// if($i==0){
// 	echo "Gagal Insert Data Log Aktivitas Mesin"; 
// 	die;
// }else{

// }

?>