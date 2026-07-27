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

$tanggal  = date('Y-m-d');   
if (isset($_REQUEST["tanggal"]))    
  $tanggal=$_REQUEST["tanggal"];

$cabang  = "cmb_pusat";   
if (isset($_REQUEST["cabang"]))    
  $cabang=$_REQUEST["cabang"];

$jenis  = "Bag";   
if (isset($_REQUEST["jenis"]))    
  $jenis=$_REQUEST["jenis"];

$warna  = "Biru";   
if (isset($_REQUEST["warna"]))    
  $warna=$_REQUEST["warna"];

$nomor_seri_1  = "";   
if (isset($_REQUEST["nomor_seri_1"]))    
  $nomor_seri_1=$_REQUEST["nomor_seri_1"];

$nomor_seri_2  = "";   
if (isset($_REQUEST["nomor_seri_2"]))    
  $nomor_seri_2=$_REQUEST["nomor_seri_2"];

$qty  = "";   
if (isset($_REQUEST["qty"]))    
  $qty=$_REQUEST["qty"];

$keterangan = "";  
if (isset($_REQUEST["keterangan"]))  
  $keterangan=$_REQUEST["keterangan"];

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

    $cabange=$cabang;
    
    if($cabange=='cmb_jakbar' || $cabange=='cmb_depok' || $cabange=='cmb_serang'){
      $cabange='cmb_jaksel';
    }
    if($cabange=='cmb_jakut'){
      $cabange='cmb_jatinegara';
    }
    if($cabange=='cmb_mojokerto'){
      $cabange='cmb_surabaya';
    }

    $status_aktif='N';
    if($cabange=='cmb_pusat'){
      $status_aktif='Y';
      $up="update data_seal set status_aktif='N' where cabang='cmb_pusat' and jenis='$jenis' and warna='$warna'";
      $koneksi->query($up);
    }

    $qtyne=array();
    for($i=intval($nomor_seri_1);$i<=intval($nomor_seri_2);$i++){
      $qtyne[$i]=$i;
    }

    $qtyne=count($qtyne);
        
	OpenDb(); 
    $query = "insert into data_seal  set  
				 tanggal = '$tanggal', 
				 cabang = '$cabange', 
				 jenis = '$jenis', 
				 warna = '$warna', 
				 nomor_seri_1 = '$nomor_seri_1', 
				 nomor_seri_2 = '$nomor_seri_2', 
         qty = '$qtyne', 
         status_aktif='$status_aktif',
				 keterangan = '$keterangan', 
				 created_by = '$created_by', 
				 created_date = '$created_date' "; 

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
$sql ="select * from data_seal where unit_kerja = '$unit_kerja'";    
$result =mysqli_query($koneksi,$sql);    
while ($row = @mysqli_fetch_array($result))    
{
     $id = $row[id];  
     $tanggal = $row[tanggal];  
     $cabang = $row[cabang];  
     $jenis = $row[jenis];  
     $warna = $row[warna];  
     $nomor_seri_1 = $row[nomor_seri_1];  
     $nomor_seri_2 = $row[nomor_seri_2];  
     $qty = $row[qty];  
     $keterangan = $row[keterangan];  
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
<title>Tambah DATA SEAL</title>   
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
  document.location.href="data_unit_kerja_report_view.php?unit_kerja=<?php echo $unit_kerja?>&OK=OK"; 
}   
 
function show_wait(areaId) {   
  var x = document.getElementById("waitBox").innerHTML;   
  document.getElementById(areaId).innerHTML = x;   
}   
//--  
 
function focusNext(pKolom, elemName, evt) {   

  var  tanggal = document.form1.tanggal.value;
  var  cabang = document.form1.cabang.value;
  var  jenis = document.form1.jenis.value;
  var  warna = document.form1.warna.value;
  var  nomor_seri_1 = document.form1.nomor_seri_1.value;
  var  nomor_seri_2 = document.form1.nomor_seri_2.value;
  var  qty = document.form1.qty.value;
  var  keterangan = document.form1.keterangan.value;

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
      document.location.href="data_seal_add.php?tanggal="+tanggal;  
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
  document.location.href="data_seal_add.php?tanggal=<?php echo $tanggal?>&GN=OK"; }   
 
function panggil(elem)  
{  
  var lain = new Array('tanggal','cabang','jenis','warna','nomor_seri_1','nomor_seri_2','qty','keterangan');
  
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
<form id="form1" name="form1" enctype="multipart/form-data" method="post" action="data_seal_add.php">   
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
      <td class="header" colspan="3"><div align="center">TAMBAH DATA SEAL</div></td>   
    </tr> 
    <tr>  
      <input type="hidden" name="id" value="<?php echo $id?>" />
      <td width="30%" ><strong>TANGGAL</strong></td>  
        <td  width="70%" colspan="2"><input type="date" required="" autocomplete="off"  name="tanggal" id="tanggal" size="30" value="<?php echo $tanggal?>"  onKeyPress="return focusNext('tanggal','tanggal',event)" onFocus="showhint('Tanggal Tidak Boleh Kosong !', this, event, '100px');panggil('unit_kerja')"/></td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>LOKASI</strong></td>  
        <td  width="70%" colspan="2">
        <select required="" autocomplete="off"  name="cabang" id="cabang" onFocus="showhint('Lokasi Tidak Boleh Kosong !', this, event, '100px');panggil('cabang')"  >
          <option value="cmb_pusat" <?php echo StringIsSelected('cmb_pusat', $cabang); ?>>PUSAT</option>
          <?php
                $link = mysqli_connect('localhost', 'cmb', 'Cmb#2020');
                $q="SELECT case when schema_name='cmb_bandung' then 'BANDUNG' when schema_name='cmb_banyuwangi' then 'BANYUWANGI' when schema_name='cmb_bojonegoro' then 'BOJONEGORO' when schema_name='cmb_jaksel' then 'BSDS' when schema_name='cmb_jatinegara' then 'JATINEGARA & JAKUT' when schema_name='cmb_karawang' then 'KARAWANG' when schema_name='cmb_kediri' then 'KEDIRI' when schema_name='cmb_sleman' then 'JOGJA' else 'SURABAYA & MOJOKERTO' end s_n,schema_name from INFORMATION_SCHEMA.SCHEMATA where (schema_name='cmb_bandung' or schema_name='cmb_bandung' or schema_name='cmb_banyuwangi' or schema_name='cmb_bojonegoro' or schema_name='cmb_jaksel' or schema_name='cmb_jatinegara' or schema_name='cmb_karawang' or schema_name='cmb_kediri' or schema_name='cmb_sleman' or schema_name='cmb_surabaya')";
                $sql=mysqli_query($link,$q);
                while($data=mysqli_fetch_array($sql)){
                ?>
                <option value="<?php echo $data[schema_name]?>" <?php if($data[schema_name]==$cabang) echo 'selected'?>><?php echo $data[s_n]?></option>
                <?php
                }
                ?>
        </select>
     </tr> 
    <tr>  
      <td width="30%" ><strong>JENIS</strong></td>  
        <td  width="70%" colspan="2">
        <select required="" autocomplete="off"  name="jenis" id="jenis" onFocus="showhint('Jenis Tidak Boleh Kosong !', this, event, '100px');panggil('jenis')"  >
            <option value="Bag" <?php echo StringIsSelected('Bag', $jenis); ?> >Seal Bag</option>
            <option value="Kaset" <?php echo StringIsSelected('Kaset', $jenis); ?> >Seal Kaset</option>
        </select>
     </tr> 
    <tr>  
      <td width="30%" ><strong>DESKRIPSI</strong></td>  
        <td  width="70%" colspan="2">
        <select required="" autocomplete="off"  name="warna" id="warna" onFocus="showhint('Warna Tidak Boleh Kosong !', this, event, '100px');panggil('warna')"  >
          <?php  
            $sql ="select * from adm_system where kategori='WARNA' order by nama";  
            $result = mysqli_query($koneksi,$sql);    
            while ($row = mysqli_fetch_array($result))    
            {    
              $dbnya=$row['kode'];
            ?>    
            <option value="<?php echo $dbnya?>" <?php echo StringIsSelected($dbnya, $warna); ?>><?php echo $row['nama']?> </option>  
            <?php  
            }
          ?>
        </select>
     </tr> 
    <tr>  
      <td width="30%" ><strong>NOMOR SERI 1</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="nomor_seri_1" id="nomor_seri_1" size="30" value="<?php echo $nomor_seri_1?>"  onKeyPress="return focusNext('nomor_seri_1','nomor_seri_1',event)" onFocus="showhint('Nomor Seri 1 Tidak Boleh Kosong !', this, event, '100px');panggil('nomor_seri_1')"/></td>  
     </tr> 	 
    <tr>  
      <td width="30%" ><strong>NOMOR SERI 2</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="nomor_seri_2" id="nomor_seri_2" size="30" value="<?php echo $nomor_seri_2?>"  onKeyPress="return focusNext('nomor_seri_2','nomor_seri_2',event)" onFocus="showhint('Nomor Seri 2 Tidak Boleh Kosong !', this, event, '100px');panggil('nomor_seri_2')"/></td>  
     </tr> 	 
    <!-- <tr>  
      <td width="30%" ><strong>QTY</strong></td>  
        <td  width="70%" colspan="2"><input type="number" required="" autocomplete="off"  name="qty" id="qty" size="30" value="<?php echo $qty?>"  onKeyPress="return focusNext('qty','qty',event)" onFocus="showhint('Qty Tidak Boleh Kosong !', this, event, '100px');panggil('qty')"/></td>  
     </tr> 	  -->
    <tr>  
      <td><strong>KETERANGAN</strong></td>  
      <td colspan="2"><textarea name="keterangan" autocomplete="off"   id="keterangan" cols="40" rows="3" onKeyPress="return focusNext('keterangan','simpan', event)" onFocus="panggil('keterangan')"><?php echo $keterangan?></textarea></td>  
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
