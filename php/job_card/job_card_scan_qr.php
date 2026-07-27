<?php
date_default_timezone_set('Asia/Jakarta');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Scan QR</title>
<body>
    <div id="qr-reader" style="width:100%"></div>
    <div id="qr-reader-results"></div>
</body>
<script src="../../js/html5-qrcode.min.js"></script>
<script src="../../js/plugins/jquery/jquery.min.js"></script>
<script>
    // This method will trigger user permissions
    Html5Qrcode.getCameras().then(devices => {
    /**
     * devices would be an array of objects of type:
     * { id: "id", label: "label" }
     */
    if (devices && devices.length) {
        var cameraId = devices[0].id;
        // .. use this to start scanning.
    }
    }).catch(err => {
    // handle err
    });
    var resultContainer = document.getElementById('qr-reader-results');
    var lastResult, countResults = 0;
    function onScanSuccess(decodedText, decodedResult) {
        if (decodedText !== lastResult) {
            ++countResults;
            lastResult = decodedText;
            // Handle on success condition with the decoded message.
            // console.log(`Scan result ${decodedText}`, decodedResult);
            // alert(`Scan result ${decodedText}`, decodedResult);
            var res = `${decodedText}`;
            // alert(res);
            $.ajax({
                type : "POST",
                url : "resultScan.php",
                data : 'res='+ res,
                success : function(data) {
                    if(data > 0){
                        alert('Sukses Scan QR Code');
                        var tanggal = '<?=$_REQUEST['tanggal']?>'; 
                        var petugas_flm = '<?=$_REQUEST['petugas_flm']?>'; 
                        var id_atm = res; 
                        var vendor = '<?=$_REQUEST['vendor']?>';
                        var problem = '<?=$_REQUEST['problem']?>';
                        var start_problem = '<?=$_REQUEST['start_problem']?>';
                        var type_qr = '<?=$_REQUEST['type_qr']?>';
                        if(type_qr=='mulai'){
                            location.href="https://drc.simcmbonline.com/erp_91763574/php/job_card/job_card_add.php?tanggal="+tanggal+"&petugas_flm="+petugas_flm+"&id_atm="+id_atm+"&vendor="+vendor+"&problem="+problem+"&start_problem="+start_problem+"&jam_mulai=<?=date('H:i:s')?>";
                        }else{
                            var jam_mulai = '<?=$_REQUEST['jam_mulai']?>';
                            location.href="https://drc.simcmbonline.com/erp_91763574/php/job_card/job_card_add.php?tanggal="+tanggal+"&petugas_flm="+petugas_flm+"&id_atm="+id_atm+"&vendor="+vendor+"&problem="+problem+"&start_problem="+start_problem+"&jam_mulai="+jam_mulai+"&jam_selesai=<?=date('H:i:s')?>";
                        }  
                    }else{
                        alert('Mohon Maaf, QR Yang Anda Scan Belum Terdaftar Di Database Mesin');
                    }
                }
            });
        }
    }

    var html5QrcodeScanner = new Html5QrcodeScanner(
        "qr-reader", { fps: 10, qrbox: 350 });
    html5QrcodeScanner.render(onScanSuccess);
</script>
</head>
</html>
