<?php    
require_once("../../include/sessionchecker.php");  
require_once("../../include/common.php");  
require_once("../../include/rupiah.php");  
require_once("../../include/mainconfig.php"); 
require_once("../../include/db_functions.php");  
require_once("../../include/sessioninfo.php");  
$s_user = $_SESSION[login];  
$s_panggilan = $_SESSION[panggilan];  
$s_unit = $_SESSION[unit];    
$sub_unit = $_SESSION[sub_unit]; 

$cabang ="";    
if (isset($_REQUEST["cabang"]))    
$cabang = $_REQUEST["cabang"];

$vendor_cabang ="";    
if (isset($_REQUEST["vendor_cabang"]))    
$vendor_cabang = $_REQUEST["vendor_cabang"];

$region ="";    
if (isset($_REQUEST["region"]))    
$region = $_REQUEST["region"];

$area ="";    
if (isset($_REQUEST["area"]))    
$area = $_REQUEST["area"];

$zona ="";    
if (isset($_REQUEST["zona"]))    
$zona = $_REQUEST["zona"];

$id_atm ="";    
if (isset($_REQUEST["id_atm"]))    
$id_atm = $_REQUEST["id_atm"];

$db =GetValue("database_cabang_2021_v","min(db_cabang)","nama_cabang='$cabang'");    

$tgl_awal =date('Y-m-d');    
if (isset($_REQUEST["tgl_awal"]))    
$tgl_awal = $_REQUEST["tgl_awal"];

$tgl_akhir =date('Y-m-d');    
if (isset($_REQUEST["tgl_akhir"]))    
$tgl_akhir = $_REQUEST["tgl_akhir"];

$problem ="";    
if (isset($_REQUEST["problem"]))    
$problem = $_REQUEST["problem"];

$tanggal="$tgl_awal s/d $tgl_akhir";

?>   
<html >   
<link rel="stylesheet" type="text/css" href="../../style/style/style.css">   
<meta http-equiv="pragma" content="no-cache">   
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />   
<title>Preview</title>   
<link rel="stylesheet" type="text/css" href="../../style/style/tooltips.css">   
<script language="javascript" src="../../script/script/tooltips.js"></script>   
<script language="javascript" src="../../script/script/tables.js"></script>   
<script language="javascript" src="../../script/script/tools.js"></script> 
<script language="javascript" src="../script/jquery-2.1.3.min.js"></script>  
<meta http-equiv=Content-Type content="text/html; charset=windows-1252"> 
<meta name=ProgId content=Excel.Sheet> 
<meta name=Generator content="Microsoft Excel 11"> 
<link rel=File-List href="header_files/filelist.xml"> 
<link rel=Edit-Time-Data href="header_files/editdata.mso"> 
<link rel=OLE-Object-Data href="header_files/oledata.mso"> 

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script>

<script language="javascript">
$(document).ready(function() {
    $('#cabang').select2({width:'50%'});
});
$(document).ready(function() {
    $('#zona').select2({width:'50%'});
});
$(document).ready(function() {
    $('#region').select2({width:'50%'});
});
$(document).ready(function() {
    $('#area').select2({width:'50%'});
});
</script>
 
</head>   
<body>   
<TABLE align=center border=0 width="98%" cellpadding="0" cellspacing="0" > 
    <tr>   
    <td COLSPAN=2 align="right">   
        <!--<a href="sb_donasi_progress_report_cetak_pdf.php" ><img src="../images/ico/pdf.png" border="0"/>Cetak PDF</a> 
        <a href="data_struk_atm_penarikan_report_cetak_xls.php?id_atm=<?php echo $id_atm?>&tgl_awal=<?php echo $tgl_awal?>&tgl_akhir=<?php echo $tgl_akhir?>" ><img src="../images/ico/excel.png" border="0"/>Cetak Excel</a>
		-->
        <a href="#" onClick="window.print();"><img src="../images/ico/print.png" border="0"/>Cetak</a>  
        <!--
		
		-->
		<a href="#" onclick="window.close();"><img src="../images/ico/exit.png" width="16" height="16" border="0" />Tutup</a></td>   
  </tr>   
</table>   
<table border="0" cellpadding="10" cellpadding="5" width="100%" align="left">   
<?php  include("../common/inc_header.php"); ?>
<tr><td align="left" valign="top">   
<center>   
  <font size="4"><strong>DATA DETAIL KELOLAAN</strong></font>

  <br>
  <br>
  <form id="form1" name="form1" enctype="multipart/form-data" method="get" action="detail_kelolaan_report_cetak.php">   
    <input type=hidden name=cabang value="<?=$cabang?>"/>
    <input type=hidden name=vendor_cabang value="<?=$vendor_cabang?>"/>
          <table width="100%">		 
		  
			<tr>  
        <td width="30%" ><strong>REGION</strong></td>  
        <td  width="70%" colspan="2"> 
            <select required="" name="region" id="region" onchange="this.form.submit()">
            <option value="" <?php echo StringIsSelected('', $region); ?>>All</option>  
            <?php  
            $sql ="select id_region,nama_region from db_wilayah_2021 where id_region in (select id_region from db_wilayah_2021 where nama_cabang='$cabang') group by nama_region order by nama_region asc";  
            $result = mysqli_query($koneksi,$sql);    
            while ($row = mysqli_fetch_array($result))    
            {    
            ?>    
            <option value="<?php echo $row[id_region]?>" <?php echo StringIsSelected($row[id_region], $region); ?>><?php echo $row[nama_region]?> </option>  
            <?php  
            }
            ?>    
          </select>

        </td>  
      </tr> 		
			<tr>  
        <td width="30%" ><strong>AREA</strong></td>  
        <td  width="70%" colspan="2"> 
            <select required="" name="area" id="area" onchange="this.form.submit()">  
            <option value="" <?php echo StringIsSelected('', $area); ?>>All</option> 
            <?php  
            $sql ="select id_area,nama_area from db_wilayah_2021 where 1=1 and id_area in (select id_area from db_wilayah_2021 where nama_cabang='$cabang')";  
            if ($region !="")
            {
              $sql.=" and id_region ='$region' ";
            }
            $sql.=" group by nama_area order by nama_area asc";
            $result = mysqli_query($koneksi,$sql);    
            while ($row = mysqli_fetch_array($result))    
            {    
            ?>    
            <option value="<?php echo $row[id_area]?>" <?php echo StringIsSelected($row[id_area], $area); ?>><?php echo $row[nama_area]?> </option>  
            <?php  
            }
            ?>    
          </select>

        </td>  
      </tr> 		
			<!-- <tr>  
        <td width="30%" ><strong>CABANG</strong></td>  
        <td  width="70%" colspan="2"> 
            <select required="" name="cabang" id="cabang" onchange="this.form.submit()">  
            <?php  
            $sql ="select nama_cabang from db_wilayah_2021 where id_region='$region' and id_area='$area' order by nama_cabang asc";  
            $result = mysqli_query($koneksi,$sql);    
            while ($row = mysqli_fetch_array($result))    
            {    
            ?>    
            <option value="<?php echo $row[nama_cabang]?>" <?php echo StringIsSelected($row[nama_cabang], $cabang); ?>><?php echo $row[nama_cabang]?> </option>  
            <?php  
            }
            ?>    
          </select>

        </td>  
      </tr> 	 -->

			<tr>  
        <td width="30%" ><strong>ZONA</strong></td>  
        <td  width="70%" colspan="2"> 
            <select name="zona" id="zona" onchange="this.form.submit()">  
            <option value="">--All Zona--</option>
            <?php  
            $sql ="select id_zona,nama_zona from db_wilayah_2021 where db_cabang ='$db'";  
            if ($region !="")
            {
              $sql.=" and id_region ='$region' ";
            }
            if ($area !="")
            {
              $sql.=" and id_area ='$area'";
            }
            $sql.=" order by nama_zona asc";
            $result = mysqli_query($koneksi,$sql);    
            while ($row = mysqli_fetch_array($result))    
            {    
            ?>    
            <option value="<?php echo $row[id_zona]?>" <?php echo StringIsSelected($row[id_zona], $zona); ?>><?php echo $row[nama_zona]?> </option>  
            <?php  
            }
            ?>    
          </select>

        </td>  
     </tr> 	
	 		 
		  </table>           
		  </form> 

 </center><br /><br />   
</font>   
<table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="center" bordercolor="#000000" />    
    <tr height="30" align="center" class="header">    
		<td align="center" background="../style/style/formbg2.gif" >No</td>    		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('id_atm','<?php echo $urutan?>')">
		  ID ATM<?php echo change_urut_new('id_atm',$urut,$urutan); ?></td>		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('denom','<?php echo $urutan?>')">
		  DENOM<?php echo change_urut_new('denom',$urut,$urutan); ?></td>		
		<td width=250 onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('lokasi','<?php echo $urutan?>')">
		  LOKASI<?php echo change_urut_new('lokasi',$urut,$urutan); ?></td>		
		<td  background="../style/style/formbg2.gif" width="*">JUMLAH</td>
		<td  background="../style/style/formbg2.gif" width="*">KUNCI MESIN</td>
		<td  background="../style/style/formbg2.gif" width="*">INFO</td>
</tr>    
    <?php      

    if($db=='cmb_jatinegara' || $db=='cmb_jaksel' || $db=='cmb_surabaya'){
      $add_wh="b.vendor_mesin ='$vendor_cabang'";
    }else{
      $add_wh="1=1";
    }

      $sql="SELECT a.*,b.rv_cassette_1,b.rv_cassette_2,b.rv_cassette_3,b.rv_cassette_4,b.denom,b.lokasi,b.kunci_atm,(select min(kategori) from cmb_admin2.new_kolom_data_mesin where db_cabang='".$db."' and id_atm=a.id_atm) kategori_mesin,(select min(service_hours) from cmb_admin2.new_kolom_data_mesin where db_cabang='".$db."' and id_atm=a.id_atm) sh FROM db_wilayah_mesin_2021_v a join $db.data_mesin b on a.id_atm=b.id_atm where $add_wh";
      if ($region !="")
      {
        $sql.=" and id_region ='$region' ";
      }
      if ($area !="")
      {
        $sql.=" and id_area ='$area'";
      }
      if ($zona !="")
      {
        $sql.=" and id_zona = '$zona' ";
      }
      $sql.=" GROUP BY id_atm ORDER BY id_atm ASC"; 

    // echo $sql;
    $result=mysqli_query($koneksi,$sql);  

    
  ?><input type="hidden" name="total" id="total" value="<?php echo $total?>"/> <?php  
    $cnt = 1;        
      
  while ($row = mysqli_fetch_array($result)) { 
  $jumlah = $row[rv_cassette_1] + $row[rv_cassette_2] + $row[rv_cassette_3] + $row[rv_cassette_4];
  if(substr($row['id_atm'],0,3)=='S1R'){
    $dn="CRM";
  }else{
    $dn=number_format($row[denom]);
  }
  ?>    
    <tr height="25">    
		<td width="20" align="center"><?php echo  $cnt ?></td>
		<td><?php echo $row[id_atm]?></td>
		<td align=right><?php echo $dn; ?>&nbsp;&nbsp;</td>
		<td><?php echo $row[lokasi]?></td>
	    <td align=right><?php echo number_format($jumlah); ?>&nbsp;&nbsp;</td>
		<td><?php echo $row[kunci_atm]?></td>
		<td>
      <?php 
        echo "Zona : ".$row['nama_zona']."<hr>Kategori Mesin : ".$row[kategori_mesin]."<hr>Service Hours : ".$row['sh'];
      ?>
    </td>
	</tr>    
<?php    $cnt++; }    
CloseDb(); ?>      
</table>   
  </td>   
</tr>   
<tr>   
       <td colspan=2 ><?php  include("../common/inc_footer.php"); ?></td>     
</tr>  
<!-- END TABLE CENTER -->       
</table>   
</body>   
</html>   
<?php     
CloseDb();   
?>   
