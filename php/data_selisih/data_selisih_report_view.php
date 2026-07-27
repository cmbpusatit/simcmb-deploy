<?php     
require_once("../../include/sessionchecker.php");  
require_once("../../include/common.php");  
require_once("../../include/rupiah.php");  
require_once("../../include/mainconfig.php");  
require_once("../../include/db_functions.php");  
require_once("../../include/theme.php");  
require_once("../../include/sessioninfo.php");  
OpenDb();    
$s_user = $_SESSION[login];  
$g_title  			= "data_selisih";
$g_nama_applikasi 	= "cmb";
$g_nama_user 			= $s_user;
if ($s_user == "Admin")
 {
 $g_nama_user = "Administrator";
 }
$g_tanggal_ini 		= date("d")." ".getBulanSingkat(date("m"))." ".date("Y");
$g_hari_ini 			= GetHari(date("Ymd"));

$id ="";   
if (isset($_REQUEST["id"]))   
  $id=$_REQUEST["id"];    

$p_tahun =date('Y');   
if (isset($_REQUEST["p_tahun"]))   
  $p_tahun=$_REQUEST["p_tahun"];    

$p_bulan =date('m');   
if (isset($_REQUEST["p_bulan"]))   
  $p_bulan=$_REQUEST["p_bulan"];    

$p_tanggal =date('Y-m-d');   
if (isset($_REQUEST["p_tanggal"]))   
  $p_tanggal=$_REQUEST["p_tanggal"];    

$p_db ="";   
if (isset($_REQUEST["p_db"]))   
  $p_db=$_REQUEST["p_db"];    

$p_cabang ="";   
if (isset($_REQUEST["p_cabang"]))   
  $p_cabang=$_REQUEST["p_cabang"];    

$varbaris=15;    
if (isset($_REQUEST["varbaris"]))    
  $varbaris = $_REQUEST["varbaris"];    
    
$page=0;    
if (isset($_REQUEST["page"]))    
  $page = $_REQUEST["page"];    
      
$hal=0;    
if (isset($_REQUEST["hal"]))    
  $hal = $_REQUEST["hal"];    
    
$op = "";    
if (isset($_REQUEST["op"]))    
$op = $_REQUEST["op"];    
    
if ($op == "xm8r389xemx23xb2378e23") {    
  $sql = "DELETE FROM data_selisih WHERE tanggal_data = '$p_tanggal' and db_cabang='$p_db' and nama_cabang='$p_cabang'";    
  $result = mysqli_query($koneksi,$sql);    
}    
    
$urut = "id";
if (isset($_REQUEST["urut"]))    
  $urut = $_REQUEST["urut"];      
    
$urutan = "DESC";      
if (isset($_REQUEST["urutan"]))    
  $urutan = $_REQUEST["urutan"];    
?>    
    
<html xmlns="http://www.w3.org/1999/xhtml">    
<link rel="stylesheet" type="text/css" href="../style/style/style.css">    
<meta http-equiv="pragma" content="no-cache">    
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />    
<title> DATA SELISIH REKON </title>    
<link href="../../../images/assyifa.jpg" rel="shortcut icon" />
<script src="../script/script/SpryValidationSelect.js" type="text/javascript"></script>    
<link href="../script/script/SpryValidationSelect.css" rel="stylesheet" type="text/css" />    
<link rel="stylesheet" type="text/css" href="../style/style/tooltips.css"> 
<link rel="stylesheet" type="text/css" href="../style/style/tooltips.css">    
<link href="calendar.css" rel="stylesheet" type="text/css" />  
<script language="javascript" src="../calendar.js"></script>  
<script language="javascript" src="../script/script/tooltips.js"></script>    
<script language="javascript" src="../script/script/tables.js"></script>    
<script language="javascript" src="../script/script/tools.js"></script>    

	<link rel="stylesheet" href="../select/chosen.css">
	<script language="javascript" src="../select/jquery.js"></script> 
	<script src="../select/chosen.jquery.js"></script> 
	<script src="../select/jquery-ui.js"></script><script language="javascript">    
    
function panggil(elem)   
{   
  var lain = new Array('hr','bln', 'thn');   
  for (i=0;i<lain.length;i++) {   
    if (lain[i] == elem) {   
      document.getElementById(elem).style.background='#4cff15';   
    } else {   
      document.getElementById(lain[i]).style.background='#FFFFFF';   
    }   
  }   
}   
    
function refresh(){    
    document.location.href = "data_selisih_report_view.php?p_tahun=<?=$p_tahun?>&p_bulan=<?=$p_bulan?>&id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";   
}    
    
function hapus(tgl,db,cbg) {    
  if (confirm("Apakah anda yakin akan menghapus Data ini?"))    
    document.location.href = "data_selisih_report_view.php?p_tahun=<?=$p_tahun?>&p_bulan=<?=$p_bulan?>&p_tanggal="+tgl+"&p_db="+db+"&p_cabang="+cbg+"&op=xm8r389xemx23xb2378e23&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
function change_urut(urut,urutan) {      
  var varbaris=document.getElementById("varbaris").value;    
      
  if (urutan =="ASC"){    
    urutan="DESC"    
  } else {    
    urutan="ASC"    
  }    
      
  document.location.href="data_selisih_report_view.php?p_tahun=<?=$p_tahun?>&p_bulan=<?=$p_bulan?>&id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut="+urut+"&urutan="+urutan+""    
}    
    
function tambah() {    
  newWindow("data_selisih_add.php?p_tahun=<?=$p_tahun?>&p_bulan=<?=$p_bulan?>&id=<?php echo $id?>&ok=ok", "TambahPegawai","800","400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    

function upload() {    
  newWindow("data_selisih_import.php?p_tahun=<?=$p_tahun?>&p_bulan=<?=$p_bulan?>&id=<?php echo $id?>&ok=ok", "TambahPegawai","800","400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    

    
function view(id) {    
  newWindow("data_selisih_detil.php?id="+id+"&ok=ok", "TambahPegawai","800","800","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    
    
function edit(id) {    
  newWindow("data_selisih_edit.php?id="+id+"&ok=ok", "TambahPegawai","800","400","resizable=1,scrollbars=1,status=0,toolbar=0")    
}    
    
function cetak(urut,urutan) {    
  var total=document.getElementById("total").value;    
  newWindow("data_selisih_report_cetak.php?p_tahun=<?=$p_tahun?>&p_bulan=<?=$p_bulan?>&id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>", "CetakData","800","800","resizable=1,scrollbars=1,status=0,toolbar=0")    
}    
    
function cetak_xls(urut,urutan) {    
  var total=document.getElementById("total").value;    
  newWindow("data_selisih_report_cetak_xls.php?p_tahun=<?=$p_tahun?>&p_bulan=<?=$p_bulan?>&id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>", "CetakData","790","650","resizable=1,scrollbars=1,status=0,toolbar=0")    
}

function detil_selisih(tgl,db,cbg) {    
  newWindow("data_selisih_report_cetak.php?p_tanggal="+tgl+"&p_db="+db+"&p_cabang="+cbg, "TambahPegawai","2000","1400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}  
    
function change_hal() {    
  var hal = document.getElementById("hal").value;    
  var varbaris=document.getElementById("varbaris").value;    
  document.location.href="data_selisih_report_view.php?p_tahun=<?=$p_tahun?>&p_bulan=<?=$p_bulan?>&id=<?php echo $id?>&page="+hal+"&hal="+hal+"&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
function change_baris() {    
  var varbaris=document.getElementById("varbaris").value;    
  document.location.href="data_selisih_report_view.php?p_tahun=<?=$p_tahun?>&p_bulan=<?=$p_bulan?>&id=<?php echo $id?>&page=0&hal=0&varbaris="+varbaris+"&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
</script>    
</head>    
    
<body onload="document.getElementById('id').focus()">    
<TABLE align=center border=0 width="98%" height="100%" cellpadding="0" cellspacing="0" >
<?php  include("../inc_all_header_new.php"); ?>
<TR height=5>
	<TD colspan=2><font size=3>DATA SELISIH REKON</font></TD>
</TR>
<TR height=3 bgcolor=gray>
	<TD colspan=2></TD>
</TR>
    <tr height=30 valign=top>    
        <td width="60%" >  
          <input type="hidden" name="total" id="total" value="<?php echo $total?>"/>        
				<form id="form1" name="form1" enctype="multipart/form-data" method="post" action="data_selisih_report_view.php">   
          <table width="100%">	 
          <tr>
            <td width="30%" ><strong>Periode Bulan</strong></td>
            <td  width="70%" colspan="2">
              <select name="p_bulan" id="p_bulan" onChange="this.form.submit()">
                <option value="">--ALL Bulan--</option>
                <?php
                $q="select kode,nama from cmb_jatinegara.adm_system where kategori='BULAN' order by kode asc";
                $sql=$koneksi->query($q);
                while($data=mysqli_fetch_array($sql)){
                ?>
                <option value="<?php echo $data['kode']?>" <?php if($data['kode']==$p_bulan) echo 'selected'?>><?php echo strtoupper($data['nama'])?></option>
                <?php
                }
                ?>
              </select>
              <select name="p_tahun" id="p_tahun" onChange="this.form.submit()">
                <option value="">--ALL Tahun--</option>
                <?php
                $a=date('Y')-5;
                for($i=$a;$i <= date('Y');$i++){
                ?>
                <option value="<?php echo $i?>" <?php if($i==$p_tahun) echo 'selected'?>><?php echo $i?></option>
                <?php
                }
                ?>
              </select>
              &nbsp;&nbsp;
              <a href="#" onClick="refresh()"><img src="../images/ico/refresh.png" border="0" onMouseOver="showhint('Refresh!', this, event, '50px')"/>Refresh</a>    
        <a href="JavaScript:upload()"><img src="../images/ico/tambah.png" border="0" onMouseOver="showhint('Upload!', this, event, '50px')" />Upload</a> 
            </td>
            </tr>
		  </table>           
		  </form>            </td>      
      <td  align="right">     
          <!-- <a href="JavaScript:tambah()"><img src="../images/ico/tambah.png" border="0" onMouseOver="showhint('Tambah!', this, event, '50px')" />Tambah</a>   -->
        <!--
		<a href="JavaScript:cetak('<?php echo $urut?>','<?php echo $urutan?>')"><img src="../images/ico/print.png" border="0" onMouseOver="showhint('Cetak!', this, event, '50px')" />Cetak</a>    
        <a HREF="data_selisih_report_cetak_xls.php?urut=<?php echo $urut?>&urutan=<?php echo $urutan?>&varbaris=<?php echo $varbaris?>&page=<?php echo $page?>&total=<?php echo $total?>"><IMG src="../images/ico/excel.png" border=0>Cetak XLS</A>
        <a href="JavaScript:upload()"><img src="../images/ico/tambah.png" border="0" onMouseOver="showhint('Tambah!', this, event, '50px')" />Upload</a>    
		-->
      </td>    
    </tr>    
        <tr valign=top>
   <td colspan=2>	 
    <table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="center" bordercolor="#000000" >    
    <tr height="30" align="center" class="header">    
		<td align="center" background="../style/style/formbg2.gif" >No</td>    		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('cabang','<?php echo $urutan?>')">
		  CABANG<?php echo change_urut_new('cabang',$urut,$urutan); ?></td>		
      <?php
      $kalender=CAL_GREGORIAN;
      $hari=cal_days_in_month($kalender,$p_bulan,$p_tahun);
      for($i=1;$i<=$hari;$i++){
      ?>
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('tgl<?=$i?>','<?php echo $urutan?>')">
		  <?php echo $i?><?php echo change_urut_new('tgl'.$i.'',$urut,$urutan); ?></td>		
      <?php
      }
      ?>
		<td width="*">GRAND TOTAL</td>
</tr>    
    <?php      

    $sql_tot = "select 
    aa.cabang,
    aa.db_cabang
    from (
      select 
      a.db_cabang,
      a.nama_cabang cabang
      from database_cabang_2021_v a
      where
      a.db_cabang like 'cmb_%'
    ) aa
  GROUP BY aa.cabang 
  ORDER BY aa.cabang ASC";    
  $sql="select 
    aa.cabang,
    aa.db_cabang
    from (
      select 
      a.db_cabang,
      a.nama_cabang cabang
      from database_cabang_2021_v a
      where
      a.db_cabang like 'cmb_%'
    ) aa
  GROUP BY aa.cabang 
  ORDER BY aa.cabang ASC";    
        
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
      
  while ($row = mysqli_fetch_array($result)) {  
    ?>    
    <tr height="25">    
		<td width="20" align="center"><?php echo  $cnt ?></td>
		<td><?php echo $row[cabang]?></td>
    <?php
      $sum_jml=0;
      for($i=1;$i<=$hari;$i++){
        $tanggal="$p_tahun-$p_bulan-$i";
        $jml = GetValue("(SELECT case when ifnull((a.return_50+a.return_100),0) > ifnull((a.return_ej),0) then ifnull(((a.return_50+a.return_100)-a.return_ej),0) else ifnull((a.return_ej-(a.return_50+a.return_100)),0) end selisih,nama_cabang,db_cabang,tanggal_data FROM data_selisih a) aa","ifnull(sum(aa.selisih),0)","aa.tanggal_data='$tanggal' and aa.db_cabang='".$row['db_cabang']."' and trim(aa.nama_cabang)='".$row['cabang']."'");  
        $jml2 = GetValue("(SELECT case when ifnull((a.return_50+a.return_100),0) > ifnull((a.return_ej),0) then ifnull(((a.return_50+a.return_100)-a.return_ej),0) else ifnull((a.return_ej-(a.return_50+a.return_100)),0) end selisih,nama_cabang,db_cabang,tanggal_data FROM data_selisih a) aa","ifnull(sum(aa.selisih),0)","aa.tanggal_data='$tanggal'");  
        $sum_jml=$sum_jml+$jml;
      ?>
      <td align="center">
        <a href="javascript:detil_selisih('<?=$tanggal?>','<?=$row['db_cabang']?>','<?=$row['cabang']?>')" style="font-size:10px"><?php echo number_format($jml);?></a>&nbsp;&nbsp;&nbsp;
        <?php if($jml <> 0){?>
        <a href="JavaScript:hapus('<?=$tanggal?>','<?=$row['db_cabang']?>','<?=$row['cabang']?>')" style="font-size:10px"><img src="../images/ico/hapus.png" border="0" onMouseOver="showhint('Hapus Data !', this, event, '80px')"/></a>    
        <?php }?>
      </td>
      <?php
      }
      ?>
      <td align=center style="font-size:10px"><strong><?php echo number_format($sum_jml)?></strong></td>
	</tr>    
<?php    $cnt++; }    
CloseDb(); ?>      
<tr height="25">
      <td colspan=2 align=center>
        <strong>Grand Total</strong>
      </td>
      <?php
      $sum_jml=0;
      for($i=1;$i<=$hari;$i++){
        $tanggal="$p_tahun-$p_bulan-$i";
        $jml2 = GetValue("(SELECT case when ifnull((a.return_50+a.return_100),0) > ifnull((a.return_ej),0) then ifnull(((a.return_50+a.return_100)-a.return_ej),0) else ifnull((a.return_ej-(a.return_50+a.return_100)),0) end selisih,nama_cabang,db_cabang,tanggal_data FROM data_selisih a) aa","ifnull(sum(aa.selisih),0)","aa.tanggal_data='$tanggal'");    
        $sum_jml=$sum_jml+$jml2;
      ?>
      <td align="center" style="font-size:10px">
        <strong><?php echo number_format($jml2);?></strong>
      </td>
      <?php
      }
      ?>
      <td align="center" style="font-size:10px">
        <strong><?php echo number_format($sum_jml);?></strong>
      </td>
</tr>
</table>    
</td>       
</tr>            
	                    
<!--End Content -->	       
<script language='JavaScript'>  
      Tables('table', 1, 0);         
</script>      
    <?php    if ($page==0){          
    $disback="style='visibility:hidden;'";          
    $disnext="style='visibility:visible;'";              
    }                             
    if ($page<$total & $page>0){  
    $disback="style='visibility:visible;'";                             
    $disnext="style='visibility:visible;'";                                  
    }  
    if ($page==$total-1 & $page>0){ 
    $disback="style='visibility:visible;'";   
    $disnext="style='visibility:hidden;'";         
    }                                                   
    if ($page==$total-1 & $page==0){                         
    $disback="style='visibility:hidden;'";   
    $disnext="style='visibility:hidden;'";   
    }         
  ?>        
<tr height=30 > 
    <td colspan=2> 
    <table border="0"width="100%" align="center"cellpadding="0" cellspacing="0">
    <tr>                                                                           
         <td width="30%" align="left">Halaman                                         
        <select name="hal" id="hal" onChange="change_hal()">                             
        <?php    for ($m=0; $m<$total; $m++) {?>                                               
             <option value="<?php echo  $m ?>" <?php echo  IntIsSelected($hal,$m); ?>><?php echo  $m+1 ?></option>  
        <?php   } ?>    
       </select>    
      dari <?php echo $total?> halaman    
        </td>                        
        <td width="30%" align="right">Jumlah baris per halaman    
        <select name="varbaris" id="varbaris" onChange="change_baris()">    
        <?php     for ($m=10; $m <= 10000; $m=$m+5) { ?>                            
          <option value="<?php echo  $m ?>" <?php echo  IntIsSelected($varbaris,$m); ?>><?php echo  $m ?></option>
        <?php     } ?>                                                                           
                                                                                               
        </select></td>    
    </tr>                    
    </table>                    
</td></tr>                         
<?php  include("../inc_all_footer.php"); ?>     
</TABLE>                                 
</BODY>                                     
</HTML>                                        
