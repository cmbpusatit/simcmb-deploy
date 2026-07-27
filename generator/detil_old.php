<?
$isi = '<?   
    
$progress_id ="";   
if (isset($_REQUEST["progress_id"]))   
  $progress_id=$_REQUEST["progress_id"];   
  $progress_id = fn_decrypt($progress_id);
    
OpenDb();    
$sql ="select * from sb_donasi_progress where progress_id = \'$progress_id\'";    
$result =QueryDb($sql);    
while ($row = @mysql_fetch_array($result))    
{    
     $progress_id = $row[progress_id];  
     $donasi_id = $row[donasi_id];  
     $foto = $row[foto];  
     $catatan_progress = $row[catatan_progress];  
     $remark = $row[remark];  
     $created_by = $row[created_by];  
     $created_date = $row[created_date];  
     $updated_by = $row[updated_by];  
     $updated_date = $row[updated_date];  
}    
?>    
<html >    
<head>    
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />    
<link rel="stylesheet" type="text/css" href="style/style/style2.css">    
<title>Sb_Donasi_Progress</title>    
<script language="javascript" src="script/script/tables.js"></script>    
<script language="javascript" src="script/script/tools.js"></script>    
<script>
function sb_donasi_progress_back()
{
	  document.location.href = "main.php?menu=<?=$menu?>&act=view";   	
}
 
 
function sb_donasi_progress_pdf(progress_id) { 
     var form = document.createElement("form"); 
     var url = "php/sb_donasi_progress/sb_donasi_progress_detil_pdf.php?progress_id="+progress_id; 
     form.method = "POST"; 
	 form.action = url;	  
     form.target = "_blank"; 
     document.body.appendChild(form); 
     form.submit(); 
} 
</script>
</head>    
<body>    
<div class="ibox-content">
<div class="form-group">
  <table border="0" id="table"  cellpadding="0" style="border-collapse:collapse" cellspacing="0" width="100%">    
  <tr height="30">    
      <td colspan="6" align="center" bgcolor="#FFFFFF">    
        <font size="3" face="Verdana, Arial, Helvetica, sans-serif" style="background-color:#ffcc66"></font><font size="3" face="Verdana, Arial, Helvetica, sans-serif" color="Gray"><strong>SB DONASI PROGRESS</strong></font>    
        <hr width="300" style="line-height:1px; border-style:dashed" align="center" />        </td>    
  </tr>    
  <tr height="20">    
      <td bgcolor="#FFFFFF" width="5%"></td>    
      <td width="5%">1.</td>    
      <td width="20%">Progress Id</td>    
      <td height="*" >:<?=number_format($progress_id)?></td>    
      <td bgcolor="#FFFFFF" width="5%"></td>    
  </tr>    
  <tr height="20">    
      <td bgcolor="#FFFFFF" width="5%"></td>    
      <td width="5%">2.</td>    
      <td width="20%">Donasi Id</td>    
      <td height="*" >:<?=number_format($donasi_id)?></td>    
      <td bgcolor="#FFFFFF" width="5%"></td>    
  </tr>    
  <tr height="20">    
      <td bgcolor="#FFFFFF" width="5%"></td>    
      <td width="5%">3.</td>    
      <td width="20%">Foto</td>    
<td height="*" >:<img src="../../upload/<?=$foto?>" height=70 width=70 border="0" /></td> 
      <td bgcolor="#FFFFFF" width="5%"></td>    
  </tr>    
  <tr height="20">    
      <td bgcolor="#FFFFFF" width="5%"></td>    
      <td width="5%">4.</td>    
      <td width="20%">Catatan Progress</td>    
      <td height="*" >:<?=$catatan_progress?></td>    
      <td bgcolor="#FFFFFF" width="5%"></td>    
  </tr>    
  <tr height="20">    
      <td bgcolor="#FFFFFF" width="5%"></td>    
      <td width="5%">5.</td>    
      <td width="20%">Remark</td>    
      <td height="*" >:<?=$remark?></td>    
      <td bgcolor="#FFFFFF" width="5%"></td>    
  </tr>    
  <tr height="20">    
      <td bgcolor="#FFFFFF" width="5%"></td>    
      <td width="5%">6.</td>    
      <td width="20%">Created By</td>    
      <td height="*" >:<?=$created_by?></td>    
      <td bgcolor="#FFFFFF" width="5%"></td>    
  </tr>    
  <tr height="20">    
      <td bgcolor="#FFFFFF" width="5%"></td>    
      <td width="5%">7.</td>    
      <td width="20%">Created Date</td>    
      <td height="*" >:<?=$created_date?></td>    
      <td bgcolor="#FFFFFF" width="5%"></td>    
  </tr>    
  <tr height="20">    
      <td bgcolor="#FFFFFF" width="5%"></td>    
      <td width="5%">8.</td>    
      <td width="20%">Updated By</td>    
      <td height="*" >:<?=$updated_by?></td>    
      <td bgcolor="#FFFFFF" width="5%"></td>    
  </tr>    
  <tr height="20">    
      <td bgcolor="#FFFFFF" width="5%"></td>    
      <td width="5%">9.</td>    
      <td width="20%">Updated Date</td>    
      <td height="*" >:<?=$updated_date?></td>    
      <td bgcolor="#FFFFFF" width="5%"></td>    
  </tr>    
  <?
          $progress_id_enc = fn_encrypt($progress_id);
  ?>
  <tr height=30><td></td><td colspan=4>
    <button class="btn btn-primary" type="button" onclick="Javascript:sb_donasi_progress_back()"><< Back</button>
    <!--<button class="btn btn-primary" type="button" onclick="Javascript:sb_donasi_progress_pdf(\'<?=$progress_id_enc?>\')">Cetak PDF</button>-->
    </td></tr>
  </table>    
</div>  
</div>
<br><br><br><br>
  <script language="JavaScript">    
      Tables("table", 0, 0);    
  </script>    
</body>    
</html>    
';
$file = "output/".$nama_table."/".$nama_table."_detil.php";
$fhandle = fopen($file, "w") or die("Tidak Bisa Buka File "); 
fwrite($fhandle, $isi);
fclose($fhandle);
?>