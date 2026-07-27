<?
$isi = '<?  
require_once("../../include/sessionchecker.php");  
require_once("../../include/include/db_functions.php");     
require_once("../../include/include/common.php");     
require_once("../../include/mainconfig.php");     
require_once("../../include/include/getheader.php");     
$s_user = $_SESSION[login];  
OpenDb();   
';
   
for($ke=1;$ke<=$no;$ke++)
{
$isi .= '
$'.$nama_kolom[$ke].' ="";   
if (isset($_REQUEST["'.$nama_kolom[$ke].'"]))   
  $'.$nama_kolom[$ke].'=$_REQUEST["'.$nama_kolom[$ke].'"];   
'; 
}

$created_date  = date("YmdHis");    

$isi.='
   
$urut = $_REQUEST["urut"];     
$urutan = $_REQUEST["urutan"];   
$varbaris = $_REQUEST["varbaris"];     
$page = $_REQUEST["page"];   
$total = $_REQUEST["total"];   
header("Content-Type: application/vnd.ms-excel"); //IE and Opera    
header("Content-Type: application/x-msexcel"); // Other browsers    
header("Content-Disposition: attachment; filename='.$nama_table.'_template_'.$created_date.'.xls");  
header("Expires: 0");    
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");  
OpenDb();  
    $sql="SELECT * FROM '.$nama_table.' limit 10";   
$result=QueryDb($sql);  
$sql_tot = "SELECT * FROM '.$nama_table.' limit 10 " ;    
$result_tot = QueryDb($sql_tot);    

?>  
<html>  
<head>  
<title>  
Adm_Role
</title>  
<style type="text/css">  
<!--  
.style1 {color: #FFFFFF}  
.style2 {font-size: 14px}  
-->  
</style>  
</head>  
<body>  
<table width="900" border="0">  
  <tr>  
    <td>  
<table border="0">  
    <tr HEIGHT="1">  
    <td colspan="6"></td>  
    </tr>  
<tr bgcolor=yellow>  
    <td colspan="6"><div align="center"><FONT SIZE="5" COLOR="">TEMPLATE '.str_replace("_"," ",strtoupper($nama_table)).' </FONT></div></td>  
    </tr>  
  <tr>  
    <td colspan="6"></td>  
  </tr>  
</table>  
    </td>  
  </tr>  
  <tr>  
    <td><table border="1" id="table" class="tab" bordercolor="#000000">  
    <tr HEIGHT="30" BGCOLOR="#808080">   
            <th>NO</th>
';
for($ke=1;$ke<=$no-5;$ke++)
{
	if ($extra[$ke]!= "auto_increment")					
	{
$isi.='            <th>'.str_replace("_"," ",strtoupper($nama_kolom[$ke])).'</th>
';
}
}
			
$isi.='                        <th>KETERANGGAN</th>
                      </tr>
<?  
$no=0;
if (@mysql_num_rows($result)<>0){  
  while ($row=@mysql_fetch_array($result)){  
  ?>  
        <tr height="25">   
                        <td><?=$no++?></td>
';
for($ke=1;$ke<=$no-5;$ke++)
{
	if ($extra[$ke]!= "auto_increment")					
	{
$isi.='                        <td><?=$row['.$nama_kolom[$ke].']?></td>
';	
	}
}
			
$isi.='                                                <td><?=$row[remark]?></td>
        </tr>   
  <?  
    $cnt++;  
}  
  ?>  
<?  
}  
CloseDb();  
?>  
</table></td>  
  </tr>  
  
  </table>  
</body>  
</html>  
';
$file = "output/".$nama_table."/".$nama_table."_excel_template.php";
$fhandle = fopen($file, "w") or die("Tidak Bisa Buka File "); 
fwrite($fhandle, $isi);
fclose($fhandle);
?>