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

$fokus  = "cabang";   
if (isset($_REQUEST["fokus"]))    
  $fokus=$_REQUEST["fokus"];

$id = "";  
if (isset($_REQUEST["id"]))  
  $id=$_REQUEST["id"];

$cabang = "";  
if (isset($_REQUEST["cabang"]))  
  $cabang=$_REQUEST["cabang"];

$tanggal_isi = "";  
if (isset($_REQUEST["tanggal_isi"]))  
  $tanggal_isi=$_REQUEST["tanggal_isi"];

$kirim_ej = "Y";  
if (isset($_REQUEST["kirim_ej"]))  
  $kirim_ej=$_REQUEST["kirim_ej"];

$download = "Y";  
if (isset($_REQUEST["download"]))  
  $download=$_REQUEST["download"];

$upload = "Y";  
if (isset($_REQUEST["upload"]))  
  $upload=$_REQUEST["upload"];

$tgl_jam_kirim = "";  
if (isset($_REQUEST["tgl_jam_kirim"]))  
  $tgl_jam_kirim=$_REQUEST["tgl_jam_kirim"];

$total_isi = "";  
if (isset($_REQUEST["total_isi"]))  
  $total_isi=$_REQUEST["total_isi"];

$ej_komplit = "";  
if (isset($_REQUEST["ej_komplit"]))  
  $ej_komplit=$_REQUEST["ej_komplit"];

$ej_pending = "";  
if (isset($_REQUEST["ej_pending"]))  
  $ej_pending=$_REQUEST["ej_pending"];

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
  
  $ERROR_MSG = "";   
if (isset($_REQUEST["simpan"]))  
    {    
	  $created_by  = $_SESSION["login"];    
	  $created_date  = date("Y-m-d H:i:s");    
	  $updated_by  = $_SESSION["login"];    
    $updated_date  = date("Y-m-d H:i:s"); 
    
    $ej_pending=$total_isi-$ej_komplit;
        
	OpenDb(); 
    $query = "update rpt_harian_ej  set  
				 cabang = '$cabang', 
				 tanggal = '$tanggal_isi', 
				 kirim_ej = '$kirim_ej', 
				 download = '$download', 
				 upload = '$upload', 
				 tgl_jam_kirim = '$tgl_jam_kirim', 
				 total_isi = '$total_isi', 
				 ej_komplit = '$ej_komplit', 
				 ej_pending = '$ej_pending', 
				 keterangan = '$remark', 
				 updated_by = '$created_by', 
				 updated_date = '$created_date' "; 

		$result = mysqli_query($koneksi,$query) ;    
		if($result)  
	    {          
        ?>   
        <script language="JavaScript">   
         opener.refresh();   
         window.close();   
        </script>   
        <?php        
		}else{
      $cabang=str_replace('cmb_','',$cabang);
      $tanggal_isi=get_tanggal_text($tanggal_isi);
      ?>   
        <script language="JavaScript">   
          alert('Maaf, Anda Sudah Entry Data Cabang <?php echo strtoupper($cabang)?> pada tanggal <?php echo $tanggal_isi?>');
        </script>   
      <?php
    }      
	}    
if ($GN != "OK") 
{    
OpenDb();    
$sql ="select * from rpt_harian_ej where id = '$id'";    
$result =mysqli_query($koneksi,$sql);    
while ($row = @mysqli_fetch_array($result))    
{
     $cabang = $row[cabang];  
     $id = $row[id];    
     $tanggal_isi = $row[tanggal];    
     $kirim_ej = $row[kirim_ej];    
     $download = $row[download];    
     $upload = $row[upload];    
     $tgl_jam_kirim = $row[tgl_jam_kirim];    
     $total_isi = $row[total_isi];    
     $ej_komplit = $row[ej_komplit];    
     $ej_pending = $row[ej_pending];    
     $remark = $row[keterangan];  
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
<title>Edit RPT EJ HARIAN</title>   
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
		$("#cabang").chosen({search_contains: true,no_results_text: "cabang Tidak Ditemukan",width:"90%"});
	});
	</script> 
	
<script language="javascript">   
 
function BackView(){    
  document.location.href="reporting_ej_harian_report_view.php?id=<?php echo $id?>&OK=OK"; 
}   
 
function show_wait(areaId) {   
  var x = document.getElementById("waitBox").innerHTML;   
  document.getElementById(areaId).innerHTML = x;   
}   
//--  
 
function focusNext(pKolom, elemName, evt) {   

  var  cabang = document.form1.cabang.value;
  var  id = document.form1.id.value;
  var  tanggal_isi = document.form1.tanggal_isi.value;
  var  download = document.form1.download.value;
  var  upload = document.form1.upload.value;
  var  kirim_ej = document.form1.kirim_ej.value;
  var  tgl_jam_kirim = document.form1.tgl_jam_kirim.value;
  var  total_isi = document.form1.total_isi.value;
  var  ej_komplit = document.form1.ej_komplit.value;
  var  ej_pending = document.form1.ej_pending.value;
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
      document.location.href="reporting_ej_harian_add.php?id="+id;  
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
  document.location.href="reporting_ej_harian_add.php?id=<?php echo $id?>&GN=OK"; }   
 
function panggil(elem)  
{  
  var lain = new Array('cabang','id','tanggal_isi','kirim_ej','download','upload','tgl_jam_kirim','total_isi','ej_komplit','remark');
  
  for (i=0;i<lain.length;i++) {  
    if (lain[i] == elem) {  
      document.getElementById(elem).style.background='#4cff15';  
    } else {  
      document.getElementById(lain[i]).style.background='#FFFFFF';  
    }  
  }  
}  
 
function cek() {
  var  cabang = document.form1.cabang.value;
  var  id = document.form1.id.value;
  var  tanggal_isi = document.form1.tanggal_isi.value;
  var  download = document.form1.download.value;
  var  upload = document.form1.upload.value;
  var  kirim_ej = document.form1.kirim_ej.value;
  var  tgl_jam_kirim = document.form1.tgl_jam_kirim.value;
  var  total_isi = document.form1.total_isi.value;
  var  ej_komplit = document.form1.ej_komplit.value;
  var  ej_pending = document.form1.ej_pending.value;
  var  remark = document.form1.remark.value;
  if (cabang.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Cabang!");  
    document.form1.cabang.focus();  
    return false;  
     }  

  if (id.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Id!");  
    document.form1.id.focus();  
    return false;  
     }  
      
    if (isNaN(id)) {   
       alert("Data Id harus berupa bilangan!");    
     document.form1.id.focus();   
       return false;   
     }   

  if (id_atm.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Id Atm!");  
    document.form1.id_atm.focus();  
    return false;  
     }  

  if (denom.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Denom!");  
    document.form1.denom.focus();  
    return false;  
     }  
      
    if (isNaN(denom)) {   
       alert("Data Denom harus berupa bilangan!");    
     document.form1.denom.focus();   
       return false;   
     }   

  if (lokasi.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Lokasi!");  
    document.form1.lokasi.focus();  
    return false;  
     }  

  if (limit_amount.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Limit Amount!");  
    document.form1.limit_amount.focus();  
    return false;  
     }  
      
    if (isNaN(limit_amount)) {   
       alert("Data Limit Amount harus berupa bilangan!");    
     document.form1.limit_amount.focus();   
       return false;   
     }   

  if (rv_cassette_1.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Rv Cassette 1!");  
    document.form1.rv_cassette_1.focus();  
    return false;  
     }  
      
    if (isNaN(rv_cassette_1)) {   
       alert("Data Rv Cassette 1 harus berupa bilangan!");    
     document.form1.rv_cassette_1.focus();   
       return false;   
     }   

  if (rv_cassette_2.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Rv Cassette 2!");  
    document.form1.rv_cassette_2.focus();  
    return false;  
     }  
      
    if (isNaN(rv_cassette_2)) {   
       alert("Data Rv Cassette 2 harus berupa bilangan!");    
     document.form1.rv_cassette_2.focus();   
       return false;   
     }   

  if (rv_cassette_3.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Rv Cassette 3!");  
    document.form1.rv_cassette_3.focus();  
    return false;  
     }  
      
    if (isNaN(rv_cassette_3)) {   
       alert("Data Rv Cassette 3 harus berupa bilangan!");    
     document.form1.rv_cassette_3.focus();   
       return false;   
     }   

  if (rv_cassette_4.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Rv Cassette 4!");  
    document.form1.rv_cassette_4.focus();  
    return false;  
     }  
      
    if (isNaN(rv_cassette_4)) {   
       alert("Data Rv Cassette 4 harus berupa bilangan!");    
     document.form1.rv_cassette_4.focus();   
       return false;   
     }   

  if (kunci_atm.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Kunci Atm!");  
    document.form1.kunci_atm.focus();  
    return false;  
     }  

  if (kartu_admin.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk Kartu Admin!");  
    document.form1.kartu_admin.focus();  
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
<form id="form1" name="form1" enctype="multipart/form-data" method="post" action="reporting_ej_harian_edit.php">   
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
      <td class="header" colspan="3"><div align="center">EDIT RPT EJ HARIAN</div></td>   
    </tr> 
    <tr>  
      <td width="30%" ><strong>CABANG</strong></td>  
        <td  width="70%" colspan="2"> 
      <select required="" name="cabang" id="cabang" tabindex="1" onKeyPress="return focusNext('cabang','cabang',event)" onFocus="showhint('Anda Harus Memilih Cabang !', this, event, '100px');panggil('cabang')">  
			<option value="" <?php echo StringIsSelected("", $cabang); ?>>Pilih</option>  
			<?php  
			OpenDb();                      
			$sql ="select * from data_cabang where status_rbc='Y'";  
			$result = mysqli_query($koneksi,$sql);    
			while ($row = mysqli_fetch_array($result))    
			{    
			?>    
			<option value="<?php echo $row[db]?>" <?php echo StringIsSelected($row[db], $cabang); ?>><?php echo $row[nama_cabang]?> </option>  
			<?php  
			}
			CloseDb();
			?>    
		</select>
        </td>  
     </tr>  
    <tr style="display:none">   
      <td width="30%" ><strong>ID</strong></td>  
        <td  width="70%" colspan="2"><input type="number" required="" autocomplete="off"  size="40"  name="id" id="id" size="30" value="<?php echo $id?>"  onKeyPress="return focusNext('id','id',event)" onFocus="showhint('Id Tidak Boleh Kosong !', this, event, '100px');panggil('id')"/></td>  
     </tr> 
    <tr>   
      <td width="30%" ><strong>TANGGAL ISI</strong></td>  
        <td  width="70%" colspan="2"><input type="date" required="" autocomplete="off"  size="40"  name="tanggal_isi" id="tanggal_isi" size="30" value="<?php echo $tanggal_isi?>"  onKeyPress="return focusNext('tanggal_isi','tanggal_isi',event)" onFocus="showhint('Tanggal Isi Tidak Boleh Kosong !', this, event, '100px');panggil('tanggal_isi')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>PENGIRIMAN DATA EJ</strong></td>  
        <td  width="70%" colspan="2">
        <select required="" name="kirim_ej" id="kirim_ej" tabindex="1" onKeyPress="return focusNext('kirim_ej','kirim_ej',event)" onFocus="showhint('Anda Harus Memilih Status Pengiriman Data EJ !', this, event, '100px');panggil('kirim_ej')">  
          <option value="Y" <?php echo StringIsSelected("Y", $kirim_ej); ?> >Sudah</option>
          <option value="N" <?php echo StringIsSelected("N", $kirim_ej); ?> >Belum</option>
        </select>
        </td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>DOWNLOAD</strong></td>  
        <td  width="70%" colspan="2">
        <select required="" name="download" id="download" tabindex="1" onKeyPress="return focusNext('download','download',event)" onFocus="showhint('Anda Harus Memilih Status Download !', this, event, '100px');panggil('download')">  
          <option value="Y" <?php echo StringIsSelected("Y", $download); ?> >Sudah</option>
          <option value="N" <?php echo StringIsSelected("N", $download); ?> >Belum</option>
        </select>
        </td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>UPLOAD</strong></td>  
        <td  width="70%" colspan="2">
        <select required="" name="upload" id="upload" tabindex="1" onKeyPress="return focusNext('upload','upload',event)" onFocus="showhint('Anda Harus Memilih Status Upload !', this, event, '100px');panggil('upload')">  
          <option value="Y" <?php echo StringIsSelected("Y", $upload); ?> >Sudah</option>
          <option value="N" <?php echo StringIsSelected("N", $upload); ?> >Belum</option>
        </select>
        </td>  
     </tr> 
     <tr>  
      <td><strong>TGL & JAM PENGIRIMAN EJ</strong></td>  
      <td colspan="2"><textarea name="tgl_jam_kirim" autocomplete="off"   id="tgl_jam_kirim" cols="40" rows="3" onKeyPress="return focusNext('tgl_jam_kirim','tgl_jam_kirim', event)" onFocus="panggil('tgl_jam_kirim')"><?php echo $tgl_jam_kirim?></textarea></td>  
    </tr>
    <tr>  
      <td width="30%" ><strong>TOTAL ISI</strong></td>  
        <td  width="70%" colspan="2"><input type="number" required="" autocomplete="off"  size="40"  name="total_isi" id="total_isi" size="30" value="<?php echo $total_isi?>"  onKeyPress="return focusNext('total_isi','total_isi',event)" onFocus="showhint('Total Isi Tidak Boleh Kosong !', this, event, '100px');panggil('total_isi')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>EJ KOMPLIT</strong></td>  
        <td  width="70%" colspan="2"><input type="number" required="" autocomplete="off"  size="40"  name="ej_komplit" id="ej_komplit" size="30" value="<?php echo $ej_komplit?>"  onKeyPress="return focusNext('ej_komplit','ej_komplit',event)" onFocus="showhint('EJ Komplit Tidak Boleh Kosong !', this, event, '100px');panggil('ej_komplit')"/></td>  
     </tr> 
    <!-- <tr>  
      <td width="30%" ><strong>EJ PENDING</strong></td>  
        <td  width="70%" colspan="2"><input type="number" required="" autocomplete="off"  size="40"  name="ej_pending" id="ej_pending" size="30" value="<?php echo $ej_pending?>"  onKeyPress="return focusNext('ej_pending','ej_pending',event)" onFocus="showhint('EJ Pending Tidak Boleh Kosong !', this, event, '100px');panggil('ej_pending')"/></td>  
     </tr>  -->
	 
    <tr>  
      <td><strong>KETERANGAN</strong></td>  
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
