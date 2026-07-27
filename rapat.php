<?
header('Access-Control-Allow-Origin: *');
require_once("include/common.php"); 
require_once("include/rupiah.php");
require_once("include/mainconfig.php");
require_once("include/db_functions.php");  
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
$db_host = "192.168.223.4";
$db_name = "dashboard_syifa";
OpenDb();
$coba = array(
	"menu" => "what",
	"id" => "id_kegiatan",
	"urutan" => "ASC"
);
$tahun = GetValue("adm_system","kode","kategori='TAHUN' and role='AKTIF'");
if(isset($_REQUEST["tahun"]))
	$tahun = mysql_real_escape_string($_REQUEST["tahun"]);

$jenis_rapat = "";
if(isset($_REQUEST["jenis_rapat"]))
	$jenis_rapat = mysql_real_escape_string($_REQUEST["jenis_rapat"]);

$bidang = "";
if(isset($_REQUEST["bidang"]))
	$bidang = mysql_real_escape_string($_REQUEST["bidang"]);

$unit = "";
if(isset($_REQUEST["unit"]))
	$unit = mysql_real_escape_string($_REQUEST["unit"]);
?>
<html>
<body>
<style>
body,table {
<?#if(isset($_REQUEST["chat_id"])){?>
    font-family: arial, sans-serif;
<?#}?>
    border-collapse: collapse;
    width: 100%;
}

td, th {
    border: 1px solid #dddddd;
    /* text-align: left; */
    padding: 8px;
}

tr:nth-child(even) {
    background-color: #dddddd;
}

tr:nth-child(odd) {
    background-color: #fff;
}

.ASC{
	color:red;
}

.DESC{
	color:blue;
}

<?if(isset($_REQUEST["chat_id"])){?>
.angka, h4{
	text-align:center;
}
<?}?>
</style>
<h4 class="angka <?#=$urutan?>"><?#=$op["judul"]?></h4>
<div class="col-lg-4">
Tahun <select onChange="lol()" id="tahun" class="form-control">
<?php
OpenDb();
$sql ="select kode from adm_system where kategori='TAHUN'";  
$result = QueryDB($sql);    
while ($row = mysql_fetch_array($result))    
{    
?>
<option value="<?=($row["kode"])?>" <?=StringIsSelected($row["kode"], $tahun)?>><?=$row["kode"]?></option>
<?}?>    
</select>
Jenis Rapat <select onChange="lol('jenis_rapat')" id="jenis_rapat" class="form-control">
<option value="" <?=StringIsSelected("", $jenis_rapat)?>>Pilih Jenis Rapat</option>
<?php
OpenDb();
$sql ="select * from rapat_jenis";  
$result = QueryDB($sql);    
while ($row = mysql_fetch_array($result))    
{
?>
<option value="<?=($row["kode_jenis_rapat"])?>" <?=StringIsSelected($row["kode_jenis_rapat"], $jenis_rapat)?>><?=$row["nama_jenis_rapat"]?></option>
<?}?>    
</select>
<?php
$cek = GetValue("rapat_jenis", "aktif", "kode_jenis_rapat='$jenis_rapat'");
$buka_bidang = array("0",1);
if(in_array($cek, $buka_bidang))
{?>
Bidang<select onChange="lol('bidang')" id="bidang" class="form-control">
<option value="" <?=StringIsSelected("", $bidang)?>>Pilih Bidang</option>
<?php
OpenDb();
$sql ="select * from master_bidang where status='AKTIF'";  
$result = QueryDB($sql);    
while ($row = mysql_fetch_array($result))    
{
?>
<option value="<?=($row["bidang"])?>" <?=StringIsSelected($row["bidang"], $bidang)?>><?=$row["bidang"]?></option>
<?}?>    
</select>
<?}else $bidang="";?>
<?php
$buka_unit = array("0");
if(in_array($cek, $buka_unit))
{?>
Unit<select onChange="lol('unit')" id="unit" class="form-control">
<option value="" <?=StringIsSelected("", $unit)?>>Pilih Unit</option>
<?php
OpenDb();
$sql ="select * from master_unit where bidang='$bidang' and status='AKTIF'";  
$result = QueryDB($sql);    
while ($row = mysql_fetch_array($result))    
{
?>
<option value="<?=($row["unit"])?>" <?=StringIsSelected($row["unit"], $unit)?>><?=$row["unit"]?></option>
<?}?>    
</select>
<?}else $unit="";?>
</div>
<table cellspacing="0" border="1">
<thead>
	<tr>
		<th>No</th>
		<th width="20%">Jenis Rapat (Tanggal)<br/>Bidang/Unit/Sub Unit</th>
		<th width="15%">Notulis</th>
		<th width="15%">PIC(Tanggal)</th>
		<th>Decision</th>
	</tr>
</thead>
<?php
// $id = $op["id"];
$extra ="";
if($jenis_rapat!="") $extra .= " and jenis_rapat='$jenis_rapat'";
if($bidang!="") $extra .= " and bidang='$bidang'";
if($unit!="") $extra .= " and unit='$unit'";
$sql ="select *, b.remark decision, a.tanggal tgl_rapat, b.tanggal tgl from rapat_header a, rapat_subject b where a.id=b.id_rapat and b.tipe='DECISION' and year(b.created_date)='$tahun'$extra order by a.id desc";
// echo $sql;
$rs = mysql_query($sql);
while ($row = @mysql_fetch_array($rs))
{
	// var_dump($row);
	$array []= array(
		"bidang" =>"$row[bidang]",		
		"unit" =>"$row[unit]",		
		"sub_unit" =>"$row[sub_unit]",		
		"jenis_rapat" =>GetValue("rapat_jenis","nama_jenis_rapat","kode_jenis_rapat='$row[jenis_rapat]'"),		
		"pic" =>GetValue("pegawai_master","nama_pegawai","id_pegawai='$row[pic]'"),		
		"notulis" =>GetValue("pegawai_master","nama_pegawai","id_pegawai='$row[notulis]'"),		
		"decision" =>"$row[decision]",		
		"tgl_rapat" =>"$row[tgl_rapat]",		
		"tanggal" =>"$row[tgl]",		
	);
}
if(mysql_num_rows($rs)>0){
	foreach(@$array as $x=>$row){
?>
	<tr>
		<td class="angka"><?=$x+1?></td>
		<td><?=$row["jenis_rapat"]?> (<?=hrList($row["tgl_rapat"])?>)
		<?if($row["bidang"]!="")echo "<br/>".$row["bidang"]?>
		<?if($row["unit"]!="")echo "/".$row["unit"]?>
		<?if($row["unit"]!="")echo "/".$row["unit"]?></td>
		<td><?=$row["notulis"]?></td>
		<td><?=$row["pic"]?><?if($row["tanggal"]!="")echo " (".hrList($row["tanggal"]).")"?></td>
		<td><?=$row["decision"]?></td>
	</tr>
	<?
	}
}else{?>
	<tr>
		<th colspan="8"> Tidak Ada Data</th>
	</tr>
<?}?>
</table>
<script src="http://portal.assyifa/save_image/html2canvas.js"></script>
<script src="http://portal.assyifa/js/jquery-2.1.1.js"></script>
<script src="http://portal.assyifa/js/plugins/jquery-ui/jquery-ui.min.js"></script>
<script type="text/javascript">
<?if(isset($_REQUEST["chat_id"])){?>
html2canvas(document.body, {
  onrendered: function(canvas) {
    document.body.appendChild(canvas);
	var canvasData = canvas.toDataURL("image/png");
	// console.log(canvasData);
	var ajax = new XMLHttpRequest();
	ajax.open("POST",'http://bit.assyifa/save_image/testSave.php?chat_id=<?=$_REQUEST["chat_id"]?>',false);
	ajax.setRequestHeader('Content-Type', 'application/upload');
	ajax.send(canvasData);
  }
});
<?}?>
function lol(tipe = "tahun"){	
	$("#load").fadeOut(500);
	$("#load").hide();
	if(tipe=="tahun"){
		$("#jenis_rapat").val("");
		$("#bidang").val("");
		$("#unit").val("");
	}
	if(tipe=="jenis_rapat"){
		$("#bidang").val("");
		$("#unit").val("");
	}
	if(tipe=="bidang")$("#unit").val("");
	var tahun = $("#tahun").val();
	var jenis_rapat = $("#jenis_rapat").val();
	var bidang = $("#bidang").val();
	if(bidang=== undefined ) bidang="";
	var unit = $("#unit").val();
	if(unit=== undefined) unit="";
	console.log(bidang);
	// return false;
	url = "rapat.php?tahun="+tahun+"&jenis_rapat="+jenis_rapat+"&bidang="+bidang+"&unit="+unit;
	document.location.href= url;
	$.get(url, function(data) {
		$("#load").html(data);
		$("#load").attr("url",url);
		// alert( "Load was performed." );
		$("#load").fadeIn(500);
	});
}

</script>

</body>

</html>