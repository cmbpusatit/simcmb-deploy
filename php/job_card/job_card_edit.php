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

$fokus  = "tanggal";   
if (isset($_REQUEST["fokus"]))    
  $fokus=$_REQUEST["fokus"];

$id  = "";   
if (isset($_REQUEST["id"]))    
  $id=$_REQUEST["id"];

$zona  = "";   
if (isset($_REQUEST["zona"]))    
  $zona=$_REQUEST["zona"];

$jumlah_kunci  = "";   
if (isset($_REQUEST["jumlah_kunci"]))    
  $jumlah_kunci=$_REQUEST["jumlah_kunci"];

$petugas_flm  = "";   
if (isset($_REQUEST["petugas_flm"]))    
  $petugas_flm=$_REQUEST["petugas_flm"];

$petugas_kuncen  = "";   
if (isset($_REQUEST["petugas_kuncen"]))    
  $petugas_kuncen=$_REQUEST["petugas_kuncen"];

$tanggal  = date('Y-m-d');   
if (isset($_REQUEST["tanggal"]))    
  $tanggal=$_REQUEST["tanggal"];

$jam_terima  = "";   
if (isset($_REQUEST["jam_terima"]))    
  $jam_terima=$_REQUEST["jam_terima"];

$jam_kembali  = "";   
if (isset($_REQUEST["jam_kembali"]))    
  $jam_kembali=$_REQUEST["jam_kembali"];

$remark = "";  
if (isset($_REQUEST["remark"]))  
  $remark=$_REQUEST["remark"];

$problem = "";  
if (isset($_REQUEST["problem"]))  
  $problem=$_REQUEST["problem"];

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
  
  $ERROR_MSG = "";   
if (isset($_REQUEST["simpan"]))  
    {    
	  $created_by  = $_SESSION["login"];    
	  $created_date  = date("Y-m-d H:i:s");    
	  $updated_by  = $_SESSION["login"];    
	  $updated_date  = date("Y-m-d H:i:s");    
        
	OpenDb(); 
    $query = "update serah_terima_flm_2  set   
				 tanggal = '$tanggal', 
				 petugas_flm = '$petugas_flm', 
				 petugas_kuncen = '$petugas_kuncen', 
				 jam_terima = '$jam_terima', 
				 jam_kembali = '$jam_kembali', 
				 keterangan = '$remark', 
				 problem = '$problem', 
				 created_by = '$created_by', 
         created_date = '$created_date'
         where id='$id' "; 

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
$sql ="select * from serah_terima_flm_2 where id = '$id'";    
$result =mysqli_query($koneksi,$sql);    
while ($row = @mysqli_fetch_array($result))    
{
     $id = $row[id];    
     $petugas_flm = $row[petugas_flm];    
     $petugas_kuncen = $row[petugas_kuncen];    
     $jam_terima = $row[jam_terima];    
     $jam_kembali = $row[jam_kembali];    
     $remark = $row[keterangan];  
     $problem = $row[problem];  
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
<title>Edit DATA SERAH TERIMA FLM 2</title>   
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
 
function BackView(){    
  document.location.href="serah_terima_flm_2_report_view.php?tanggal=<?php echo $tanggal?>&OK=OK"; 
}   
 
function show_wait(areaId) {   
  var x = document.getElementById("waitBox").innerHTML;   
  document.getElementById(areaId).innerHTML = x;   
}   
//--  
 
function focusNext(pKolom, elemName, evt) {   

  var  tanggal = document.form1.tanggal.value;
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
      document.location.href="serah_terima_flm_2_add.php?tanggal="+tanggal;  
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
  document.location.href="serah_terima_flm_2_add.php?tanggal=<?php echo $tanggal?>&GN=OK"; 
}   
 
function panggil(elem)  
{  
  var lain = new Array('problem','petugas_flm','petugas_kuncen','tanggal','jam_terima','jam_kembali','remark');
  
  for (i=0;i<lain.length;i++) {  
    if (lain[i] == elem) {  
      document.getElementById(elem).style.background='#4cff15';  
    } else {  
      document.getElementById(lain[i]).style.background='#FFFFFF';  
    }  
  }  
}  
 
function cek() {
  var  id_kendaraan = document.form1.id_kendaraan.value;
  var  jenis_kendaraan = document.form1.jenis_kendaraan.value;
  var  nomor_polisi = document.form1.nomor_polisi.value;
  var  remark = document.form1.remark.value;
  if (id_kendaraan.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Id Kendaraan!");  
    document.form1.id_kendaraan.focus();  
    return false;  
     }  

  if (jenis_kendaraan.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Jenis Kendaraan!");  
    document.form1.jenis_kendaraan.focus();  
    return false;  
     }  

  if (nomor_polisi.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Nomor Polisi!");  
    document.form1.nomor_polisi.focus();  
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
<form id="form1" name="form1" enctype="multipart/form-data" method="post" action="serah_terima_flm_2_edit.php">   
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
    <input type="hidden" name="id" value="<?= $id?>" />
    <tr height="30">   
      <td class="header" colspan="3"><div align="center">EDIT DATA SERAH TERIMA FLM 2</div></td>   
    </tr> 
    <!-- <tr>  
      <td width="30%" ><strong>ZONA</strong></td>  
        <td  width="70%" colspan="2"> 
      <select required="" name="zona" id="zona" tabindex="13" onKeyPress="return focusNext('zona','zona',event)" onFocus="showhint('Anda Harus Memilih Zona !', this, event, '100px');panggil('zona')">  
			<option value="" <?php echo StringIsSelected("", $zona); ?>>Pilih</option>  
			<?php  
      OpenDb();                      
      $zonaa=array(
        "glodog",
        "tebet",
        "manggarai",
        "sudirman",
        "ancol",
        "kalibata",
        "pasar minggu",
        "kuningan",
        "sunter",
        "tipar",
        "warakas",
        "keramat",
        "pulogadung",
        "marunda"
      );    
      foreach ($zonaa as $row):    
        $row=strtoupper($row);
			?>    
			<option value="<?php echo $row?>" <?php echo StringIsSelected($row, $zona); ?> ><?php echo $row?> </option>  
			<?php  
      endforeach;
			CloseDb();
			?>    
		</select>
        </td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>JUMLAH KUNCI</strong></td>  
        <td  width="70%" colspan="2"><input type="number" required="" autocomplete="off"  name="jumlah_kunci" id="jumlah_kunci" size="30" value="<?php echo $jumlah_kunci?>"  onKeyPress="return focusNext('jumlah_kunci','jumlah_kunci',event)" onFocus="showhint('Jumlah Kunci Tidak Boleh Kosong !', this, event, '100px');panggil('jumlah_kunci')"/></td>  
     </tr>   -->
    <tr>  
      <td width="30%" ><strong>TANGGAL</strong></td>  
        <td  width="70%" colspan="2"><input type="date" required="" autocomplete="off"  name="tanggal" id="tanggal" size="30" value="<?php echo $tanggal?>"  onKeyPress="return focusNext('tanggal','tanggal',event)" onFocus="showhint('Tanggal Tidak Boleh Kosong !', this, event, '100px');panggil('tanggal')"/></td>  
     </tr>  
    <tr>  
      <td width="30%" ><strong>PETUGAS FLM</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="petugas_flm" id="petugas_flm" size="30" value="<?php echo $petugas_flm?>"  onKeyPress="return focusNext('petugas_flm','petugas_flm',event)" onFocus="showhint('Petugas FLM/SECURITY Tidak Boleh Kosong !', this, event, '100px');panggil('petugas_flm')"/></td>  
     </tr>  
    <tr>  
      <td width="30%" ><strong>PETUGAS KUNCI</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="petugas_kuncen" id="petugas_kuncen" size="30" value="<?php echo $petugas_kuncen?>"  onKeyPress="return focusNext('petugas_kuncen','petugas_kuncen',event)" onFocus="showhint('Petugas KUNCEN Tidak Boleh Kosong !', this, event, '100px');panggil('petugas_kuncen')"/></td>  
     </tr>  
    <tr>  
      <td width="30%" ><strong>JAM SERAH TERIMA</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="jam_terima" id="jam_terima" size="30" value="<?php echo $jam_terima?>"  onKeyPress="return focusNext('jam_terima','jam_terima',event)" onFocus="showhint('Jam Serah Terima Tidak Boleh Kosong !', this, event, '100px');panggil('jam_terima')"/></td>  
     </tr>  
    <tr>  
      <td width="30%" ><strong>JAM KEMBALI</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="jam_kembali" id="jam_kembali" size="30" value="<?php echo $jam_kembali?>"  onKeyPress="return focusNext('jam_kembali','jam_kembali',event)" onFocus="showhint('Jam Kembali Tidak Boleh Kosong !', this, event, '100px');panggil('jam_kembali')"/></td>  
     </tr>  
    <tr>  
      <td width="30%" ><strong>PROBLEM</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="problem" id="problem" size="30" value="<?php echo $problem?>"  onKeyPress="return focusNext('problem','problem',event)" onFocus="showhint('Problem Tidak Boleh Kosong !', this, event, '100px');panggil('problem')"/></td>  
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
