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
$g_title  			= "rekap_pengisian";
$g_nama_applikasi 	= "cmb_admin";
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

$bulan =date('m');   
if (isset($_REQUEST["bulan"]))   
  $bulan=$_REQUEST["bulan"];   

$tahun =date('Y');   
if (isset($_REQUEST["tahun"]))   
  $tahun=$_REQUEST["tahun"];      

$id_mesin ="";   
if (isset($_REQUEST["id_mesin"]))   
  $id_mesin=$_REQUEST["id_mesin"];   

$opsi ="tgl";   
if (isset($_REQUEST["opsi"]))   
  $opsi=$_REQUEST["opsi"];   

$cabang ="cmb_bandung||BANDUNG||Vendor-CAKBDG";   
if (isset($_REQUEST["cabang"]))   
  $cabang=$_REQUEST["cabang"];

$realisasi_tanggal =date("Y-m-d");    
if (isset($_REQUEST["tanggal"]))   
  $realisasi_tanggal=$_REQUEST["tanggal"];      

$tanggal_awal =date("Y-m-d");    
if (isset($_REQUEST["p_tanggal_awal"]))   
  $tanggal_awal=$_REQUEST["p_tanggal_awal"];      

$tanggal_akhir =date("Y-m-d");    
if (isset($_REQUEST["p_tanggal_akhir"]))   
  $tanggal_akhir=$_REQUEST["p_tanggal_akhir"];      

$remark ="";   
if (isset($_REQUEST["remark"]))   
  $remark=$_REQUEST["remark"];   

$created_by ="";   
if (isset($_REQUEST["created_by"]))   
  $created_by=$_REQUEST["created_by"];   

$created_date ="";   
if (isset($_REQUEST["created_date"]))   
  $created_date=$_REQUEST["created_date"];   

$updated_by ="";   
if (isset($_REQUEST["updated_by"]))   
  $updated_by=$_REQUEST["updated_by"];   

$updated_date ="";   
if (isset($_REQUEST["updated_date"]))   
  $updated_date=$_REQUEST["updated_date"];   

$varbaris=50;    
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
  $sql = "DELETE FROM rpt_rekap_penggunaan_v WHERE id = '$id'";    
  $result = mysqli_query($koneksi,$sql);    
}    
    
$urut = "cabang2";
if (isset($_REQUEST["urut"]))    
  $urut = $_REQUEST["urut"];      
    
$urutan = "ASC";      
if (isset($_REQUEST["urutan"]))    
  $urutan = $_REQUEST["urutan"];    

$p_bulan = date('m');      
if (isset($_REQUEST["p_bulan"]))    
  $p_bulan = $_REQUEST["p_bulan"];    

$p_tahun = date('Y');      
if (isset($_REQUEST["p_tahun"]))    
  $p_tahun = $_REQUEST["p_tahun"];    
?>    
    
<html xmlns="http://www.w3.org/1999/xhtml">    
<link rel="stylesheet" type="text/css" href="../style/style/style.css">    
<meta http-equiv="pragma" content="no-cache">    
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />    
<title> RPT PENGISIAN CABANG </title>    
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
    document.location.href = "rekap_pengisian_report_view.php?p_tanggal_awal=<?php echo $tanggal_awal?>&p_tanggal_akhir=<?php echo $tanggal_akhir?>&cabang=<?php echo $cabang?>&id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>";   
}    
    
function hapus(id) {    
  if (confirm("Apakah anda yakin akan menghapus Data ini?"))    
    document.location.href = "rekap_pengisian_report_view.php?id="+id+"&op=xm8r389xemx23xb2378e23&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
function change_urut(urut,urutan) {      
  var varbaris=document.getElementById("varbaris").value;    
      
  if (urutan =="ASC"){    
    urutan="DESC"    
  } else {    
    urutan="ASC"    
  }    
      
  document.location.href="rekap_pengisian_report_view.php?p_tanggal_awal=<?php echo $tanggal_awal?>&p_tanggal_akhir=<?php echo $tanggal_akhir?>&cabang=<?php echo $cabang?>&id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut="+urut+"&urutan="+urutan+""    
}    
    
function tambah() {    
  newWindow("reporting_seal_add.php?id=<?php echo $id?>&ok=ok", "TambahPegawai","800","400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    

function upload() {    
  newWindow("reporting_seal_import.php?id=<?php echo $id?>&ok=ok", "TambahPegawai","800","400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    

function detil_isi(cabang,vendor,tgl_awal,tgl_akhir) {    
  newWindow("../rpt_rekap_penggunaan_v/detail_scheduler_report_cetak_rp.php?p_db="+cabang+"&p_vendor="+vendor+"&p_tanggal="+tgl_awal+"&p_tanggal_akhir="+tgl_akhir+"&ok=ok", "TambahPegawai","2000","1400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}

function detil_cr(cabang,vendor,tgl_awal,tgl_akhir) {    
  newWindow("../rpt_rekap_penggunaan_v/detail_cr_report_cetak_rp.php?p_db="+cabang+"&p_vendor="+vendor+"&p_tanggal="+tgl_awal+"&p_tanggal_akhir="+tgl_akhir+"&ok=ok", "TambahPegawai2","2000","1400","resizable=1,scrollbars=1,status=0,toolbar=0") 
}
    
function view(id) {    
  newWindow("reporting_seal_detil.php?id="+id+"&ok=ok", "TambahPegawai","800","800","resizable=1,scrollbars=1,status=0,toolbar=0") 
}    
    
function edit(id) {    
  newWindow("reporting_seal_edit.php?id="+id+"&ok=ok", "TambahPegawai","800","400","resizable=1,scrollbars=1,status=0,toolbar=0")    
}    
    
function cetak(urut,urutan) {    
  var total=document.getElementById("total").value;    
  newWindow("reporting_seal_report_cetak.php?id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>", "CetakData","800","800","resizable=1,scrollbars=1,status=0,toolbar=0")    
}    
    
function cetak_xls(urut,urutan) {    
  var total=document.getElementById("total").value;    
  newWindow("reporting_seal_report_cetak_xls.php?id=<?php echo $id?>&page=<?php echo $page?>&hal=<?php echo $hal?>&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>", "CetakData","790","650","resizable=1,scrollbars=1,status=0,toolbar=0")    
}    
    
function change_hal() {    
  var hal = document.getElementById("hal").value;    
  var varbaris=document.getElementById("varbaris").value;    
  document.location.href="rekap_pengisian_report_view.php?p_tanggal_awal=<?php echo $tanggal_awal?>&p_tanggal_akhir=<?php echo $tanggal_akhir?>&cabang=<?php echo $cabang?>&id=<?php echo $id?>&page="+hal+"&hal="+hal+"&varbaris=<?php echo $varbaris?>&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
function change_baris() {    
  var varbaris=document.getElementById("varbaris").value;    
  document.location.href="rekap_pengisian_report_view.php?p_tanggal_awal=<?php echo $tanggal_awal?>&p_tanggal_akhir=<?php echo $tanggal_akhir?>&cabang=<?php echo $cabang?>&id=<?php echo $id?>&page=0&hal=0&varbaris="+varbaris+"&urut=<?php echo $urut?>&urutan=<?php echo $urutan?>";    
}    
    
</script>     
</head>    
    
<body onload="document.getElementById('id').focus()">    
<TABLE align=center border=0 width="98%" height="100%" cellpadding="0" cellspacing="0" >
<?php  include("../inc_all_header_new.php"); ?>
<TR height=5>
	<TD colspan=2><font size=3>RPT PENGISIAN CABANG</font></TD>
</TR>
<TR height=3 bgcolor=gray>
	<TD colspan=2></TD>
</TR>
    <tr height=30 valign=top>    
        <td width="60%" >  
          <input type="hidden" name="total" id="total" value="<?php echo $total?>"/>        
				<form id="form1" name="form1" enctype="multipart/form-data" method="post" action="rekap_pengisian_report_view.php">   
          <table width="100%">	 
            <tr>
            <td width="30%" ><strong>Cabang</strong></td>
            <td  width="70%" colspan="2">
              <select name="cabang" id="cabang" onChange="this.form.submit()">
                <!-- <option value="">--All Cabang--</option> -->
                <?php 
                $q="select * from database_cabang_2021_v where db_cabang != '' order by nama_cabang asc";
                $sql=mysqli_query($koneksi,$q);
                while($data=mysqli_fetch_array($sql)){
                ?>
                <option value="<?php echo $data['db_cabang'].'||'.str_replace(' ','_',$data['nama_cabang']).'||'.$data['vendor']?>" <?php if($data['db_cabang'].'||'.str_replace(' ','_',$data['nama_cabang']).'||'.$data['vendor']==$cabang) echo 'selected'?>><?php echo $data[nama_cabang]?></option>
                <?php
                }
                ?>
              </select>
            </td>
            </tr>
            <tr>
            <td width="30%" ><strong>Periode Tanggal</strong></td>
            <td  width="70%" colspan="2">
                <input type="date" name="p_tanggal_awal" id="p_tanggal_awal" value="<?php echo $tanggal_awal?>"/> s/d <input type="date" name="p_tanggal_akhir" id="p_tanggal_akhir" value="<?php echo $tanggal_akhir?>"/>
            </td>
            </tr>
            <tr>
            <td width="30%" ></td>
            <td  width="70%" colspan="2">
                <input type="submit" name="p_submit" value="T A M P I L K A N"/>
            </td>
            </tr>
		  </table>           
		  </form>            
		  </td>      
      <td  align="right">    
        <a href="rekap_pengisian_report_cetak.php?cabang=<?=$cabang?>&p_tanggal_awal=<?=$tanggal_awal?>&p_tanggal_akhir=<?=$tanggal_akhir?>" target="_blank"><img src="../images/ico/excel.png" border="0" onMouseOver="showhint('Cetak XLS!', this, event, '50px')"/>Cetak XLS</a>    
        <a href="#" onClick="refresh()"><img src="../images/ico/refresh.png" border="0" onMouseOver="showhint('Refresh!', this, event, '50px')"/>Refresh</a>    
      </td>    
    </tr>    
        <tr valign=top>
   <td colspan=2>	 
    <table class="tab" border="1" style="border-collapse:collapse" width="100%" align="center" bordercolor="#000000" />    
    <tr height="30" align="center" class="header">    
		<td align="center" background="../style/style/formbg2.gif" >NO</td>  		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('cabang','<?php echo $urutan?>')">
		  CABANG<?php echo change_urut_new('cabang',$urut,$urutan); ?></td>		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('tanggal','<?php echo $urutan?>')">
		  TANGGAL<?php echo change_urut_new('tanggal',$urut,$urutan); ?></td>		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('pengisian','<?php echo $urutan?>')">
		  PENGISIAN<?php echo change_urut_new('pengisian',$urut,$urutan); ?></td>		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('total_team','<?php echo $urutan?>')">
		  TOTAL TEAM<?php echo change_urut_new('total_team',$urut,$urutan); ?></td>		
		<td onMouseOver="background='../style/style/formbg2agreen.gif'; 
		  height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
		  background="../style/style/formbg2.gif" style="cursor:pointer;" 
		  onClick="change_urut('keterangan','<?php echo $urutan?>')">
		  KETERANGAN<?php echo change_urut_new('keterangan',$urut,$urutan); ?></td>		

</tr>    
    <?php      

      $sum_pengisian=0;
      $sum_total_team=0;

        $q="select nama_cabang,db_cabang,vendor from database_cabang_2021_v where db_cabang like 'cmb%' order by nama_cabang asc";
        $result=mysqli_query($koneksi,$q);    
        $result_tot = mysqli_query($koneksi,$q);    
        $total = ceil(mysqli_num_rows($result_tot)/(int)$varbaris);    
        $jumlah = mysqli_num_rows($result_tot);    
                    
        $akhir = ceil($jumlah/5)*5;
        ?><input type="hidden" name="total" id="total" value="<?php echo $total?>"/> <?php 
        if ($page==0)    
          $cnt = 1;    
        else     
          $cnt = (int)$page*(int)$varbaris+1;    

        $begin = new DateTime(date('Y-m-d',strtotime($tanggal_awal)));
        $end = new DateTime(date('Y-m-d',strtotime($tanggal_akhir. "+1 days")));
        
        $interval = DateInterval::createFromDateString('1 day');
        $period = new DatePeriod($begin, $interval, $end);

        $cabange=explode('||',$cabang);
        $nama_cabang=str_replace('_',' ',$cabange[1]);
        $db_cabang=$cabange[0];
        $vendor_cabang=$cabange[2];

        if($db_cabang=='cmb_jatinegara' || $db_cabang=='cmb_jaksel' || $db_cabang=='cmb_surabaya'){
          $wh="$db_cabang.get_vendor(a.id_atm) ='$vendor_cabang'";
        }else{
          $wh="1=1";
        }
        

        foreach ($period as $dt) :
          $tgl=$dt->format("Y-m-d");

          $q_ret_isi="select id_atm from $db_cabang.data_schedule_daily_v_2022 a where a.realisasi_tanggal ='$tgl' and $wh";

          $pengisian=GetValue("($q_ret_isi) AA","COUNT(DISTINCT id_atm)","1=1");
          $team_cr=GetValue("(select realisasi_petugas from $db_cabang.data_schedule_daily_v_2022 a where a.realisasi_tanggal ='$tgl' and $wh and realisasi_petugas is not null group by realisasi_petugas) AA","COUNT(1)","1=1");
          // $team_cr=GetValue("$db_cabang.data_schedule_daily_v_2021","COUNT(DISTINCT realisasi_petugas)","$wh and realisasi_tanggal ='$tgl' and realisasi_petugas is not null");

          $arr_cab_cit=array('JAKARTA SELATAN','JATINEGARA');
          $team_cr=$team_cr;;
          $team_cit=0;
          $color="pink";
          if (date('D', strtotime($tgl)) !== 'Sun' && date('D', strtotime($tgl)) !== 'Sat') {
            $color="";

            if(in_array($nama_cabang,$arr_cab_cit)){
              $team_cit=1;
            }
          }

          $keterangan="$team_cr Team CR";
          if($team_cit > 0){
            $keterangan.=" + $team_cit Team CIT";
          }

          $total_team=($team_cr+$team_cit);

          $sum_pengisian=$sum_pengisian+$pengisian;
          $sum_total_team=$sum_total_team+$total_team;


          ?>    
          <tr height="25">    
            <td width="20" style="background-color:<?=$color?> !important" align="center"><?php echo  $cnt ?></td>
            <td style="background-color:<?=$color?> !important"><?php echo $nama_cabang?></td>
            <td style="background-color:<?=$color?> !important"><?php echo $tgl?></td>
            <td align="center"><a href="javascript:detil_isi('<?=$db_cabang?>','<?=$vendor_cabang?>','<?=$tgl?>','<?=$tgl?>')"><?php echo $pengisian?></a></td>
            <td align="center"><a href="javascript:detil_cr('<?=$db_cabang?>','<?=$vendor_cabang?>','<?=$tgl?>','<?=$tgl?>')"><?php echo $total_team?></a></td>
            <!-- <td align="center"><b><?php echo $total_team?></b></td> -->
            <td><?php echo $keterangan?></td>
          </tr>    
          <?php    
          $cnt++; 

        endforeach;

    ?>
    <tr height="25">    
      <td colspan="3" align=center><strong>TOTAL</strong></td>
      <td align="center"><strong><?php echo $sum_pengisian?></strong></td>
      <td align="center"><strong><?php echo $sum_total_team?></strong></td>
      <td align="center">&nbsp;</td>
    </tr>    
</table>    
</td>       
</tr>            
	                    
<!--End Content -->	       
<script language='JavaScript'>  
      // Tables('table', 1, 0);         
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
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script>

<script language="javascript">
$(document).ready(function() {
    $('#id_mesin').select2();
});
</script>                            
</BODY>                                     
</HTML>                                        
