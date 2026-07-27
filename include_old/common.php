<?
$UPLOAD_DIR = "c:\\xampp\\htdocs\\alfakeu\\upload\\";
$BASE_ADDR  = "http://localhost/alfakeu/";
$bulan = array(1=>'Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agust','Sep','Okt','Nov','Des');

function StringIsSelected($value, $comparer) {
	if ($value == $comparer) 
		return "selected";
	else
		return "";
}

function IntIsSelected($value, $comparer) {
	$a = (int)$value;
	$b = (int)$comparer;
	
	if ($a == $b) 
		return "selected";
	else
		return "";
}

function StringIsChecked($value, $comparer) {
	if ($value == $comparer) 
		return "checked";
	else
		return "";
}

function IntIsChecked($value, $comparer) {
	if ($value == $comparer) 
		return "checked";
	else
		return "";
}

function RandStr($length) {
	$charset = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
	$s = "";
	while(strlen($s) < $length) 
		$s .= substr($charset, rand(0, 61), 1);
	return $s;		
}

function NamaBulan($bln) {
	if ($bln == 1)
		return "Januari";
	elseif ($bln == 2)
		return "Februari";		
	elseif ($bln == 3)
		return "Maret";		
	elseif ($bln == 4)
		return "April";		
	elseif ($bln == 5)
		return "Mei";
	elseif ($bln == 6)
		return "Juni";		
	elseif ($bln == 7)
		return "Juli";
	elseif ($bln == 8)
		return "Agustus";		
	elseif ($bln == 9)
		return "September";
	elseif ($bln == 10)
		return "Oktober";		
	elseif ($bln == 11)
		return "Nopember";
	elseif ($bln == 12)
		return "Desember";		
}

function rpad($string, $padchar, $length) {
	$result = trim($string);
	if (strlen($result) < $length) {
		$nzero = $length - strlen($result);
		$zero = "";
		for($i = 0; $i < $nzero; $i++)
			$zero .= "0";
		$result = $zero . $result;
	}
	return $result;
}

function MySqlDateFormat($date) {
	list($d, $m, $y) = split('[/.-]', $date); 
	return "$y-$m-$d";
}

function RegularDateFormat($mysqldate) {
	list($y, $m, $d) = split('[/.-]', $mysqldate); 
	return "$d-$m-$y";
}

function LongDateFormat($mysqldate) {
	list($y, $m, $d) = split('[/.-]', $mysqldate); 
	return "$d ". NamaBulan($m) ." $y";
}

	
function change_urut($a, $b, $c) {	
	$s = "";
	if ($a == $b) {
		if ($c == "ASC") 
			$s = "<img src ='images/ico/descending copy.gif'>";
		else 
			$s = "<img src ='images/ico/ascending copy.gif'>";
	} 	
	return $s;
}

function change_urut_new($a, $b, $c) {	
	$s = "";
	if ($a == $b) {
		if ($c == "ASC") 
			$s = "<img src ='../images/ico/descending copy.gif'>";
		else 
			$s = "<img src ='../images/ico/ascending copy.gif'>";
	} 	
	return $s;
}


function JmlHari($bln,$th) {
	if ($bln == 4 || $bln == 6|| $bln == 9 || $bln == 11) 
		$n = 30;
	else if ($bln == 2 && $th % 4 <> 0)
		$n = 28;
	else if ($bln == 2 && $th % 4 == 0)
		$n = 29;
	else 
		$n = 31;
	return $n;
}	

function encryptItHRD( $q ) {
    $cryptKey  = 'qJB0rGtIn5UB1xG03efyCp';
    $qEncoded      = base64_encode( mcrypt_encrypt( MCRYPT_RIJNDAEL_256, md5( $cryptKey ), $q, MCRYPT_MODE_CBC, md5( md5( $cryptKey ) ) ) );
    return( $qEncoded );
}

function decryptItHRD( $q ) {
    $cryptKey  = 'qJB0rGtIn5UB1xG03efyCp';
    $qDecoded      = rtrim( mcrypt_decrypt( MCRYPT_RIJNDAEL_256, md5( $cryptKey ), base64_decode( $q ), MCRYPT_MODE_CBC, md5( md5( $cryptKey ) ) ), "\0");
    return( $qDecoded );
}

function romawi($number) {
    $map = array('M' => 1000, 'CM' => 900, 'D' => 500, 'CD' => 400, 'C' => 100, 'XC' => 90, 'L' => 50, 'XL' => 40, 'X' => 10, 'IX' => 9, 'V' => 5, 'IV' => 4, 'I' => 1);
    $returnValue = '';
    while ($number > 0) {
        foreach ($map as $roman => $int) {
            if($number >= $int) {
                $number -= $int;
                $returnValue .= $roman;
                break;
            }
        }
    }
    return $returnValue;
}

function no($n){
	if(strlen($n)<2)$n="0$n";
	return $n;
}

	function getBulanSingkatCommon($pBln)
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


function get_tanggal_text($p_tanggal)	
{
	$tahun = substr($p_tanggal, 0, 4);
	$bulan= substr($p_tanggal, 5, 2);
	$tanggal= substr($p_tanggal, 8, 2);
	$bulan_string = getBulanSingkatCommon($bulan);
	
	return $tanggal." ".$bulan_string." ".$tahun;
	
}


?>