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


$fokus  = "id";   
if (isset($_REQUEST["fokus"]))    
  $fokus=$_REQUEST["fokus"];

$id = "";  
if (isset($_REQUEST["id"]))  
  $id=$_REQUEST["id"];

$nama = "";  
if (isset($_REQUEST["nama"]))  
  $nama=$_REQUEST["nama"];

$petugas_1 = "";  
if (isset($_REQUEST["petugas_1"]))  
  $petugas_1=$_REQUEST["petugas_1"];

$nama_cabang = "JATINEGARA";  
if (isset($_REQUEST["nama_cabang"]))  
  $nama_cabang=$_REQUEST["nama_cabang"];

$dbnya=GetValue("database_cabang_2021_v","min(db_cabang)","nama_cabang='$nama_cabang'");

$petugas = "";  
if (isset($_REQUEST["petugas"]))  
  $petugas=$_REQUEST["petugas"];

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

    print_r($petugas);
        
	OpenDb(); 
    $query = "update cmb_admin2.data_zona  set  
				 nama = '$nama', 
         remark = '$remark', 
         petugas_1 = '$petugas_1', 
         nama_cabang = '$nama_cabang', 
         db_cabang = '$dbnya', 
				 updated_by = '$updated_by', 
				 updated_date = '$updated_date' 
		where id = '$id' "; 

		$result = mysqli_query($koneksi,$query) ;    
		if($result)  
	    {          
        $koneksi->query("delete from cmb_admin2.data_zona_dtl where id_zona='$id'");
        foreach($petugas as $ptg):
          $query = "insert into cmb_admin2.data_zona_dtl set  
          id_zona = '$id',  
          petugas = '$ptg', 
          created_by = '$created_by', 
          created_date = '$created_date' "; 
          $result2 = mysqli_query($koneksi,$query) ;    
        endforeach;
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
$sql ="select *,ifnull(nama_cabang,'JATINEGARA') cabang2 from cmb_admin2.data_zona where id = '$id'";    
$result =mysqli_query($koneksi,$sql);    
while ($row = @mysqli_fetch_array($result))    
{
     $id = $row[id];  
     $nama = $row[nama];  
     $petugas_1 = $row[petugas_1];   
     $dbnya=$row['db_cabang'];
     $nama_cabang = $row[cabang2]; 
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
<title>Update DATA ZONA</title>   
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

  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script>

<script language="javascript">
$(document).ready(function() {
    $('#petugas').select2({width:'90%'});
});
</script>

	


<script language="javascript">   
 
function BackView(){    
  document.location.href="data_zona_report_view.php?id=<?php echo $id?>&OK=OK"; 
}   
 
function show_wait(areaId) {   
  var x = document.getElementById("waitBox").innerHTML;   
  document.getElementById(areaId).innerHTML = x;   
}   
//--  
 
function focusNext(pKolom, elemName, evt) {   

  var  id = document.form1.id.value;
  var  nama = document.form1.nama.value;
  var  petugas = document.form1.petugas.value;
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
      document.location.href="data_zona_edit.php?id="+id;  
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
  document.location.href="data_zona_edit.php?id=<?php echo $id?>&GN=OK"; }   
 
function panggil(elem)  
{  
  var lain = new Array('id','nama','petugas','remark');
  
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
  var  nama = document.form1.nama.value;
  var  petugas = document.form1.petugas.value;
  var  remark = document.form1.remark.value;
  if (id.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk ID!");  
    document.form1.id.focus();  
    return false;  
     }  

  if (nama.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk NAMA!");  
    document.form1.nama.focus();  
    return false;  
     }  

  if (petugas.length == 0) {  
    alert("Anda Harus Mengisikan Data Untuk PETUGAS!");  
    document.form1.petugas.focus();  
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
<form id="form1" name="form1" enctype="multipart/form-data" method="post" action="data_zona_edit.php" onSubmit="return cek();">   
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
      <td class="header" colspan="3"><div align="center">UBAH DATA ZONA</div></td>   
    </tr> 
    <tr>  
      <td width="30%" ><strong>ID</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="id" id="id" size="30" value="<?php echo $id?>"  onKeyPress="return focusNext('id','id',event)" onFocus="showhint('ID Tidak Boleh Kosong !', this, event, '100px');panggil('id')"/></td>  
     </tr> 
     <tr>  
      <td width="30%" ><strong>Cabang</strong></td>  
        <td  width="70%" colspan="2">
          <select required="" name="nama_cabang" id="nama_cabang" tabindex="13" onKeyPress="return focusNext('nama_cabang','nama_cabang',event)" onFocus="showhint('Anda Harus Memilih nama_cabang !', this, event, '100px');panggil('nama_cabang')" onchange="this.form.submit()">  
            <?php  
            OpenDb();                      
            $q="select nama_cabang from database_cabang_2021_v order by nama_cabang asc"; 
            $sql=$koneksi->query($q);   
            while ($row=mysqli_fetch_array($sql)){    
            ?>    
            <option value="<?php echo $row[nama_cabang]?>" <?php echo StringIsSelected($row[nama_cabang], $nama_cabang); ?> ><?php echo $row[nama_cabang]?> </option>  
            <?php  
            }
            CloseDb();
            ?>    
          </select>
        </td>  
     </tr> 
    <tr>  
      <td width="30%" ><strong>NAMA</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="nama" id="nama" size="30" value="<?php echo $nama?>"  onKeyPress="return focusNext('nama','nama',event)" onFocus="showhint('NAMA Tidak Boleh Kosong !', this, event, '100px');panggil('nama')"/></td>  
     </tr> 
    <!-- <tr>  
      <td width="30%" ><strong>PETUGAS</strong></td>  
        <td  width="70%" colspan="2"><input type="text" required="" autocomplete="off"  name="petugas" id="petugas" size="30" value="<?php echo $petugas?>"  onKeyPress="return focusNext('petugas','petugas',event)" onFocus="showhint('PETUGAS Tidak Boleh Kosong !', this, event, '100px');panggil('petugas')"/></td>  
     </tr>  -->
     <tr>  
      <td width="30%" ><strong>Petugas</strong></td>  
        <td  width="70%" colspan="2">
          <select required="" name="petugas[]" id="petugas" onchange="get_pj()" tabindex="13" onKeyPress="return focusNext('petugas','petugas',event)" onFocus="showhint('Anda Harus Memilih PETUGAS !', this, event, '100px');panggil('petugas')" multiple="">  
            <?php  
            OpenDb();                      

            $q="select id_pegawai,nama_pegawai,jabatan,case when id_pegawai in (select petugas from cmb_admin2.data_zona_dtl where id_zona='$id') then 'selected' else '' end s from $dbnya.data_pegawai_v where (jabatan is not null or jabatan != 'none') order by nama_pegawai asc"; 
            $sql=$koneksi->query($q);   
            while ($row=mysqli_fetch_array($sql)){   
            ?>    
            <option value="<?php echo $row[id_pegawai]?>" <?php echo $row[s]; ?> ><?php echo $row[nama_pegawai]." - ".$row['jabatan']?> </option>  
            <?php  
            }
            CloseDb();
            ?>    
          </select>
        </td>  
     </tr> 
     <tr>  
      <td width="30%" ><strong>Penanggung Jawab</strong></td>  
        <td  width="70%" colspan="2">
          <div id="pj">
            <select required="" name="petugas_1" id="petugas_1" tabindex="13" onKeyPress="return focusNext('petugas_1','petugas_1',event)" onFocus="showhint('Anda Harus Memilih Penanggung Jawab !', this, event, '100px');panggil('petugas_1')">
              <option value="">--Pilih--</option>  
              <?php  
              OpenDb();                      
              $q="select id_pegawai,nama_pegawai,jabatan from $dbnya.data_pegawai_v where (jabatan is not null or jabatan != 'none') and id_pegawai in (select petugas from cmb_admin2.data_zona_dtl where id_zona='$id') order by nama_pegawai asc"; 
              $sql=$koneksi->query($q);   
              while ($row=mysqli_fetch_array($sql)){   
              ?>    
              <option value="<?php echo $row[id_pegawai]?>" <?php if($row['id_pegawai']==$petugas_1) echo 'selected'; ?> ><?php echo $row[nama_pegawai]." - ".$row['jabatan']?> </option>  
              <?php  
              }
              CloseDb();
              ?>    
            </select>
          </div>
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
<script type="text/javascript">
  function get_pj(){
    var select = document.getElementById('petugas');
    var selected = [...select.options]
                    .filter(option => option.selected)
                    .map(option => option.value);
    // console.log(selected);
    $.ajax({
      url: "get_html.php",
      method: "POST",
      data: {val: selected,db:"<?=$dbnya?>"},
      success: function(data){
        $("#pj").html(data)
      }
    })
  }
</script> 
</body>   
</html>   
