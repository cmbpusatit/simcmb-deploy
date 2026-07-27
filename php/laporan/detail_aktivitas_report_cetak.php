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

$tgl_awal =date('Y-m-d');    
if (isset($_REQUEST["tgl_awal"]))    
$tgl_awal = $_REQUEST["tgl_awal"];

$tgl_akhir =date('Y-m-d');    
if (isset($_REQUEST["tgl_akhir"]))    
$tgl_akhir = $_REQUEST["tgl_akhir"];

$problem ="";    
if (isset($_REQUEST["problem"]))    
$problem = $_REQUEST["problem"];

$problem_imp=implode("|",$problem);

function add_petik($txt){
  $txt="'$txt'";
  return $txt;
}

$pp=array();
foreach($problem as $i => $p):
  $pp[$i]=add_petik($p);
endforeach;  

$problem_imp2=implode(",",$pp);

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
        <a href="#" onClick="window.print();"><img src="../images/ico/print.png" border="0"/>Cetak</a>  
		<a href="#" onclick="window.close();"><img src="../images/ico/exit.png" width="16" height="16" border="0" />Tutup</a></td>   
  </tr>   
</table>   
<table border="0" cellpadding="10" cellpadding="5" width="100%" align="left">   
<?php  include("../common/inc_header.php"); ?>
<tr><td align="left" valign="top">   
<center>   
  <font size="4"><strong>DATA DETAIL AKTIVITAS MESIN TANGGAL <?php echo $tanggal?></strong></font>

  <br>
  <br>
  <form id="form1" name="form1" enctype="multipart/form-data" method="get" action="detail_aktivitas_report_cetak.php">   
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
       <?php
       $add="";
       if($problem!=='')
            $add=",case when problem in ($problem_imp2) then 'selected' else '' end sel";
       ?>
        <td width="30%" ><strong>PROBLEM</strong></td>  
        <td  width="70%" colspan="2"> 
            <select name="problem[]" id="problem" onchange="this.form.submit()" multiple="">  
            <option value="">--All Problem--</option>
            <?php  
            $sql ="select distinct problem$add from data_sstob group by problem order by problem asc";  
            $result = mysqli_query($koneksi,$sql);    
            while ($row = mysqli_fetch_array($result))    
            {    
              $sel=$row['sel'];
            ?>    
            <option value="<?php echo $row[problem]?>" <?php echo $sel; ?>><?php echo $row[problem]?> </option>  
            <?php  
            }
            ?>    
          </select>
        </td>  
     </tr> 	

      <tr>  
        <td width="30%" ><strong>PERIODE TANGGAL</strong></td>  
        <td  width="70%" colspan="2"> 
		      <input type=date id=tgl_awal name=tgl_awal value='<?php echo $tgl_awal?>' > s/d <input type=date id=tgl_akhir name=tgl_akhir value='<?php echo $tgl_akhir?>' >
        </td>  
      </tr> 
      <tr>  
        <td width="30%" ></td>  
        <td  width="70%" colspan="2"> 
          <input type=submit value="V I E W">
        </td>  
      </tr> 
	 		 
		  </table>           
		  </form> 

 </center><br /><br />   
</font>   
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
     </tr>   
<?php        
  OpenDb();   
	
    $sql="SELECT a.* FROM data_sstob a 
    where a.db_cabang='$db' and a.nama_cabang='$cabang'"; 

    if($zona!==""){
      $sql.=" and get_zona(a.asset_id) = '$zona'"; 
    }

    if($id_atm!==""){
      $sql.=" and a.asset_id = '$id_atm'"; 
    }

    if($problem!==""){
      $sql.=" and a.problem REGEXP '$problem_imp'"; 
    }

    $sql.=" and (a.tanggal_data between '$tgl_awal' and '$tgl_akhir') order by asset_id,create_time asc";   
    // echo $sql;
    $result=mysqli_query($koneksi,$sql);   

    // echo $sql;
  if ($page==0)   
    $cnt = 0;   
  else   
    $cnt = (int)$page*(int)$varbaris;   
  while ($row = mysqli_fetch_array($result))  {
			   
   ?>   
        <tr height="25">   
            <td align="center"><?php echo  ++$cnt ?></td>   
            <td align="center"><?php echo wordwrap($row[assigned_party],20,"<br>\n")?></td>
            <td align="center"><?php echo wordwrap($row[asset_id],20,"<br>\n")?></td>
            <td align="center"><?php echo wordwrap(GetValue("$db.data_mesin","max(lokasi)","id_atm='".$row[asset_id]."' and lokasi is not null"),20,"<br>\n")?></td>
            <td align="center"><?php echo wordwrap($row[problem],20,"<br>\n")?></td>
            <td align="center"><?php echo wordwrap(date('Y-m-d H:i:s',strtotime($row['create_time'])),20,"<br>\n")?></td>
            <td align="center"><?php echo wordwrap(date('Y-m-d H:i:s',strtotime($row['end_time'])),20,"<br>\n")?></td>
            <td align="center"><?php echo wordwrap($row[age],20,"<br>\n")?></td>
            <td align="center"><?php echo GetValue("$db.data_pegawai","nama_pegawai","id_pegawai in (select leader_cr_flm from $db.data_petugas_cr_flm where tanggal=DATE_FORMAT('".date('Y-m-d',strtotime($row['create_time']))."', '%Y-%m-%d') and id_group in (select realisasi_petugas from $db.data_schedule_daily a
				where a.realisasi_tanggal=DATE_FORMAT('".date('Y-m-d',strtotime($row['create_time']))."', '%Y-%m-%d') and id_atm = '$row[asset_id]'))");?></td>
            <td>
              <?php 
                $html='<ul>';
                $q="select petugas_flm from $db.job_card where tanggal = DATE_FORMAT('".date('Y-m-d',strtotime($row['create_time']))."', '%Y-%m-%d') and id_atm='$row[asset_id]'";
                $sql=$koneksi->query($q);
                while($d=mysqli_fetch_array($sql)){
                  if(is_numeric($d[petugas_flm])){
                    $html.='<li>'.GetValue("$db.data_pegawai","nama_pegawai","id_pegawai='$d[petugas_flm]'").'</li>';                  
                  }else{
                    $html.='<li>'.$d[petugas_flm].'</li>';                  
                  }
                }
                $html.='</ul>';

                echo $html;
              ?>
            </td>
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
