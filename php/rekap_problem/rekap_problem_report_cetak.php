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

$id_proses ="";    
if (isset($_REQUEST["id_proses"]))    
$id_proses = $_REQUEST["id_proses"];    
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
        <!--
		
		-->
		<a href="#" onclick="window.close();"><img src="../images/ico/exit.png" width="16" height="16" border="0" />Tutup</a></td>   
  </tr>   
</table>   
<table border="0" cellpadding="10" cellpadding="5" width="100%" align="left">   
<?php  include("../common/inc_header.php"); ?>
<tr><td align="left" valign="top">   
<center>   
  <font size="4"><strong>DATA DETAIL IMS TANGGAL <?php echo GetValue("data_ims","tanggal_data","id_proses='$id_proses'")?></strong></font>

 </center><br /><br />   
</font>   
  <table class="tab" id="table" border="1" style="border-collapse:collapse" width="100%" align="left" bordercolor="#000000">   
    <tr bgcolor=gray height="30">   
        <td width="4%" align="center">No</td>   
            <td width="*">ID</td>
            <td width="*">LAST ESCALATION</td>
            <td width="*">ASSET TYPE</td>
            <td width="*">REFERENCE ID</td>
            <td width="*">ASSET ID</td>
            <td width="*">CATEGORY</td>
            <td width="*">SUB-CATEGORY</td>
            <td width="*">PROBLEM</td>
            <td width="*">SUMMARY</td>
            <td width="*">STATUS</td>
            <td width="*">SUB-STATUS</td>
            <td width="*">PRIORITY</td>
            <td width="*">AGE</td>
            <td width="*">CREATED BY</td>
            <td width="*">CREATE TIME</td>
            <td width="*">ASSIGNED PARTY</td>
            <td width="*">ASSIGNED USER</td>
            <td width="*">LAST UPDATED BY</td>
            <td width="*">UPDATE TIME</td>
            <td width="*">CLOSED BY</td>
            <td width="*">CLOSE TIME</td>
            <td width="*">REMARKS</td>
            <td width="*">TYPE</td>
            <td width="*">PRIMARY PARTY</td>
            <td width="*">LAST USER ACTIVITY</td>
            <td width="*">RESOLVED DATE</td>
            <td width="*">THIRDPARTY TICKET ID</td>
            <td width="*">THIRDPARTY TICKET STATUS</td>
            <td width="*">THIRDPARTY TICKET SUB-STATUS</td>
            <td width="*">THIRDPARTY TICKET DETAILS</td>
            <td width="*">LOCATION</td>
     </tr>   
<?php        
  OpenDb();   
	
    $sql="SELECT * FROM data_ims where id_proses='$id_proses' order by id asc";   
    $result=mysqli_query($koneksi,$sql);   
  if ($page==0)   
    $cnt = 0;   
  else   
    $cnt = (int)$page*(int)$varbaris;   
  while ($row = mysqli_fetch_array($result))  {

			   
   ?>   
        <tr height="25">   
            <td align="center"><?php echo  ++$cnt ?></td>   
			<td align="center"><?php echo wordwrap($row[id_problem],20,"<br>\n")?></td>
			<td align="center"><?php echo wordwrap($row[last_escalation],20,"<br>\n")?></td>
			<td align="center"><?php echo wordwrap($row[asset_type],20,"<br>\n")?></td>
			<td align="center"><?php echo wordwrap($row[reference_id],20,"<br>\n")?></td>
			<td align="center"><?php echo wordwrap($row[asset_id],20,"<br>\n")?></td>
			<td align="center"><?php echo wordwrap($row[category],20,"<br>\n")?></td>
			<td align="center"><?php echo wordwrap($row[subcategory],20,"<br>\n")?></td>
			<td align="center"><?php echo wordwrap($row[problem],20,"<br>\n")?></td>
			<td align="center"><?php echo wordwrap($row[summary],20,"<br>\n")?></td>
			<td align="center"><?php echo wordwrap($row[status],20,"<br>\n")?></td>
			<td align="center"><?php echo wordwrap($row[substatus],20,"<br>\n")?></td>
			<td align="center"><?php echo wordwrap($row[priority],20,"<br>\n")?></td>
			<td align="center"><?php echo wordwrap($row[age],20,"<br>\n")?></td>
			<td align="center"><?php echo wordwrap($row[created_by],20,"<br>\n")?></td>
			<td align="center"><?php echo wordwrap($row[create_time],20,"<br>\n")?></td>
			<td align="center"><?php echo wordwrap($row[assigned_party],20,"<br>\n")?></td>
			<td align="center"><?php echo wordwrap($row[assigned_user],20,"<br>\n")?></td>
			<td align="center"><?php echo wordwrap($row[updated_by],20,"<br>\n")?></td>
			<td align="center"><?php echo wordwrap($row[update_time],20,"<br>\n")?></td>
			<td align="center"><?php echo wordwrap($row[closed_by],20,"<br>\n")?></td>
			<td align="center"><?php echo wordwrap($row[close_time],20,"<br>\n")?></td>
			<td align="center"><?php echo wordwrap($row[remarks],20,"<br>\n")?></td>
			<td align="center"><?php echo wordwrap($row[type],20,"<br>\n")?></td>
			<td align="center"><?php echo wordwrap($row[primary_party],20,"<br>\n")?></td>
			<td align="center"><?php echo wordwrap($row[last_user_activity],20,"<br>\n")?></td>
			<td align="center"><?php echo wordwrap($row[resolved_date],20,"<br>\n")?></td>
			<td align="center"><?php echo wordwrap($row[thirdparty_ticket_id],20,"<br>\n")?></td>
			<td align="center"><?php echo wordwrap($row[thirdparty_ticket_status],20,"<br>\n")?></td>
			<td align="center"><?php echo wordwrap($row[thirdparty_ticket_substatus],20,"<br>\n")?></td>
			<td align="center"><?php echo wordwrap($row[thirdparty_ticket_details],20,"<br>\n")?></td>
			<td align="center"><?php echo wordwrap($row[location],20,"<br>\n")?></td>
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
