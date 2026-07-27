<?
$isi = '<?  
require_once("../../include/sessionchecker.php");  
require_once("../../include/common.php");  
require_once("../../include/rupiah.php");  
require_once("../../include/mainconfig.php");  
require_once("../../include/db_functions.php");  
require_once("../../include/theme.php");  
require_once("../../include/sessioninfo.php");  
require_once("../../classes/tc_calendar.php");  
$s_user = $_SESSION[login];  
$s_panggilan = $_SESSION[panggilan];  
$s_unit = $_SESSION[unit];    
$sub_unit = $_SESSION[sub_unit];    
OpenDb();   
$GN = "";  
if (isset($_REQUEST["GN"]))  
  $GN=$_REQUEST["GN"];

';
 
$isi .='
$fokus  = "'.$fokus.'";   
if (isset($_REQUEST["fokus"]))    
  $fokus=$_REQUEST["fokus"];
';


for($ke=1;$ke<=$no;$ke++)
{

if ($comment[$ke] == "file")	
{
$isi .='
$'.$nama_kolom[$ke].' = "";  
{
$fileName = $_FILES["'.$nama_kolom[$ke].'"]["name"];  
$fileSize = $_FILES["'.$nama_kolom[$ke].'"]["size"];  
$fileError = $_FILES["'.$nama_kolom[$ke].'"]["error"];  
$fileType = strtoupper(substr($fileName,-3));
if($fileSize > 0 && $fileError == 0 && $fileType == "JPG")
{  
    $created  = date("YmdHis");   
	$fileName = $created."_".$s_user."_".$fileName;
	$move = move_uploaded_file($_FILES["'.$nama_kolom[$ke].'"]["tmp_name"], "../../upload/".$fileName);  
	if($move)
	{
		$fileName=$fileName;
	}
	else
	{
		$fileName="xxx";
	}  
}
else
{
	$fileName="xxx";
}  
	$cover_foto=$fileName;
}
$'.$nama_kolom[$ke].' = $fileName;  	
';
}
else
{	
$isi .='
$'.$nama_kolom[$ke].' = "";  
if (isset($_REQUEST["'.$nama_kolom[$ke].'"]))  
  $'.$nama_kolom[$ke].'=$_REQUEST["'.$nama_kolom[$ke].'"];
';  
}


} 

$isi .='  
  $ERROR_MSG = "";   
if (isset($_REQUEST["simpan"]))  
    {    
	  $created_by  = $_SESSION["login"];    
	  $created_date  = date("Y-m-d H:i:s");    
	  $updated_by  = $_SESSION["login"];    
	  $updated_date  = date("Y-m-d H:i:s");    
        
	OpenDb(); 
    $query = "update '.$nama_table.'  set  ';
	for($ke=1;$ke<=$no;$ke++)
	{
		if ($column_key[$ke]!= "PRI")					
		{
			if ($nama_kolom[$ke] != "created_by")
			{
			if ($nama_kolom[$ke] != "created_date")
			{
			if ($nama_kolom[$ke] != "updated_date")
			{
	$isi.='
				 '.$nama_kolom[$ke].' = \'$'.$nama_kolom[$ke].'\', ';
		}
			}
			}
		}
		}

	$isi.='
				 updated_date = \'$updated_date\' 
		where '.$key.' = \'$'.$key.'\' "; 


		$result = QueryDb($query) ;    
		if($result)  
	    {          
        ?>   
        <script language="JavaScript">   
         opener.refresh();   
         window.close();   
        </script>   
        <?      
		}   
	}    
if ($GN != "OK") 
{    
OpenDb();    
$sql ="select * from '.$nama_table.' where '.$key.' = \'$'.$key.'\'";    
$result =QueryDb($sql);    
while ($row = @mysql_fetch_array($result))    
{
';  
  
for($ke=1;$ke<=$no;$ke++)
{
$isi.='     $'.$nama_kolom[$ke].' = $row['.$nama_kolom[$ke].'];  
';
}     
$isi.='}    
}    

?>    
<html xmlns="http://www.w3.org/1999/xhtml">   
<head>   
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />   
<title>Update '.str_replace("_"," ",strtoupper($nama_table)).'</title>   
<link href="../../../images/assyifa.jpg" rel="shortcut icon" />
<link rel="stylesheet" type="text/css" href="../style/style/style.css">   
<link rel="stylesheet" type="text/css" href="../style/style/tooltips.css">   
<link href="../calendar.css" rel="stylesheet" type="text/css" />  
<script language="javascript" src="../calendar.js"></script>  
<style type="text/css">  
body { font-size: 11px; font-family: "verdana"; }  
pre { font-family: "verdana"; font-size: 10px; background-color: #FFFFCC; padding: 5px 5px 5px 5px; }  
pre .comment { color: #008000; }  
pre .builtin { color:#FF0000;  }  
</style>  
<script language="JavaScript" src="../script/script/ajax.js"></script>   
<script language="JavaScript" src="../script/script/tools.js"></script>   
<script language="JavaScript" src="../script/script/tooltips.js"></script>   
<script language="JavaScript" src="../script/script/tables.js"></script>   
<script language="javascript" src="../script/script/validasi.js"></script>   

	<link rel="stylesheet" href="../select/chosen.css">
	<script language="javascript" src="../select/jquery.js"></script> 
	<script src="../select/chosen.jquery.js"></script> 
	<script src="../select/jquery-ui.js"></script>

';
for($ke=1;$ke<=$no;$ke++)
{
if (strlen($table_combo[$ke]) > 5)	
		{
$isi.='	<script language="javascript">
	$(function () {
		$("#'.$nama_kolom[$ke].'").chosen({search_contains: true,no_results_text: "'.$nama_kolom[$ke].' Tidak Ditemukan",width:"90%"});
	});
	</script> 
';
		}
}

$isi.='	


<script language="javascript">   
 
function BackView(){    
  document.location.href="'.$nama_table.'_report_view.php?'.$key.'=<?=$'.$key.'?>&OK=OK"; 
}   
 
function show_wait(areaId) {   
  var x = document.getElementById("waitBox").innerHTML;   
  document.getElementById(areaId).innerHTML = x;   
}   
//--  
 
function focusNext(pKolom, elemName, evt) {   
';
for($ke=1;$ke<=$no;$ke++)
{
$isi .= '
  var  '.$nama_kolom[$ke].' = document.form1.'.$nama_kolom[$ke].'.value;';
}

$isi .= '

  evt = (evt) ? evt : event;    
    var charCode = (evt.charCode) ? evt.charCode :    
        ((evt.which) ? evt.which : evt.keyCode);    
    switch (charCode) 
    { 
    case 13:  //enter 
      if (pKolom != "kode_barang") 
      { 
      document.getElementById(elemName).focus();    
      return false;    
      } else 
      { 
      document.location.href="'.$nama_table.'_edit.php?'.$key.'="+'.$key.';  
      return false; 
      } 
      break; 
    case 113: // F2 - Cetak 
    alert("F2 - Cetak")  
        return false;    
      break; 
    case 27: // Pencarian 
      newWindow("lov_.php?flag=0","CariData","800","800","resizable=1,scrollbars=1,status=0,toolbar=0");    
      return false;    
      break; 
    case 123:  
      window.close(); 
      return false;    
      break; 
    default: 
      return true;    
    }   
    return true;    
}    
function GetNomer(){    
  document.location.href="'.$nama_table.'_edit.php?'.$key.'=<?=$'.$key.'?>&GN=OK"; }   
 
function panggil(elem)  
{  
  var lain = new Array(';
for($ke=1;$ke<=$no-5;$ke++)
{
	if ($extra[$ke]!= "auto_increment")					
	{
$isi .= '\''.$nama_kolom[$ke].'\',';
}
}
$isi .= '\'remark\');' ;
$isi .= '
  
  for (i=0;i<lain.length;i++) {  
    if (lain[i] == elem) {  
      document.getElementById(elem).style.background=\'#4cff15\';  
    } else {  
      document.getElementById(lain[i]).style.background=\'#FFFFFF\';  
    }  
  }  
}  
 
function cek() {';
for($ke=1;$ke<=$no-4;$ke++)
{
$isi .= '
  var  '.$nama_kolom[$ke].' = document.form1.'.$nama_kolom[$ke].'.value;';
}

for($ke=1;$ke<=$no-5;$ke++)
{
if ($extra[$ke] != 'auto_increment')	
{
$isi .= '
  if ('.$nama_kolom[$ke].'.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk '.ucwords(str_replace("_"," ",$nama_kolom[$ke])).'!");  
    document.form1.'.$nama_kolom[$ke].'.focus();  
    return false;  
     }  
';
if ($data_type[$ke] == "int")
{
$isi .='      
    if (isNaN('.$nama_kolom[$ke].')) {   
       alert("Data '.ucwords(str_replace("_"," ",$nama_kolom[$ke])).' harus berupa bilangan!");    
     document.form1.'.$nama_kolom[$ke].'.focus();   
       return false;   
     }   
';
}
}
}

$isi .= '
  return true;  
}  
</script>  
</head>  
<!-- bgcolor="#d6d8cb" -->   
<?   
echo "<body bgcolor=#d6d8cb topmargin=0 leftmargin=0 marginheight=0 marginwidth=0 onLoad=document.getElementById(\'".$fokus."\').focus()>";   
?>   
<div id="waitBox" style="position:absolute; visibility:hidden;">   
<img src="images/movewait.gif" border="0" />Silahkan;tunggu...   
</div>   
<form id="form1" name="form1" enctype="multipart/form-data" method="post" action="'.$nama_table.'_edit.php" onSubmit="return cek();">   
<input type=hidden id=GN name=GN value="OK">
<table  border="0" cellpadding="0" cellspacing="0" width="99%" align="center">   
<tr height="20">
<td width="28" background="../../theme/green/bgpop_01.jpg"></td>
    <td width="*" background="../../theme/green/bgpop_02a.jpg"></td>
    <td width="28" background="../../theme/green/bgpop_03.jpg"></td>
</tr>
<tr height="150">   
  <td width="28" background="../../theme/green/bgpop_04a.jpg" style="background-repeat:repeat-y"></td>   
    <td width="0" style="background-color:#FFFFFF; padding:0px">   
    <!-- CONTENT GOES HERE //--->    
  <table border="0" width="100%" cellpadding="2" cellspacing="2" align="center">   
    <!-- TABLE CONTENT -->   
    <tr height="30">   
      <td class="header" colspan="3"><div align="center">UBAH '.str_replace("_"," ",strtoupper($nama_table)).'</div></td>   
    </tr> 
';
for($ke=1;$ke<=$no-5;$ke++)
{
	if ($extra[$ke]== "auto_increment")					
	{
$isi.='    <tr>  
      <td width="30%" ><strong>'.str_replace("_"," ",strtoupper($nama_kolom[$ke])).'</strong></td>  
        <td  width="70%" colspan="2"><input type="text" readonly required="" autocomplete="off"  name="'.$nama_kolom[$ke].'" id="'.$nama_kolom[$ke].'" size="30" value="<?=$'.$nama_kolom[$ke].'?>"  onKeyPress="return focusNext(\''.$nama_kolom[$ke].'\',\''.$nama_kolom[$ke].'\',event)" onFocus="showhint(\''.ucwords(str_replace("_"," ",$nama_kolom[$ke])).' Tidak Boleh Kosong !\', this, event, \'100px\');panggil(\''.$nama_kolom[$ke].'\')"/></td>  
     </tr> 
';
	}
	else
	{
		if (strlen($table_combo[$ke]) > 5)	
		{
$isi.='    <tr>  
      <td width="30%" ><strong>'.str_replace("_"," ",strtoupper($nama_kolom[$ke])).'</strong></td>  
        <td  width="70%" colspan="2"> ';
if ($onchange[$ke] == "YA")
{	
$isi.='
      <select required="" name="'.$nama_kolom[$ke].'" id="'.$nama_kolom[$ke].'" onchange="this.form.submit()" tabindex="'.$urut[$ke].'" onKeyPress="return focusNext(\''.$nama_kolom[$ke].'\',\''.$nama_kolom[$ke].'\',event)" onFocus="showhint(\'Anda Harus Memilih '.ucwords(str_replace("_"," ",$nama_kolom[$ke])).' !\', this, event, \'100px\');panggil(\''.$nama_kolom[$ke].'\')">  ';
}
else
{	
$isi.='
      <select required="" name="'.$nama_kolom[$ke].'" id="'.$nama_kolom[$ke].'" tabindex="'.$urut[$ke].'" onKeyPress="return focusNext(\''.$nama_kolom[$ke].'\',\''.$nama_kolom[$ke].'\',event)" onFocus="showhint(\'Anda Harus Memilih '.ucwords(str_replace("_"," ",$nama_kolom[$ke])).' !\', this, event, \'100px\');panggil(\''.$nama_kolom[$ke].'\')">  ';
}	  
$isi.='
			<option value="" <?=StringIsSelected("", $'.$nama_kolom[$ke].')?>>Pilih</option>  
			<?
			OpenDb();                      
			$sql ="select * from '.$table_combo[$ke].' '.$kolom_combo_where[$ke].'";  
			$result = QueryDB($sql);    
			while ($row = mysql_fetch_array($result))    
			{    
			?>    
			<option value="<?=$row['.$kolom_combo_value[$ke].']?>" <?=StringIsSelected($row['.$kolom_combo_value[$ke].'], $'.$nama_kolom[$ke].')?>><?=$row['.$kolom_combo_view[$ke].']?> </option>  
			<?
			}
			CloseDb();
			?>    
		</select>
        </td>  
     </tr>  
';
		}	
			elseif ($data_type[$ke] == "int")
		{
$isi.='    <tr>  
      <td width="30%" ><strong>'.str_replace("_"," ",strtoupper($nama_kolom[$ke])).'</strong></td>  
        <td  width="70%" colspan="2"><input type="number" required="" autocomplete="off"  size="40"  name="'.$nama_kolom[$ke].'" id="'.$nama_kolom[$ke].'" size="30" value="<?=$'.$nama_kolom[$ke].'?>"  onKeyPress="return focusNext(\''.$nama_kolom[$ke].'\',\''.$nama_kolom[$ke].'\',event)" onFocus="showhint(\''.ucwords(str_replace("_"," ",$nama_kolom[$ke])).' Tidak Boleh Kosong !\', this, event, \'100px\');panggil(\''.$nama_kolom[$ke].'\')"/></td>  
     </tr> 
';
		}
			elseif ($data_type[$ke] == "date")
		{
$isi.='    <tr>  
      <td width="30%" ><strong>'.str_replace("_"," ",strtoupper($nama_kolom[$ke])).'</strong></td>  
        <td  width="70%" colspan="2"><input type="date" required="" autocomplete="off"  name="'.$nama_kolom[$ke].'" id="'.$nama_kolom[$ke].'" size="30" value="<?=$'.$nama_kolom[$ke].'?>"   tabindex="'.$urut[$ke].'" onKeyPress="return focusNext(\''.$nama_kolom[$ke].'\',\''.$nama_kolom[$ke].'\',event)" onFocus="showhint(\''.ucwords(str_replace("_"," ",$nama_kolom[$ke])).' Tidak Boleh Kosong !\', this, event, \'100px\');panggil(\''.$nama_kolom[$ke].'\')"/></td>  
     </tr> 
';
		}
			elseif ($data_type[$ke] == "text")
		{
$isi.='    <tr>  
      <td width="30%" ><strong>'.str_replace("_"," ",strtoupper($nama_kolom[$ke])).'</strong></td>  
        <td  width="70%" colspan="2"><textarea name="'.$nama_kolom[$ke].'" required=""  autocomplete="off"   id="'.$nama_kolom[$ke].'" cols="40" rows="3" onKeyPress="return focusNext(\''.$nama_kolom[$ke].'\',\''.$nama_kolom[$ke].'\', event)" onFocus="panggil(\''.$nama_kolom[$ke].'\')"><?=$'.$nama_kolom[$ke].'?></textarea></td>  
     </tr> 
';
		}
		elseif ($comment[$ke]== "file")
		{	
$isi.='    <tr>  
      <td width="30%" ><strong>'.str_replace("_"," ",strtoupper($nama_kolom[$ke])).'</strong></td>  
        <td  width="70%" colspan="2"><input type="file" required="" id="'.$nama_kolom[$ke].'" name="'.$nama_kolom[$ke].'" tabindex="'.$urut[$ke].'"></td>  
     </tr> 
';
		}
		else
		{
$isi.='    <tr>  
      <td width="30%" ><strong>'.str_replace("_"," ",strtoupper($nama_kolom[$ke])).'</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="'.$nama_kolom[$ke].'" id="'.$nama_kolom[$ke].'" size="30" value="<?=$'.$nama_kolom[$ke].'?>"  onKeyPress="return focusNext(\''.$nama_kolom[$ke].'\',\''.$nama_kolom[$ke].'\',event)" onFocus="showhint(\''.ucwords(str_replace("_"," ",$nama_kolom[$ke])).' Tidak Boleh Kosong !\', this, event, \'100px\');panggil(\''.$nama_kolom[$ke].'\')"/></td>  
     </tr> 
';
		}
}
}
	
$isi.='	 
    <tr>  
      <td><strong>Keterangan</strong></td>  
      <td colspan="2"><textarea name="remark" autocomplete="off"   id="remark" cols="40" rows="3" onKeyPress="return focusNext(\'remark\',\'simpan\', event)" onFocus="panggil(\'remark\')"><?=$remark?></textarea></td>  
    </tr>  
  <tr>   
      <td align="left" colspan="3">   
        <input type="submit" name="simpan" id="simpan" value="Simpan" class="but"  onFocus="panggil(\'simpan\')"/>   
    <input type="button" name="view" id="view" value="Close" class="but" onClick="window.close();" />  
    </td>  
  </tr>   
  </table>   
    </td>   
        <td width="28" background="../../theme/green/bgpop_06a.jpg"></td>
</tr>   
  <tr height="28">
    <td width="28" background="../../theme/green/bgpop_07.jpg"></td>
      <td width="*" background="../../theme/green/bgpop_08a.jpg"></td>
      <td width="28" background="../../theme/green/bgpop_09.jpg"></td>
  </tr>
</table>   
</form>   
</body>   
</html>   
';

$file = "output/".$nama_table."/".$nama_table."_edit.php";
$fhandle = fopen($file, "w") or die("tidak bisa open file"); 
fwrite($fhandle, $isi);
fclose($fhandle);
?>