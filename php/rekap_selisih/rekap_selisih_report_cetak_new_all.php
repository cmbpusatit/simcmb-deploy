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

$p_tahun =date('Y');   
if (isset($_REQUEST["tahun"]))   
  $p_tahun=$_REQUEST["tahun"];    

$p_zona ="";    
if (isset($_REQUEST["zona"]))    
$p_zona = $_REQUEST["zona"];

$p_bulan =date('m')-1;   
if (isset($_REQUEST["bulan"]))   
  $p_bulan=$_REQUEST["bulan"];    

$p_tanggal =date('Y-m-d');   
if (isset($_REQUEST["p_tanggal"]))   
  $p_tanggal=$_REQUEST["p_tanggal"];    

$p_tanggal_awal =date('Y-m-d');   
if (isset($_REQUEST["tgl_awal"]))   
  $p_tanggal_awal=$_REQUEST["tgl_awal"];    

$p_tanggal_akhir =date('Y-m-d');   
if (isset($_REQUEST["tgl_akhir"]))   
  $p_tanggal_akhir=$_REQUEST["tgl_akhir"];    

$p_type ="BULANAN";   
if (isset($_REQUEST["type"]))   
  $p_type=$_REQUEST["type"];        

$p_cabang ="JATINEGARA";   
if (isset($_REQUEST["cabang"]))   
  $p_cabang=$_REQUEST["cabang"];  
  
$p_db =GetValue("database_cabang_2021_v","db_cabang","nama_cabang='$p_cabang'");   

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
 
</head>   
<body>   
<TABLE align=center border=0 width="98%" cellpadding="0" cellspacing="0" > 
    <tr>   
    <td COLSPAN=2 align="right">   
        <!--<a href="sb_donasi_progress_report_cetak_pdf.php" ><img src="../images/ico/pdf.png" border="0"/>Cetak PDF</a> 
        <a href="data_struk_atm_penarikan_report_cetak_xls.php?id_atm=<?php echo $id_atm?>&tgl_awal=<?php echo $tgl_awal?>&tgl_akhir=<?php echo $tgl_akhir?>" ><img src="../images/ico/excel.png" border="0"/>Cetak Excel</a>
		-->
        <a href="#" onClick="window.print();"><img src="../images/ico/print.png" border="0"/>Cetak</a> 
        <a href="#" onClick="location.href='';"><img src="../images/ico/refresh.png" border="0" onMouseOver="showhint('Refresh!', this, event, '50px')"/>Refresh</a>     
        <!--
		
		-->
		<a href="#" onclick="window.close();"><img src="../images/ico/exit.png" width="16" height="16" border="0" />Tutup</a></td>   
  </tr>   
</table>   
<table border="0" cellpadding="10" cellpadding="5" width="100%" align="left">   
<?php  include("../common/inc_header.php"); ?>
<tr><td align="left" valign="top">   
<center>   
  <font size="4"><strong>DATA DETAIL SELISIH & CKS TANGGAL <?php echo $p_tanggal?></strong></font>

 </center><br /><br />   

 <form id="form1" name="form1" enctype="multipart/form-data" method="get" action="rekap_selisih_report_cetak_new.php">   
 <table width="100%">	 
          <tr>
            <td width="30%" ><strong>Cabang</strong></td>
            <td  width="70%" colspan="2">
              <select name="cabang" id="cabang" onChange="this.form.submit()">
                <?php
                $q="select nama_cabang from database_cabang_2021_v order by nama_cabang asc";
                $sql=$koneksi->query($q);
                while($data=mysqli_fetch_array($sql)){
                ?>
                <option value="<?php echo $data['nama_cabang']?>" <?php if($data['nama_cabang']==$p_cabang) echo 'selected'?>><?php echo strtoupper($data['nama_cabang'])?></option>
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
            $sql ="select id,nama from data_zona where db_cabang ='$p_db' order by nama asc";  
            $result = mysqli_query($koneksi,$sql);    
            while ($row = mysqli_fetch_array($result))    
            {    
            ?>    
            <option value="<?php echo $row[id]?>" <?php echo StringIsSelected($row[id], $p_zona); ?>><?php echo $row[nama]?> </option>  
            <?php  
            }
            ?>    
          </select>

        </td>  
     </tr> 	
          <tr>
            <td width="30%" ><strong>Type</strong></td>
            <td  width="70%" colspan="2">
              <select name="type" id="type" onChange="this.form.submit()">
                <option value="BULANAN" <?php if("BULANAN"==$p_type) echo 'selected'?>>Bulanan</option>
                <option value="HARIAN" <?php if("HARIAN"==$p_type) echo 'selected'?>>Per Tanggal</option>
              </select>
            </td>
            </tr>
            <?php
            if($p_type=='BULANAN'){
            ?>
          <tr>
            <td width="30%" ><strong>Periode Bulan</strong></td>
            <td  width="70%" colspan="2">
              <select name="bulan" id="bulan" onChange="this.form.submit()">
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
              <select name="tahun" id="tahun" onChange="this.form.submit()">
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
            </td>
            </tr>
            <?php
            }else{
            ?>
          <tr>
            <td width="30%" ><strong>Periode Tanggal</strong></td>
            <td  width="70%" colspan="2">
              <input type="date" name="tanggal_awal" onchange="this.form.submit()" value="<?=$p_tanggal_awal?>"/>
              &nbsp;&nbsp;
              <input type="date" name="tanggal_akhir" onchange="this.form.submit()" value="<?=$p_tanggal_akhir?>"/>
            </td>
            </tr>
            <?php
            }
            ?>
		  </table>             
		  </form> 
</font>   
<table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="center" bordercolor="#000000" >    
    <tr height="30" align="center" class="header">    
      <td rowspan=2 align="center" background="../style/style/formbg2.gif" >NO</td>    		
      <td rowspan=2 onMouseOver="background='../style/style/formbg2agreen.gif'; 
        height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
        background="../style/style/formbg2.gif" style="cursor:pointer;" 
        onClick="change_urut('tanggal_data','<?php echo $urutan?>')">
        TANGGAL<?php echo change_urut_new('tanggal_data',$urut,$urutan); ?></td>		
      <td rowspan=2 onMouseOver="background='../style/style/formbg2agreen.gif'; 
        height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
        background="../style/style/formbg2.gif" style="cursor:pointer;" 
        onClick="change_urut('id_atm','<?php echo $urutan?>')">
        ID MESIN<?php echo change_urut_new('id_atm',$urut,$urutan); ?></td>		
      <td rowspan=2 onMouseOver="background='../style/style/formbg2agreen.gif'; 
        height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
        background="../style/style/formbg2.gif" style="cursor:pointer;" 
        onClick="change_urut('lokasi','<?php echo $urutan?>')">
        LOKASI<?php echo change_urut_new('lokasi',$urut,$urutan); ?></td>		
      <td rowspan=2 onMouseOver="background='../style/style/formbg2agreen.gif'; 
        height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
        background="../style/style/formbg2.gif" style="cursor:pointer;" 
        onClick="change_urut('vendor','<?php echo $urutan?>')">
        VENDOR<?php echo change_urut_new('vendor',$urut,$urutan); ?></td>		
      <td width="*" background="../style/style/formbg2.gif" colspan=2>PENGISIAN</td>	
      <td width="*" background="../style/style/formbg2.gif" colspan=2>UANG SISA</td>	
      <td rowspan=2 onMouseOver="background='../style/style/formbg2agreen.gif'; 
        height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
        background="../style/style/formbg2.gif" style="cursor:pointer;" 
        onClick="change_urut('billcount','<?php echo $urutan?>')">
        BILLCOUNT<?php echo change_urut_new('billcount',$urut,$urutan); ?></td>		
      <td rowspan=2 onMouseOver="background='../style/style/formbg2agreen.gif'; 
        height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
        background="../style/style/formbg2.gif" style="cursor:pointer;" 
        onClick="change_urut('return_ej','<?php echo $urutan?>')">
        FISIK BY EJ<?php echo change_urut_new('return_ej',$urut,$urutan); ?></td>		
      <td rowspan=2 onMouseOver="background='../style/style/formbg2agreen.gif'; 
        height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
        background="../style/style/formbg2.gif" style="cursor:pointer;" 
        onClick="change_urut('selisih','<?php echo $urutan?>')">
        SELISIH BY EJ<?php echo change_urut_new('selisih',$urut,$urutan); ?></td>					
      <td rowspan=2 rowspan=2 onMouseOver="background='../style/style/formbg2agreen.gif'; 
        height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
        background="../style/style/formbg2.gif" style="cursor:pointer;">PETUGAS CR</td>
      <td rowspan=2 rowspan=2 onMouseOver="background='../style/style/formbg2agreen.gif'; 
        height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
        background="../style/style/formbg2.gif" style="cursor:pointer;">KETERANGAN</td>
    </tr>    
    <tr height="30" align="center" class="header">
      <td onMouseOver="background='../style/style/formbg2agreen.gif'; 
      height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
      background="../style/style/formbg2.gif" style="cursor:pointer;" 
      onClick="change_urut('isi_100','<?php echo $urutan?>')">
      100.000<?php echo change_urut_new('isi_100',$urut,$urutan); ?></td>	
      <td onMouseOver="background='../style/style/formbg2agreen.gif'; 
      height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
      background="../style/style/formbg2.gif" style="cursor:pointer;" 
      onClick="change_urut('isi_50','<?php echo $urutan?>')">
      50.000<?php echo change_urut_new('isi_50',$urut,$urutan); ?></td>	
      <td onMouseOver="background='../style/style/formbg2agreen.gif'; 
      height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
      background="../style/style/formbg2.gif" style="cursor:pointer;" 
      onClick="change_urut('return_100','<?php echo $urutan?>')">
      100.000<?php echo change_urut_new('return_100',$urut,$urutan); ?></td>	
      <td onMouseOver="background='../style/style/formbg2agreen.gif'; 
      height=30;" onMouseOut="background='../style/style/formbg2.gif';height=30;"  
      background="../style/style/formbg2.gif" style="cursor:pointer;" 
      onClick="change_urut('return_50','<?php echo $urutan?>')">
      50.000<?php echo change_urut_new('return_50',$urut,$urutan); ?></td>	
    </tr>
    <?php      

  $sql="select 
  aa.*
  from data_selisih_v aa where 1=1 and nama_cabang='$p_cabang' and (aa.selisih < 0 or aa.selisih > 0) ";

    if($p_type=='BULANAN'){
      $sql.="and YEAR(tanggal_data)='$p_tahun'";
      if($p_bulan!=='' && $p_bulan!=0){
        $sql.=" and MONTH(tanggal_data)='$p_bulan'";
      }
    }else{
      $sql.="and (tanggal_data between '$p_tanggal_awal' and '$p_tanggal_akhir')";
    }

    if($p_zona!==""){
      $sql.=" and id_atm in (select id_atm from new_kolom_data_mesin where id_zona='$p_zona')"; 
    }

  $sql.=" ORDER BY tanggal_data DESC";    

  // echo $sql;
        
    $result=mysqli_query($koneksi,$sql);    
    $cnt = 1;    
      $sum_selisih=0;
  while ($row = mysqli_fetch_array($result)) {  
    $sum_selisih=$sum_selisih+$row[selisih];

    $jml=$row[selisih];

    if($jml<0){

      $bg='style="background:#ff6666"';

    }elseif($jml>0){

      $bg='style="background:lime"';

    }else{
      $bg='';
    }
    ?>    
    <tr height="25">    
		<td width="20" align="center"><?php echo  $cnt ?></td>
		<td><?php echo tgl_indo($row[tanggal_data])?></td>
		<td><?php echo $row[id_atm]?></td>
    <td><?php echo $row[lokasi]?></td>
    <td><?php echo $row[vendor]?></td>
    <td align=center><strong><?php echo number_format($row[isi_100])?></strong></td>
    <td align=center><strong><?php echo number_format($row[isi_50])?></strong></td>
    <td align=center><strong><?php echo number_format($row[return_100])?></strong></td>
    <td align=center><strong><?php echo number_format($row[return_50])?></strong></td>
    <td align=center><strong><?php echo number_format($row[billcount])?></strong></td>
    <td align=center><strong><?php echo number_format($row[return_ej])?></strong></td>
    <td align=center <?=$bg?>><strong><?php echo number_format($row[selisih])?></strong></td>
    <td>
    <?php
      echo GetValue("$p_db.data_petugas_cr_flm a join $p_db.data_pegawai_v b on a.leader_cr_flm = b.id_pegawai","max(b.nama_pegawai)","a.tanggal='".$row['tanggal_data']."' and '".$row['id_atm']."' in (select a.id_atm from $p_db.data_schedule_daily a
      left join $p_db.data_mesin b on (a.id_atm=b.id_atm and a.denom=b.denom)
      where a.realisasi_tanggal='".$row['tanggal_data']."' and realisasi_petugas = a.id_group)");
      ?>
    </td>
    <td>
      <?php echo $row[remark]?>
    </td>
	</tr>    
<?php    $cnt++; }    
CloseDb(); ?>      
  <tr height=30>
    <?php
    $jml=$sum_selisih;

    if($jml<0){

      $bg='style="background:#ff6666"';

    }elseif($jml>0){

      $bg='style="background:lime"';

    }else{
      $bg='';
    }
    ?>
    <td align=center colspan="11"><strong>GRAND TOTAL</strong></td>
    <td align=center <?=$bg?>><strong><?php echo number_format($sum_selisih)?></strong></td>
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
