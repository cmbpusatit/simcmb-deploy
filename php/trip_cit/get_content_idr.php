<?php
require_once("../../include/sessionchecker.php");
require_once("../../include/common.php");
require_once("../../include/rupiah.php");
require_once("../../include/mainconfig.php");
require_once("../../include/db_functions.php");
require_once("../../include/sessioninfo.php");

// Initialize database connection
OpenDb();

if (!$koneksi) {
    echo json_encode(['status' => false, 'message' => 'Database connection failed!']);
    exit;
}

$res = [];

$sql = "SELECT a.KODE_VALUTA, a.DENOM KODE, a.DENOM_NAMA NAMA, CONCAT(a.DENOM,'#*#',a.DENOM_NAMA) VAL
        FROM db_cit.master_denom_valuta a 
        WHERE a.KODE_VALUTA = 'IDR'
        ORDER BY (a.DENOM*1) DESC, a.DENOM_NAMA ASC";
        
$result = mysqli_query($koneksi, $sql);

if($result && mysqli_num_rows($result) > 0)
{
    $hit = mysqli_num_rows($result);
    $content = '<table width="100%">';
    $content .= '<tr><th>Kode Valuta</th><th>Denom</th><th>Nominal</th></tr>';

    $no = 1;
    while($data = mysqli_fetch_assoc($result)){
        $content .= '<input type="hidden" name="p_valuta_kode3[]" value="'.$data['KODE_VALUTA'].'"/>';
        $content .= '<input type="hidden" name="p_denom3[]" value="'.$data['VAL'].'"/>';
        $content .= '<input type="hidden" name="p_total_lembar3_fix[]" id="p_total_lembar3_fix_'.$no.'" value="0"/>';

        $num_next = ($no < $hit) ? $no + 1 : $no;

        $content .= '<tr>';
        $content .= '<td align="center">'.$data['KODE_VALUTA'].'</td>';
        $content .= '<td align="center">'.$data['NAMA'].'</td>';
        $content .= '<td align="center">';
        $content .= '<input type="text" name="p_total_lembar3[]" id="p_total_lembar3'.$no.'" value="" class="num" maxlength="100" size="30" data-id="'.$no.'"';
        $content .= ' onKeyPress="return focusNext(\'p_total_lembar3'.($num_next).'\', event)" onFocus="panggil(\'p_total_lembar3'.$no.'\')"; autocomplete="off">';
        $content .= '</td></tr>';
        $no++;
    }
    $content .= '</table>';

    $res['status'] = true;
    $res['message'] = 'Berhasil mengambil data!';
    $res['data'] = $content;
}else{
    $res['status'] = false;
    $res['message'] = 'Gagal mengambil data atau data kosong! Error: ' . mysqli_error($koneksi);
    $res['data'] = '<table width="100%"><tr><td>No data available</td></tr></table>';
}

header('Content-Type: application/json');
echo json_encode($res);