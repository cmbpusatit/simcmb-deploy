<?php

    $v_id_atm=GetValue("data_struk_atm_penarikan","ifnull(min(id_atm),max(id_atm))","id_proses=$id_proses");
    $v_denom=GetValue("data_struk_atm_rowdata_test_".$s_user."","min(replace(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),18,6),'K','000')*1)","id_proses='$id_proses' AND txt LIKE '%DENOMINATION%'");
    $v_lokasi=GetValue("data_struk_atm_rowdata_test_".$s_user."","min(substr(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),13))","id_proses=$id_proses AND (txt LIKE '%LOCATION%' OR txt LIKE '%LOKASI%')");

    $v_pengisian = GetValue2024("(
        select waktu from data_struk_atm_pengisian where id_proses='$id_proses'
        UNION ALL
        select waktu from data_struk_atm_pengisian_max where id_proses='$id_proses'
    ) a", "max(a.waktu) max_isi, min(a.waktu) min_isi", "1=1");

    if(count($v_pengisian) == 0)
    {
        $v_pengisian = GetValue2024("(
            select waktu from data_struk_atm_penarikan where id_proses='$id_proses'
        ) a", "max(a.waktu) max_isi, min(a.waktu) min_isi", "1=1");
    }

    $v_pengisian_waktu = $v_pengisian['min_isi'];
    $v_pengisian_waktu_max = $v_pengisian['max_isi'];

    $add_sql_waktu=" and waktu < '$v_pengisian_waktu_max'";
    if(GetValue("data_struk_atm_pengisian_max","COUNT(1)","id_proses=$id_proses and id_atm='$v_id_atm'") == 0){
        $add_sql_waktu="";
    }
    
    if($v_pengisian_waktu == $v_pengisian_waktu_max){
        $add_sql_waktu="";
    }

    $v_pengisian_nominal=GetValue("data_struk_atm_pengisian","min(nominal_pengisian)","id_proses=$id_proses");

    // =========================================================================
    // PERUBAHAN UTAMA: Menggunakan Persis Query Anda sebagai Subquery Pengaman
    // =========================================================================
    
    // Subquery ini menyaring duplikat per menit, trim record, dan mengambil remark terpanjang (BERHASIL)
    $subquery_clean = "(
        SELECT 
            nama_file, 
            tanggal, 
            id_atm, 
            tanggal_trans, 
            MAX(waktu) as waktu, 
            TRIM(record) as record, 
            MAX(nominal_penarikan) as nominal_penarikan, 
            updated_by, 
            id_proses,
            MAX(remark) as remark
        FROM data_struk_atm_penarikan 
        WHERE id_proses = '$id_proses' 
        GROUP BY 
            TRIM(record), 
            LEFT(waktu, 16)
    ) t_clean";

    // 1. Ambil SUM nominal total dari data yang sudah bersih
    $v_penarikan_nominal = GetValue($subquery_clean, "SUM(nominal_penarikan)", "1=1");

    // 2. Ambil waktu start penarikan dari data bersih (waktu > pengisian)
    $v_penarikan_start = GetValue($subquery_clean, "MIN(waktu)", "waktu > '$v_pengisian_waktu'");

    // 3. Ambil waktu end penarikan dari data bersih
    $filter_end = "1=1";
    if(!empty($add_sql_waktu)) {
        $filter_end = "waktu < '$v_pengisian_waktu_max'";
    }
    $v_penarikan_end = GetValue($subquery_clean, "MAX(waktu)", $filter_end);

    // Validasi jaring pengaman jika nominal kosong
    if(empty($v_penarikan_nominal)){
        $v_penarikan_nominal = 0;
    }
    // =========================================================================

    if($v_pengisian_nominal == 0 || empty($v_pengisian_nominal)){
        $v_pengisian_nominal=0;
    }

    if($v_denom==5){
        $v_denom_id=GetValue("data_struk_atm_rowdata_test_".$s_user."","min(id)","id_proses='$id_proses' AND txt LIKE '%DENOMINATION%'");
        $v_denom=GetValue("data_struk_atm_rowdata_test_".$s_user." a","((select case when max(txt) like '%AMOUNT    : RP%' then replace(replace(SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),16),',',''),'.','')/100 else replace(replace(SUBSTR(TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),20),',',''),'.','')/100 end from data_struk_atm_rowdata_test_".$s_user." where id < a.id and ((txt LIKE '%PENARIKAN  RP%') 
        OR (txt LIKE '%WITHDRAWAL RP%') 
        OR (txt LIKE '%CASH ADVANCE  RP%')
        OR (txt LIKE '%CASH ADVANCE RP%') 
        OR (txt LIKE '%PENARIKAN TUNAI RP%')
        OR (txt LIKE '%AMOUNT    : RP%')))/max(substr(a.TRIM(Replace(Replace(Replace(txt,'\t',''),'\n',''),'\r','')),32)*1))*1","a.id < '$v_denom_id' and a.txt like '%notes presented%'");
    }

    //notepresent 23032025
    $v_record = GetValue2024("(
        select record from data_struk_atm_pengisian where id_proses='$id_proses'
        UNION ALL
        select record from data_struk_atm_pengisian_max where id_proses='$id_proses'
    ) a", "max(a.record) max_rowdata, min(a.record) min_rowdata", "1=1");
    
    $v_notepresent_start = $v_record['min_rowdata'];
    $v_notepresent_end = $v_record['max_rowdata'];
    
    if($v_notepresent_start == $v_notepresent_end)
    {
        $v_record = GetValue2024("(
            SELECT 
            a.id_rowdata record
            FROM 
            data_struk_atm_penarikan a
            WHERE 
            a.id_proses = '$id_proses'
            AND a.waktu BETWEEN '$v_penarikan_start' and '$v_penarikan_end' 
            ORDER BY a.id_rowdata 
        ) x", "max(x.record) max_rowdata, min(x.record) min_rowdata", "1=1");
    
        $v_notepresent_start = $v_record['min_rowdata'];
        $v_notepresent_end = $v_record['max_rowdata'];
    }

    $unp = $koneksi->query("UPDATE data_struk_atm_note_present SET min_pengisian = '$v_notepresent_start', max_pengisian = '$v_notepresent_end' WHERE id_proses = '$id_proses'");

    $sqle = "call proc_data_struk_atm_ej_recon_note_present($id_proses)";
    mysqli_query($koneksi, $sqle);
    
    $updated_date  = date("Y-m-d H:i:s"); 

    $sql2="update data_struk_atm_ej_recon  set 
        id_atm = '$v_id_atm',
        denom = '$v_denom',
        lokasi = '$v_lokasi',
        pengisian_waktu = '$v_pengisian_waktu' ,
        pengisian_nominal = '$v_pengisian_nominal',
        penarikan_nominal = '$v_penarikan_nominal',
        penarikan_start = '$v_penarikan_start',
        penarikan_end = '$v_penarikan_end',
        notepresent_start = '$v_notepresent_start',
        notepresent_end = '$v_notepresent_end',
        status = 'DONE',
        updated_date = '$updated_date'
        where id_proses='$id_proses'";
    mysqli_query($koneksi,$sql2);