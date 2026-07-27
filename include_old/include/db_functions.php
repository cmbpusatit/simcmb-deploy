<?
/**[N]**
 * JIBAS Community Edition
 * Jaringan Informasi Bersama Antar Sekolah
 * 
 * @version: 1.4.2 (November 3, 2009)
 * @notes: This software is released within permission from Yayasan Indonesia Membaca (http://www.indonesiamembaca.net)
 * 
 * Copyright (C) 2009 PT.Galileo Mitra Solusitama (http://www.galileoms.com)
 * 
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 * 
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 * 
 * You should have received a copy of the GNU General Public License
 **[N]**/ ?>
<?php
    //$conn = NULL;
    if (ereg("db_functions.php",$PHP_SELF)) {
        header("location: ../index.php");
        exit();
    }

	$mysqlconnection = NULL;
	//Buka koneksi ke Database
    function OpenDb() {
        global $db_host, $db_user, $db_pass, $db_name, $mysqlconnection;
	
        $mysqlconnection = @mysql_connect($db_host, $db_user, $db_pass) or trigger_error("Can not connect to database server", E_USER_ERROR);
        $select = @mysql_select_db($db_name, $mysqlconnection) or trigger_error("Can not open the database", E_USER_ERROR);
		
		return $mysqlconnection;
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
        global $mysqlconnection;
		@mysql_close($mysqlconnection);
    }

    //Buat query
    function QueryDb($sql) {
		global $mysqlconnection;
		$result = mysql_query($sql, $mysqlconnection) or trigger_error("<br>&nbsp;&nbsp;Failed to execute sql query: 
				<br>&nbsp;&nbsp;<br>&nbsp;&nbsp;$sql", E_USER_ERROR);
		return $result;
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
	
	Function GetValue($tablename, $column, $where) {
		$sql = "SELECT $column FROM $tablename WHERE $where";
		$result_get_value = QueryDb($sql);
		$row_get_value = mysql_fetch_row($result_get_value);
		$cValue = $row_get_value[0];
		if ($cValue == null )
			$cValue = "ALL";
		return $cValue;
	}

	Function GetValueC($tablename, $column, $where) {
		$sql = "SELECT $column FROM $tablename WHERE $where";
		$result_get_value = QueryDb($sql);
		$row_get_value = mysql_fetch_row($result_get_value);
		$cValue = $row_get_value[0];
		if ($cValue == null )
			$cValue = "-";
		return $cValue;
	}

	Function GetValueN($tablename, $column, $where) {
		$sql = "SELECT $column FROM $tablename WHERE $where";
		$result_get_value = QueryDb($sql);
		$row_get_value = mysql_fetch_row($result_get_value);
		$cValue = $row_get_value[0];
		if ($cValue == null )
			$cValue = "0";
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

	?>