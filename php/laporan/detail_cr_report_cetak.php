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

$zona ="";    
if (isset($_REQUEST["zona"]))    
$zona = $_REQUEST["zona"];

$id_atm ="";    
if (isset($_REQUEST["id_atm"]))    
$id_atm = $_REQUEST["id_atm"];

$db =GetValue("database_cabang_2021_v","min(db_cabang)","nama_cabang='$cabang'");    
$vendor =GetValue("database_cabang_2021_v","min(vendor)","nama_cabang='$cabang'");    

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
    $('#id_atm').select2({width:'50%'});
});
$(document).ready(function() {
    $('#problem').select2({width:'50%'});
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
  <font size="4"><strong>DATA DETAIL SARANA & PRA-SARANA TANGGAL <?php echo $tanggal?></strong></font>

  <br>
  <br>
  <form id="form1" name="form1" enctype="multipart/form-data" method="get" action="detail_cr_report_cetak.php">   
          <table width="100%">		 
		  
			<tr>  
        <td width="30%" ><strong>CABANG</strong></td>  
        <td  width="70%" colspan="2"> 
            <select required="" name="cabang" id="cabang" onchange="this.form.submit()">  
            <option value="">--ALL--</option>
            <?php  
            $sql ="select nama_cabang from database_cabang_2021_v where db_cabang like 'cmb_%' order by nama_cabang asc";  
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
      </tr> 	

			<!-- <tr>  
        <td width="30%" ><strong>ZONA</strong></td>  
        <td  width="70%" colspan="2"> 
            <select name="zona" id="zona" onchange="this.form.submit()">  
            <option value="">--All Zona--</option>
            <?php  
            $sql ="select id,nama from data_zona where db_cabang ='$db' order by nama asc";  
            $result = mysqli_query($koneksi,$sql);    
            while ($row = mysqli_fetch_array($result))    
            {    
            ?>    
            <option value="<?php echo $row[id]?>" <?php echo StringIsSelected($row[id], $zona); ?>><?php echo $row[nama]?> </option>  
            <?php  
            }
            ?>    
          </select>

        </td>  
     </tr> 	
			
     <tr>  
        <td width="30%" ><strong>ID MESIN</strong></td>  
        <td  width="70%" colspan="2"> 
            <select name="id_atm" id="id_atm" onchange="this.form.submit()">  
            <option value="">--All Id Mesin--</option>
            <?php  
            $add_zona="id_zona='$zona'";
            if($zona=="")
              $add_zona="1=1";
            $sql ="select distinct id_atm from new_kolom_data_mesin where id_atm in (select id_atm from $db.data_mesin order by id_atm asc) and db_cabang ='$db' and $add_zona order by id_atm asc";  
            $result = mysqli_query($koneksi,$sql);    
            while ($row = mysqli_fetch_array($result))    
            {    
            ?>    
            <option value="<?php echo $row[id_atm]?>" <?php echo StringIsSelected($row[id_atm], $id_atm); ?>><?php echo $row[id_atm]?> </option>  
            <?php  
            }
            ?>    
          </select>
        </td>  
     </tr> 	 -->
     <!-- <tr>  
        <td width="30%" ><strong>PROBLEM</strong></td>  
        <td  width="70%" colspan="2"> 
            <select name="problem" id="problem" onchange="this.form.submit()">  
            <option value="">--All Problem--</option>
            <?php  
            $sql ="select distinct nama from data_problem_cabang order by nama asc";  
            $result = mysqli_query($koneksi,$sql);    
            while ($row = mysqli_fetch_array($result))    
            {    
            ?>    
            <option value="<?php echo $row[nama]?>" <?php echo StringIsSelected($row[nama], $problem); ?>><?php echo $row[nama]?> </option>  
            <?php  
            }
            ?>    
          </select>
        </td>  
     </tr> 	 -->

      <tr>  
        <td width="30%" ><strong>PERIODE TANGGAL</strong></td>  
        <td  width="70%" colspan="2"> 
		      <input type=date id=tgl_awal name=tgl_awal value='<?php echo $tgl_awal?>' onchange="this.form.submit()" > s/d <input type=date id=tgl_akhir name=tgl_akhir value='<?php echo $tgl_akhir?>' onchange="this.form.submit()" >
        </td>  
      </tr> 
      <!-- <tr>  
        <td width="30%" ></td>  
        <td  width="70%" colspan="2"> 
          <input type=submit value="V I E W">
        </td>  
      </tr>  -->
	 		 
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
		  onClick="change_urut('tanggal_data','<?php echo $urutan?>')">
		  TANGGAL<?php echo change_urut_new('tanggal_data',$urut,$urutan); ?></td>		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('nama','<?php echo $urutan?>')">
		  NAMA<?php echo change_urut_new('nama',$urut,$urutan); ?></td>		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('vendor','<?php echo $urutan?>')">
		  VENDOR<?php echo change_urut_new('vendor',$urut,$urutan); ?></td>		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('divisi','<?php echo $urutan?>')">
		  DIVISI<?php echo change_urut_new('divisi',$urut,$urutan); ?></td>    
		<td width="*" background="../style/style/formbg2.gif" >NOTE</td>
</tr>    
    <?php      
    $sql_tot = "SELECT * FROM cmb_admin2.critical_reports where 1=1 and vendor='$vendor'" ;    
    $sql="SELECT * FROM cmb_admin2.critical_reports  where 1=1 and vendor='$vendor' and tanggal_data between '$tgl_awal' and '$tgl_akhir' ORDER BY id DESC";
       
      //  echo $sql;
        
    $result_tot = mysqli_query($koneksi,$sql_tot);    
    $total = ceil(mysqli_num_rows($result_tot)/(int)$varbaris);    
    $jumlah = mysqli_num_rows($result_tot);    
                
    $akhir = ceil($jumlah/5)*5;    
    $result=mysqli_query($koneksi,$sql);    
  ?><input type="hidden" name="total" id="total" value="<?php echo $total?>"/> <?php 
  if ($page==0)    
    $cnt = 1;    
  else     
    $cnt = (int)$page*(int)$varbaris+1;    
      
  while ($row = mysqli_fetch_array($result)) { ?>    
    <tr height="25">    
		<td width="20" align="center"><?php echo  $cnt ?></td>
		<td><?php echo get_tanggal_text($row[tanggal_data])?></td>
		<td><?php echo $row[nama]?></td>
		<td><?php echo $row[vendor]?></td>
		<td><?php echo $row[divisi]?></td>
	   <td align="left"><?php echo $row[note]?></td>     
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
