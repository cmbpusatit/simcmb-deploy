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
?>
<html>
<body>
<style>
body,table {
<?if(isset($_REQUEST["chat_id"])){?>
    font-family: arial, sans-serif;
<?}?>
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
Tahun <select onChange="lol(this.value)" class="form-control">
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
</div>
<table cellspacing="0" border="1">
  <tr>
    <th>No</th>
    <th>Unit</th>
    <th>Jumlah</th>
  </tr>
  <?php
	// $id = $op["id"];
	$sql ="select * from hrd_yayasan.master_unit where status='AKTIF' and bidang <> 'BPH' and bidang <>'NON-BIDANG' order by bidang";
	$rs = mysql_query($sql);
	while ($row = mysql_fetch_array($rs))
	{
		$jml = GetValueN("(select * from rkt_realisasi_v where tahun='$tahun' and bidang='$row[bidang]' and unit='$row[unit]' and id_realisasi is not null group by id_realisasi) x","sum(jumlah)","1=1");
		$bagi =  GetValueN("bendahara.pengajuan a"," count(*)","bidang='$row[bidang]' and unit='$row[unit]' and a.tahun='$tahun'");
		if($bagi==0)$bagi = 1;
		$sql2 = "select * from master_divisi where bidang='$row[bidang]' and unit='$row[unit]'";
		// echo $sql2;
		$rs2 = mysql_query($sql2);
		$isi = "<table border=\"1\">";
		while ($rw = mysql_fetch_array($rs2))
		{
			$isi .= "<tr>
						<td>$rw[divisi]</td>
						<td style=\"text-align:right\">".rp(GetValueN("(select * from rkt_realisasi_v where tahun='$tahun' and bidang='$row[bidang]' and unit='$row[unit]' and divisi='$rw[divisi]' and id_realisasi is not null group by id_realisasi) x","sum(jumlah)","1=1"))."</td>
					</tr>";
		}
		$isi .= "<tr><th colspan=\"2\" style=\"text-align:right\">".rp($jml)."</th></tr>";
		$isi .= "</table>";
		$array []= array(
			"unit" =>"$row[unit]",
			"bagi" =>$bagi,
			"jml" =>$jml,
			"isi" =>$isi,
			// "jml"=> round($jml*100/$bagi,2),
			
		);
		$jumlah []= $jml;
	}
	// echo json_encode($array);
	// if($urutan=="ASC")array_multisort($jumlah,SORT_ASC ,$array);
	// if($urutan=="DESC")
		array_multisort($jumlah,SORT_DESC ,$array);
	// echo json_encode($array);
	foreach($array as $x=>$row){
  ?>
  <tr>
    <td class="angka"><?=$x+1?></td>
    <td><?=$row["unit"]?></td>
    <td class="angka">
	<?=$row["isi"]?></td>
    <!--td class="angka"><?=$row["jmls"]?></td>
    <td class="angka"><?=$row["bagi"]?></td-->
  </tr>
	<?
	// if($x==9) break;
	}?>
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
function lol(url){	
	$("#load").fadeOut(500);
	$("#load").hide();
	url = "rab.php?tahun="+url;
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