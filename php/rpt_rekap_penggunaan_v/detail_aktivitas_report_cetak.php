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

$p_vendor ="";    
if (isset($_REQUEST["p_vendor"]))    
$p_vendor = $_REQUEST["p_vendor"];

$p_db ="";    
if (isset($_REQUEST["p_db"]))    
$p_db = $_REQUEST["p_db"];

$p_jenis ="PER_ID_MESIN";    
if (isset($_REQUEST["p_jenis"]))    
$p_jenis = $_REQUEST["p_jenis"];

$p_tanggal =date('Y-m-d');    
if (isset($_REQUEST["p_tanggal"]))    
$p_tanggal = $_REQUEST["p_tanggal"];



?>   
<html >   
<link rel="stylesheet" type="text/css" href="../../style/style/style.css">   
<meta http-equiv="pragma" content="no-cache">   
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />   
<title>Detail FLM</title>   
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
        <a href="detail_aktivitas_report_cetak_xls.php?p_db=<?=$p_db?>&p_vendor=<?=$p_vendor?>&p_tanggal=<?=$p_tanggal?>&ok=ok" ><img src="../images/ico/excel.png" border="0"/>Cetak XLS</a>  
		<a href="#" onclick="window.close();"><img src="../images/ico/exit.png" width="16" height="16" border="0" />Tutup</a></td>   
  </tr>   
</table>   
<table border="0" cellpadding="10" cellpadding="5" width="100%" align="left">   
<?php  include("../common/inc_header.php"); ?>
<tr><td align="left" valign="top">   
<center>   
  <font size="4"><strong>DATA DETAIL FLM TANGGAL <?php echo $p_tanggal?> <?=$p_vendor?></strong></font>
  <br>
  <br>
  <!-- <strong>Jenis Laporan</strong> -->
  &nbsp;
  <select name="p_jenis" onchange="this.form.submit()" style="display:none">
    <option value="PER_ID_MESIN" <?php echo ($p_jenis=='PER_ID_MESIN'?'selected':'')?>>Per ID Mesin</option>
    <option value="PER_PEGAWAI" <?php echo ($p_jenis=='PER_PEGAWAI'?'selected':'')?>>Per Pegawai</option>
  </select>
  <br>
  <br>
  <table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="left" bordercolor="#000000">   
    <tr bgcolor=gray height="30">   
            <td width="4%" align="center">No</td>   
            <td width="*" align=center>VENDOR</td>
            <td width="*" align=center>TERMINAL ID</td>
            <td width="*" align=center>LOCATION</td>
            <td width="*" align=center>FAULT</td>
            <td width="*" align=center>STARTED AT</td>
            <td width="*" align=center>ENDED TIME</td>
            <td width="*" align=center>DURATION (MINUTES)</td>
            <td width="*" align=center>CR</td>
            <td width="*" align=center>FLM</td>
            <td width="*" align=center>STATUS</td>
     </tr>   
<?php        
  OpenDb();   

    if($p_db=='cmb_jatinegara' || $p_db == 'cmb_jaksel' || $p_db == 'cmb_surabaya'){
      // $wh = "$p_db.get_vendor(a.id_atm) = '$p_vendor'";
      // $wh_hdr = "$p_db.get_vendor(a.asset_id) = '$p_vendor'";

      $wh = "a.vendor = '$p_vendor'";
      $wh_hdr = "a.assigned_party = '$p_vendor'";
    }else{
      $wh="1=1";
      $wh_hdr="1=1";
    }
	
    $sql="SELECT a.* FROM data_sstob a 
    where a.db_cabang='$p_db' and $wh_hdr"; 
    $sql.=" and (a.tanggal_data between '$p_tanggal' and '$p_tanggal') order by asset_id,create_time asc";   
    $result=mysqli_query($koneksi,$sql);   

    // echo $sql;
    // die;
  if ($page==0)   
    $cnt = 0;   
  else   
    $cnt = (int)$page*(int)$varbaris;   
  while ($row = mysqli_fetch_array($result))  {

    

    $id_mon=GetValue("(SELECT id_atm FROM laphar_monitoring a,data_problem_cabang b  where a.kode_problem = b.kode and tanggal='$p_tanggal' and ($wh or vendor='$p_vendor') and db_cabang='$p_db' and REPLACE(REPLACE(a.id_atm, ' ', ''), '\t', '')=REPLACE(REPLACE('".$row['asset_id']."', ' ', ''), '\t', '')) aa","COUNT(aa.id_atm)","1=1");

    $id_jobcard=GetValue("(select DISTINCT petugas_flm from $p_db.job_card where tanggal = DATE_FORMAT('".date('Y-m-d',strtotime($row['create_time']))."', '%Y-%m-%d') and REPLACE(REPLACE(id_atm, ' ', ''), '\t', '')=REPLACE(REPLACE('".$row['asset_id']."', ' ', ''), '\t', '')) aa","aa.petugas_flm","1=1");

    $ptgs=strtoupper(GetValue("$p_db.data_pegawai","ifnull(nama_pegawai,'$id_jobcard')","id_pegawai='$id_jobcard'"));

    $c_jobcard = 0;
    if(!is_null($id_jobcard))
      $c_jobcard = 1;

    $c_cr=GetValue("$p_db.data_pegawai","COUNT(1)","id_pegawai in (select leader_cr_flm from $p_db.data_petugas_cr_flm where tanggal=DATE_FORMAT('".date('Y-m-d',strtotime($row['create_time']))."', '%Y-%m-%d') and id_group in (select realisasi_petugas from $p_db.data_schedule_daily a
    where a.realisasi_tanggal=DATE_FORMAT('".date('Y-m-d',strtotime($row['create_time']))."', '%Y-%m-%d') and id_atm = '$row[asset_id]'))");

    $clr='';
    $txt='';
    if($id_mon > 0 && $c_cr > 0 || $c_jobcard > 0){
      $clr='';
      $txt='';
    }else{

      if($id_mon == 0 && $c_jobcard == 0){

        if($c_cr > 0){

          $clr='';
          $txt='';

        }else{

          $clr='#d07684';
          $txt='[ Tidak Ada Di Lap. Monitoring & Jobcard FLM ]';

        }

      }elseif($id_mon > 0 && $c_jobcard == 0){

        if($c_cr > 0){

          $clr='';
          $txt='';

        }else{

          $clr='';
          // $clr='#d07684';
          $txt='[ Ada Di Lap. Monitoring Tetapi FLM Belum Input Jobcard ]';

        }

      }elseif($id_mon == 0 && $c_jobcard > 0){

        $clr='#e4605e';
        $txt='[ Tidak Ada Di Lap. Monitoring Tetapi FLM Sudah input Jobcard ]';

      }

    }
			   
   ?>   
        <tr height="25" bgcolor="<?=$clr?>">   
            <td align="center"><?php echo  ++$cnt ?></td>   
            <td align="center"><?php echo wordwrap($row['assigned_party'],20,"<br>\n")?></td>
            <td align="center"><?php echo wordwrap($row['asset_id'],20,"<br>\n")?></td>
            <td align="center"><?php echo wordwrap(GetValue("$p_db.data_mesin","max(lokasi)","id_atm='".$row['asset_id']."' and lokasi is not null"),20,"<br>\n")?></td>
            <td align="center"><?php echo wordwrap($row['problem'],20,"<br>\n")?></td>
            <td align="center"><?php echo wordwrap(date('Y-m-d H:i:s',strtotime($row['create_time'])),20,"<br>\n")?></td>
            <td align="center"><?php echo wordwrap((!empty($row['end_time'])?date('Y-m-d H:i:s',strtotime($row['end_time'])):''),20,"<br>\n")?></td>
            <td align="center"><?php echo wordwrap($row['age'],20,"<br>\n")?></td>
            <td align="center"><?php echo GetValue("$p_db.data_pegawai","nama_pegawai","id_pegawai in (select leader_cr_flm from $p_db.data_petugas_cr_flm where tanggal=DATE_FORMAT('".date('Y-m-d',strtotime($row['create_time']))."', '%Y-%m-%d') and id_group in (select realisasi_petugas from $p_db.data_schedule_daily a
				where a.realisasi_tanggal=DATE_FORMAT('".date('Y-m-d',strtotime($row['create_time']))."', '%Y-%m-%d') and REPLACE(REPLACE(id_atm, ' ', ''), '\t', '')=REPLACE(REPLACE('".$row['asset_id']."', ' ', ''), '\t', '')))");?></td>
            <td>
              <?php 
                $html='<ul>';
                //lebih detail per pegawai
                // $q="select DISTINCT petugas_flm from $p_db.job_card where tanggal = DATE_FORMAT('".date('Y-m-d',strtotime($row['create_time']))."', '%Y-%m-%d') and (DATE_FORMAT(concat(tanggal,' ',jam_selesai), '%Y-%m-%d %H:%i:%s') between DATE_FORMAT('".date('Y-m-d H:i:s',strtotime($row['create_time']))."', '%Y-%m-%d %H:%i:%s') and DATE_FORMAT('".date('Y-m-d H:i:s',strtotime($row['end_time']))."', '%Y-%m-%d %H:%i:%s'))  and REPLACE(REPLACE(id_atm, ' ', ''), '\t', '')=REPLACE(REPLACE('".$row['asset_id']."', ' ', ''), '\t', '')";
                $q="select DISTINCT petugas_flm from $p_db.job_card where tanggal = DATE_FORMAT('".date('Y-m-d',strtotime($row['create_time']))."', '%Y-%m-%d') and REPLACE(REPLACE(id_atm, ' ', ''), '\t', '')=REPLACE(REPLACE('".$row['asset_id']."', ' ', ''), '\t', '')";
                $sql=$koneksi->query($q);
                $count=mysqli_num_rows($sql);

                if($count > 0){
                  while($d=mysqli_fetch_array($sql)){

                    $ptgs=strtoupper(GetValue("$p_db.data_pegawai","ifnull(nama_pegawai,'$d[petugas_flm]')","id_pegawai='$d[petugas_flm]'"));

                    // if($p_jenis=='PER_PEGAWAI'){

                    //   $flm_mon=GetValue("(SELECT petugas FROM laphar_monitoring a,data_problem_cabang b where a.kode_problem = b.kode and tanggal='$p_tanggal' and ($wh or vendor='$p_vendor') and db_cabang='$p_db' and '$ptgs' like concat('%',trim(petugas),'%')) aa","COUNT(aa.petugas)","1=1");

                    //   if($flm_mon > 0){
                    //     $txt='';
                    //   }else{
                    //     $txt='[ Tidak Ada Di Lap. Monitoring ]';
                    //   }
                      
                    // }

                    $flm_mon=GetValue("(SELECT petugas FROM laphar_monitoring a,data_problem_cabang b where a.kode_problem = b.kode and tanggal='$p_tanggal' and ($wh or vendor='$p_vendor') and db_cabang='$p_db' and '$ptgs' like concat('%',trim(petugas),'%')) aa","COUNT(aa.petugas)","1=1");

                    // if($flm_mon > 0){
                    //   $txt='';
                    // }else{
                    //   $txt='[ Tidak Ada Di Lap. Monitoring ]';
                    // }

                    $html.='<li>'.$ptgs.'</li>';   

                  }
                }else{

                  $ptgs=strtoupper(GetValue("$p_db.data_pegawai","ifnull(nama_pegawai,'$d[petugas_flm]')","id_pegawai='$d[petugas_flm]'"));

                  // echo "(SELECT petugas FROM laphar_monitoring a,data_problem_cabang b  where a.kode_problem = b.kode and tanggal='$p_tanggal' and ($wh or vendor='$p_vendor') and db_cabang='$p_db') aa";

                  // $flm_mon=GetValue("(SELECT petugas FROM laphar_monitoring a,data_problem_cabang b  where a.kode_problem = b.kode and tanggal='$p_tanggal' and ($wh or vendor='$p_vendor') and db_cabang='$p_db') aa","GROUP_CONCAT(aa.petugas)","1=1");

                  // $html.=$flm_mon;

                  $html.=$ptgs;   

                }

                $html.='</ul>';

                echo $html;
              ?>
            </td>
            <td><b><?php echo $txt?></b></td>
        </tr>   
        <?php  } CloseDb();?>       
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
