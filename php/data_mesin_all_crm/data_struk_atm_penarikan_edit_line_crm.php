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
$GN = "";  
if (isset($_REQUEST["GN"]))  
  $GN=$_REQUEST["GN"];


$fokus  = "id_proses";   
if (isset($_REQUEST["fokus"]))    
  $fokus=$_REQUEST["fokus"];

$id_proses = "";  
if (isset($_REQUEST["id_proses"]))  
  $id_proses=$_REQUEST["id_proses"];

$rekod = "";  
if (isset($_REQUEST["rekod"]))  
  $rekod=$_REQUEST["rekod"];

$remark = "";  
if (isset($_REQUEST["remark"]))  
  $remark=$_REQUEST["remark"];

$penarikan_nominal = 0;  
if (isset($_REQUEST["penarikan_nominal"]))  
  $penarikan_nominal=$_REQUEST["penarikan_nominal"];

$penarikan_nominal_50 = 0;  
if (isset($_REQUEST["penarikan_nominal_50"]))  
  $penarikan_nominal_50=$_REQUEST["penarikan_nominal_50"];

$penarikan_nominal_100 = 0;  
if (isset($_REQUEST["penarikan_nominal_100"]))  
  $penarikan_nominal_100=$_REQUEST["penarikan_nominal_100"];

$penarikan_jumlah_50 = 0;  
if (isset($_REQUEST["penarikan_jumlah_50"]))  
  $penarikan_jumlah_50=$_REQUEST["penarikan_jumlah_50"];

$penarikan_jumlah_100 = 0;  
if (isset($_REQUEST["penarikan_jumlah_100"]))  
  $penarikan_jumlah_100=$_REQUEST["penarikan_jumlah_100"];
  
  $ERROR_MSG = "";   
if (isset($_REQUEST["simpan"]))  
    {        
	  $updated_by  = $_SESSION["login"];    
    $updated_date  = date("Y-m-d H:i:s");    
    $penarikan_nominal_50=$penarikan_jumlah_50*50000;
    $penarikan_nominal_100=$penarikan_jumlah_100*100000;
        
  	OpenDb(); 
    $query = "update data_struk_atm_penarikan_crm set   
         nominal_penarikan = '$penarikan_nominal', 
         jumlah_denom_50='$penarikan_jumlah_50',
         jumlah_denom_100='$penarikan_jumlah_100',
         nominal_penarikan_50='$penarikan_nominal_50',
         nominal_penarikan_100='$penarikan_nominal_100',
				 remark = '$remark', 
				 updated_by = '$updated_by', 
				 updated_date = '$updated_date' 
		where id_proses = '$id_proses' and record=".$rekod." "; 


    $result = mysqli_query($koneksi,$query) ;    

    $sql = "call proc_data_struk_atm_ej_recon_nominal_crm('$id_proses')";
    mysqli_query($koneksi,$sql);

        ?>   
        <script language="JavaScript">   
        alert("Berhasil Edit Penarikan CRM No.Record : <?php echo $rekod?>");
        location.href="data_struk_atm_penarikan_report_cetak_crm.php?id_proses=<?php echo $id_proses?>";
        </script>   
        <?php           
	}    
if ($GN != "OK") 
{    
OpenDb();    
$sql="SELECT * FROM data_struk_atm_penarikan_crm where id_proses='$id_proses' and record=".$rekod."";       
$result =mysqli_query($koneksi,$sql);    
while ($row = @mysqli_fetch_array($result))    
{
     $id_proses = $row[id_proses];    
     $penarikan_nominal = $row[nominal_penarikan];    
     $penarikan_nominal_50 = $row[nominal_penarikan_50];    
     $penarikan_nominal_100 = $row[nominal_penarikan_100];    
     $penarikan_jumlah_50 = $row[jumlah_denom_50];    
     $penarikan_jumlah_100 = $row[jumlah_denom_100];    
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
<title>EDIT LINE PENARIKAN CRM NO.RECORD <?php echo $rekod?></title>   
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
  document.location.href="data_struk_atm_ej_recon_report_view.php?id_proses=<?php echo $id_proses?>&OK=OK"; 
}   
 
function show_wait(areaId) {   
  var x = document.getElementById("waitBox").innerHTML;   
  document.getElementById(areaId).innerHTML = x;   
}   
//--  
 
function focusNext(pKolom, elemName, evt) {   

  var  id_proses = document.form1.id_proses.value;
  var  cabang = document.form1.cabang.value;
  var  id_atm = document.form1.id_atm.value;
  var  denom = document.form1.denom.value;
  var  lokasi = document.form1.lokasi.value;
  var  tanggal_ej = document.form1.tanggal_ej.value;
  var  pengisian_waktu = document.form1.pengisian_waktu.value;
  var  pengisian_nominal = document.form1.pengisian_nominal.value;
  var  return_tanggal = document.form1.return_tanggal.value;
  var  return_nominal = document.form1.return_nominal.value;
  var  remaining_bc = document.form1.remaining_bc.value;
  var  remaining_ej = document.form1.remaining_ej.value;
  var  selisih_fisik_bc = document.form1.selisih_fisik_bc.value;
  var  selisih_fisik_ej = document.form1.selisih_fisik_ej.value;
  var  penarikan_start = document.form1.penarikan_start.value;
  var  penarikan_end = document.form1.penarikan_end.value;
  var  penarikan_nominal = document.form1.penarikan_nominal.value;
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
      document.location.href="data_struk_atm_ej_recon_edit.php?id_proses="+id_proses;  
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
 
function panggil(elem)  
{  
  var lain = new Array('cabang','id_atm','denom','lokasi','tanggal_ej','pengisian_waktu','pengisian_nominal','return_tanggal','return_nominal','remaining_bc','remaining_ej','selisih_fisik_bc','selisih_fisik_ej','penarikan_start','penarikan_end','penarikan_nominal','remark');
  
  for (i=0;i<lain.length;i++) {  
    if (lain[i] == elem) {  
      document.getElementById(elem).style.background='#4cff15';  
    } else {  
      document.getElementById(lain[i]).style.background='#FFFFFF';  
    }  
  }  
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
<form id="form1" name="form1" enctype="multipart/form-data" method="post" action="data_struk_atm_penarikan_edit_line_crm.php">   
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
      <td class="header" colspan="3"><div align="center">EDIT LINE SETORAN CRM NO.RECORD <?php echo $rekod?></div></td>   
    </tr> 
    <tr>  
      <td width="30%" ><strong>ID PROSES</strong></td>  
        <a href="javascript:void(0)" id="tomtom">&nbsp;</a>
        <td  width="70%" colspan="2"><input type="text" readonly required="" autocomplete="off"  name="id_proses" id="id_proses" size="30" value="<?php echo $id_proses?>"  onKeyPress="return focusNext('id_proses','id_proses',event)" onFocus="showhint('Id Proses Tidak Boleh Kosong !', this, event, '100px');panggil('id_proses')"/></td>  
     </tr>  
    <tr>  
      <td width="30%" ><strong>NO RECORD</strong></td>  
        <td  width="70%" colspan="2"><input type="text" readonly required="" autocomplete="off"  name="rekod" id="rekod" size="30" value="<?php echo $rekod?>"  onKeyPress="return focusNext('rekod','rekod',event)" onFocus="showhint('No. Record Tidak Boleh Kosong !', this, event, '100px');panggil('rekod')"/></td>  
     </tr>  
    <tr>  
      <td width="30%" ><strong>JUMLAH LEMBAR DENOM 50k</strong></td>  
        <td  width="70%" colspan="2"><input type="number" required="" autocomplete="off"  name="penarikan_jumlah_50" id="penarikan_jumlah_50" size="30" value="<?php echo $penarikan_jumlah_50?>"  onKeyPress="return focusNext('penarikan_jumlah_50','penarikan_jumlah_50',event)" onFocus="showhint('Jumlah Lembar Denom 50k Tidak Boleh Kosong !', this, event, '100px');panggil('penarikan_jumlah_50')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>JUMLAH NOMINAL DENOM 50k</strong></td>  
        <td  width="70%" colspan="2"><input type="number" required="" autocomplete="off"  name="penarikan_nominal_50" id="penarikan_nominal_50" size="30" value="<?php echo $penarikan_nominal_50?>"  onKeyPress="return focusNext('penarikan_nominal_50','penarikan_nominal_50',event)" onFocus="showhint('Jumlah Nominal Denom 50k Tidak Boleh Kosong !', this, event, '100px');panggil('penarikan_nominal_50')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>JUMLAH LEMBAR DENOM 100k</strong></td>  
        <td  width="70%" colspan="2"><input type="number" required="" autocomplete="off"  name="penarikan_jumlah_100" id="penarikan_jumlah_100" size="30" value="<?php echo $penarikan_jumlah_100?>"  onKeyPress="return focusNext('penarikan_jumlah_100','penarikan_jumlah_100',event)" onFocus="showhint('Jumlah Lembar Denom 100k Tidak Boleh Kosong !', this, event, '100px');panggil('penarikan_jumlah_100')"/></td>  
     </tr> 
     <tr>  
      <td width="30%" ><strong>JUMLAH NOMINAL DENOM 100k</strong></td>  
        <td  width="70%" colspan="2"><input type="number" required="" autocomplete="off"  name="penarikan_nominal_100" id="penarikan_nominal_100" size="30" value="<?php echo $penarikan_nominal_100?>"  onKeyPress="return focusNext('penarikan_nominal_100','penarikan_nominal_100',event)" onFocus="showhint('Jumlah Nominal Denom 100k Tidak Boleh Kosong !', this, event, '100px');panggil('penarikan_nominal_100')"/></td>  
     </tr>
    <tr>  
      <td width="30%" ><strong>TOTAL NOMINAL SETORAN</strong></td>  
        <td  width="70%" colspan="2"><input type="number" required="" autocomplete="off"  name="penarikan_nominal" id="penarikan_nominal" size="30" value="<?php echo $penarikan_nominal?>"  onKeyPress="return focusNext('penarikan_nominal','penarikan_nominal',event)" onFocus="showhint('Setoran Nominal Tidak Boleh Kosong !', this, event, '100px');panggil('penarikan_nominal')"/></td>  
     </tr> 
	 
    <tr>  
      <td><strong>KETERANGAN</strong></td>  
      <td colspan="2"><textarea name="remark" autocomplete="off"   id="remark" cols="40" rows="3" onKeyPress="return focusNext('remark','remark', event)" onFocus="panggil('remark')"><?php echo $remark?></textarea></td>  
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
