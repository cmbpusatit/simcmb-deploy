<?
$isi = '<?          
require_once("../../include/mainconfig.php");   
require_once("../../include/common.php");   
$mysqlconnection = @mysql_connect($db_host, $db_user, $db_pass); 
$select = @mysql_select_db($db_name, $mysqlconnection) or trigger_error("Can not open the database", E_USER_ERROR); 
                            
	Function GetValue($tablename, $column, $where) {
		$sql = "SELECT $column FROM $tablename WHERE $where";
		$result_get_value = mysql_query($sql);                  
		$row_get_value = mysql_fetch_row($result_get_value);       
		return $row_get_value[0];
	}                             
';  

for($ke=1;$ke<=$no;$ke++)
{	
$isi .='
$'.$nama_kolom[$ke].' = "";  
if (isset($_REQUEST["'.$nama_kolom[$ke].'"]))  
  $'.$nama_kolom[$ke].'=$_REQUEST["'.$nama_kolom[$ke].'"];
';  
}
                                      
                                           
$isi .='
$sql = "select * from '.$nama_table.' where '.$key.' = \'$'.$key.'\'";    
 $rs = mysql_query($sql);                                                    
 while ($row = mysql_fetch_array($rs))                                          
 {                                                                                 
';  
for($ke=1;$ke<=$no;$ke++)
{
$isi.='     $'.$nama_kolom[$ke].' = $row['.$nama_kolom[$ke].'];  
';
}     

$isi.='
}    
       
	//$document = file_get_contents("template_'.$nama_table.'.rtf");
    $document = file_get_contents("../common/template_rtf.rtf");
';
	
for($ke=1;$ke<=$no;$ke++)
{
$isi.='
	$document = str_replace("%'.$nama_kolom[$ke].'%"	, $'.$nama_kolom[$ke].', $document);
';
}

$isi.='
$jam = date("Ymd_His");
header("Content-type: application/msword");
header("Content-disposition: inline; filename='.$nama_table.'_$jam.rtf");
header("Content-length: " . strlen($document));
echo $document;

?> 
';
$file = "output/".$nama_table."/".$nama_table."_report_cetak_rtf.php";
$fhandle = fopen($file, "w") or die("Tidak Bisa Buka File "); 
fwrite($fhandle, $isi);
fclose($fhandle);
?>