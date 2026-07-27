<?
$isi = '<?php
require_once("../../include/sessionchecker.php");  
require_once("../../include/common.php");     
require_once("../../include/mainconfig.php");    
$mysqlconnection = @mysql_connect($db_host, $db_user, $db_pass);
$select = @mysql_select_db($db_name, $mysqlconnection) ;

  Function GetValue($tablename, $column, $where) {
    $sql = "SELECT $column FROM $tablename WHERE $where";
    $result_get_value = mysql_query($sql);
    $row_get_value = mysql_fetch_row($result_get_value);
    return $row_get_value[0];
  }

$id_proses ="";  
if (isset($_REQUEST["id_proses"]))  
  $id_proses=$_REQUEST["id_proses"];  

//============================================================+
// File name   : example_048.php
// Begin       : 2009-03-20
// Last Update : 2013-05-14
//
// Description : Example 048 for TCPDF class
//               HTML tables and table headers
//
// Author: Nicola Asuni
//
// (c) Copyright:
//               Nicola Asuni
//               Tecnick.com LTD
//               www.tecnick.com
//               info@tecnick.com
//============================================================+

/**
 * Creates an example PDF TEST document using TCPDF
 * @package com.tecnick.tcpdf
 * @abstract TCPDF - Example: HTML tables and table headers
 * @author Nicola Asuni
 * @since 2009-03-20
 */

// Include the main TCPDF library (search for installation path).
//require_once("tcpdf_include.php");
require_once("../../tcpdf/tcpdf.php");
// create new PDF document
$width = "210";
$height = "330";
$pageLayout = array($width, $height); //  or array($height, $width) 
$pdf = new TCPDF("l", "mm", $pageLayout, true, "UTF-8", false);

// set document information
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor("Jupriyanto");
$pdf->SetTitle("Sb Donasi Progress");
$pdf->SetSubject("TCPDF Tutorial");
$pdf->SetKeywords("TCPDF, PDF, example, test, guide");

// set default header data
$PDF_HEADER_STRING ="\n   SB DONASI PROGRESS";
$PDF_HEADER_TITLE ="   SYIFA_BISA";
$PDF_HEADER_LOGO = "../../../images/logo.png";
$PDF_HEADER_LOGO_WIDTH ="20";
$pdf->SetHeaderData($PDF_HEADER_LOGO, $PDF_HEADER_LOGO_WIDTH, $PDF_HEADER_TITLE, $PDF_HEADER_STRING);

// set header and footer fonts
$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, "B", 16));
$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, "", PDF_FONT_SIZE_DATA));

// set default monospaced font
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

// set margins
$PDF_MARGIN_TOP = "35";
$pdf->SetMargins(PDF_MARGIN_LEFT, $PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

// set auto page breaks
$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

// set image scale factor
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

// set some language-dependent strings (optional)
if (@file_exists(dirname(__FILE__)."/lang/eng.php")) {
    require_once(dirname(__FILE__)."/lang/eng.php");
    $pdf->setLanguageArray($l);
}

// ---------------------------------------------------------

// set font
//$pdf->SetFont("helvetica", "B", 20);

// add a page
$pdf->AddPage();

$tbl = <<<EOD
<table border="1" cellpadding="0" cellspacing="0">
<tr>
  <th align="center" width="100">No</th>
  <th align="center" width="100">PROGRESS ID</th>
  <th align="center" width="100">DONASI ID</th>
  <th align="center" width="100">FOTO</th>
  <th align="center" width="100">CATATAN PROGRESS</th>
  <th align="center" width="*">KETERANGAN</th>
</tr>
<tr>
  <th align="center">1</th>
  <th align="center">2</th>
  <th align="center">3</th>
  <th align="center">4</th>
  <th align="center">5</th>
  <th align="center">6</th>
</tr>
EOD;
$no = 0;
$sql="SELECT * FROM sb_donasi_progress";   
$result =mysql_query($sql);    
while ($row = @mysql_fetch_array($result))    
{  
   $no = $no + 1;  

$tbl .= <<<EOD
<tr>
  <td align="center">$no</td>
  <td>$row[progress_id]</td>
  <td>$row[donasi_id]</td>
  <td>$row[foto]</td>
  <td>$row[catatan_progress]</td>
  <td>$row[remark]</td>
</tr>
EOD;
}

$tbl .= <<<EOD
<tr>
  <td align="center"></td>
  <td align="center"></td>
  <td align="center"></td>
  <td align="center"></td>
  <td align="center"></td>
  <td align="center"></td>
</tr>

</table>
EOD;

$pdf->writeHTML($tbl, true, false, false, false, "");

// -----------------------------------------------------------------------------


//Close and output PDF document
$pdf->Output("sb_donasi_progress.pdf", "I");

//============================================================+
// END OF FILE
//============================================================+
?>

';
$file = "output/".$nama_table."/".$nama_table."_report_cetak_pdf.php";
$fhandle = fopen($file, "w") or die("Tidak Bisa Buka File "); 
fwrite($fhandle, $isi);
fclose($fhandle);
?>