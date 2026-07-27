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

$type ="TAHUNAN";    
if (isset($_REQUEST["type"]))    
$type = $_REQUEST["type"];

$db =GetValue("database_cabang_2021_v","min(db_cabang)","nama_cabang='$cabang'");    

$tgl_awal =date('Y-m-d');    
if (isset($_REQUEST["tgl_awal"]))    
$tgl_awal = $_REQUEST["tgl_awal"];

$tgl_akhir =date('Y-m-d');    
if (isset($_REQUEST["tgl_akhir"]))    
$tgl_akhir = $_REQUEST["tgl_akhir"];

$tahun =date('Y');    
if (isset($_REQUEST["tahun"]))    
$tahun = $_REQUEST["tahun"];

$bulan =date('m');    
if (isset($_REQUEST["bulan"]))    
$bulan = $_REQUEST["bulan"];

if($type=='TAHUNAN'){
  $g_wh="YEAR(a.realisasi_tanggal)='$tahun'";
  $hd="TAHUN $tahun";
}elseif($type=='BULANAN'){
  $g_wh="(a.realisasi_tanggal like '$tahun-$bulan%')";
  $hd="BULAN ".getBulanSingkat($bulan)." $tahun";
}else{
  $g_wh="(a.realisasi_tanggal between '$tgl_awal' and '$tgl_akhir')";
  if($tgl_awal==$tgl_akhir){
    $hd="TANGGAL ".tgl_indo($tgl_awal)."";
  }else{
    $hd="TANGGAL ".tgl_indo($tgl_awal)." s/d ".tgl_indo($tgl_akhir)."";
  }
}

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
		<a href="#" onclick="window.close();"><img src="../images/ico/exit.png" width="16" height="16" border="0" />Tutup</a></td>   
  </tr>   
</table>   
<table border="0" cellpadding="10" cellpadding="5" width="100%" align="left">   
<?php  include("../common/inc_header.php"); ?>
<tr><td align="left" valign="top">   
<center>   
  <font size="4"><strong>DETAIL PENGISIAN <?php echo $hd?></strong></font>

  <br>
  <br>
  <form id="form1" name="form1" enctype="multipart/form-data" method="get" action="detail_isi_report_cetak.php">   
          <table width="100%">		 
			<tr>  
        <td width="30%" ><strong>CABANG</strong></td>  
        <td  width="70%" colspan="2"> 
            <select required="" name="cabang" id="cabang" onchange="this.form.submit()">  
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

			<tr>  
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
     </tr> 	

     <tr>
            <td width="30%" ><strong>TYPE</strong></td>
            <td  width="70%" colspan="2">
              <select name="type" id="type" onChange="this.form.submit()">
                <option value="TAHUNAN" <?php if("TAHUNAN"==$type) echo 'selected'?>>Tahunan</option>
                <option value="BULANAN" <?php if("BULANAN"==$type) echo 'selected'?>>Bulanan</option>
                <option value="HARIAN" <?php if("HARIAN"==$type) echo 'selected'?>>Harian</option>
              </select>
            </td>
            </tr>

     <?php
            if($type=='TAHUNAN'){
            ?>
          <tr>
            <td width="30%" ><strong>PERIODE TAHUN</strong></td>
            <td  width="70%" colspan="2">
              <select name="tahun" id="tahun" onChange="this.form.submit()">
                <?php
                $a=date('Y')-5;
                for($i=$a;$i <= date('Y');$i++){
                ?>
                <option value="<?php echo $i?>" <?php if($i==$tahun) echo 'selected'?>><?php echo $i?></option>
                <?php
                }
                ?>
              </select>
              &nbsp;&nbsp;
            </td>
          </tr>
          <?php
          }elseif($type=='BULANAN'){
          ?>
          <tr>
            <td width="30%" ><strong>PERIODE BULAN</strong></td>
            <td  width="70%" colspan="2">
              <select name="bulan" id="bulan" onChange="this.form.submit()">
                <?php
                $q="select kode,nama from cmb_jatinegara.adm_system where kategori='BULAN' order by kode asc";
                $sql=$koneksi->query($q);
                while($data=mysqli_fetch_array($sql)){
                ?>
                <option value="<?php echo $data['kode']?>" <?php if($data['kode']==$bulan) echo 'selected'?>><?php echo strtoupper($data['nama'])?></option>
                <?php
                }
                ?>
              </select>
              <select name="tahun" id="tahun" onChange="this.form.submit()">
                <?php
                $a=date('Y')-5;
                for($i=$a;$i <= date('Y');$i++){
                ?>
                <option value="<?php echo $i?>" <?php if($i==$tahun) echo 'selected'?>><?php echo $i?></option>
                <?php
                }
                ?>
              </select>
              &nbsp;&nbsp;
            </td>
            </tr>
          <?php
          }else{
          ?>
          <tr>
            <td width="30%" ><strong>PERIODE TANGGAL</strong></td>
            <td  width="70%" colspan="2">
              <input type="date" name="tgl_awal" onchange="this.form.submit()" value="<?=$tgl_awal?>"/>
              &nbsp;s/d
              <input type="date" name="tgl_akhir" onchange="this.form.submit()" value="<?=$tgl_akhir?>"/>
            </td>
            </tr>
          <?php
          }
          ?>

      <!-- <tr>  
        <td width="30%" ><strong>PERIODE TANGGAL</strong></td>  
        <td  width="70%" colspan="2"> 
		      <input type=date id=tgl_awal name=tgl_awal value='<?php echo $tgl_awal?>' onchange="this.form.submit()" > s/d <input type=date id=tgl_akhir name=tgl_akhir value='<?php echo $tgl_akhir?>' onchange="this.form.submit()" >
        </td>  
      </tr>  -->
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
		<td align="center" background="../style/style/formbg2.gif" >NO</td>
    <td width="*"background="../style/style/formbg2.gif" >ID MESIN</td>    		
    <td width="*"background="../style/style/formbg2.gif" >DENOM</td>    		
		<td background="../style/style/formbg2.gif" >TANGGAL</td>		
		<td background="../style/style/formbg2.gif" >
		  PENGISIAN<?php echo change_urut_new('rv_cassette_jumlah',$urut,$urutan); ?></td>
    <td background="../style/style/formbg2.gif" width="*">RETURN</td>		
    <td background="../style/style/formbg2.gif" width="*">SELISIH</td>		
		<td background="../style/style/formbg2.gif" >
		  PETUGAS BAG CPC<?php echo change_urut_new('isi_bag_petugas_cpc',$urut,$urutan); ?></td>		
		<td background="../style/style/formbg2.gif" >
		  PETUGAS CR<?php echo change_urut_new('realisasi_petugas',$urut,$urutan); ?></td>		
		<td background="../style/style/formbg2.gif" >
		  PETUGAS RETURN CPC<?php echo change_urut_new('return_petugas_cpc',$urut,$urutan); ?></td>		
      <td background="../style/style/formbg2.gif" width="*">PETUGAS FLM</td>		

</tr>    
    <?php      
      $vendor_nama=$cabang;
      $cabang=GetValue("database_cabang_2021_v","db_cabang","nama_cabang='$cabang'");

      if($cabang=='cmb_jatinegara' || $cabang=='cmb_jaksel' || $cabang=='cmb_surabaya'){
        $wh="(select max(nama_cabang) from db_wilayah_mesin_2021_v where id_atm=a.id_atm) ='$vendor_nama'";
      }else{
        $wh="1=1";
      }

      $sum_pengisian=0;
      $sum_return=0;
      $sql="SELECT a.id,a.id_atm,a.denom,a.realisasi_tanggal,a.rv_cassette_jumlah,a.isi_bag_petugas_cpc,a.realisasi_petugas,a.return_petugas_cpc FROM $cabang.data_schedule_daily a where year(a.realisasi_tanggal) > '2020' and $g_wh";
      if($id_atm!==""){
        $sql.=" AND a.id_atm='$id_atm'";
      }
      if($zona!==""){
        $sql.=" AND get_zona(a.id_atm)='$zona'";
      }
      if($vendor_nama!==""){
        $sql.=" AND $wh";
      }
      $sql.=" and id_atm in (select id_atm from cmb_admin2.db_wilayah_mesin_2021_v where db_cabang='$cabang')";
      $sql.=" ORDER BY a.realisasi_tanggal,a.id_atm ASC";
      
      // echo $sql;
                  
      $result=mysqli_query($koneksi,$sql);    

      $cnt = 1;    


    while ($row = mysqli_fetch_array($result)) { 
      
      $cpc_bag=$row[isi_bag_petugas_cpc];
      if(is_numeric($cpc_bag)){
        $cpc_bag=GetValue("$cabang.data_pegawai_v","nama_pegawai","id_pegawai='$cpc_bag'");
      }else{
        $cpc_bag=$cpc_bag;
      }
      $cpc_return=$row[return_petugas_cpc];
      if(is_numeric($cpc_return)){
        $cpc_return=GetValue("$cabang.data_pegawai_v","nama_pegawai","id_pegawai='$cpc_return'");
      }else{
        $cpc_return=$cpc_return;
      }

      $sum_pengisian=$sum_pengisian+$row[rv_cassette_jumlah];
      $sum_return=$sum_return+GetValue("$cabang.data_schedule_daily","ifnull((return_riject1+return_kaset1+return_kaset2+return_kaset3+return_kaset4+return_kaset5)*denom,0)","id_atm='".$row['id_atm']."' and denom='".$row['denom']."' and realisasi_tanggal='".$row[realisasi_tanggal]."'");

      ?>    
      <tr height="25">    
      <td width="20" align="center"><?php echo  $cnt ?></td>
      <td><?php echo $row['id_atm']?></td>
      <td align="right"><?php echo "Rp. ".number_format($row['denom'])?></td>
      <td><?php echo date("d-m-Y",strtotime($row[realisasi_tanggal]))?></td>
      <td align="right"><?php echo "Rp. ".number_format($row[rv_cassette_jumlah])?></td>
      <td><?php echo "Rp. ".number_format(GetValue("$cabang.data_schedule_daily","ifnull((return_riject1+return_kaset1+return_kaset2+return_kaset3+return_kaset4+return_kaset5)*denom,0)","id_atm='".$row['id_atm']."' and denom='".$row['denom']."' and realisasi_tanggal='".$row[realisasi_tanggal]."'"))?></td>
      <td><?php echo "Billcount : Rp. ".number_format(GetValue("$cabang.data_schedule_daily_return_admin_v","(return_remaining*denom)","id_atm='".$row['id_atm']."' and denom='".$row['denom']."' and realisasi_tanggal='".$row[realisasi_tanggal]."'"))."<br><br>Fisik : Rp. ".number_format(GetValue("$cabang.data_schedule_daily_return_admin_v","(return_hitung_2*denom)","id_atm='".$row['id_atm']."' and denom='".$row['denom']."' and realisasi_tanggal='".$row[realisasi_tanggal]."'"))."<br><br>Nominal : Rp. ".number_format(GetValue("$cabang.data_schedule_daily_return_admin_v","return_selisih_fisik_rem","id_atm='".$row['id_atm']."' and denom='".$row['denom']."' and realisasi_tanggal='".$row[realisasi_tanggal]."'"))?></td>
      <td><?php echo $cpc_bag?></td>
      <td><?php echo GetValue("$cabang.data_pegawai_v a join $cabang.data_petugas_cr_flm b on b.leader_cr_flm=a.id_pegawai","a.nama_pegawai","b.id_group='".$row[realisasi_petugas]."'")?></td>
      <td><?php echo $cpc_return?></td>
      <td>
      <?php 
      $q=$koneksi->query("select realisasi_tanggal from $cabang.data_schedule_daily WHERE id > ".$row['id']." and id_atm='".$row['id_atm']."' AND realisasi_tanggal <> '".$row['realisasi_tanggal']."' ORDER BY realisasi_tanggal asc LIMIT 1");
      $d=mysqli_fetch_array($q);
      $next=$d['realisasi_tanggal'];
      if($next==null)
        $next=date("Y-m-d");

      $realisasi_tanggal=$row['realisasi_tanggal'];

      $ul="<ul>";
      $q="select petugas_flm,tanggal,problem from $cabang.job_card where id_atm='".$row['id_atm']."' and tanggal between '$realisasi_tanggal' and '$next' group by petugas_flm";
      $sql=$koneksi->query($q);
      while($g=mysqli_fetch_array($sql)){
        $ul.="<li>".$g['tanggal']." => ".GetValue("$cabang.data_pegawai_v","nama_pegawai","id_pegawai='".$g['petugas_flm']."'")."<br>Problem : ".$g['problem']."</li>";
      }
      $ul.="</ul>";
      echo $ul;
      ?></td>
    </tr>    
  <?php    $cnt++; }
    
CloseDb(); ?>      
  <tr>
    <td align=center height=30 colspan=4><b>TOTAL</b></td>
    <td align=right><b>Rp. <?=number_format($sum_pengisian,2)?></b></td>
    <td align=right><b>Rp. <?=number_format($sum_return,2)?></b></td>
  </tr>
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
