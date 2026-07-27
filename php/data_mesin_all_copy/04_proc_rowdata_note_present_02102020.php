<?php
$v_min_pengisian_id=GetValue("data_struk_atm_rowdata_test","min(id)","cabang='$cabang' and (txt LIKE '%PENGISIAN%' or txt LIKE '%REPLENISHMENT%')");
$v_max_pengisian_id=GetValue("data_struk_atm_rowdata_test","max(id)","cabang='$cabang' and (txt LIKE '%PENGISIAN%' or txt LIKE '%REPLENISHMENT%')");
$v_during=GetValue("data_struk_atm_rowdata_test","count(1)","cabang='$cabang' and (txt like '%POWER INTERRUPTION DURING%')");
$q="SELECT id,txt,replace(trim(substr(txt,32,2)),',','')*1 note_present FROM data_struk_atm_rowdata_test WHERE cabang='$cabang' and (txt like '%NOTES PRESENTED%')";
$sql=$koneksi->query($q);
while($data=mysqli_fetch_array($sql)){
	$v_id=$data['id'];
	$v_txt=$data['txt'];
	$v_note_present=$data['note_present'];
	// $sql5="delete from data_struk_atm_note_present where txt='$v_txt' and note_present='$v_record'";
	// mysqli_query($koneksi,$sql5);
	$sql2 = "insert into data_struk_atm_note_present
				set
                id_proses='$id_proses',
                id_rowdata='$v_id',
                txt='$v_txt',
                note_present='$v_note_present',
                min_pengisian='$v_min_pengisian_id',
				max_pengisian='$v_max_pengisian_id',
				during='$v_during',
				created_by='-',
				created_date=sysdate()";

	$koneksi->query($sql2);
}
?>