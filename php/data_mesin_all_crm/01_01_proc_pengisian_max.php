<?php

$q="SELECT id, nama_file,
case 
when txt like '%   JUMLAH PENGISIAN%' then 'JUMLAH PENGISIAN' 
when txt like '%         PENGISIAN KAS ATM%' then 'PENGISIAN KAS ATM' 
when txt like '%*CHK%' then 'S1RH'
else 'REPLENISTMENT' end txt 
from data_struk_atm_rowdata_crm_".$s_user." WHERE cabang='$cabang' and (txt LIKE '%   JUMLAH PENGISIAN%' or txt LIKE '%         PENGISIAN KAS ATM%' or txt LIKE '% REPLENISHMENT%' or txt like '%*CHK%') order by id desc limit 1";
$sql=$koneksi->query($q);
$data=mysqli_fetch_array($sql);

$v_id=$data['id'];
if($data['txt'] == 'JUMLAH PENGISIAN'){
    $v_id=$data['id']-2;   
}

$v_idm40=$v_id-40;
$v_idm37=$v_id-38;
$v_idm10=$v_id-10;
$v_idm15=$v_id-15;
$v_idm7=$v_id-7;
$v_idm6=$v_id-6;
$v_idm5=$v_id-5;
$v_idm4=$v_id-4;
$v_idm3=$v_id-3;
$v_idm2=$v_id-2;
$v_idm1=$v_id-1;
$v_idp1=$v_id+1;
$v_idp3=$v_id+3;
$v_idp4=$v_id+4;
$v_idp6=$v_id+36;
$v_idp7=$v_id+37;
$v_nama_file=$data['nama_file'];
$v_remark="";

$v_waktu_pengisian_min=GetValue_New($koneksi,"data_struk_atm_pengisian_crm","waktu","id_proses='$id_proses'");

if($v_nama_file!==NULL){
	
	$v_id_atm=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","SUBSTR(txt,25,9)","cabang='$cabang' and id='$v_idm3'");
	$v_tanggal=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","CONCAT('20',substr(substr(txt,2,8),7,2),'-',substr(substr(txt,2,8),1,2),'-',substr(substr(txt,2,8),4,2))","cabang='$cabang' and id='$v_idm3'");
	$v_tanggal_trans=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","SUBSTR(txt,2,8)","cabang='$cabang' and id='$v_idm3'");
	$v_waktu=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","CONCAT('20',substr(substr(txt,2,8),7,2),'-',substr(substr(txt,2,8),1,2),'-',substr(substr(txt,2,8),4,2),' ',trim(substr(txt,14,6)))","cabang='$cabang' and id='$v_idm3'");
	$v_record=$v_id;
    $v_nominal_pengisian_cek=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,10))*1","cabang='$cabang' and id='$v_idp3'");
    $v_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,40,4))*1","cabang='$cabang' and id='$v_idm40'");
    $v_jumlah_100=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(txt,40,4))*1","cabang='$cabang' and id='$v_idm37'");
    $v_nominal_pengisian_50=(50000*$v_jumlah_50);
    $v_nominal_pengisian_100=(100000*$v_jumlah_100);
    $v_nominal_pengisian=$v_nominal_pengisian_50+$v_nominal_pengisian_100;

    if($v_nominal_pengisian_cek > 0){
        $v_nominal_pengisian_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,10))*1","cabang='$cabang' and id='$v_idp1'");
        $v_nominal_pengisian_100=$v_nominal_pengisian_cek;
        $v_jumlah_50=$v_nominal_pengisian_50/50000;
        $v_jumlah_100=$v_nominal_pengisian_100/100000;
        $v_nominal_pengisian=$v_nominal_pengisian_50+$v_nominal_pengisian_100;
    }

    if($v_tanggal=='20LA-  -JU'){
        $v_id_atm=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","SUBSTR(txt,25,9)","cabang='$cabang' and id='$v_idm10'");
        $v_tanggal=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","CONCAT('20',substr(substr(txt,2,8),7,2),'-',substr(substr(txt,2,8),1,2),'-',substr(substr(txt,2,8),4,2))","cabang='$cabang' and id='$v_idm10'");
        $v_tanggal_trans=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","SUBSTR(txt,2,8)","cabang='$cabang' and id='$v_idm10'");
        $v_waktu=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","CONCAT('20',substr(substr(txt,2,8),7,2),'-',substr(substr(txt,2,8),1,2),'-',substr(substr(txt,2,8),4,2),' ',trim(substr(txt,14,6)))","cabang='$cabang' and id='$v_idm10'");
        $v_nominal_pengisian_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(replace(replace(SUBSTR(txt,20),',',''),'.',''))*1","cabang='$cabang' and id='$v_idm6'");
        $v_nominal_pengisian_100=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(replace(replace(SUBSTR(txt,20),',',''),'.',''))*1","cabang='$cabang' and id='$v_idm3'");
        $v_jumlah_50=$v_nominal_pengisian_50/50000;
        $v_jumlah_100=$v_nominal_pengisian_100/100000;
        $v_nominal_pengisian=$v_nominal_pengisian_50+$v_nominal_pengisian_100;
    }

    if($v_tanggal=='20  -  -  '){
        $v_id_atm=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","SUBSTR(txt,25,9)","cabang='$cabang' and id='$v_idm4'");
        $v_tanggal=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","CONCAT('20',substr(substr(txt,2,8),7,2),'-',substr(substr(txt,2,8),1,2),'-',substr(substr(txt,2,8),4,2))","cabang='$cabang' and id='$v_idm4'");
        $v_tanggal_trans=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","SUBSTR(txt,2,8)","cabang='$cabang' and id='$v_idm4'");
        $v_waktu=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","CONCAT('20',substr(substr(txt,2,8),7,2),'-',substr(substr(txt,2,8),1,2),'-',substr(substr(txt,2,8),4,2),' ',trim(substr(txt,14,6)))","cabang='$cabang' and id='$v_idm4'");
        $v_nominal_pengisian_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,12,12))*1","cabang='$cabang' and id='$v_idp1'");
        $v_nominal_pengisian_100=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,12,12))*1","cabang='$cabang' and id='$v_idp4'");
        $v_jumlah_50=$v_nominal_pengisian_50/50000;
        $v_jumlah_100=$v_nominal_pengisian_100/100000;
        $v_nominal_pengisian=$v_nominal_pengisian_50+$v_nominal_pengisian_100;
    }

    if($v_tanggal=='20AL-  -TO'){
        $v_id_atm=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","SUBSTR(txt,25,9)","cabang='$cabang' and id='$v_idm15'");
        $v_tanggal=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","CONCAT('20',substr(substr(txt,2,8),7,2),'-',substr(substr(txt,2,8),1,2),'-',substr(substr(txt,2,8),4,2))","cabang='$cabang' and id='$v_idm15'");
        $v_tanggal_trans=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","SUBSTR(txt,2,8)","cabang='$cabang' and id='$v_idm15'");
        $v_waktu=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","CONCAT('20',substr(substr(txt,2,8),7,2),'-',substr(substr(txt,2,8),1,2),'-',substr(substr(txt,2,8),4,2),' ',trim(substr(txt,14,6)))","cabang='$cabang' and id='$v_idm15'");
        $v_nominal_pengisian_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(replace(replace(SUBSTR(txt,25),',',''),'.',''))*1","cabang='$cabang' and id='$v_idm10'");

        $v_nominal_pengisian_100=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(replace(replace(SUBSTR(txt,25),',',''),'.',''))*1","cabang='$cabang' and id='$v_idm5'");
        if($v_nominal_pengisian_100==0)
            $v_nominal_pengisian_100=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(replace(replace(SUBSTR(txt,24),',',''),'.',''))*1","cabang='$cabang' and id='$v_idm5'");

        $v_jumlah_50=$v_nominal_pengisian_50/50000;
        $v_jumlah_100=$v_nominal_pengisian_100/100000;
        $v_nominal_pengisian=$v_nominal_pengisian_50+$v_nominal_pengisian_100;
    }

    if($v_tanggal == '20Co-Er-or'){

        $v_idp2 = $v_id+2;

        $v_waktu=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","CONCAT('20',substr(substr(txt,2,10),9,2),'-',substr(substr(txt,2,10),4,2),'-',substr(substr(txt,2,10),1,2),' ',trim(substr(txt,13,8)))","cabang='$cabang' and id='$v_idm10'");

        if($v_waktu_pengisian_min <> $v_waktu){
            $v_id_atm=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(SUBSTR(max(txt),35))","cabang='$cabang' and txt like '%Terminal id%'");
            $v_tanggal=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","CONCAT('20',substr(substr(txt,2,10),9,2),'-',substr(substr(txt,2,10),4,2),'-',substr(substr(txt,2,10),1,2))","cabang='$cabang' and id='$v_idm10'");
            $v_tanggal_trans=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","SUBSTR(txt,2,10)","cabang='$cabang' and id='$v_idm10'");
            $v_waktu=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","CONCAT('20',substr(substr(txt,2,10),9,2),'-',substr(substr(txt,2,10),4,2),'-',substr(substr(txt,2,10),1,2),' ',trim(substr(txt,13,8)))","cabang='$cabang' and id='$v_idm10'");
            $v_nominal_pengisian_50=0;
            $v_nominal_pengisian_100=0;
            $v_jumlah_50=$v_nominal_pengisian_50/50000;
            $v_jumlah_100=$v_nominal_pengisian_100/100000;
            // $v_nominal_pengisian=$v_nominal_pengisian_50+$v_nominal_pengisian_100;

            $v_nominal_pengisian=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(replace(replace(SUBSTR(txt,30),',',''),'.',''))*1 ","cabang='$cabang' and id='$v_idp2'");
        }else{
            $v_waktu=null;
        }

    }

    // if($v_remark=='S1RH'){

    //     $v_idm19=$v_id-19;
    //     $v_idm18=$v_id-18;
    //     $v_idm17=$v_id-17;
    //     $v_idm5=$v_id-5;
    //     $v_idm4=$v_id-4;

    //     $v_id_atm=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","SUBSTR(txt,43,8)","cabang='$cabang' and id='$v_idm19'");
    //     $v_tanggal=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","CONCAT('20',substr(substr(txt,11,10),9,2),'-',substr(substr(txt,11,10),1,2),'-',substr(substr(txt,11,10),4,2))","cabang='$cabang' and id='$v_idm18'");
    //     $v_tanggal_trans=$v_tanggal;
    //     $v_waktu=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","CONCAT('$v_tanggal',' ',trim(substr(txt,11,8)))","cabang='$cabang' and id='$v_idm17'");

    //     $v_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","substr(txt,16,5)*1","cabang='$cabang' and id='$v_idm5'");
    //     $v_jumlah_100=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","substr(txt,16,5)*1","cabang='$cabang' and id='$v_idm4'");

    //     $v_nominal_pengisian_50=$v_jumlah_50*50000;
    //     $v_nominal_pengisian_100=$v_jumlah_100*100000;

    //     $v_nominal_pengisian=$v_nominal_pengisian_50+$v_nominal_pengisian_100;
    // }

    $v_id_atm = trim($v_id_atm);
    if(substr($v_id_atm,0,3) != 'S1R') $v_id_atm='S1'.substr($v_id_atm,2);

    // echo "id atm                :".$v_id_atm."<br>";
    // echo "tanggal               :".$v_tanggal."<br>";
    // echo "tanggal transaksi     :".$v_tanggal_trans."<br>";
    // echo "waktu                 :".$v_waktu."<br>";
    // echo "no.record             :".$v_record."<br>";
    // echo "jumlah denom 50       :".$v_jumlah_50."<br>";
    // echo "total pengisian denom 50       :".$v_nominal_pengisian_50."<br>";
    // echo "jumlah denom 100       :".$v_jumlah_100."<br>";
    // echo "total pengisian denom 100       :".$v_nominal_pengisian_100."<br>";
    // echo "total pengisian       :".$v_nominal_pengisian."<br>";

    $sql5="delete from data_struk_atm_pengisian_crm_max where id_atm='$v_id_atm' and record='$v_record'";
    mysqli_query($koneksi,$sql5);
    $sql2 = "insert into data_struk_atm_pengisian_crm_max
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
                jumlah_denom_50,
                nominal_pengisian_50,
                jumlah_denom_100,
                nominal_pengisian_100,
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
                '$v_jumlah_50',
                '$v_nominal_pengisian_50',
                '$v_jumlah_100',
                '$v_nominal_pengisian_100',
                '$v_remark',
                '-',
                sysdate())";

    mysqli_query($koneksi,$sql2);

}else{
    $quer="SELECT id from data_struk_atm_rowdata_crm_".$s_user." WHERE cabang='$cabang' and (txt like '%Safe Door : Opened%')";
    $sql=$koneksi->query($quer);
    while($data=mysqli_fetch_array($sql)){
        $v_idd=$data['id'];
        $v_iddp6=$v_idd+36;
        $v_iddp7=$v_idd+37;
        $v_initial=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,23,5))*1","cabang='$cabang' and id='$v_iddp6'");
        $v_remaining=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,62,5))*1","cabang='$cabang' and id='$v_iddp6'");
        if($v_remaining==$v_initial){
            $v_iddp3=$v_idd+3;
            $v_iddp6=$v_idd+36;
            $v_iddp7=$v_idd+37;
            $v_record=$v_idd;
            $v_id_atm=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,13,10))","cabang='$cabang' and id='$v_iddp3'");
            $v_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,23,5))*1","cabang='$cabang' and id='$v_iddp6'");
            $v_nominal_pengisian_50=$v_jumlah_50*50000;
            $v_jumlah_100=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,23,5))*1","cabang='$cabang' and id='$v_iddp7'");
            $v_nominal_pengisian_100=$v_jumlah_100*100000;
            if($v_jumlah_50==0){
                $v_iddp6=$v_idd+37;
                $v_iddp7=$v_idd+38;
                $v_jumlah_50=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,23,5))*1","cabang='$cabang' and id='$v_iddp6'");
                $v_nominal_pengisian_50=$v_jumlah_50*50000;
                $v_jumlah_100=GetValue_New($koneksi,"data_struk_atm_rowdata_crm_".$s_user."","trim(substr(txt,23,5))*1","cabang='$cabang' and id='$v_iddp7'");
                $v_nominal_pengisian_100=$v_jumlah_100*100000;
            }
            $v_nominal_pengisian=$v_nominal_pengisian_50+$v_nominal_pengisian_100;
        }
    }
    // echo "id atm                :".$v_id_atm."<br>";
    // echo "tanggal               :".$v_tanggal."<br>";
    // echo "tanggal transaksi     :".$v_tanggal_trans."<br>";
    // echo "waktu                 :".$v_waktu."<br>";
    // echo "no.record             :".$v_record."<br>";
    // echo "jumlah denom 50       :".$v_jumlah_50."<br>";
    // echo "total pengisian denom 50       :".$v_nominal_pengisian_50."<br>";
    // echo "jumlah denom 100       :".$v_jumlah_100."<br>";
    // echo "total pengisian denom 100       :".$v_nominal_pengisian_100."<br>";
    // echo "total pengisian       :".$v_nominal_pengisian."<br>";

    $sql5="delete from data_struk_atm_pengisian_crm_max where id_atm='$v_id_atm' and record='$v_record'";
    mysqli_query($koneksi,$sql5);
    $sql2 = "insert into data_struk_atm_pengisian_crm_max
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
                jumlah_denom_50,
                nominal_pengisian_50,
                jumlah_denom_100,
                nominal_pengisian_100,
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
                '$v_jumlah_50',
                '$v_nominal_pengisian_50',
                '$v_jumlah_100',
                '$v_nominal_pengisian_100',
                '$v_remark',
                '-',
                sysdate())";

    mysqli_query($koneksi,$sql2);

}
?>