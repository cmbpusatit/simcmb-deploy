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

$from ="";    
if (isset($_REQUEST["from"]))    
$from = $_REQUEST["from"];

$tanggal="$tgl_awal s/d $tgl_akhir";

if($from=='lain'){
  $add_sql=" and (NOT(problem LIKE 'Card Reader Problems%') AND NOT(problem LIKE 'OutStanding Down%') AND NOT(problem LIKE 'Cashout%') AND NOT(problem LIKE 'Cash Handler%') AND NOT(problem LIKE 'Receipt Printer Fatal/ Paper Out%'))";
}else{
  if($problem!==""){
    $add_sql=" and a.problem like '$problem%'"; 
  }else{
    $add_sql="";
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
  <font size="4"><strong>DATA DETAIL REKAP PROBLEM TANGGAL <?php echo $tanggal?></strong></font>

  <br>
  <br>
  <form id="form1" name="form1" enctype="multipart/form-data" method="get" action="rekap_problem_report_cetak_new.php">   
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
     </tr> 	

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
  <table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="left" bordercolor="#000000">   
    <tr bgcolor=gray height="30">   
        <td width="4%" align="center">No</td>   
            <!-- <td width="*">ID</td>
            <td width="*">LAST ESCALATION</td>
            <td width="*">ASSET TYPE</td>
            <td width="*">REFERENCE ID</td> -->
            <td width="*" align=center >ASSET ID</td>
            <td width="*" align=center >LOCATION</td>
            <!-- <td width="*">CATEGORY</td> -->
            <td width="*" align=center >ASSIGNED PARTY</td>
            <td width="*" align=center >SERVICE HOURS</td>
            <td width="*" align=center >SUB-CATEGORY</td>
            <td width="*" align=center >PROBLEM</td>
            <td width="*" align=center >TANGGAL</td>
            <!-- <td width="*">SUMMARY</td>
            <td width="*">STATUS</td>
            <td width="*">SUB-STATUS</td>
            <td width="*">PRIORITY</td> -->
            <td width="*" align=center >AGE</td>
            <!-- <td width="*">CREATED BY</td> -->
            <td width="*" align=center >CREATE TIME</td>
            <!-- <td width="*">ASSIGNED USER</td>
            <td width="*">LAST UPDATED BY</td> -->
            <td width="*" align=center >UPDATE TIME</td>
            <!-- <td width="*">CLOSED BY</td> -->
            <td width="*" align=center >CLOSE TIME</td>
            <td width="*" align=center >REMARKS</td>
            <!-- <td width="*">TYPE</td>
            <td width="*">PRIMARY PARTY</td>
            <td width="*">LAST USER ACTIVITY</td>
            <td width="*">RESOLVED DATE</td>
            <td width="*">THIRDPARTY TICKET ID</td>
            <td width="*">THIRDPARTY TICKET STATUS</td>
            <td width="*">THIRDPARTY TICKET SUB-STATUS</td>
            <td width="*">THIRDPARTY TICKET DETAILS</td> -->
     </tr>   
<?php        
  OpenDb();   
	
    $sql="SELECT a.* FROM data_ims a 
    where a.db_cabang='$db' and a.nama_cabang='$cabang' $add_sql"; 

    if($zona!==""){
      $sql.=" and (select min(id_zona) from new_kolom_data_mesin where id_atm=a.asset_id) = '$zona'"; 
    }

    if($id_atm!==""){
      $sql.=" and a.asset_id = '$id_atm'"; 
    }

    $sql.=" and (a.tanggal_data between '$tgl_awal' and '$tgl_akhir') order by a.id asc";   
    $result=mysqli_query($koneksi,$sql);   
  if ($page==0)   
    $cnt = 0;   
  else   
    $cnt = (int)$page*(int)$varbaris;   
  while ($row = mysqli_fetch_array($result))  {

			   
   ?>   
        <tr height="25">   
            <td align="center"><?php echo  ++$cnt ?></td>   
			<!-- <td align="center"><?php echo wordwrap($row[id_problem],20,"<br>\n")?></td>
			<td align="center"><?php echo wordwrap($row[last_escalation],20,"<br>\n")?></td>
			<td align="center"><?php echo wordwrap($row[asset_type],20,"<br>\n")?></td>
			<td align="center"><?php echo wordwrap($row[reference_id],20,"<br>\n")?></td> -->
			<td align="center"><?php echo wordwrap($row[asset_id],20,"<br>\n")?></td>
      <td align="center"><?php echo wordwrap($row[location],20,"<br>\n")?></td>
			<!-- <td align="center"><?php echo wordwrap($row[category],20,"<br>\n")?></td> -->
      <td align="center"><?php echo wordwrap($row[assigned_party],20,"<br>\n")?></td>
      <td align="center"><?php echo wordwrap(GetValue("new_kolom_data_mesin","min(service_hours)","id_atm='".$row[asset_id]."'"),20,"<br>\n")?></td>
			<td align="center"><?php echo wordwrap($row[subcategory],20,"<br>\n")?></td>
			<td align="center"><?php echo wordwrap($row[problem],20,"<br>\n")?></td>
			<td align="center"><?php echo wordwrap($row['tanggal_data'],20,"<br>\n")?></td>
			<!-- <td align="center"><?php echo wordwrap($row[summary],20,"<br>\n")?></td>
			<td align="center"><?php echo wordwrap($row[status],20,"<br>\n")?></td>
			<td align="center"><?php echo wordwrap($row[substatus],20,"<br>\n")?></td>
			<td align="center"><?php echo wordwrap($row[priority],20,"<br>\n")?></td> -->
			<td align="center"><?php echo wordwrap($row[age],20,"<br>\n")?></td>
			<!-- <td align="center"><?php echo wordwrap($row[created_by],20,"<br>\n")?></td> -->
			<td align="center"><?php echo wordwrap($row[create_time],20,"<br>\n")?></td>
			<!-- <td align="center"><?php echo wordwrap($row[assigned_user],20,"<br>\n")?></td>
			<td align="center"><?php echo wordwrap($row[updated_by],20,"<br>\n")?></td> -->
			<td align="center"><?php echo wordwrap($row[update_time],20,"<br>\n")?></td>
			<!-- <td align="center"><?php echo wordwrap($row[closed_by],20,"<br>\n")?></td> -->
			<td align="center"><?php echo wordwrap($row[close_time],20,"<br>\n")?></td>
			<td align="center"><?php echo wordwrap($row[remarks],20,"<br>\n")?></td>
			<!-- <td align="center"><?php echo wordwrap($row[type],20,"<br>\n")?></td>
			<td align="center"><?php echo wordwrap($row[primary_party],20,"<br>\n")?></td>
			<td align="center"><?php echo wordwrap($row[last_user_activity],20,"<br>\n")?></td>
			<td align="center"><?php echo wordwrap($row[resolved_date],20,"<br>\n")?></td>
			<td align="center"><?php echo wordwrap($row[thirdparty_ticket_id],20,"<br>\n")?></td>
			<td align="center"><?php echo wordwrap($row[thirdparty_ticket_status],20,"<br>\n")?></td>
			<td align="center"><?php echo wordwrap($row[thirdparty_ticket_substatus],20,"<br>\n")?></td>
			<td align="center"><?php echo wordwrap($row[thirdparty_ticket_details],20,"<br>\n")?></td> -->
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
