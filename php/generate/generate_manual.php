<?php
$db_host='localhost';
$db_user='cmb';
$db_pass='Cmb#2020';
$db_name='cmb_admin2';


$koneksi = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

function OpenDb()
{
return ""; 
}


function CloseDb()
{
return ""; 
}

$G_DB = $db_name;

date_default_timezone_set('Asia/Jakarta');

function Encoded( $q ) {
    $cryptKey  = 'qJB0rGtIn5UB1xG03efyCp';
    $qEncoded      = base64_encode( mcrypt_encrypt( MCRYPT_RIJNDAEL_256, md5( $cryptKey ), $q, MCRYPT_MODE_CBC, md5( md5( $cryptKey ) ) ) );
    return( $qEncoded );
}

function Decoded( $q ) {
    $cryptKey  = 'qJB0rGtIn5UB1xG03efyCp';
    $qDecoded      = rtrim( mcrypt_decrypt( MCRYPT_RIJNDAEL_256, md5( $cryptKey ), base64_decode( $q ), MCRYPT_MODE_CBC, md5( md5( $cryptKey ) ) ), "\0");
    return( $qDecoded );
}


Function GetValueC($tablename, $column, $where) {
    global $koneksi;
    global $db_user;
    global $db_pass;
    global $db_name;
    $koneksi2 = mysqli_connect($db_host,$db_user,$db_pass,$db_name);
    $sql = "SELECT $column FROM $tablename WHERE $where";
    $result_get_value = mysqli_query($koneksi2,$sql);
    $row_get_value = mysqli_fetch_row($result_get_value);
    $cValue = $row_get_value['0'];
    if ($cValue == null )
        $cValue = "-";
    return $cValue;
    mysqli_close($koneksi2);
}

Function GetValueN($tablename, $column, $where) {
    global $db_host;
    global $db_user;
    global $db_pass;
    global $db_name;
    $koneksi2 = mysqli_connect($db_host,$db_user,$db_pass,$db_name);
    $sql = "SELECT $column FROM $tablename WHERE $where";
    $result_get_value = mysqli_query($koneksi2, $sql);
    $row_get_value = mysqli_fetch_row($result_get_value);
    $cValue = $row_get_value[0];
    if ($cValue == null )
        $cValue = "0";
    return $cValue;
    mysqli_close($koneksi2);
}


Function GetValue($tablename, $column, $where) {
    global $db_host;
    global $db_user;
    global $db_pass;
    global $db_name;
    $koneksi2 = mysqli_connect($db_host,$db_user,$db_pass,$db_name);
    $sql = "SELECT $column FROM $tablename WHERE $where";
    $result_get_value = mysqli_query($koneksi2, $sql);
    $row_get_value = mysqli_fetch_row($result_get_value);
    $cValue = $row_get_value[0];
    return $cValue;
    mysqli_close($koneksi2);
}

Function GetValueC_New($koneksi2,$tablename, $column, $where) {
    $sql = "SELECT $column FROM $tablename WHERE $where";
    $result_get_value = mysqli_query($koneksi2,$sql);
    $row_get_value = mysqli_fetch_row($result_get_value);
    $cValue = $row_get_value['0'];
    if ($cValue == null )
        $cValue = "-";
    return $cValue;
}

Function GetValueN_New($koneksi2,$tablename, $column, $where) {
    $sql = "SELECT $column FROM $tablename WHERE $where";
    $result_get_value = mysqli_query($koneksi2, $sql);
    $row_get_value = mysqli_fetch_row($result_get_value);
    $cValue = $row_get_value[0];
    if ($cValue == null )
        $cValue = "0";
    return $cValue;
}


Function GetValue_New($koneksi2,$tablename, $column, $where) {
    $sql = "SELECT $column FROM $tablename WHERE $where";
    $result_get_value = mysqli_query($koneksi2, $sql);
    $row_get_value = mysqli_fetch_row($result_get_value);
    $cValue = $row_get_value[0];
    return $cValue;
}

function getBulanSingkat($pBln)
{
    switch ($pBln)
    {
    case "01":
        $strHasil = "Januari";
        break;
    case "02":
        $strHasil = "Februari";
        break;
    case "03":
        $strHasil = "Maret";
        break;
    case "04":
        $strHasil = "April";
        break;
    case "05":
        $strHasil = "Mei";
        break;
    case "06":
        $strHasil = "Juni";
        break;
    case "07":
        $strHasil = "Juli";
        break;
    case "08":
        $strHasil = "Agustus";
        break;
    case "09":
        $strHasil = "September";
        break;
    case "10":
        $strHasil = "Oktober";
        break;
    case "11":
        $strHasil = "Nopember";
        break;
    case "12":
        $strHasil = "Desember";
        break;
    default:
        $strHasil = "Januari";
    }	
return 
    $strHasil;
}

Function GetHari($tanggal) {
    global $db_host;
    global $db_user;
    global $db_pass;
    global $db_name;
    $koneksi2 = mysqli_connect($db_host,$db_user,$db_pass,$db_name);
    $sql = "select dayofweek('$tanggal')";
    $result_get_value = mysqli_query($koneksi2,$sql);
    $row_get_value = mysqli_fetch_row($result_get_value);
    $cValue = $row_get_value[0];
    if ($cValue == null )
        $cValue = "0";
    
    switch ($cValue)
    {
    case 1:
        $strHasil = "Ahad";
        break;
    case 2:
        $strHasil = "Senin";
        break;
    case 3:
        $strHasil = "Selasa";
        break;
    case 4:
        $strHasil = "Rabu";
        break;
    case 5:
        $strHasil = "Kamis";
        break;
    case 6:
        $strHasil = "Jum'at";
        break;
    case 7:
        $strHasil = "Sabtu";
        break;
    default:
        $strHasil = "Ahad-";
    }	
return 
    $strHasil;
    mysqli_close($koneksi2);
}

function get_tanggal_text($tanggal){
    $ex=explode("-",$tanggal);
    $day=$ex[2];
    $bln=getBulanSingkat($ex[1]);
    $thn=$ex[0];

    return $day." ".$bln." ".$thn;
}

function get_tanggal_text_his($tanggal){
    $ex2=explode(" ",$tanggal);
    $ex=explode("-",$ex2[0]);
    $his=$ex2[1];
    $day=$ex[2];
    $bln=getBulanSingkat($ex[1]);
    $thn=$ex[0];

    return $day." ".$bln." ".$thn." ".$his;
}

function MasaKerja($tgl_masuk){
    if($tgl_masuk=='0000-00-00' || $tgl_masuk=='' || $tgl_masuk==null || $tgl_masuk=='-'){
        return "#";
    }else{
        $diff  = date_diff( date_create($tgl_masuk), date_create() );
        $data  = $diff->format('%y Tahun %m Bulan %d Hari'); // Usia anda adalah 29 tahun 9 hari.
        return $data;
    }
}

function tgl_indo($tanggal){
    $bulan = array (
        1 =>   'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember'
    );
    $pecahkan = explode('-', $tanggal);
    
    // variabel pecahkan 0 = tanggal
    // variabel pecahkan 1 = bulan
    // variabel pecahkan 2 = tahun
    
    return $pecahkan[2] . ' ' . $bulan[ (int)$pecahkan[1] ] . ' ' . $pecahkan[0];
}

ini_set('max_execution_time', 0);
error_reporting();

if(isset($_REQUEST['generate'])){
    $type=$_REQUEST['type'];
    $type2=str_replace("_"," ",$type);
    if($type=='REPORTING_SLA'){
        $nama_file=array("cron_rekap_sla_zona_head.php","cron_rekap_sla_zona_dtl.php","cron_rekap_sla_harian.php","cron_rekap_sla_detail.php");
    }else{
        echo "Proses $type2 Belum Tersedia....";
        die;
    }


    $hit=GetValue("crontab_manual","COUNT(1)","menu='$type2' and status='NEW' and start is null");

    if($hit==0){
        $koneksi->query("delete from crontab_manual where menu='$type2'");
        foreach ($nama_file as $nf):
            $q="insert into crontab_manual set nama_file='$nf',menu='$type2',status='NEW'";
            $res=$koneksi->query($q);
        endforeach;
        echo "Proses $type2 Berhasil Dimasukan Ke Daftar Antrean....";
        header("Location:generate_manual.php");
    }else{
        echo "Proses $type2 sedang Berjalan Dilatar Belakang,<br>Mohon Tunggu Sampai Proses Selesai....";
        header("Location:generate_manual.php");
    }
}

?>

<h4>GENERATE MANUAL</h4>

<form method="post">
<strong>Pilih Type</strong>&nbsp;&nbsp;
<select name="type" required="">
    <option value="">--Pilih--</option>
    <option value="REPORTING_SLA">REPORTING SLA</option>
</select> 
<input type="submit" name="generate" value="G E N E R A T E"/>
</form>
<br></br>
<a href="generate_manual.php"><input type="button" value="Refresh"/></a>
<hr>
<h4>ANTREAN</h4>
<table border=1 style="border-collapse:collapse">
    <thead>
        <tr>
            <td width="20" style="background-color:yellow" align=center>No.</td>
            <td width="150" style="background-color:yellow" align=center>Menu</td>
            <!-- <td width="100" style="background-color:yellow" align=center>Nama File</td> -->
            <td width="200" style="background-color:yellow" align=center>Start</td>
            <td width="200" style="background-color:yellow" align=center>End</td>
            <td width="100" style="background-color:yellow" align=center>Sukses</td>
            <td width="190" style="background-color:yellow" align=center>Status</td>
        </tr>
    </thead>
    <tbody>
        <?php
        $q="select
        aa.menu,
        sum(aa.harusnya) harusnya,
        sum(aa.status_end) saat_ini,
        MIN(aa.start) start,
        case when sum(aa.harusnya)=sum(aa.status_end) then max(aa.end) else null end end,
        CONCAT(ifnull(sum(aa.sukses),0),' ','Data') sukses,
        case 
        when sum(aa.status_end)=0 is null then 'Proses Belum Dimulai' 
        when sum(aa.status_end)=sum(aa.harusnya) then 'Proses Selesai' 
        else 'Proses Sedang Berjalan..' 
        end status
        from
        (
           select 
				*,
				case when end is null or end ='' then 0 else 1 end status_end,
				1 harusnya 
				from 
				crontab_manual 
				order by status_end ASC
        ) aa";
        $sql=$koneksi->query($q);
        $no=1;
        while($row=mysqli_fetch_array($sql)){
            $menu=$row['menu'];
        
            if($menu!=null){
                ?>
                <tr>
                    <td><?=$no++?></td>
                    <td><?=$menu?></td>
                    <!-- <td><?=$row[nama_file]?></td> -->
                    <td><?php echo ($row['start'] == null ? '' : get_tanggal_text_his($row[start]))?></td>
                    <td><?php echo ($row['end'] == null ? '' : get_tanggal_text_his($row[end]))?></td>
                    <td align=center><?=$row[sukses]?></td>
                    <td><?=$row[status]?></td>
                </tr>
                <?php
            }else{
                ?>
                <tr>
                    <td align=center colspan=6>Tidak Ada Proses</td>
                </tr>
                <?php
            }
        }
        ?>
    </tbody>
</table>