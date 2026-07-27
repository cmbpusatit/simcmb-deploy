<?php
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

function getColorSLA($value){

	$clr = "";
	$clr_txt = "black";
	if (($value < '99.90')) {
		$clr = '#FDDA0D';
		$clr_txt = "black";
	}

	if (($value < '99.70')) {
		// $clr = '#FDDA0D';
		$clr = '#FFC0CB';
		$clr_txt = "black";
	}

	if (($value < '99.50')) {
		// $clr = '#FFC0CB';
		$clr = '#753636';
		$clr_txt = 'white';
	}

	if (($value < '99.00')) {
		$clr = '#ff6666';
		$clr_txt = "black";
	}

	if (($value == '0.00')) {
		$clr = '#ff6666';
		$clr_txt = "black";
	}

	$ret = array(
		'clr' => $clr,
		'clr_txt' => $clr_txt
	);

	return $ret;
}

function getTren($lastVal, $prevVal){

	if($lastVal < $prevVal){
		$tren = '<svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M12 22L12 2M12 22L20 14M12 22L4 14" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
</svg>';
		$bgcolor_tren ="#ff6666";
	}elseif ($lastVal > $prevVal){
		$tren = '<svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M12 2L12 22M12 2L4 10M12 2L20 10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
</svg>';
		$bgcolor_tren = "lime";
	}else{
		$tren = '<svg class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
<line x1="5" y1="10" x2="19" y2="10" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
<line x1="5" y1="14" x2="19" y2="14" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
</svg>';
		$bgcolor_tren = "#FDDA0D";
	}

	$ret= array($tren, $bgcolor_tren);

	return $ret;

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
	list($d, $m, $y) = explode('/', $date); 
	return "$y-$m-$d";
}

function RegularDateFormat($mysqldate) {
	list($y, $m, $d) = explode('-', $mysqldate); 
	return "$d-$m-$y";
}

function LongDateFormat($mysqldate) {
	list($y, $m, $d) = explode('-', $mysqldate); 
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
?>