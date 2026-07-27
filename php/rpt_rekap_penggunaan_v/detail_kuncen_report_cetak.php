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
OpenDb();    

$p_db ="";    
if (isset($_REQUEST["p_db"]))    
  $p_db=$_REQUEST["p_db"];

$p_vendor ="";    
if (isset($_REQUEST["p_vendor"]))    
  $p_vendor=$_REQUEST["p_vendor"];

$p_tanggal =date("Y-m-d");    
if (isset($_REQUEST["p_tanggal"]))    
  $p_tanggal=$_REQUEST["p_tanggal"];   

?>   
<html >   
<link rel="stylesheet" type="text/css" href="../../style/style/style.css">   
<meta http-equiv="pragma" content="no-cache">   
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />   
<title>Detail Kuncen</title>   
<link rel="stylesheet" type="text/css" href="../../style/style/tooltips.css">   
<script language="javascript" src="../../script/script/tooltips.js"></script>   
<script language="javascript" src="../../script/script/tables.js"></script>   
<script language="javascript" src="../../script/script/tools.js"></script>   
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
        <a href="#" onClick="window.print();"><img src="../images/ico/print.png" border="0"/>Cetak</a>  
        <a href="#" onclick="window.close();"><img src="../images/ico/exit.png" width="16" height="16" border="0" />Tutup</a></td>   
  </tr>   
</table>   
<table border="0" cellpadding="10" cellpadding="5" width="100%" align="left">   
<?php  include("../common/inc_header.php"); ?>
<tr><td align="left" valign="top">   
<center>   
  <font size="4"><strong>Detail Kuncen Serah Terima CR Realisasi Tanggal <?=date('d M Y',strtotime($p_tanggal))?> <?=$p_vendor?></strong></font>
 </center><br /><br />   
</font>   
<table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="left" bordercolor="#000000">   
    <tr bgcolor=gray height="30">   
        <td width="4%" align="center">No</td>   
            <th>TANGGAL DATA</th>
            <th>REALISASI TANGGAL</th>
            <th>ID ATM</th>
            <th>DENOM</th>
            <th>LOKASI</th>
            <th>KARTU ADMIN</th>
            <th>NO KUNCI</th>
            <th>PENYERAHAN KUNCI PETUGAS</th>
            <th>PENYERAHAN KUNCI JAM</th>
            <th>LEADER CR FLM</th>
            <th>POLISI</th>
            <th>DRIVER</th>
            <th>PENGEMBALIAN KUNCI JAM</th>
            <th>PENGEMBALIAN KUNCI PETUGAS</th>
            <th>Keterangan</th>
     </tr>   
<?php        

if($p_db=='cmb_jatinegara' || $p_db == 'cmb_jaksel' || $p_db == 'cmb_surabaya'){
  $wh = "$p_db.get_vendor(a.id_atm) = '$p_vendor'";
}else{
  $wh="1=1";
}
  OpenDb();   
    $sql="SELECT * FROM $p_db.data_schedule_daily_kuncen_all_v a where realisasi_tanggal ='$p_tanggal' and $wh group by id_atm order by id_atm";   
    $result=mysqli_query($koneksi,$sql);   
  if ($page==0)   
    $cnt = 0;   
  else   
    $cnt = (int)$page*(int)$varbaris;   
           $sum_id = 0;
  while ($row = mysqli_fetch_array($result))  {
             $sum_id = $sum_id+ $row[id];
             $kartu_admin = GetValue("$p_db.data_mesin","kartu_admin","id_atm='$row[id_atm]' and denom='$row[denom]'");
             $no_kunci = GetValue("$p_db.data_mesin","kunci_atm","id_atm='$row[id_atm]' and denom='$row[denom]'");

            $bg='';
            if(empty($row['penyerahan_kunci_jam']) || empty($row['pengembalian_kunci_jam']))
            {
              $bg='red';
            }
   ?>   
        <tr height="25" bgcolor="<?=$bg?>">   
           <td align="center"><?php echo  ++$cnt ?></td>   
                        <td><?php echo $row['tanggal_data']?></td>
                        <td><?php echo $row['realisasi_tanggal']?></td>
                        <td><?php echo $row['id_atm']?></td>
                        <td><?php echo $row['denom']?></td>
                        <td><?php echo $row['lokasi']?></td>
                        <td><?php echo $kartu_admin?></td>
                        <td><?php echo $no_kunci?></td>
                        <td><?php echo $row['penyerahan_kunci_petugas']?></td>
                        <td><b><?php echo $row['penyerahan_kunci_jam']?></b></td>
                        <td><?php echo $row['leader_cr_flm']?></td>
                        <td><?php echo $row['polisi']?></td>
                        <td><?php echo $row['driver']?></td>
                        <td><b><?php echo $row['pengembalian_kunci_jam']?></b></td>
                        <td><?php echo $row['pengembalian_kunci_petugas']?></td>
           <td align="left"><?php echo  $row['remark'] ?></td>   
        </tr>   
        <?php  } CloseDb();?>       
  </table>
  
  </td>   
</tr>   
<tr><td align="left" valign="top">   
<center>   
  <font size="4"><strong>Detail Kuncen Serah Terima FLM Zona Stand By Realisasi Tanggal <?=date('d M Y',strtotime($p_tanggal))?> <?=$p_vendor?></strong></font>
 </center><br /><br />   
</font>   
<table border="1" style="border-collapse:collapse" width="100%" align="center" bordercolor="#000000" >
          <tr height="30" align="center" bgcolor="grey" style="font-weight:bold">
            <td align="center">NO.</td>
            <td >ZONA<?php echo change_urut_new('zona',$urut,$urutan); ?>
            </td>
            <td >JUMLAH KUNCI<?php echo change_urut_new('jumlah_kunci',$urut,$urutan); ?>
            </td>
            <td>PETUGAS FLM/SECURITY<?php echo change_urut_new('petugas_flm',$urut,$urutan); ?>
            </td>
            <td >PETUGAS KUNCEN<?php echo change_urut_new('petugas_kuncen',$urut,$urutan); ?>
            </td>
            <td >JAM SERAH TERIMA<?php echo change_urut_new('jam_terima',$urut,$urutan); ?>
            </td>
            <td>JAM KEMBALI<?php echo change_urut_new('jam_kembali',$urut,$urutan); ?>
            </td>
            <td width="*">KETERANGAN</td>
          </tr>
          <?php         

          $p_cbg=strtoupper(GetValue("data_cabang","nama_cabang","db_2='$p_db' and vendor='$p_vendor'"));
    $sql="SELECT * FROM $p_db.serah_terima_flm_1  where tanggal='$p_tanggal' and  zona in (select nama_zona from db_wilayah_2021 where nama_cabang='$p_cbg')";   
    $result=mysqli_query($koneksi,$sql);    
      
    $cnt = 1;    
  while ($row = mysqli_fetch_array($result)) { 
    $bg='';
    if(empty($row['jam_kembali']) || empty($row['jam_terima']))
    {
      $bg='red';
    }
    ?>    
          <tr height="25" bgcolor="<?=$bg?>">
            <td width="20" align="center">
              <?php echo $cnt ?>
            </td>
            <td>
              <?php echo $row['zona']?>
            </td>
            <td>
              <?php echo $row['jumlah_kunci']?>
            </td>
            <td>
              <?php echo $row['petugas_flm']?>
            </td>
            <td>
              <?php echo $row['petugas_kuncen']?>
            </td>
            <td>
              <?php echo $row['jam_terima']?>
            </td>
            <td>
              <?php echo $row['jam_kembali']?>
            </td>
            <td align="left">
              <?php echo $row['keterangan']?>
            </td>
          </tr>
          <?php 
          $cnt++; 
        } 
        CloseDb(); 
        ?>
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
