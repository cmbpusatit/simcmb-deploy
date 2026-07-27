<!DOCTYPE html>
<html>
<head>
    <title>Troubleshoot Webhook Fingerspot</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .container { max-width: 900px; margin: 0 auto; }
        .box { padding: 20px; margin: 20px 0; border-radius: 5px; }
        .info { background: #e3f2fd; border-left: 4px solid #2196F3; }
        .warning { background: #fff3cd; border-left: 4px solid #ffc107; }
        .error { background: #f8d7da; border-left: 4px solid #dc3545; }
        .success { background: #d4edda; border-left: 4px solid #28a745; }
        code { background: #f4f4f4; padding: 2px 6px; border-radius: 3px; }
        pre { background: #f4f4f4; padding: 15px; border-radius: 5px; overflow-x: auto; }
        h3 { margin-top: 0; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 Troubleshoot Webhook Fingerspot</h1>
        
        <div class="box info">
            <h3>ℹ️ Webhook Endpoint</h3>
            <p>URL webhook Anda:</p>
            <pre>https://drc.simcmbonline.com/erp/php/api.fingerspot/store.php</pre>
            <p>Pastikan URL ini sudah terdaftar di dashboard Fingerspot untuk setiap mesin!</p>
        </div>
        
        <div class="box warning">
            <h3>⚠️ Masalah yang Terdeteksi</h3>
            <p><strong>API Request berhasil dikirim, tapi mesin tidak mengirim callback balik.</strong></p>
            <p>Kemungkinan penyebab:</p>
            <ol>
                <li><strong>Webhook belum dikonfigurasi</strong> - Cek di dashboard Fingerspot.io apakah webhook endpoint sudah diset untuk mesin dengan Cloud ID: <code>C2642CA8672E112C</code></li>
                <li><strong>Mesin offline</strong> - Mesin tidak terhubung ke internet</li>
                <li><strong>PIN tidak ada</strong> - PIN <code>2690111655</code> tidak terdaftar di mesin</li>
                <li><strong>Firewall blocking</strong> - Mesin tidak bisa kirim data ke server Anda</li>
            </ol>
        </div>
        
        <div class="box success">
            <h3>✅ Cara Fix</h3>
            
            <h4>1. Setting Webhook di Dashboard Fingerspot</h4>
            <ol>
                <li>Login ke <a href="https://developer.fingerspot.io" target="_blank">https://developer.fingerspot.io</a></li>
                <li>Pilih menu <strong>"Mesin Absensi"</strong> atau <strong>"Devices"</strong></li>
                <li>Cari mesin dengan Cloud ID: <code>C2642CA8672E112C</code></li>
                <li>Klik <strong>"Edit"</strong> atau <strong>"Setting"</strong></li>
                <li>Di bagian <strong>"Webhook Endpoint"</strong>, masukkan:
                    <pre>https://drc.simcmbonline.com/erp/php/api.fingerspot/store.php</pre>
                </li>
                <li>Klik <strong>"Save"</strong></li>
            </ol>
            
            <h4>2. Test Webhook (Manual)</h4>
            <p>Untuk test apakah webhook berfungsi, kirim request POST ke store.php:</p>
            <pre>curl -X POST https://drc.simcmbonline.com/erp/php/api.fingerspot/store.php \
-H "Content-Type: application/json" \
-d '{"type":"get_userinfo","cloud_id":"C2642CA8672E112C","trans_id":"TEST123","data":{"pin":"999","name":"Test User","privilege":"1","finger":"2","face":"1","password":"1234","rfid":"ABC123","vein":"0","template":"test"}}'</pre>
            
            <h4>3. Verifikasi Mesin Online</h4>
            <ul>
                <li>Cek apakah mesin terhubung ke WiFi/Internet</li>
                <li>Cek indikator LED pada mesin</li>
                <li>Coba kirim perintah lain seperti set_userinfo untuk test koneksi</li>
            </ul>
            
            <h4>4. Cek PIN Exists</h4>
            <p>Pastikan PIN yang Anda cari (<code>2690111655</code>) benar-benar ada di mesin. Coba cek di mesin langsung atau gunakan PIN yang Anda tahu pasti ada.</p>
        </div>
        
        <div class="box info">
            <h3>📊 Status Webhook Saat Ini</h3>
            <ul>
                <li>✅ Webhook endpoint aktif: <code>store.php</code></li>
                <li>✅ API request berhasil: <strong>set_userinfo (156x), delete_userinfo (31x), get_userinfo (10x)</strong></li>
                <li>⚠️ Callback dari mesin: <strong>Tidak terdeteksi untuk get_userinfo</strong></li>
            </ul>
        </div>
        
        <p style="margin-top: 30px;">
            <a href="get_users.php">⬅️ Kembali ke Get Users</a> | 
            <a href="log.php">📋 Lihat Log</a>
        </p>
    </div>
</body>
</html>
