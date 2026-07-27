<?
    // if (preg_match('/db_functions.php/i',$PHP_SELF)) {
        // header("location: ../index.php");
        // exit();
	// }
	
	$mysqlconnection=null;

	//Buka koneksi ke Database
    function OpenDb() {
        global $db_host, $db_user, $db_pass, $db_name, $koneksi;
	
		if (!$koneksi){
			$msg = "<center><div style='background-color:#CCCCCC; border:2px solid #999999'<span style='font-family: Arial;font-weight: bold;color: #FF0000;'>Tidak dapat terhubung dengan server database, silakan hubungi Administrator.</span><br /><span style='font-family: Arial;font-weight: bold;color: #666666;'>Halaman  akan kami kembalikan ke halaman sebelumnya.</span</div></center>";
			?>
			<script language='javascript'>
				document.write("<?=$msg?>");
				function Back(){
					document.location.href="index.php";
				}
				setTimeout("Back()",5000);
			</script>
			<?
			exit;
		} else {
			$select = @mysqli_select_db($koneksi,$db_name) or trigger_error("Can not open the database", E_USER_ERROR);
			return $koneksi;
		}
	}	

    function OpenDb_HRD() {
        global $db_host_hrd, $db_user_hrd, $db_pass_hrd, $db_name_hrd, $mysqlconnection_hrd;
		
        $mysqlconnection_hrd = @mysql_connect($db_host_hrd, $db_user_hrd, $db_pass_hrd);
		if (!$mysqlconnection_hrd){
			$msg = "<center><div style='background-color:#CCCCCC; border:2px solid #999999'<span style='font-family: Arial;font-weight: bold;color: #FF0000;'>Tidak dapat terhubung dengan server database, silakan hubungi Administrator.</span><br /><span style='font-family: Arial;font-weight: bold;color: #666666;'>Halaman  akan kami kembalikan ke halaman sebelumnya.</span</div></center>";
			?>
			<script language='javascript'>
				document.write("<?=$msg?>");
				function Back(){
					document.location.href="index.php";
				}
				setTimeout("Back()",5000);
			</script>
			<?
			exit;
		} else {
			$select = @mysql_select_db($db_name_hrd, $mysqlconnection_hrd) or trigger_error("Can not open the database", E_USER_ERROR);
			return $mysqlconnection_hrd;
		}
	}	

	
	function OpenDbi() {
        global $db_host, $db_user, $db_pass, $db_name, $conni;

        $conni = @mysqli_connect($db_host, $db_user, $db_pass) or trigger_error("Can not connect to database server", E_USER_ERROR);
        $select = @mysqli_select_db($conni, $db_name) or trigger_error("Can not open the database", E_USER_ERROR);
		
		return $conni;
    }

		
	 //Buat query
    function QueryDbi($sql) {
        $result = mysqli_query($sql) or trigger_error("Failed to execute sql query: $sql", E_USER_ERROR);
        return $result;
    }

	

    //Tutup koneksi
    function CloseDb() {
        global $koneksi;
		@mysql_close($koneksi);
    }

    function CloseDb_HRD() {
        global $mysqlconnection_hrd;
		@mysql_close($mysqlconnection_hrd);
    }


    //Buat query
    function QueryDb($sql) {
		global $koneksi;
		$result = mysqli_query($koneksi, $sql) or trigger_error("<br>&nbsp;&nbsp;Failed to execute sql query: <br>&nbsp;&nbsp;$sql", E_USER_ERROR);
		return $result;
    }

    function QueryDb2($sql) {
		global $mysqlconnection;
		$result2 = mysqli_query($mysqlconnection,$sql) or trigger_error("<br>&nbsp;&nbsp;Failed to execute sql query: <br>&nbsp;&nbsp;$sql", E_USER_ERROR);
		return $result2;
    }

	
    function QueryDbTrans($sql, &$success) {
		global $mysqlconnection;
		
        $result = @mysql_query($sql, $mysqlconnection);
		$success = ($result && 1); //&& (mysql_affected_rows($mysqlconnection) > 0));
		//$success = ($result && (mysql_affected_rows($mysqlconnection) > 0));
		
        return $result;
    }
	
	function BeginTrans() {
		global $mysqlconnection;
		
		@mysql_query("SET AUTOCOMMIT=0", $mysqlconnection);
		@mysql_query("BEGIN", $mysqlconnection);
	}
	
	function CommitTrans() {
		global $mysqlconnection;
		
		@mysql_query("COMMIT", $mysqlconnection);
		@mysql_query("SET AUTOCOMMIT=1", $mysqlconnection);
	}
	
	function RollbackTrans() {
		global $mysqlconnection;
		
		@mysql_query("ROLLBACK", $mysqlconnection);
		@mysql_query("SET AUTOCOMMIT=1", $mysqlconnection);
	}
	
	function GetValue($tabel,$field,$cond)
{
    $sql=mysqli_query("select $field from $tabel where $cond ");
    while ($row=mysqli_fetch_array($sql))
    {
        $res=$row[$field];
        return $res;
      }
}

	Function GetValueC($tablename, $column, $where) {
		$sql = "SELECT $column FROM $tablename WHERE $where";
		$result_get_value = mysql_query($sql);
		$row_get_value = mysql_fetch_row($result_get_value);
		$cValue = $row_get_value[0];
		if ($cValue == null )
			$cValue = "-";
		return $cValue;
	}

	Function GetValueN($tablename, $column, $where) {
		$sql = "SELECT $column FROM $tablename WHERE $where";
		$result_get_value = QueryDb($sql);
		$row_get_value = mysqli_fetch_row($result_get_value);
		$cValue = $row_get_value[0];
		if ($cValue == null )
			$cValue = "0";
		return $cValue;
	}

	
	Function GetValueNeraca($bidang, $unit, $tgl_awal, $tgl_akhir,$kode_akun) {
		$sql9 = "select SUM(b.debet - b.kredit) from bendahara.transaksi a, bendahara.jurnal b
				where a.no_resi=b.no_resi
				and a.bidang='$bidang' and a.unit='$unit'
				and a.tgl_bukti between '$tgl_awal' and '$tgl_akhir'
				and b.kode_akun='$kode_akun'";
		$result_get_value = QueryDb2($sql9);
		$row_get_value = mysql_fetch_row($result_get_value);
		$cValue = $row_get_value[0];
		if ($cValue == null )
			$cValue = "0";
		return $cValue;
	}
	
	
	Function GetValueN_angka($tablename, $column, $where, $angka) {
		$sql = "SELECT $column FROM $tablename WHERE $where";
		$result_get_value = QueryDb($sql);
		$row_get_value = mysql_fetch_row($result_get_value);
		$cValue = $row_get_value[0];
		if ($cValue == null )
			$cValue = $angka;
		return $cValue;
	}


	function rupiah($angka)
		{
		$rupiah="";
		$rp=strlen($angka);
		while ($rp>3)
		{
		$rupiah = ".". substr($angka,-3). $rupiah;
		$s=strlen($angka) - 3;
		$angka=substr($angka,0,$s);
		$rp=strlen($angka);
		}
		$rupiah = "Rp." . $angka . $rupiah . ",-";
		return $rupiah;
		}
	
	function fnumber($angka)
		{
		$rupiah="";
		$rp=strlen($angka);
		while ($rp>3)
		{
		$rupiah = ".". substr($angka,-3). $rupiah;
		$s=strlen($angka) - 3;
		$angka=substr($angka,0,$s);
		$rp=strlen($angka);
		}
		$fnumber = $angka . $rupiah ;
		return $fnumber;
		}

	function fdec($angka)
		{
		if ((int)$angka >= 1000)
		{
		$all = strlen($angka);
		$titik = strpos($angka, ".");
		$cek = $all- $titik;

		if ($cek > 3) 
		$cek = 0;

		switch ((int)$cek)
		{
		case 0:
			$deci = ".00";
			break;
		case 1:
			$deci = ".00";
			break;
		case 2:
			$deci = ".".substr($angka,-1)."0";
			break;
		case 3:
			$deci = ".".substr($angka,-2);
			break;
		default:
			$deci = ".-";
		}	

		$rupiah="";
		$rp=strlen($angka)-$cek;
		$angka_n = substr($angka, 0, $rp);
	    	
		while ($rp>3)
		{
		$rupiah = ",". substr($angka_n,-3). $rupiah;
		$s=strlen($angka_n) - 3;
		$angka_n=substr($angka_n,0,$s);
		$rp=strlen($angka_n);
		}
		$fnumber = $angka_n . $rupiah ;
		
		return $fnumber.$deci;
		}
		else
		{
		if (fmod($angka,1) == 0)
		$angka = $angka.".00";
		return $angka;
		}
		}
		
		
	Function GetNomor($tablename, $column, $awalan) {
	$sql_1 = "SELECT count(0) FROM $tablename";
		$result_1 = QueryDb($sql_1);
		$row_1 = mysql_fetch_row($result_1);
		if ($row_1[0]==0)
		{
		return $awalan."000001";
			
		}
		else
		{
	$sql_2 = "SELECT concat('$awalan',right(concat('000000',max(mid($column,4,8)) + 1),6))  as no FROM $tablename";
		$result_2 = QueryDb($sql_2);
		$row_2 = mysql_fetch_row($result_2);
		return $row_2[0];
		}
		}

		
	Function GetNIK($tgl_masuk) {
	$sql_1 = "select count(0) from hrd.pegawai_master a where substr(a.nik,1,8)='$tgl_masuk'";
		$result_1 = QueryDb($sql_1);
		$row_1 = mysql_fetch_row($result_1);
		if ($row_1[0]==0)
		{
		return $tgl_masuk.'0001';
			
		}
		else
		{
	$sql_2 = "select right(concat('0000',max(substr(a.nik,9,4))+1),4) from hrd.pegawai_master a where substr(a.nik,1,8)='$tgl_masuk'";
		$result_2 = QueryDb($sql_2);
		$row_2 = mysql_fetch_row($result_2);
				return $tgl_masuk.$row_2[0];
		}
		}		
		
	Function GetNomorBendahara($tablename, $column, $awalan) {
		$sql7 = "select bendahara.FUNC_GET_NOMOR_RESI('$awalan') as nomor";
		$rs7 = QueryDb($sql7);
		$row7 = mysql_fetch_row($rs7);
		return $row7[0];

	
	/*
	$sql_1 = "SELECT count(0) FROM $tablename";
		$result_1 = QueryDb($sql_1);
		$row_1 = mysql_fetch_row($result_1);
		if ($row_1[0]==0)
		{
		return $awalan."000001";
			
		}
		else
		{
	$sql_2 = "SELECT concat('$awalan',right(concat('000000',max(mid($column,8,6)) + 1),6))  as no FROM $tablename";
		$result_2 = QueryDb($sql_2);
		$row_2 = mysql_fetch_row($result_2);
		return $row_2[0];
		}
		*/
		
		}

	Function GetNomorBukti($tablename, $column, $awalan) {
		$sql8 = "select bendahara.FUNC_GET_NOMOR_BUKTI('$awalan') as nomor";
		$rs8 = QueryDb($sql8);
		$row8 = mysql_fetch_row($rs8);
		return $row8[0];
/*
		$sql_1 = "SELECT count(0) FROM $tablename";
		$result_1 = QueryDb($sql_1);
		$row_1 = mysql_fetch_row($result_1);
		if ($row_1[0]==0)
		{
		return $awalan."-000001";
			
		}
		else
		{
	$sql_2 = "SELECT concat('$awalan',right(concat('000000',max(mid($column,8,6)) + 1),6))  as no FROM $tablename";
		$result_2 = QueryDb($sql_2);
		$row_2 = mysql_fetch_row($result_2);
		return $row_2[0];
		}
	*/	
	}
		
		
		
	Function GetId($tablename, $column, $awalan) {
	$sql_1 = "SELECT count(0) FROM $tablename";
		$result_1 = QueryDb($sql_1);
		$row_1 = mysql_fetch_row($result_1);
		if ($row_1[0]==0)
		{
		return $awalan."001";
			
		}
		else
		{
	$sql_2 = "SELECT concat('$awalan',right(concat('000',max(mid($column,5)) + 1),3))  as no FROM $tablename";
		$result_2 = QueryDb($sql_2);
		$row_2 = mysql_fetch_row($result_2);
		return $row_2[0];
		}
		}

		
	function pgDateFormat($dateData,$strFormat) {
	  
	 list($intTahun,$intBulan,$intTanggal) = explode("-",$dateData); 
	  
	 // loop per karakter
	 $intLength = strlen($strFormat);
	 $strHasil = "";
	 for ($i = 0; $i < $intLength; $i++) { 
	   if (strpos("/-: ,.",$strFormat[$i]) != FALSE) { // delimiter 
		 $strHasil .= $strFormat[$i]; } 
	   else if ($strFormat[$i] == 'd') { // tanggal 2 digit 
		 $strHasil .= $intTanggal; } 
	   else if ($strFormat[$i] == 'j') { // tanggal tidak harus 2 digit 
		 $strHasil .= (int)$intTanggal; } 
	   else if ($strFormat[$i] == 'm') { // bulan, angka 2 digit 
		 $strHasil .= $intBulan; } 
	   else if ($strFormat[$i] == 'M') { // bulan, 3 huruf 
		 $strHasil .= getBulanSingkat((int)$intBulan); } 
	   else if ($strFormat[$i] == 'n') { // bulan, angka tidak harus 2 digit 
		 $strHasil .= (int)$intBulan; } 
	   else if ($strFormat[$i] == 'F') { // bulan, 3 huruf 
		 $strHasil .= getBulan((int)$intBulan); } 
	   else if ($strFormat[$i] == 'y') { // tahun 2 digit 
		 $strHasil .= substr($intTahun,2,2); } 
	   else if ($strFormat[$i] == 'Y') { // bulan, angka 2 digit 
		 $strHasil .= $intTahun; } 
	  } return 
	  $strHasil; 
	} //end of pgDateFormat 	
	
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
		$sql = "select dayofweek('$tanggal')";
		$result_get_value = QueryDb($sql);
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
	}

	Function GetHariKe($tanggal) {
		$sql = "select dayofweek('$tanggal')";
		$result_get_value = QueryDb($sql);
		$row_get_value = mysql_fetch_row($result_get_value);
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
	  $cValue;
	}

	
function get_tgl_bukti()
{
$tgl = GetValueC("bendahara.tutup_buku_harian","min(tgl_bukti)","status='OPEN'");
return $tgl;
}

function fn_petik($p_string)
{
$b = str_replace("'", "''", $p_string);
$b = str_replace("\''", "`", $b);

return $b;
}


	Function GetParameter($kode) {
		$sql8 = "select nama from adm_system where kode='$kode'";
		$rs8 = QueryDb($sql8);
		$row8 = mysql_fetch_row($rs8);
		return $row8[0];
	}

	Function get_tgl_detil($tgl_bukti)
	{
	$strHasil = GetValue("dual","get_tgl_detil('$tgl_bukti')","1=1");
	return $strHasil;
	}
	
	?>	
	