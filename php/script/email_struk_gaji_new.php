<?php  
mysql_connect("localhost", "root", "satriopiningit1924")or die("Mohon Maaf, Koneksi Gagal!");
mysql_select_db("hrd_yayasan")or die("Tidak konek ke database"); 
	Function GetValue($tablename, $column, $where) {
		$sql = "SELECT $column FROM $tablename WHERE $where";
		$result_get_value = mysqli_query($koneksi,$sql);
		$row_get_value = mysql_fetch_row($result_get_value);
		return $row_get_value[0];
	}

function encryptIt( $q ) {
    $cryptKey  = 'qJB0rGtIn5UB1xG03efyCp';
    $qEncoded      = base64_encode( mcrypt_encrypt( MCRYPT_RIJNDAEL_256, md5( $cryptKey ), $q, MCRYPT_MODE_CBC, md5( md5( $cryptKey ) ) ) );
    return( $qEncoded );
}

function decryptIt( $q ) {
    $cryptKey  = 'qJB0rGtIn5UB1xG03efyCp';
    $qDecoded      = rtrim( mcrypt_decrypt( MCRYPT_RIJNDAEL_256, md5( $cryptKey ), base64_decode( $q ), MCRYPT_MODE_CBC, md5( md5( $cryptKey ) ) ), "\0");
    return( $qDecoded );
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


function fnumber($angka) {
    $rupiah = "";
    $rp = strlen($angka);
    while ($rp > 3) {
        $rupiah = "." . substr($angka, -3) . $rupiah;
        $s = strlen($angka) - 3;
        $angka = substr($angka, 0, $s);
        $rp = strlen($angka);
    }
    $fnumber = $angka . $rupiah;
    return $fnumber;
}



function fullescape($in)
{
  $out = '';
  for ($i=0;$i<strlen($in);$i++)
  {
    $hex = dechex(ord($in[$i]));
    if ($hex=='')
       $out = $out.urlencode($in[$i]);
    else
       $out = $out .'%'.((strlen($hex)==1) ? ('0'.strtoupper($hex)):(strtoupper($hex)));
  }
  $out = str_replace('+','%20',$out);
  $out = str_replace('_','%5F',$out);
  $out = str_replace('.','%2E',$out);
  $out = str_replace('-','%2D',$out);
  return $out;
 }
	
/*	
function sendHTMLemail($HTML,$from,$to,$cc, $bcc, $subject)
{
	$headers="From: HRD As Syifa <$from>\r\n";  
	$headers.="cc: $cc\r\n";  
	$headers.="bcc: $bcc\r\n";  
       $headers.="MIME-Version: 1.0\r\n"; 
	$headers.="Content-Type: text/html; charset=ISO-8859-1\r\n";

    if (mail($to,$subject,$HTML,$headers)) 
{

  $_SESSION['msg']="Details successfully sent!";
} 
else 
{
  $_SESSION['msg']="Sending Failed! Please try again later.";
}
}
*/



  $periode=$_GET["periode"];  
  //$periode="201409";  
$id_pegawai  = "";   
if (isset($_REQUEST["id_pegawai"]))    
  $id_pegawai=$_REQUEST["id_pegawai"];    
  
  
  $tanggal_ini = date('d')." ".getBulanSingkat(date('m'))." ".date('Y');

  $periode_tahun =GetValue("dual","substr('$periode',1,4)","1=1");   
$kinerja_tahunan = GetValue("gaji_kinerja_tahunan","jumlah","periode='$periode_tahun' and id_pegawai='$id_pegawai'");
$kinerja_bulanan = GetValue("kinerja_data_pegawai","kinerja","id_pegawai='$id_pegawai' and periode='$periode'");
  
  $nama_periode = GetValue("master_periode","nama_periode","periode = '$periode'");

if ($id_pegawai == "")
{
$sql2 ="select concat(trim(email),'@alshifacharity.com') email, id_pegawai, nama_pegawai, no_telp from pegawai_master where length(email) > 2";
}
else
{
$sql2 ="select concat(trim(email),'@alshifacharity.com') email, id_pegawai, nama_pegawai, no_telp from pegawai_master where id_pegawai = '$id_pegawai'";
}


$result2 =mysqli_query($koneksi,$sql2);    
while ($row2 = @mysqli_fetch_array($result2))    
{
  $id_pegawai = $row2[id_pegawai];
  $email = $row2[email];

$periode_e = encryptIt( $periode );
$id_pegawai_e = encryptIt( $id_pegawai );

$periode_e = fullescape( $periode_e );
$id_pegawai_e = fullescape( $id_pegawai_e );
  
$sql ="select * from gaji_data_pegawai where periode = '$periode' and id_pegawai='$id_pegawai'";    
$result =mysqli_query($koneksi,$sql);    


while ($row = @mysqli_fetch_array($result))    
{    

	$id_potongan=GetValue("pegawai_master","id_potongan","id_pegawai='$row[id_pegawai]'");
$statuskepegawaian = $row[status_kepegawaian1];

if ($statuskepegawaian == 'HONORER/ KONTRAK')
{
$label = "Jumlah Jam Mengajar / Bulan";
//$jumlah_tatap_muka = GetValue("gaji_data_honorer","jumlah_tatap_muka","periode='$periode' and id_pegawai='$row[id_pegawai]'");
}
else
{
$label = "Jam Tatap Muka Per Pekan";
//$jumlah_tatap_muka = GetValue("pegawai_master","jumlah_tm_perpekan","id_pegawai='$row[id_pegawai]'");
}
$jumlah_tatap_muka = $row[jam_tatap_muka];
$jam_mengajar_bulan = $row[jam_mengajar_bulan];



	$jumlah_kamar = GetValue("pegawai_master","jumlah_kamar","id_pegawai='$row[id_pegawai]'");
$nama = $row[nama_pegawai];
$bidang = $row[bidang];
$unit = $row[unit];
$jabatanstruktural = $row[jabatan_struktur];
$fungsional1 = $row[fungsional_1];
$fungsional2 = $row[fungsional_2];
$statusmarital = $row[status_kawin];
$jumlahistri = $row[istri];
$jumlahanak = $row[anak];
$pendidikanterakhir = $row[pddkn_akhir];
$golonganruang = $row[gol_norml];
$tmt = $row[tmt];
$statuscutiaktif = $row[cuti_tidak];
$jumlahpiket = $row[jml_piket];
$jmllemburharibiasa = $row[lmbr_biasa];
$jmllemburhariahad = $row[lmbr_ahad];
$jmllemburhariliburnas = $row[lmbr_nas_ak];
$jmlinvalterencana = $row[inval_ttrncn];
$jmlinvaltidakterencana = $row[invl_drncn];
$statusrumah = $row[rumdin];
$jmlanaksekolahdiassyifa = $row[anak_sma_di_asy] + $row[anak_smp_di_asy];
$honor = $row[honor];
$gajipokok = $row[gapok_jke];

$tunjanganistri = $row[tunj_istri];
$tunjangananak = $row[tunj_anak];
$kafalahtarbawi = $row[kafalah_tarbawi];
$tunjangankinerjatahunan = $row[kinerja_thunn];
$tunj_loyalitas = $row[tunj_loyalitas];
$tunjangantetap = $tunjanganistri+$tunjangananak+$kafalahtarbawi+$tunjangankinerjatahunan+$tunj_loyalitas;

$tunjanganstruktural = $row[strk];
$tunjanganfungsional1 = $row[fung1];
$tunjanganfungsional2 = $row[fung2];
$tunjanganpensiun = $row[pensiun];
$piket = $row[piket];
$lembur = $row[lmbur];
$kjminval = $row[kjm_invl];
$tunjpenyesuaianpenyetaraan = $row[pysuain_pytran];
$tunjangankinerjabulanan = $row[kinerja_bulnn];
$jasaklinik_radio=$row[jasa_klinik];
$tunjangan_mengajar=$row[tunjangan_mengajar];
$tunjangantidaktetap = $tunjanganstruktural
						+$tunjanganfungsional1
						+$tunjanganfungsional2
						+$tunjanganpensiun
						+$piket
						+$lembur
						+$kjminval
						+$tunjpenyesuaianpenyetaraan
						+$jasaklinik_radio
						+$uang_makan
						+$tunjangan_mengajar
						+$tunjangankinerjabulanan;



$bpjsketenagakerjaan = $row[bpjs_ktng];
$bpjskesehatan = $row[bpjs_kshtn];
$pensiun = $row[pnsiun];
$perumahan = $row[prumhn];
$makan = $row[mkn];
$pendidikananak = $row[pddk_ank];
$innatura_klinik = $row[innatura_klinik];

$tunjanganinnatura = $innatura_klinik+$bpjsketenagakerjaan+$bpjskesehatan+$pensiun+$perumahan+$makan+$pendidikananak;

$totalpendapatanpenghasilan = $row[pendapatan];

$zisassyifapeduli = $row[potongan_zis];
$simpananwajibkoperasi = $row[potongan_tab_wjb_peg];
$tabunganwajibpegawai = $row[potongan_simpnn_wjb_kopkr];
$pensiun = $row[potongan_pensiun];
$iuranbpjsketenagakerjaan = $row[potongan_iuran_bpjs_ktng];
$iuranbpjskesehatan = $row[potongan_iuran_bpjs_kshtn];
$ketidakhadiran = $row[khdrn];
$penyesuaian_gaji = $row[penyesuaian_gaji];
$kasbon = GetValue("keuangan_bpp.data_potongan","ifnull(sum(kasbon),0)","periode='$periode' and nip='$id_potongan'");

$cicilanpinjaman = GetValue("keuangan_bpp.data_potongan","ifnull(sum(pinjaman_potongan+pinjaman_koperasi),0)","periode='$periode' and nip='$id_potongan'");

	$Sisa_Pinjaman= GetValue("keuangan_bpp.data_potongan","ifnull(sum(pinjaman_saldo+pinjaman_koperasi_saldo),0)","periode='$periode' and nip='$id_potongan'");


$iuransampahair = GetValue("keuangan_bpp.data_potongan","ifnull(sum(potongan_khusus),0)","periode='$periode' and nip='$id_potongan'");

$lainlain = $row[iuran_smph_air];

$potonganpotongan = $zisassyifapeduli 
                    +$simpananwajibkoperasi 
                    +$tabunganwajibpegawai 
                    +$pensiun
                    +$iuranbpjsketenagakerjaan 
                    +$iuranbpjskesehatan 
                    +$ketidakhadiran 
                    +$kasbon 
                    +$cicilanpinjaman 
                    +$iuransampahair 
                    +$lainlain ;
					
$jumlahbinaanpegawai = $row[jumlah_group_binaan_peg];
$jumlahbinaanmurid = $row[jumlah_group_binaan_mrd];

$takehomepay = $totalpendapatanpenghasilan - $tunjanganinnatura - $potonganpotongan;
$persen = GetValue("master_jenis_pegawai","sum(nilai)","jenis_pegawai='$statuskepegawaian'");

$minus_thr =$piket+$lembur+$kjminval+$jasaklinik_radio;
$bruto_thr = $totalpendapatanpenghasilan-$tunjanganinnatura-$minus_thr;

$persen_thr = GetValue("dual","get_persen_hrd('$row[status_kepegawaian1]','$lama_tahun_kerja','$lama_bulan_kerja')","1=1"); 
$thr = round(($persen_thr /100) * $bruto_thr);

if ($periode == "201606")
{
$thr = $thr;
}
else
{
$thr = 0;
}
$kehadiran_membina = GetValue("pegawai_halaqoh_kehadiran","ifnull(sum(kehadiran),0)","periode='$periode' and id_pegawai='$id_pegawai'");

$HTML="<HTML>
<TITLE>STRUK GAJI PERIODE ".$periode."</TITLE>
<BODY TEXT='#000000'>
<TABLE FRAME=VOID CELLSPACING=0 COLS=5 RULES=NONE BORDER=0>
	<COLGROUP><COL WIDTH=40><COL WIDTH=217><COL WIDTH=250><COL WIDTH=36><COL WIDTH=127></COLGROUP>
	<TBODY>
	<TR>
			<TD COLSPAN=5 >
			Assalamu'alaikum,<br><br>
			Bpk/Ibu ".$row[nama_pegawai]." yang kami hormati dan dirahmati Allah SWT, berikut ini disampaikan rincian gaji periode ".$nama_periode.". Jika ada yang tidak sesuai, silahkan menghubungi HRD Yayasan As Syifa<br><br>
			
			<hr>
			</TD>
			</TR>
		<TR>
			<TD COLSPAN=5>
			
<table width=600 align=center>
<tr><td align=center colspan=3>RINCIAN GAJI</td></tr>
<tr><td align=center colspan=3>".$row[nama_pegawai]." (".$row[kelamin].")</td></tr>
<tr><td align=center colspan=3>".$nama_periode."</td></tr>

<tr><td colspan=3></td></tr>
</table>
<br>
<table cellpadding='0' border=1 width=600 align=center>
<tr><td bgcolor=yellow colspan=3>RINCIAN IDENTITAS & DATA</td></tr>
<tr><td width=2%>No.</td><td width='*'>Komponen</td><td width='29%'>Keterangan</td></tr>
<tr><td>1</td><td >Bidang</td><td>".$bidang."</td></tr>
<tr><td>2</td><td >Unit</td><td>".$unit."</td></tr>
<tr><td>3</td><td >Jabatan Struktural</td><td>".$jabatanstruktural."</td></tr>
<tr><td>4</td><td >Fungsional 1</td><td>".$fungsional1."</td></tr>
<tr><td>5</td><td >Fungsional 2</td><td>".$fungsional2."</td></tr>
<tr><td>6</td><td >Status Marital</td><td>".$statusmarital."</td></tr>
<tr><td>7</td><td >Jumlah Istri / Suami</td><td>".$jumlahistri."</td></tr>
<tr><td>8</td><td >Jumlah Anak</td><td>".$jumlahanak."</td></tr>
<tr><td>9</td><td >Jumlah Group Binaan Pegawai / Murid = Hdr Membina</td><td>".$jumlahbinaanpegawai." / ".$jumlahbinaanmurid . " = ". $kehadiran_membina."</td></tr>
<tr><td>10</td><td >Pendidikan Terakhir</td><td>".$pendidikanterakhir."</td></tr>
<tr><td>11</td><td >Golongan Ruang</td><td>".$golonganruang."</td></tr>
<tr><td>12</td><td >TMT</td><td>".$tmt."</td></tr>
<tr><td>13</td><td >Status Kepegawaian</td><td>".$statuskepegawaian."</td></tr>
<tr><td>14</td><td >Status Cuti/ Aktif</td><td>".$statuscutiaktif."</td></tr>
<tr><td>15</td><td >Jumlah Piket</td><td>".$jumlahpiket."</td></tr>
<tr><td>16</td><td >Jml Lembur Hari Biasa</td><td>".$jmllemburharibiasa."</td></tr>
<tr><td>17</td><td >Jml Lembur Hari Ahad</td><td>".$jmllemburhariahad."</td></tr>
<tr><td>18</td><td >Jml Lembur Hari Libur Nas</td><td>".$jmllemburhariliburnas."</td></tr>
<tr><td>19</td><td >Jml Inval Terencana</td><td>".$jmlinvalterencana."</td></tr>
<tr><td>20</td><td >Jml Inval Tidak Terencana</td><td>".$jmlinvaltidakterencana."</td></tr>
<tr><td>21</td><td >Status Rumah</td><td>".$statusrumah."</td></tr>
<tr><td>22</td><td >Jml Anak sekolah di SMP/SMA Assyifa</td><td>".$jmlanaksekolahdiassyifa."</td></tr>
<tr><td>23</td><td >Jumlah Kamar</td><td>".$jumlah_kamar."</td></tr>
<tr><td>24</td><td >Jam Mengajar Per Pekan</td><td>".$jumlah_tatap_muka."</td></tr>
<tr><td>25</td><td >Jam Tatap Muka Per Bulan</td><td>".$jam_mengajar_bulan."</td></tr>
<tr><td>26</td><td >Nilai Kinerja Tahunan</td><td>".$kinerja_tahunan." %</td></tr>
<tr><td>27</td><td >Nilai Kinerja Bulanan</td><td>".$kinerja_bulanan." %</td></tr>

</table>
<br>
<table cellpadding='0' border=1 width=600 align=center>
<tr><td bgcolor=yellow colspan=4>RINCIAN GAJI</td></tr>
<tr><td width='2%'>No.</td><td width='*'>Komponen</td><td colspan=2 align=center width='40%'>Nominal</td></tr>
<tr><td>1</td><td >Honor</td><td width='20%'></td><td width='20%'align=right>".fnumber($honor)."&nbsp;&nbsp;</td></tr>
<tr><td>2</td><td >Gaji Pokok</td><td width='20%'></td><td align=right>".fnumber($gajipokok)."&nbsp;&nbsp;</td></tr>
<tr><td>3</td><td >Tunjangan Tetap</td><td width='20%'></td><td align=right>".fnumber($tunjangantetap)."&nbsp;&nbsp;</td></tr>
<tr><td></td><td >a.Tunjangan Istri</td><td align=right>".fnumber($tunjanganistri)."&nbsp;&nbsp;</td></tr>
<tr><td></td><td >b.Tunjangan Anak (Maksimal 3)</td><td align=right>".fnumber($tunjangananak)."&nbsp;&nbsp;</td></tr>
<tr><td></td><td >c.Kafalah Tarbawi</td><td align=right>".fnumber($kafalahtarbawi)."&nbsp;&nbsp;</td></tr>
<tr><td></td><td >d.Tunjangan Kinerja Tahunan</td><td align=right>".fnumber($tunjangankinerjatahunan)."&nbsp;&nbsp;</td></tr>
<tr><td></td><td >e.Tunjangan Loyalitas</td><td align=right>".fnumber($tunj_loyalitas)."&nbsp;&nbsp;</td></tr>
<tr><td>4</td><td >Tunjangan Tidak Tetap</td><td width='20%'></td><td align=right>".fnumber($tunjangantidaktetap)."&nbsp;&nbsp;</td></tr>
<tr><td></td><td >a.TunjanganStruktural</td><td align=right>".fnumber($tunjanganstruktural)."&nbsp;&nbsp;</td></tr>
<tr><td></td><td >b.Tunjangan Fungsional 1</td><td align=right>".fnumber($tunjanganfungsional1)."&nbsp;&nbsp;</td></tr>
<tr><td></td><td >c.Tunjangan Fungsional 2</td><td align=right>".fnumber($tunjanganfungsional2)."&nbsp;&nbsp;</td></tr>
<tr><td></td><td >d.Tunjangan Mengajar / Tatap Muka Bulanan</td><td align=right>".fnumber($tunjangan_mengajar)."&nbsp;&nbsp;</td></tr>
<tr><td></td><td >e.Piket</td><td align=right>".fnumber($piket)."&nbsp;&nbsp;</td></tr>
<tr><td></td><td >f.Lembur</td><td align=right>".fnumber($lembur)."&nbsp;&nbsp;</td></tr>
<tr><td></td><td >g.KJM/ Inval</td><td align=right>".fnumber($kjminval)."&nbsp;&nbsp;</td></tr>
<tr><td></td><td >h.Tunj. Penyesuaian/ Penyetaraan</td><td align=right>".fnumber($tunjpenyesuaianpenyetaraan)."&nbsp;&nbsp;</td></tr>
<tr><td></td><td >i.Tunjangan Kinerja Bulanan</td><td align=right>".fnumber($tunjangankinerjabulanan)."&nbsp;&nbsp;</td></tr>

<tr><td></td><td >j.Jasa Klinik / Radio </td><td align=right>".fnumber($jasaklinik_radio)."&nbsp;&nbsp;</td></tr>

<tr><td></td><td >k.Uang Makan </td><td align=right>".fnumber($uang_makan)."&nbsp;&nbsp;</td></tr>
<tr><td></td><td >l.Bonus Pegawai Investasi </td><td align=right>".fnumber($bonus_investasi)."&nbsp;&nbsp;</td></tr>
<tr><td></td><td >TOTAL BRUTO (".$persen." %)</td><td width='20%'></td><td align=right>".fnumber($totalpendapatanpenghasilan-$tunjanganinnatura)."&nbsp;&nbsp;</td></tr>
<!--
<tr><td></td><td >TOTAL BRUTO THR </td><td width='20%'></td><td align=right>".fnumber($bruto_thr)."&nbsp;&nbsp;</td></tr> 
<tr><td></td><td >THR (".$persen." %)</td><td width='20%'></td><td align=right>".fnumber($thr)."&nbsp;&nbsp;</td></tr>-->

<tr><td>5</td><td >Tunjangan Innatura</td><td width='20%'></td><td align=right>".fnumber($tunjanganinnatura)."&nbsp;&nbsp;</td></tr>

<tr><td></td><td >a.BPJS Ketenagakerjaan</td><td align=right>".fnumber($bpjsketenagakerjaan)."&nbsp;&nbsp;</td></tr>
<tr><td></td><td >b.BPJS Kesehatan</td><td align=right>".fnumber($bpjskesehatan)."&nbsp;&nbsp;</td></tr>
<tr><td></td><td >c.Pensiun</td><td align=right>".fnumber($pensiun)."&nbsp;&nbsp;</td></tr>
<tr><td></td><td >d.Perumahan</td><td align=right>".fnumber($perumahan)."&nbsp;&nbsp;</td></tr>
<tr><td></td><td >e.Makan</td><td align=right>".fnumber($makan)."&nbsp;&nbsp;</td></tr>
<tr><td></td><td >f.Pendidikan Anak</td><td align=right>".fnumber($pendidikananak)."&nbsp;&nbsp;</td></tr>
<tr><td></td><td >g.Tunjangan Klinik</td><td align=right>".fnumber($innatura_klinik)."&nbsp;&nbsp;</td></tr>
<tr><td>6</td><td >TOTAL PENDAPATAN/ PENGHASILAN</td><td width='20%'></td><td align=right>".fnumber($totalpendapatanpenghasilan)."&nbsp;&nbsp;</td></tr>
<tr><td>7</td><td >Potongan-Potongan</td><td width='20%'></td><td align=right>".fnumber($potonganpotongan)."&nbsp;&nbsp;</td></tr>
<tr><td></td><td >a.ZIS Assyifa Peduli</td><td align=right>".fnumber($zisassyifapeduli)."&nbsp;&nbsp;</td></tr>
<tr><td></td><td >b.Simpanan Wajib Koperasi</td><td align=right>".fnumber($simpananwajibkoperasi)."&nbsp;&nbsp;</td></tr>
<tr><td></td><td >c.Tabungan Wajib Pegawai (3%)</td><td align=right>".fnumber($tabunganwajibpegawai)."&nbsp;&nbsp;</td></tr>
<tr><td></td><td >d.Pensiun</td><td align=right>".fnumber($pensiun)."&nbsp;&nbsp;</td></tr>
<tr><td></td><td >e.Iuran BPJS Ketenagakerjaan </td><td align=right>".fnumber($iuranbpjsketenagakerjaan)."&nbsp;&nbsp;</td></tr>
<tr><td></td><td >f.Iuran BPJS Kesehatan </td><td align=right>".fnumber($iuranbpjskesehatan)."&nbsp;&nbsp;</td></tr>
<tr><td></td><td >g.Ketidakhadiran</td><td align=right>".fnumber($ketidakhadiran)."&nbsp;&nbsp;</td></tr>
<tr><td></td><td >h.Kasbon</td><td align=right>".fnumber($kasbon)."&nbsp;&nbsp;</td></tr>
<tr><td></td><td >i.Cicilan Pinjaman [Rp ".fnumber($Sisa_Pinjaman)."]</td><td align=right>".fnumber($cicilanpinjaman)."&nbsp;&nbsp;</td></tr>
<tr><td></td><td >j.Iuran Sampah & Air</td><td align=right>".fnumber($iuransampahair)."&nbsp;&nbsp;</td></tr>
<tr><td></td><td >k.Lain-Lain</td><td align=right>".fnumber($lainlain)."&nbsp;&nbsp;</td></tr>
<tr><td>8</td><td >GAJI BERSIH</td><td ></td><td align=right>".fnumber($takehomepay)."&nbsp;&nbsp;</td></tr>
<tr><td>9</td><td >LEBIH / KURANG GAJI</td><td ></td><td align=right>".fnumber($penyesuaian_gaji)."&nbsp;&nbsp;</td></tr>
<tr><td>10</td><td >TAKE HOME PAY</td><td ></td><td align=right>".fnumber($penyesuaian_gaji+$takehomepay)."&nbsp;&nbsp;</td></tr>
<!--<tr><td>11</td><td >THP GAJI + THR</td><td ></td><td align=right>".fnumber($penyesuaian_gaji+$takehomepay+$thr)."&nbsp;&nbsp;</td></tr>-->
</table>
			
			</TD>
		</TR>	
<tr>
	<td colspan=5 height=30></td>
</tr><tr>
	<td colspan=5 >
	<!--
			Untuk Cetak Struk, silahkan Bapak/Ibu download <a href='http://keuangan.assyifa/hrd/php/data_gaji_slip_email.php?periode=".$periode_e."&id_pegawai=".$id_pegawai_e."'>di sini.</a><br><br>-->
			Salam<br><br>
			HRD<br><br><br>
</td></tr>
		</TBODY>
</TABLE>

</BODY>

</HTML>
";

$from='hrd@alshifacharity.com';
$subject=$nama.'#Rincian Gaji Periode '.$periode;
$bcc= 'jupriyanto@alshifacharity.com, kamsi@alshifacharity.com, agusnurpurwanto@alshifacharity.com';
$to= $email;

	$headers="From: HRD As Syifa <$from>\r\n";  
	$headers.="cc: $cc\r\n";  
	$headers.="bcc: $bcc\r\n";  
       $headers.="MIME-Version: 1.0\r\n"; 
	$headers.="Content-Type: text/html; charset=ISO-8859-1\r\n";

$pesan_ok = "Ykh ".$nama.", Struk Gaji Periode ".$periode." sudah di kirim ke email, Terimakasih, HRD As Syifa ";
$username = $row2[no_telp];

  $subject = base64_encode($subject);
  $message  = base64_encode($HTML);
  $headers  = base64_encode($headers);
  $recipient  = base64_encode($to);
  $sql3 ="insert into tb_email_sms(periode, id_pegawai, username, pesan, recipient, subject, message, headers) values ('$periode','$row[id_pegawai]','$username', '$pesan_ok','$recipient', '$subject', '$message', '$headers')";
  mysqli_query($koneksi,$sql3);

//echo $sql3;

}
}
echo "Terimakasih, Email Rincian Gaji Telah Terkirim";
?>
