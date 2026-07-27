<?php    
require_once("../../include/sessionchecker.php");  
require_once("../../include/common.php");  
require_once("../../include/rupiah.php");  
require_once("../../include/mainconfig.php"); 
require_once("../../include/db_functions.php");  
require_once("../../include/sessioninfo.php");
$s_user = $_SESSION[login];  
OpenDb();   
$id_cabang ="";   
if (isset($_REQUEST["id_cabang"]))   
  $id_cabang=$_REQUEST["id_cabang"];   
$urut = $_REQUEST["urut"];     
$urutan = $_REQUEST["urutan"];   
$varbaris = $_REQUEST["varbaris"];     
$page = $_REQUEST["page"];   
$total = $_REQUEST["total"];   
header("Content-Type: application/vnd.ms-excel"); //IE and Opera    
header("Content-Type: application/x-msexcel"); // Other browsers    
header("Content-Disposition: attachment; filename=adm_user_username.xls");  
header("Expires: 0");    
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");  
OpenDb();  
    $sql="SELECT * FROM adm_user where 1=1";   
    if($id_cabang!=""){
      $sql.=" and id_cabang='$id_cabang'";
    }
$result=mysqli_query($koneksi,$sql);  
$sql_tot = "SELECT * FROM adm_user where 1=1" ;    
if($id_cabang!=""){
  $sql_tot.=" and id_cabang='$id_cabang'";
}
$result_tot = mysqli_query($koneksi,$sql_tot);    


?>  
<html>  
<head>  
<title>  
Adm_Role
</title>  
<style type="text/css">  
.style1 {color: #FFFFFF}  
.style2 {font-size: 14px}  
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
<tr>  
    <td colspan="6"><div align="center"><FONT SIZE="5" COLOR="">ADM USER </FONT></div></td>  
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
            <th>USERNAME</th>
            <th>PASSWORD</th>
            <th>ROLE ID</th>
            <th>ID CABANG</th>
            <th>EMAIL</th>
            <th>NAMA</th>
            <th>Keterangan</th>
                      </tr>
<?php    
$no=1;
if (@mysqli_num_rows($result)<>0){  
  while ($row=@mysqli_fetch_array($result)){  
  ?>  
        <tr height="25">   
                                                <td><?php echo $no++?></td>
                        <td><?php echo $row[username]?></td>
                        <td><?php echo $row[password]?></td>
						<td><?php echo GetValue("adm_role","nama_role","role_id='$row[role_id]'"); ?></td>
						<td><?php echo GetValue("data_cabang","nama_cabang","id_cabang='$row[id_cabang]'"); ?></td>
                        <td><?php echo $row[email]?></td>
                        <td><?php echo $row[nama]?></td>
                                         <td><?php echo $row[remark]?></td>
        </tr>   
  <?php    
    $cnt++;  
}  
  ?>  
<?php    
}  
CloseDb();  
?>  
</table></td>  
  </tr>  
  
  </table>  
</body>  
</html>  
