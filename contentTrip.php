<?php  
require_once("include/common.php");
require_once("include/mainconfig.php");  
require_once("include/db_functions.php");    

function getRowdata($table, $kolom, $where = '1=1')
{
    global $koneksi;

    $q= "select $kolom from $table where $where";
    $sql = $koneksi->query($q);

    $rowdata = mysqli_fetch_array($sql);

    return $rowdata;
}

function kalimatUangIndo($number) {
    $units = ['', 'rb', 'jt', 'M', 'T'];
    $number = (int)$number;

    if ($number < 1000) {
        return number_format($number, 0, ',', '.');
    }

    for ($i = count($units) - 1; $i >= 0; $i--) {
        $unitValue = pow(1000, $i);
        if ($number >= $unitValue) {
            $formatted = floor($number / $unitValue);
            return $formatted . $units[$i];
        }
    }
}


$p_tahun = $_POST['p_tahun'] ?? date('Y');
$p_bulan = $_POST['p_bulan'] ?? date('m');
$p_vendor = $_POST['p_vendor'] ?? 'All';
$p_type = $_POST['p_type'] ?? 'team';
$hari = $_POST['p_hari'];

//judul
if($p_type == 'team')
{
    $judul = 'Trip Tim CR';
}
elseif($p_type == 'total')
{
    $judul = 'Trip Pengisian';
}
elseif($p_type == 'return')
{
    $judul = 'Trip Return';
}
elseif($p_type == 'nominal')
{
    $judul = 'Nominal Pengisian';
}

$judul = strtoupper($judul);

$q = "select 
    nama_cabang,
    db_cabang,
    vendor 
from 
    database_cabang_2021_v 
where 
    db_cabang like 'cmb%'
    and (db_cabang = '$p_vendor' or vendor = '$p_vendor' or '".strtolower($p_vendor)."' = 'All') 
order by 
    nama_cabang 
asc";
$sql = mysqli_query($koneksi, $q);

$num = 1;
$grandTotal1 = 0;

// Array untuk menyimpan grand total per tanggal
$grandTotalPerTanggal = array_fill(1, $hari, 0);
$html = '';
while($row = mysqli_fetch_array($sql))
{

    $nama_cabang = $row['nama_cabang'];
    $db_cabang = $row['db_cabang'];
    $vendor_cabang = $row['vendor'];

    if($db_cabang=='cmb_jatinegara' || $db_cabang=='cmb_jaksel' || $db_cabang=='cmb_surabaya')
    {
        $wh="a.vendor = '$vendor_cabang'";
    }
    else
    {
        $wh="1=1";
    }

    $html.='<tr style="font-size: 14px;" onmouseenter="hoverEnter(this)" onmouseleave="hoverLeave(this)">';
        $html.='<td style="text-align:center">'.$num++.'</td>';
        $html.='<td>'.$nama_cabang.'</td>';

        $grandTotal = 0;
        for($i = 1;$i <= $hari; $i++):

            $tgl = date('Y-m-d', strtotime($p_tahun.'-'.$p_bulan.'-'.$i));

            if($p_type == 'team')
            {
                $pengisian = GetValue("(select realisasi_petugas from $db_cabang.v_tim_2024 a where a.realisasi_tanggal ='$tgl' and $wh) AA","COUNT(1)","1=1");
            }
            elseif($p_type == 'return')
            {
                $q_return = "select 
                    id_atm 
                from 
                    $db_cabang.v_return_2024 a 
                where 
                    a.realisasi_tanggal ='$tgl' 
                    and a.vendor = '$vendor_cabang'";
                $pengisian = GetValue("($q_return) AA","COUNT(id_atm)","1=1");
            }
            else
            {
                $q_isi = "select 
                    id_atm,
                    nominal_isi
                from 
                    $db_cabang.v_pengisian_2024 a 
                where 
                    a.realisasi_tanggal ='$tgl' 
                    and a.vendor = '$vendor_cabang'";
                $pengisian = getRowdata("($q_isi) AA","COUNT(id_atm) jml, SUM(nominal_isi) nominal","1=1");

                if($p_type == 'total')
                {
                    $pengisian = $pengisian['jml'];
                }
                elseif($p_type == 'nominal')
                {
                    $pengisian = $pengisian['nominal'];
                }
            }

            $grandTotal = $grandTotal + $pengisian;

            // Tambahkan pengisian ke grand total per tanggal
            $grandTotalPerTanggal[$i] += $pengisian;

            if($p_type == 'nominal')
            {
                $pengisian = kalimatUangIndo($pengisian);
            }

            $html.='<td style="text-align:center; ">'.$pengisian.'</td>';

        endfor;

        if($p_type == 'nominal')
        {
            $grandTotal = kalimatUangIndo($grandTotal);
        }

        $html.='<td style="text-align:center; font-weight:bold">'.$grandTotal.'</td>';
    $html.='</tr>';

    $grandTotal1 = $grandTotal1 + $grandTotal;

    if($p_type == 'nominal')
    {
        $grandTotal1 = kalimatUangIndo($grandTotal1);
    }
}

$html.='<tr bgcolor="#c0c0c0">';
    $html.='<td colspan="2" style="text-align: center;font-weight:bold; font-size: 12px;">Grand Total</td>';

    for($i = 1; $i <= $hari; $i++):

        $totalPerTanggal = $grandTotalPerTanggal[$i];
        if($p_type == 'nominal')
        {
            $totalPerTanggal = kalimatUangIndo($grandTotalPerTanggal[$i]);
        }

        $html.='<td style="text-align: center;font-weight:bold; font-size: 12px;">'.$totalPerTanggal.'</td>';
    endfor;

    $html.='<td style="text-align: center;font-weight:bold; font-size: 12px;">'.$grandTotal1.'</td>';
$html.='</tr>';

$data['html'] = $html;
$data['cetak_url'] = 'cetakTripXls.php?p_tahun='.$p_tahun.'&p_bulan='.$p_bulan.'&p_vendor='.$p_vendor.'&p_type='.$p_type;
$data['judulBulan']=getBulanSingkat($p_bulan).' '.$p_tahun;

//judul
if($p_type == 'team')
{
    $judul = 'Trip Tim CR';
}
elseif($p_type == 'total')
{
    $judul = 'Trip Pengisian';
}
elseif($p_type == 'return')
{
    $judul = 'Trip Return';
}
elseif($p_type == 'nominal')
{
    $judul = 'Nominal Pengisian';
}

$judul = strtoupper($judul);

$data['judulHdr']=$judul;

echo json_encode($data);