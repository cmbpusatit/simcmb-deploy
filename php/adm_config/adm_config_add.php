<?php    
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

$fokus  = "id";   
if (isset($_REQUEST["fokus"]))    
  $fokus=$_REQUEST["fokus"];

$id = "";  
if (isset($_REQUEST["id"]))  
  $id=$_REQUEST["id"];

$kunci = "";  
if (isset($_REQUEST["kunci"]))  
  $kunci=$_REQUEST["kunci"];


$modul = "";  
if (isset($_REQUEST["modul"]))  
  $modul=$_REQUEST["modul"];

$tabel = "";  
if (isset($_REQUEST["tabel"]))  
  $tabel=$_REQUEST["tabel"];

$kolom = "";  
if (isset($_REQUEST["kolom"]))  
  $kolom=$_REQUEST["kolom"];

$table_combo = "";  
if (isset($_REQUEST["table_combo"]))  
  $table_combo=$_REQUEST["table_combo"];

$kolom_combo_value = "";  
if (isset($_REQUEST["kolom_combo_value"]))  
  $kolom_combo_value=$_REQUEST["kolom_combo_value"];

$kolom_combo_view = "";  
if (isset($_REQUEST["kolom_combo_view"]))  
  $kolom_combo_view=$_REQUEST["kolom_combo_view"];

$kolom_combo_where = "";  
if (isset($_REQUEST["kolom_combo_where"]))  
  $kolom_combo_where=$_REQUEST["kolom_combo_where"];

$filter = "";  
if (isset($_REQUEST["filter"]))  
  $filter=$_REQUEST["filter"];

$onchange = "";  
if (isset($_REQUEST["onchange"]))  
  $onchange=$_REQUEST["onchange"];

$type_file = "";  
if (isset($_REQUEST["type_file"]))  
  $type_file=$_REQUEST["type_file"];

$remark = "";  
if (isset($_REQUEST["remark"]))  
  $remark=$_REQUEST["remark"];

$created_by = "";  
if (isset($_REQUEST["created_by"]))  
  $created_by=$_REQUEST["created_by"];

$created_date = "";  
if (isset($_REQUEST["created_date"]))  
  $created_date=$_REQUEST["created_date"];

$updated_by = "";  
if (isset($_REQUEST["updated_by"]))  
  $updated_by=$_REQUEST["updated_by"];

$updated_date = "";  
if (isset($_REQUEST["updated_date"]))  
  $updated_date=$_REQUEST["updated_date"];

$GN = "";  
if (isset($_REQUEST["GN"]))  
  $GN=$_REQUEST["GN"];

  
  $ERROR_MSG = "";   
if (isset($_REQUEST["simpan"]))  
    {    
	  $created_by  = $_SESSION["login"];    
	  $created_date  = date("Y-m-d H:i:s");    
	  $updated_by  = $_SESSION["login"];    
	  $updated_date  = date("Y-m-d H:i:s");    
        
	OpenDb(); 
	mysqli_query($koneksi,"delete from adm_config where modul = '$modul' and tabel = '$tabel' and kolom = '$kolom'");
    $query = "insert into adm_config  set  
				 modul = '$modul', 
				 tabel = '$tabel', 
				 kolom = '$kolom', 
				 table_combo = '$table_combo', 
				 kolom_combo_value = '$kolom_combo_value', 
				 kolom_combo_view = '$kolom_combo_view', 
				 kolom_combo_where = '$kolom_combo_where', 
				 filter = '$filter', 
				 onchange = '$onchange', 
				 type_file = '$type_file', 
				 kunci = '$kunci', 
				 remark = '$remark', 
				 created_by = '$created_by', 
				 created_date = '$created_date' "; 
//echo $query;

		$result = mysqli_query($koneksi,$query) ;    
		if($result)  
	    {          
        ?>   
        <script language="JavaScript">   
         opener.refresh();   
         window.close();   
        </script>   
        <?php        
		}   
	}    
if ($GN != "OK") 
{    
OpenDb();    
$sql ="select * from adm_config where modul = '$modul' and tabel = '$tabel' and kolom = '$kolom'";    
$result =mysqli_query($koneksi,$sql);    
while ($row = @mysqli_fetch_array($result))    
{
     $id = $row[id];  
     $modul = $row[modul];  
     $tabel = $row[tabel];  
     $kolom = $row[kolom];  
     $table_combo = $row[table_combo];  
     $kolom_combo_value = $row[kolom_combo_value];  
     $kolom_combo_view = $row[kolom_combo_view];  
     $kolom_combo_where = $row[kolom_combo_where];  
     $filter = $row[filter];  
     $onchange = $row[onchange];  
     $type_file = $row[type_file];  
     $kunci = $row[kunci];  
     $remark = $row[remark];  
     $created_by = $row[created_by];  
     $created_date = $row[created_date];  
     $updated_by = $row[updated_by];  
     $updated_date = $row[updated_date];  
}    

}    
?>    
<html xmlns="http://www.w3.org/1999/xhtml">   
<head>   
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />   
<title>Tambah ADM CONFIG</title>   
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

	<script language="javascript">
	$(function () {
		$("#table_combo").chosen({search_contains: true,no_results_text: "Data Tidak Ditemukan",width:"80%"});
	});
	</script> 


<script language="javascript">   
 
function BackView(){    
  document.location.href="adm_config_report_view.php?id=<?php echo $id?>&OK=OK"; 
}   
 
function show_wait(areaId) {   
  var x = document.getElementById("waitBox").innerHTML;   
  document.getElementById(areaId).innerHTML = x;   
}   
//--  
 
function focusNext(pKolom, elemName, evt) {   

  var  id = document.form1.id.value;
  var  modul = document.form1.modul.value;
  var  tabel = document.form1.tabel.value;
  var  kolom = document.form1.kolom.value;
  var  table_combo = document.form1.table_combo.value;
  var  kolom_combo_value = document.form1.kolom_combo_value.value;
  var  kolom_combo_view = document.form1.kolom_combo_view.value;
  var  kolom_combo_where = document.form1.kolom_combo_where.value;
  var  filter = document.form1.filter.value;
  var  remark = document.form1.remark.value;
  var  created_by = document.form1.created_by.value;
  var  created_date = document.form1.created_date.value;
  var  updated_by = document.form1.updated_by.value;
  var  updated_date = document.form1.updated_date.value;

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
      document.location.href="adm_config_add.php?id="+id;  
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
  document.location.href="adm_config_add.php?id=<?php echo $id?>&GN=OK"; }   
 
function panggil(elem)  
{  
  var lain = new Array('modul','tabel','kolom','table_combo','kolom_combo_value','kolom_combo_view','kolom_combo_where','filter','remark');
  
  for (i=0;i<lain.length;i++) {  
    if (lain[i] == elem) {  
      document.getElementById(elem).style.background='#4cff15';  
    } else {  
      document.getElementById(lain[i]).style.background='#FFFFFF';  
    }  
  }  
}  
 
function cek() {
  var  id = document.form1.id.value;
  var  modul = document.form1.modul.value;
  var  tabel = document.form1.tabel.value;
  var  kolom = document.form1.kolom.value;
  var  table_combo = document.form1.table_combo.value;
  var  kolom_combo_value = document.form1.kolom_combo_value.value;
  var  kolom_combo_view = document.form1.kolom_combo_view.value;
  var  kolom_combo_where = document.form1.kolom_combo_where.value;
  var  filter = document.form1.filter.value;
  var  remark = document.form1.remark.value;
  if (modul.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Modul!");  
    document.form1.modul.focus();  
    return false;  
     }  

  if (tabel.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Tabel!");  
    document.form1.tabel.focus();  
    return false;  
     }  

  if (kolom.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Kolom!");  
    document.form1.kolom.focus();  
    return false;  
     }  


  return true;  
}  
</script>  
</head>  
<!-- bgcolor="#d6d8cb" -->   
<?php     
echo "<body bgcolor=#d6d8cb topmargin=0 leftmargin=0 marginheight=0 marginwidth=0 onLoad=document.getElementById('".$fokus."').focus()>";   
?>   
<div id="waitBox" style="position:absolute; visibility:hidden;">   
<img src="images/movewait.gif" border="0" />Silahkan;tunggu...   
</div>   
<form id="form1" name="form1" enctype="multipart/form-data" method="post" action="adm_config_add.php" onSubmit="return cek();">   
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
      <td class="header" colspan="3"><div align="center">TAMBAH ADM CONFIG</div></td>   
    </tr> 
	<input type=hidden id=GN name=GN value="OK">
    <tr>  
      <td width="30%" ><strong>MODUL</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" readonly autocomplete="off"  name="modul" id="modul" size="30" value="<?php echo $modul?>"  onKeyPress="return focusNext('modul','modul',event)" onFocus="showhint('Modul Tidak Boleh Kosong !', this, event, '100px');panggil('modul')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>TABEL</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" readonly autocomplete="off"  name="tabel" id="tabel" size="30" value="<?php echo $tabel?>"  onKeyPress="return focusNext('tabel','tabel',event)" onFocus="showhint('Tabel Tidak Boleh Kosong !', this, event, '100px');panggil('tabel')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>KOLOM</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" readonly autocomplete="off"  name="kolom" id="kolom" size="30" value="<?php echo $kolom?>"  onKeyPress="return focusNext('kolom','kolom',event)" onFocus="showhint('Kolom Tidak Boleh Kosong !', this, event, '100px');panggil('kolom')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>TABLE COMBO</strong></td>  
        <td  width="70%" colspan="2">
		<select name="table_combo" id="table_combo" onchange="this.form.submit()">      
                <option value="" <?php echo StringIsSelected("", $table_combo); ?>>Pilih Table </option>      
            <?php        
            $sqlz ="select TABLE_NAME from information_schema.TABLES  where TABLE_SCHEMA='$modul'";      
            $resultz = mysqli_query($koneksi,$sqlz);        
            while ($rowz = mysqli_fetch_array($resultz))        
            {        
            ?>        
                <option value="<?php echo $rowz[TABLE_NAME]?>" <?php echo StringIsSelected($rowz[TABLE_NAME], $table_combo); ?>><?php echo $rowz[TABLE_NAME]?> </option>      
            <?php  }?>        
          </select> 				
		
		</td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>KOLOM COMBO VALUE</strong></td>  
        <td  width="70%" colspan="2">
		<select name="kolom_combo_value" id="kolom_combo_value">      
         <option value="" <?php echo StringIsSelected("", $kolom_combo_value); ?>>Pilih Kolom </option>      
            <?php        
			$sqlz="select COLUMN_NAME from information_schema.`COLUMNS` where TABLE_SCHEMA='$modul'  and TABLE_NAME='$table_combo' ";
            $resultz = mysqli_query($koneksi,$sqlz);        
            while ($rowz = mysqli_fetch_array($resultz))        
            {        
            ?>        
                <option value="<?php echo $rowz[COLUMN_NAME]?>" <?php echo StringIsSelected($rowz[COLUMN_NAME], $kolom_combo_value); ?>><?php echo $rowz[COLUMN_NAME]?> </option>      
            <?php  }?>        
          </select> 				
		
		</td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>KOLOM COMBO VIEW</strong></td>  
        <td  width="70%" colspan="2">
		<select name="kolom_combo_view" id="kolom_combo_view">      
         <option value="" <?php echo StringIsSelected("", $kolom_combo_view); ?>>Pilih Kolom </option>      
            <?php        
			$sqlz="select COLUMN_NAME from information_schema.`COLUMNS` where TABLE_SCHEMA='$modul'  and TABLE_NAME='$table_combo' ";
            $resultz = mysqli_query($koneksi,$sqlz);        
            while ($rowz = mysqli_fetch_array($resultz))        
            {        
            ?>        
                <option value="<?php echo $rowz[COLUMN_NAME]?>" <?php echo StringIsSelected($rowz[COLUMN_NAME], $kolom_combo_view); ?>><?php echo $rowz[COLUMN_NAME]?> </option>      
            <?php  }?>        
          </select> 				
		
		</td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>KOLOM COMBO WHERE</strong></td>  
        <td  width="70%" colspan="2"><input type="text" autocomplete="off"  name="kolom_combo_where" id="kolom_combo_where" size="30" value="<?php echo $kolom_combo_where?>"  onKeyPress="return focusNext('kolom_combo_where','kolom_combo_where',event)" onFocus="showhint('Kolom Combo Where Tidak Boleh Kosong !', this, event, '100px');panggil('kolom_combo_where')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>FILTER</strong></td>  
        <td  width="70%" colspan="2">
		<select name="filter" id="filter">      
			<option value="" <?php echo StringIsSelected("", $filter); ?>>Tidak </option>      
			<option value="YA" <?php echo StringIsSelected("YA", $filter); ?>>Ya </option>      
          </select> 				
		
		
		</td>  
     </tr> 

    <tr>  
      <td width="30%" ><strong>ONCHANGE</strong></td>  
        <td  width="70%" colspan="2">
		<select name="onchange" id="onchange">      
			<option value="" <?php echo StringIsSelected("", $onchange); ?>>Tidak </option>      
			<option value="YA" <?php echo StringIsSelected("YA", $onchange); ?>>Ya </option>      
          </select> 				
		</td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>TYPE FILE?</strong></td>  
        <td  width="70%" colspan="2">
		<select name="type_file" id="type_file">      
			<option value="" <?php echo StringIsSelected("", $type_file); ?>>Normal </option>      
			<option value="file" <?php echo StringIsSelected("file", $type_file); ?>>File </option>      
			<option value="email" <?php echo StringIsSelected("email", $type_file); ?>>Email </option>      
          </select> 				

		</td>  
     </tr> 

    <tr>  
      <td width="30%" ><strong>KUNCI ?</strong></td>  
        <td  width="70%" colspan="2">
		<select name="kunci" id="kunci">      
			<option value="" <?php echo StringIsSelected("", $kunci); ?>>Bukan Kunci </option>      
			<option value="PRI" <?php echo StringIsSelected("PRI", $kunci); ?>>Ya Kunci</option>      
          </select> 				
		
		
		</td>  
     </tr> 
	 
    <tr>  
      <td><strong>Keterangan</strong></td>  
      <td colspan="2"><textarea name="remark" autocomplete="off"   id="remark" cols="40" rows="3" onKeyPress="return focusNext('remark','simpan', event)" onFocus="panggil('remark')"><?php echo $remark?></textarea></td>  
    </tr>  
  <tr>   
      <td align="left" colspan="3">   
        <input type="submit" name="simpan" id="simpan" value="Simpan" class="but"  onFocus="panggil('simpan')"/>   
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
