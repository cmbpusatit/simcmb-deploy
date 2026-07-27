<?php
require_once("../include/mainconfig.php");  
require_once("../include/common.php");  

$nama_db  = $db_name;   
if (isset($_REQUEST["nama_db"]))    
  $nama_db=$_REQUEST["nama_db"];    

$nama_table  = "";   
if (isset($_REQUEST["nama_table"]))    
  $nama_table=$_REQUEST["nama_table"];    

$koneksi = mysqli_connect($db_host,$db_user,$db_pass,$nama_db);

	
	Function GetValue($tablename, $column, $where) {
		global $koneksi;
		$sql = "SELECT $column FROM $tablename WHERE $where";
		$result_get_value = mysqli_query($koneksi,$sql);
		$row_get_value = mysqli_fetch_row($result_get_value);
		return $row_get_value[0];
	}
	
?>
<script language=JavaScript>
// JavaScript Document
var win = null;
function newWindow(mypage,myname,w,h,features) {
      var winl = (screen.width-w)/2;
      var wint = (screen.height-h)/2;
      if (winl < 0) winl = 0;
      if (wint < 0) wint = 0;
      var settings = 'height=' + h + ',';
      settings += 'width=' + w + ',';
      settings += 'top=' + wint + ',';
      //settings += 'left=' + winl + ',';
	  settings += 'left=10,';
      settings += features;
      win = window.open(mypage,myname,settings);
      win.window.focus();
}



function config(db_name, table_name, kolom_name) {    
  newWindow("../php/adm_config/adm_config_add.php?op=enc&modul="+db_name+"&tabel="+table_name+"&kolom="+kolom_name, "popup","600","800","resizable=0,scrollbars=1,status=0,toolbar=0") 
}  

function refresh(){    
    document.location.href = "../../generator/generator_view.php?nama_table=<?=$nama_table?>";   
}    


</script>


<?php
if (isset($_REQUEST["simpan"])) {   
$folder = getcwd() . "/" . "output/".$nama_table;
//echo $folder;
$msg = 'Sukses Generate : <a target="_new" href="'.$folder.'">'.$folder.'</a>';

if (!file_exists(getcwd() . "/" . "output/".$nama_table)) {
    mkdir($folder, 0755);
}

$key = GetValue("information_schema.COLUMNS","COLUMN_NAME","TABLE_SCHEMA='$nama_db' and TABLE_NAME='$nama_table' and COLUMN_KEY='PRI'");
$no = 0;

//OpenDb();
$sql ="select a.TABLE_NAME, a.COLUMN_NAME, a.ORDINAL_POSITION URUT, a.DATA_TYPE, ifnull(b.kunci,a.COLUMN_KEY) COLUMN_KEY, a.EXTRA, b.type_file COLUMN_COMMENT,
b.table_combo, b.kolom_combo_value, b.kolom_combo_view,b.kolom_combo_where, b.filter, b.onchange
from information_schema.COLUMNS a 
left outer join adm_config b on (a.TABLE_SCHEMA=b.modul and a.TABLE_NAME=b.tabel and a.COLUMN_NAME=b.kolom)
where a.TABLE_SCHEMA='$nama_db' 
      and a.TABLE_NAME='$nama_table' order by a.ORDINAL_POSITION";
//echo $sql;		   
$rs=mysqli_query($koneksi,$sql);		   

while ($row = mysqli_fetch_array($rs))
{
	$no = $no + 1;
	$urut[$no] = $row['URUT'];
	$table_name[$no] = $row['TABLE_NAME'];
	$nama_kolom[$no] = $row['COLUMN_NAME'];
	$data_type[$no] = $row['DATA_TYPE'];
	$column_key[$no] = $row['COLUMN_KEY'];
	
	if ($column_key[$no] =="PRI") $key = $row['COLUMN_NAME'];
	
	$extra[$no] = $row['EXTRA'];
	$comment[$no] = $row['COLUMN_COMMENT'];
	$table_combo[$no] = $row['table_combo'];
	$kolom_combo_value[$no] = $row['kolom_combo_value'];
	$kolom_combo_view[$no] = $row['kolom_combo_view'];
	$kolom_combo_where[$no] = str_replace("`","'",$row['kolom_combo_where']);
	$filter[$no] = $row['filter'];
	$onchange[$no] = $row['onchange'];
}

$fokus = $key;
echo $key;

include "view.php";
include "add.php";
include "edit.php";
include "detil.php";
include "excel.php";
include "index_file.php";
include "cetak.php";
include "excel_template.php";
include "import.php";
include "import_proses.php";
//include "add_new.php";
//include "add_view.php";
//include "detil.php";
//include "edit_new.php";
//include "detil_pdf.php";
//include "report_cetak_pdf.php";
include "report_cetak_rtf.php";
}

?>
<head>
	<link rel="stylesheet" href="../php/select/chosen.css">
	<script language="javascript" src="../php/select/jquery.js"></script> 
	<script src="../php/select/chosen.jquery.js"></script> 
	<script src="../php/select/jquery-ui.js"></script>

	<script language="javascript">
	$(function () {
		$("#nama_table").chosen({search_contains: true,no_results_text: "Data Tidak Ditemukan",width:"300px"});
	});
	</script> 
</head>
<body onload="document.getElementById('nama_table').focus()">    
<html>
              <form class="form-horizontal m-t-md" id="form1" name="form1" enctype="multipart/form-data" method="post" action="generator_view.php">   
			  <table>
			  <tr>
				<td>Nama Database</td>
				<td>:</td>
				<td>
				<input readonly type=text id=nama_db name=nama_db value="<?=$nama_db?>">
				
				</td>
			  </tr>
			  <tr>
				<td>Nama Table</td>
				<td>:</td>
				<td>

		<select name="nama_table" id="nama_table">      
                <option value="" <?=StringIsSelected("", $nama_table)?>>Pilih Table </option>      
            <?php      
            $sqlz ="select TABLE_NAME from information_schema.TABLES  where TABLE_SCHEMA='$nama_db'";      
            $resultz = mysqli_query($koneksi,$sqlz);        
            while ($rowz = mysqli_fetch_array($resultz))        
            {        
            ?>        
                <option value="<?=$rowz['TABLE_NAME']?>" <?=StringIsSelected($rowz['TABLE_NAME'], $nama_table)?>><?=$rowz['TABLE_NAME']?> </option>      
            <?}?>        
          </select> 				
				
				</td>
			  </tr>
			  <tr>
				<td></td>
				<td></td>
				<td>
<?
if (isset($_REQUEST["view"])) {   
?>				
				<input id="view" name="view" value="View Table" type="submit">&nbsp;&nbsp;&nbsp;
				<input id="simpan" name="simpan" value="Generate" type="submit">&nbsp;&nbsp;&nbsp;
<?
}
else
{
?>				
				<input id="view" name="view" value="View Table" type="submit">&nbsp;&nbsp;&nbsp;
<?
}
?>				
				<br>
				<?=$msg?>
				</td>
			  </tr>
				</table>
			  </form>
<?
if (isset($_REQUEST["view"])) {   
?>			  
<table border=1>			  
	<tr>
		<td>URUT</td>
		<td>TABLE_NAME</td>
		<td>COLUMN_NAME</td>
		<td>DATA_TYPE</td>
		<td>COLUMN_KEY</td>
		<td>EXTRA</td>
		<td>COMBO TABLE</td>
		<td>COMBO KOLOM</td>
		<td>COMBO VIEW</td>
		<td>COMBO WHERE</td>
		<td>FILTER</td>
		<td>FILE TYPE?</td>
	</tr>

<?
$sql ="select a.TABLE_NAME, a.COLUMN_NAME, a.ORDINAL_POSITION URUT, a.DATA_TYPE, ifnull(b.kunci,a.COLUMN_KEY) COLUMN_KEY, a.EXTRA, b.type_file COLUMN_COMMENT,
b.table_combo, b.kolom_combo_value, b.kolom_combo_view,b.kolom_combo_where, b.filter
from information_schema.COLUMNS a 
left outer join adm_config b on (a.TABLE_SCHEMA=b.modul and a.TABLE_NAME=b.tabel and a.COLUMN_NAME=b.kolom)
where a.TABLE_SCHEMA='$nama_db' 
      and a.TABLE_NAME='$nama_table' order by a.ORDINAL_POSITION";
//echo $sql;		   		   
$rs=mysqli_query($koneksi,$sql);		   
while ($row = mysqli_fetch_array($rs))
{
	?>
	<tr>
		<td><?=$row['URUT']?></td>
		<td><?=$row['TABLE_NAME']?></td>
		<td><a href="JavaScript:config('<?=$nama_db?>','<?=$row['TABLE_NAME']?>','<?=$row['COLUMN_NAME']?>')"><?=$row['COLUMN_NAME']?></a></td>
		<td><?=$row['DATA_TYPE']?></td>
		<td><?=$row['COLUMN_KEY']?></td>
		<td><?=$row['EXTRA']?></td>
		<td><?=$row['table_combo']?></td>
		<td><?=$row['kolom_combo_value']?></td>
		<td><?=$row['kolom_combo_view']?></td>
		<td><?=$row['kolom_combo_where']?></td>
		<td><?=$row['filter']?></td>
		<td><?=$row['COLUMN_COMMENT']?></td>		
	</tr>
	
	<?
}
?>			  
</table>
<?
}
?>
</html>
</body>
