<script>

       // Global variables
    var currentValuta = null;
    var currentDenom = null;
    var valasCounter = 1;

    function getDateTimeYmdhis() {
        let now = new Date();

        let year = now.getFullYear();
        let month = String(now.getMonth() + 1).padStart(2, '0'); // 01-12
        let day = String(now.getDate()).padStart(2, '0'); // 01-31
        let hours = String(now.getHours()).padStart(2, '0'); // 00-23
        let minutes = String(now.getMinutes()).padStart(2, '0'); // 00-59
        let seconds = String(now.getSeconds()).padStart(2, '0'); // 00-59

        return `${year}${month}${day}${hours}${minutes}${seconds}`;
    }

    function formatTglIndo(tanggal) {
        let bulanIndo = [
            "Januari", "Februari", "Maret", "April", "Mei", "Juni",
            "Juli", "Agustus", "September", "Oktober", "November", "Desember"
        ];

        let dateObj = new Date(tanggal);
        if (isNaN(dateObj)) return "Tanggal tidak valid"; // Validasi jika tanggal tidak sesuai

        let hari = dateObj.getDate();
        let bulan = dateObj.getMonth();
        let tahun = dateObj.getFullYear();

        return `${hari} ${bulanIndo[bulan]} ${tahun}`;
    }

    function refresh() {
        document.location.href = "trip_cit_index.php"
    }

    function resetForm() {
        $('#p_nomor_or').val('');
        $('#p_nomor_or_old').val('');
        $('#p_jenis').val('').trigger('chosen:updated').trigger('change');
        $('#p_kode_vendor').val('').trigger('chosen:updated');
        $('#p_nasabah').val('');
        $('#p_dari').val('');
        $('#p_tujuan').val('');
        $('#p_petugas').val('');
        $('#p_pengawal').val('');
        $('#p_driver').val('');
        $('#p_kendaraan_nopol').val('');
        $('#p_keterangan').val('');
        $('#v_tagih_ke').text('-');
        $('#p_tagih_ke').val('');
        $("#popupForm")[0].reset();
        $("#p_id").val("");
        $("#popupForm .chosen-select").empty().trigger("chosen:updated");

        load_jenis()
        load_vendor()
    }

    function resetForm3() {
        $("#popupForm3")[0].reset();
        $("#popupForm3 .chosen-select").empty().trigger("chosen:updated");
        load_valuta()
        load_denom()
    }

    function cek_form() {
        var form = document.popupForm;

        // Menelusuri semua elemen input dalam form yang memiliki atribut required
        for (var i = 0; i < form.elements.length; i++) {
            var el = form.elements[i];

            // Lewati elemen dengan ID 'p_id' dan elemen yang tidak memiliki atribut 'required'
            if (el.id === "p_id" || !el.hasAttribute('required')) continue;

            // Ambil nilai elemen
            var value = el.value.trim();

            // Validasi: jika elemen kosong
            if (value.length == 0) {
                showToast("info", el.id.replace('p_', '').replace('_', ' ') + " tidak boleh kosong..");
                el.focus();
                return false;
            }
        }

        return true;
    }


    function focusNext(elemName, evt) {
        evt = (evt) ? evt : event;
        var charCode = (evt.charCode) ? evt.charCode :
            ((evt.which) ? evt.which : evt.keyCode);
        if (charCode == 13) {
            document.getElementById(elemName).focus();
            return false;
        }
        return true;
    }

    function panggil(elem) {
        var lain = [];

        $('#popupForm').find('*').each(function () {
            var id = $(this).attr('id');
            if (id) {
                lain.push(id);
            }
        });

        for (i = 0; i < lain.length; i++) {
            if (lain[i] == elem) {
                document.getElementById(elem).style.background = '#FFFF99';
            } else {
                document.getElementById(lain[i]).style.background = '#FFFFFF';
            }
        }
    }

    load_jenis()
    function load_jenis() {

        let f_jenis = '<?= $f_jenis ?>';

        $.ajax({
            url: 'get_data_jenis.php',
            type: 'POST',
            dataType: 'json',
            data: { f_jenis: f_jenis },
            success: function (response) {

                if (!response.status) {
                    showToast("error", response.message);
                }

                var select = $("#f_jenis")
                select.empty()
                select.html(response.data)
                select.trigger('chosen:updated');

            },
            error: function (xhr, status, error) {
                showToast("error", "Terjadi kesalahan saat mengambil data.");
            }
        });

        $.ajax({
            url: 'get_data_jenis.php?noall=1',
            type: 'POST',
            dataType: 'json',
            data: { f_jenis: f_jenis },
            success: function (response) {

                if (!response.status) {
                    showToast("error", response.message);
                }

                var select = $("#p_jenis")
                select.empty()
                select.html(response.data)
                select.trigger('chosen:updated');


            },
            error: function (xhr, status, error) {
                showToast("error", "Terjadi kesalahan saat mengambil data.");
            }
        });
    }

    load_vendor()
    function load_vendor() {

        let f_kode_vendor = '<?= $f_kode_vendor ?>';

        $.ajax({
            url: 'get_data_vendor.php',
            type: 'POST',
            dataType: 'json',
            data: { f_kode_vendor: f_kode_vendor },
            success: function (response) {

                if (!response.status) {
                    showToast("error", response.message);
                }

                var select = $("#f_kode_vendor")
                select.empty()
                select.html(response.data)
                select.trigger('chosen:updated');

            },
            error: function (xhr, status, error) {
                showToast("error", "Terjadi kesalahan saat mengambil data.");
            }
        });

        $.ajax({
            url: 'get_data_vendor.php?noall=1',
            type: 'POST',
            dataType: 'json',
            data: { f_kode_vendor: f_kode_vendor },
            success: function (response) {

                if (!response.status) {
                    showToast("error", response.message);
                }

                var select = $("#p_kode_vendor")
                select.empty()
                select.html(response.data)
                select.trigger('chosen:updated');


            },
            error: function (xhr, status, error) {
                showToast("error", "Terjadi kesalahan saat mengambil data.");
            }
        });
    }

    function load_nasabah(nasabah = '', dari = '', tujuan = '') {

        let p_jenis = $('#p_jenis').val();
        let p_kode_vendor = $('#p_kode_vendor').val();
        let p_dari = $('#p_nasabah').val() ?? dari
        let p_tujuan = $('#p_tujuan').val() ?? tujuan

        $.ajax({
            url: 'get_data_nasabah.php',
            type: 'POST',
            dataType: 'json',
            data: { 
                p_jenis: p_jenis, 
                p_kode_vendor: p_kode_vendor,
                p_dari: p_dari,
                p_tujuan: p_tujuan
            },
            success: function (response) {


                if (!response.status) {
                    showToast("error", response.message);
                }

                var select = $("#p_dari")
                select.empty()
                select.html(response.data)

                if(nasabah){
                    select.val(nasabah)
                }

                select.trigger('chosen:updated');

            },
            error: function (xhr, status, error) {
                showToast("error", "Terjadi kesalahan saat mengambil data.");
            }
        });
        

    }

    function load_nasabah_tujuan(tujuan = '') {

        let p_jenis = $('#p_jenis').val();
        let p_kode_vendor = $('#p_kode_vendor').val();

        $.ajax({
            url: 'get_data_nasabah_tujuan.php',
            type: 'POST',
            dataType: 'json',
            data: { p_jenis: p_jenis, p_kode_vendor: p_kode_vendor },
            success: function (response) {

                if (!response.status) {
                    showToast("error", response.message);
                }

                var select = $("#p_tujuan")
                select.empty()
                select.html(response.data)

                if(tujuan){
                    select.val(tujuan)
                }

                select.trigger('chosen:updated');
            },
            error: function (xhr, status, error) {
                showToast("error", "Terjadi kesalahan saat mengambil data.");
            }
        });

    }

    $('#p_nasabah, #p_tujuan').on('change', function() {
        // Cek apakah keduanya sudah memiliki nilai
        if ($('#p_nasabah').val() && $('#p_tujuan').val()) {
            load_nasabah();
        }
    });
    
    function load_nasabah_dari(dari = '') {
        let p_jenis = $('#p_jenis').val();
        let p_kode_vendor = $('#p_kode_vendor').val();

        $.ajax({
            url: 'get_data_nasabah_dari.php',
            type: 'POST',
            dataType: 'json',
            data: { p_jenis: p_jenis, p_kode_vendor: p_kode_vendor },
            success: function (response) {

                if (!response.status) {
                    showToast("error", response.message);
                }

                var select = $("#p_nasabah")
                select.empty()
                select.html(response.data)

                if(dari){
                    select.val(dari)
                }

                select.trigger('chosen:updated');
            },
            error: function (xhr, status, error) {
                showToast("error", "Terjadi kesalahan saat mengambil data.");
            }
        });
    }


    function load_pegawai(petugas = '', pengawal = '', driver = '') {

        let p_kode_vendor = $('#p_kode_vendor').val();

        $.ajax({
            url: 'get_data_pegawai.php',
            type: 'POST',
            dataType: 'json',
            data: { p_kode_vendor: p_kode_vendor },
            success: function (response) {

                if (!response.status) {
                    showToast("error", response.message);
                }

                var select = $("#p_petugas")
                select.empty()
                select.html(response.data)
                select.val(petugas)
                select.trigger('chosen:updated');

                // var select2 = $("#p_pengawal")
                // select2.empty()
                // select2.html(response.data)
                // select2.val(pengawal)
                // select2.trigger('chosen:updated');

                var select3 = $("#p_driver")
                select3.empty()
                select3.html(response.data)
                select3.val(driver)
                select3.trigger('chosen:updated');

            },
            error: function (xhr, status, error) {
                showToast("error", "Terjadi kesalahan saat mengambil data.");
            }
        });

    }

    function load_detail() {
        load_nasabah_dari()
        load_nasabah_tujuan()
        load_pegawai()
    }

function tambah() {
    resetForm();
    
    // Get current filter values
    const f_tgl_awal = $('#f_tgl_awal').val();
    const f_tgl_akhir = $('#f_tgl_akhir').val();
    const f_jenis = $('#f_jenis').val();
    const f_kode_vendor = $('#f_kode_vendor').val();
    
    // Set default values
    const currentDate = new Date().toISOString().split('T')[0];
    $('#p_tanggal').val(currentDate);
    $('#p_kendaraan_nama').val('Grand-Max');
    
    // Clear angkutan-related fields
    $('#p_nomor_or').val('');
    $('#p_nomor_or_old').val('');
    $('#v_tagih_ke').text('-');
    $('#p_tagih_ke').val('');
    
    // Load all dropdown data first
    loadDropdownData().then(() => {
        // Set filter values if they exist
        if (f_jenis && f_jenis !== 'All') {
            $('#p_jenis').val(f_jenis).trigger('chosen:updated').trigger('change');
            
            // Wait for jenis change to complete before setting vendor
            setTimeout(() => {
                if (f_kode_vendor && f_kode_vendor !== 'All') {
                    $('#p_kode_vendor').val(f_kode_vendor).trigger('chosen:updated').trigger('change');
                    
                    // Wait for vendor change to complete before loading pegawai
                    setTimeout(() => {
                        load_pegawai();
                        load_nasabah_dari();
                        load_nasabah_tujuan();
                    }, 300);
                }
            }, 300);
        }
    });

    // Open the dialog
    $("#dialog-form").dialog({
        title: "Tambah Trip CIT",
        modal: true,
        width: $(window).width() - 20,
        height: $(window).height() - 20,
        position: { my: "center", at: "center", of: window },
        resizable: false,
        buttons: [
            {
                text: "Simpan",
                class: "btn btn-primary",
                click: function() {
                    if (cek_form()) {
                        let formData = new FormData(document.getElementById("popupForm"));
                        formData.append('p_tagih_ke', $('#p_tagih_ke').val());

                        $.ajax({
                            url: 'trip_cit_add.php',
                            type: 'POST',
                            dataType: 'json',
                            data: formData,
                            processData: false,
                            contentType: false,
                            success: function(response) {
                                if (response.status) {
                                    showToast("success", response.message);
                                    $("#dialog-form").dialog("close");
                                    reloadGrid(() => {
                                        attachGridButtonHandlers();
                                    });
                                    resetForm();
                                } else {
                                    showToast("error", response.message);
                                }
                            },
                            error: function(xhr, status, error) {
                                showToast("error", "Terjadi kesalahan saat tambah data.");
                            }
                        });
                    }
                }
            },
            {
                text: "Tutup",
                class: "btn btn-secondary",
                click: function() {
                    $(this).dialog("close");
                }
            }
        ],
        open: function() {
            $('#grid').show();

            if (f_tgl_awal && f_tgl_akhir) {
                $('#p_tanggal').attr('min', f_tgl_awal);
                $('#p_tanggal').attr('max', f_tgl_akhir);
            }

            // Apply full-screen style
            $('.ui-dialog').css({
                width: '100%',
                height: '100%',
                maxWidth: '100%',
                maxHeight: '100%'
            });

            $('.ui-dialog-content').css({
                height: '100%',
                overflow: 'auto'
            });

            // Optional: style buttons pane at the bottom
            $('.ui-dialog-buttonpane').css({
                position: 'absolute',
                bottom: 0,
                width: '100%',
                background: '#FFFFFF'
            });

            $('.ui-dialog-buttonpane button').css({
                width: '150px',
                marginLeft: '10px'
            });

            attachGridButtonHandlers();
        },
        close: function() {
            $('#p_tanggal').removeAttr('min').removeAttr('max');
            reloadGrid();
        }
    }).dialog("open");
}

// Helper function to reset form
// function resetForm() {
//     $('#popupForm')[0].reset();
//     $('.chosen-select').trigger('chosen:updated');
//     $('.form-control').removeClass('is-invalid');
//     $('.invalid-feedback').remove();
// }

// Helper function to load dropdown data
async function loadDropdownData() {
    try {
        // Your implementation for loading dropdown data
        // Example: await $.get('get_dropdown_data.php');
    } catch (error) {
        console.error('Error loading dropdown data:', error);
    }
}



// Function to attach event handlers to grid buttons
function attachGridButtonHandlers() {
    // Remove existing handlers first to prevent duplicates
    $('.edit-btn').off('click');
    $('.delete-btn').off('click');
    $('.view-btn').off('click');
    
    // Attach new handlers
    $('.edit-btn').on('click', function() {
        const id = $(this).data('id');
        edit(id);
    });
    
    $('.delete-btn').on('click', function() {
        const id = $(this).data('id');
        hapus(id);
    });
    
    $('.view-btn').on('click', function() {
        const id = $(this).data('id');
        view(id);
    });
}

// Modified reloadGrid to accept callback
function reloadGrid(callback) {
    $('#grid').trigger('reloadGrid');
    if (typeof callback === 'function') {
        // Wait for grid to fully reload
        setTimeout(callback, 300);
    }
}

function loadDropdownData() {
    // Return a Promise that resolves when all AJAX calls complete
    return Promise.all([
        // Load jenis data
        $.getJSON('get_data_jenis.php').then(function(response) {
            if (response.status) {
                $('#p_jenis').html(response.data).trigger('chosen:updated');
            }
        }).catch(console.error),
        
        // Load vendor data
        $.getJSON('get_data_vendor.php').then(function(response) {
            if (response.status) {
                $('#p_kode_vendor').html(response.data).trigger('chosen:updated');
            }
        }).catch(console.error),
        
        // Load nasabah data
        $.getJSON('get_data_nasabah.php').then(function(response) {
            if (response.status) {
                $('#p_nasabah').html(response.data).trigger('chosen:updated');
            }
        }).catch(console.error),
        
        // Load tujuan data
        $.getJSON('get_data_nasabah_tujuan.php').then(function(response) {
            if (response.status) {
                $('#p_tujuan').html(response.data).trigger('chosen:updated');
            }
        }).catch(console.error),
        
        // Load dari data
        $.getJSON('get_data_nasabah_dari.php').then(function(response) {
            if (response.status) {
                $('#p_dari').html(response.data).trigger('chosen:updated');
            }
        }).catch(console.error)
    ]).then(function() {
        // Set up change listeners after all data loads
        $('#p_nasabah, #p_tujuan, #p_dari').off('change').on('change', function() {
            const selectedValue = $('#p_nasabah').find('option:selected').text() || 
                                $('#p_tujuan').find('option:selected').text() || 
                                $('#p_dari').find('option:selected').text() || 
                                '-';
            $('#v_tagih_ke').text(selectedValue);
            $('#p_tagih_ke').val(selectedValue);
        });

        $('#p_nasabah, #p_tujuan').off('change').on('change', function() {
            if ($('#p_nasabah').val() && $('#p_tujuan').val()) {
                load_nasabah();
            }
        });
    });
}

    

function edit(p_id) {
    $.ajax({
        url: 'get_data_by_id.php',
        type: 'POST',
        dataType: 'json',
        data: { p_id: p_id },
        success: function (response) {
            if (!response.status) {
                showToast("error", response.message);
                return false;
            }

            // 1. Populate basic fields
            $('#p_id').val(response.data.ID);
            $('#p_tanggal').val(response.data.TANGGAL);
            $('#p_nomor_or_old').val(response.data.NOMOR_OR);
            $('#p_nomor_or').val(response.data.NOMOR_OR);
            $('#p_jenis').val(response.data.JENIS_ID).trigger('chosen:updated');
            $('#p_kode_vendor').val(response.data.KODE_VENDOR).trigger('chosen:updated');
            $('#p_pengawal').val(response.data.PENGAWAL_NAMA);
            $('#p_kendaraan_nama').val(response.data.KENDARAAN_NAMA);
            $('#p_kendaraan_nopol').val(response.data.KENDARAAN_NOPOL);
            $('#p_keterangan').val(response.data.KETERANGAN);

            // 2. Prepare data for dropdowns
            let dari = response.data.DARI_TYPE + '#*#' + response.data.DARI_ID + '#*#' + 
                      response.data.DARI_NAMA + '#*#' + response.data.DARI_LOKASI;
            let tujuan = response.data.TUJUAN_TYPE + '#*#' + response.data.TUJUAN_ID + '#*#' + 
                        response.data.TUJUAN_NAMA + '#*#' + response.data.TUJUAN_LOKASI;
            let petugas = response.data.PETUGAS_ID + '#*#' + response.data.PETUGAS_NIP + '#*#' + response.data.PETUGAS_NAMA;
            let pengawal = response.data.PENGAWAL_ID + '#*#' + response.data.PENGAWAL_NIP + '#*#' + response.data.PENGAWAL_NAMA;
            let driver = response.data.DRIVER_ID + '#*#' + response.data.DRIVER_NIP + '#*#' + response.data.DRIVER_NAMA;
            let nasabah = response.data.NASABAH_TYPE + '#*#' + response.data.NASABAH_ID + '#*#' + 
                         response.data.NASABAH_SPK_NO + '#*#' + response.data.NASABAH_SPK_FILE + '#*#' + 
                         response.data.NASABAH_NAMA + '#*#' + response.data.NASABAH_LOKASI + '#*#' + 
                         response.data.NASABAH_PREMI_CIT + '#*#' + response.data.NASABAH_PREMI_CIS + '#*#' + 
                         response.data.NASABAH_FEE_OL + '#*#' + response.data.NASABAH_FEE_INVOICE;

            // 3. Load dropdowns sequentially
            load_nasabah_dari(dari);
            load_nasabah_tujuan(tujuan);
            load_pegawai(petugas, pengawal, driver);

            // 4. Load nasabah data and handle the rest after completion
            $.ajax({
                url: 'get_data_nasabah.php',
                type: 'POST',
                dataType: 'json',
                data: { 
                    p_jenis: response.data.JENIS_ID, 
                    p_kode_vendor: response.data.KODE_VENDOR,
                    p_dari: dari,
                    p_tujuan: tujuan
                },
                success: function (nasabahResponse) {
                    if (!nasabahResponse.status) {
                        showToast("error", nasabahResponse.message);
                        return;
                    }

                    // Populate nasabah dropdown
                    $("#p_dari").empty().html(nasabahResponse.data);
                    if (nasabah) $("#p_dari").val(nasabah);
                    $("#p_dari").trigger('chosen:updated');

                    // 5. Set initial "Ditagihkan ke" value
                    let tagihKe = response.data.NASABAH_NAMA || 
                                 response.data.TUJUAN_NAMA || 
                                 response.data.DARI_NAMA || 
                                 '-';
                    $('#v_tagih_ke').text(tagihKe);
                    $('#p_tagih_ke').val(tagihKe);

                    // 6. Set up change listeners
                    $('#p_nasabah, #p_tujuan, #p_dari').off('change').on('change', function() {
                        let newTagihKe = $('#p_nasabah').find('option:selected').text() || 
                                        $('#p_tujuan').find('option:selected').text() || 
                                        $('#p_dari').find('option:selected').text() || 
                                        '-';
                        $('#v_tagih_ke').text(newTagihKe);
                        $('#p_tagih_ke').val(newTagihKe);
                    });

                    // 7. Finally, open the dialog
                    $("#dialog-form").dialog({
                        title: "Edit Trip CIT",
                        modal: true,
                        width: '80%',
                        open: function() {
                            $('#grid').show(); // Ensure grid remains visible
                        },
                        close: function() {
                            reloadGrid();
                        }
                    }).data("callback", function() {
                        if (cek_form()) {
                            let formData = new FormData(document.getElementById("popupForm"));
                            formData.append('p_tagih_ke', $('#p_tagih_ke').val());

                            $.ajax({
                                url: 'trip_cit_add.php',
                                type: 'POST',
                                dataType: 'json',
                                data: formData,
                                processData: false,
                                contentType: false,
                                success: function (saveResponse) {
                                    if (saveResponse.status) {
                                        showToast("success", saveResponse.message);
                                    } else {
                                        showToast("error", saveResponse.message);
                                        return false;
                                    }
                                    reloadGrid();
                                    $("#dialog-form").dialog("close");
                                },
                                error: function (xhr, status, error) {
                                    showToast("error", "Terjadi kesalahan saat tambah data.");
                                }
                            });
                        }
                    }).dialog("open");
                },
                error: function (xhr, status, error) {
                    showToast("error", "Terjadi kesalahan saat mengambil data nasabah.");
                }
            });
        },
        error: function (xhr, status, error) {
            showToast("error", "Terjadi kesalahan saat mengambil data.");
        }
    });
}

    function view(p_id) {
        $.ajax({
            url: 'get_data_by_id.php',
            type: 'POST',
            dataType: 'json',
            data: { p_id: p_id },
            success: function (response) {

                if (!response.status) {
                    showToast("error", response.message);
                    return false
                }

                $('#v_tanggal').text(formatTglIndo(response.data.TANGGAL))
                $('#v_nomor_or').text(response.data.NOMOR_OR)
                $('#v_kode_vendor').text(response.data.KODE_VENDOR)
                $('#v_jenis').text(response.data.JENIS_NAMA)
                $('#v_kode_vendor').text(response.data.KODE_VENDOR)
                $('#v_nasabah').text(response.data.DARI_NAMA + ' ' + response.data.DARI_LOKASI)
                $('#v_tujuan').text(response.data.TUJUAN_NAMA + ' ' + response.data.TUJUAN_LOKASI)

                $('#v_petugas').text(response.data.PETUGAS_NAMA + ' - ' + response.data.PETUGAS_NIP)
                $('#v_pengawal').text(response.data.PENGAWAL_NAMA + ' - ' + response.data.PENGAWAL_NIP)
                $('#v_driver').text(response.data.DRIVER_NAMA + ' - ' + response.data.DRIVER_NIP)

                $('#v_kendaraan').text(response.data.KENDARAAN_NAMA + ' ' + response.data.KENDARAAN_NOPOL)

                $('#v_keterangan').text(response.data.KETERANGAN)
                $('#v_tanggal_kurs').text(formatTglIndo(response.data.KURS_TANGGAL))
                $('#v_tagih_ke').text(response.data.NASABAH_NAMA + ' ' + response.data.NASABAH_LOKASI)

                $('#v_created_by').text(response.data.CREATED_BY)
                $('#v_created_at').text(response.data.CREATED_AT)
                $('#v_updated_by').text(response.data.UPDATED_BY)
                $('#v_updated_at').text(response.data.UPDATED_AT)

                if ($("#grid2")[0].grid) {
                    $("#grid2").jqGrid("GridUnload");
                }

                $("#grid2").jqGrid({
                    url: "tabel_data_sub_json.php",
                    postData: { p_id_hdr: p_id },
                    datatype: "json",
                    colModel: [
                        { name: "NO", label: "NO.", key: true, align: "center", classes: 'word-wrap' },
                        { name: "VALUTA_KODE", label: "VALUTA", align: "center", classes: 'word-wrap' },
                        { name: "TOTAL_LEMBAR", label: "TOTAL LEMBAR", align: "right", classes: 'word-wrap' },
                        { name: "TOTAL_NOMINAL_RP", label: "TOTAL NOMINAL (Rp.)", align: "right", classes: 'word-wrap' },
                        { name: "ID", label: "#", align: "center", formatter: actionFormatter, classes: 'word-wrap' }
                    ],
                    viewrecords: true,
                    rowNum: 1000,
                    pager: "#pager2",
                    rowList: [10, 50, 100, 1000],
                    autowidth: true,
                    sortname: "ID",
                    sortorder: "DESC",
                    emptyrecords: "",
                    loadComplete: function (data) {
                        let grid = $("#grid2");
                        let colSpan = grid.getGridParam("colModel").length;

                        $("#subTotalRow2").remove();
                        $("#grandTotalRow2").remove();

                        // Hitung subtotal per halaman
                        var subtotal = 0;
                        var subtotal_nominal = 0;
                        for (var i = 0; i < data.rows.length; i++) {
                            subtotal += parseFloat(data.rows[i].TOTAL_LEMBAR) || 0;
                            subtotal_nominal += parseFloat(data.rows[i].TOTAL_NOMINAL) || 0;
                        }

                        // Tampilkan subtotal di footer
                        if(subtotal > 0 && subtotal_nominal > 0){
                            // Format dengan titik sebagai thousand separator (format Indonesia)
                            let formattedSubtotal = subtotal.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                            let formattedSubtotalNominal = subtotal_nominal.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                            
                            grid.parents(".ui-jqgrid-bdiv").find("table.main-table2").append(`
                                <tr id="subTotalRow2" role="row" class="ui-widget-content jqgrow ui-row-ltr">
                                    <td colspan="2" style="text-align: right; font-weight: bold;">Sub Total:</td>
                                    <td style="text-align: right;font-weight: bold;">${formattedSubtotal}</td>
                                    <td style="text-align: right;font-weight: bold;">Rp. ${formattedSubtotalNominal}</td>
                                    <td></td>
                                </tr>
                            `);
                        }

                        // Ambil Grand Total dari server dan buat baris tambahan
                        if (data.userData && data.userData.GRAND_TOTAL && data.userData.GRAND_TOTAL_NOMINAL) {
                            // Format dengan titik sebagai thousand separator (format Indonesia)
                            let formattedTotal = parseFloat(data.userData.GRAND_TOTAL).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                            let formattedNominal = parseFloat(data.userData.GRAND_TOTAL_NOMINAL).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                            
                            grid.parents(".ui-jqgrid-bdiv").find("table.main-table2").append(`
                                <tr id="grandTotalRow2" role="row" class="ui-widget-content jqgrow ui-row-ltr">
                                    <td colspan="2" style="text-align: right; font-weight: bold;">Grand Total:</td>
                                    <td style="text-align: right;font-weight: bold;">${formattedTotal}</td>
                                    <td style="text-align: right;font-weight: bold;">Rp. ${formattedNominal}</td>
                                    <td></td>
                                </tr>
                            `);
                        }


                        if (!data || data.rows.length === 0) {
                            let emptyRow = `
                                <tr class="no-data">
                                    <td colspan="${colSpan}" style="text-align: center; color: #888; font-size: 14px;">
                                        No data available
                                    </td>
                                </tr>
                            `;

                            $("#grid2 tbody").append(emptyRow);
                        }

                    }
                });


                //pencarian
                $("#searchBox2").on("keyup", function () {
                    let searchText = $(this).val().toLowerCase();
                    let grid = $("#grid2");

                    grid.jqGrid("setGridParam", {
                        postData: { searchText: searchText },
                        page: 1
                    }).trigger("reloadGrid");

                });

                function actionFormatter(cellvalue, options, rowObject) {
                    let id = rowObject.ID;
                    return `<a href="javascript:void(0)" onClick="hapus_detail(${id})"><img src="../images/ico/hapus.png" border="0" onMouseOver="showhint('Hapus Data !', this, event, '80px')" /></a>`;
                }

                // Initialize VALAS grid (grid6)
                if ($("#grid6")[0].grid) {
                    $("#grid6").jqGrid("GridUnload");
                }

                $("#grid6").jqGrid({
                    url: "tabel_data_sub_json_valas.php",
                    postData: { p_id_hdr: p_id },
                    datatype: "json",
                    colModel: [
                        { name: "NO", label: "NO.", key: true, align: "center", classes: 'word-wrap' },
                        { name: "VALUTA_KODE", label: "VALUTA ASING", align: "center", classes: 'word-wrap' },
                        { name: "TOTAL_LEMBAR", label: "TOTAL LEMBAR", align: "right", classes: 'word-wrap' },
                        { name: "TOTAL_NOMINAL_RP", label: "TOTAL NOMINAL (Rp.)", align: "right", classes: 'word-wrap' },
                        { name: "ID", label: "#", align: "center", formatter: actionFormatter, classes: 'word-wrap' }
                    ],
                    viewrecords: true,
                    rowNum: 1000,
                    pager: "#pager6",
                    rowList: [10, 50, 100, 1000],
                    autowidth: true,
                    sortname: "ID",
                    sortorder: "DESC",
                    emptyrecords: "",
                    loadComplete: function (data) {
                        let grid = $("#grid6");
                        let colSpan = grid.getGridParam("colModel").length;

                        $("#subTotalRow6").remove();
                        $("#grandTotalRow6").remove();

                        var subtotal = 0;
                        var subtotal_nominal = 0;
                        for (var i = 0; i < data.rows.length; i++) {
                            subtotal += parseFloat(data.rows[i].TOTAL_LEMBAR) || 0;
                            subtotal_nominal += parseFloat(data.rows[i].TOTAL_NOMINAL) || 0;
                        }

                        if(subtotal > 0 && subtotal_nominal > 0){
                            // Format dengan titik sebagai thousand separator (format Indonesia)
                            let formattedSubtotal = subtotal.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                            let formattedSubtotalNominal = subtotal_nominal.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                            
                            grid.parents(".ui-jqgrid-bdiv").find("table.main-table6").append(`
                                <tr id="subTotalRow6" role="row" class="ui-widget-content jqgrow ui-row-ltr">
                                    <td colspan="2" style="text-align: right; font-weight: bold;">Sub Total:</td>
                                    <td style="text-align: right;font-weight: bold;">${formattedSubtotal}</td>
                                    <td style="text-align: right;font-weight: bold;">Rp. ${formattedSubtotalNominal}</td>
                                    <td></td>
                                </tr>
                            `);
                        }

                        if (data.userData && data.userData.GRAND_TOTAL && data.userData.GRAND_TOTAL_NOMINAL) {
                            // Format dengan titik sebagai thousand separator (format Indonesia)
                            let formattedTotal = parseFloat(data.userData.GRAND_TOTAL).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                            let formattedNominal = parseFloat(data.userData.GRAND_TOTAL_NOMINAL).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                            
                            grid.parents(".ui-jqgrid-bdiv").find("table.main-table6").append(`
                                <tr id="grandTotalRow6" role="row" class="ui-widget-content jqgrow ui-row-ltr">
                                    <td colspan="2" style="text-align: right; font-weight: bold;">Grand Total:</td>
                                    <td style="text-align: right;font-weight: bold;">${formattedTotal}</td>
                                    <td style="text-align: right;font-weight: bold;">Rp. ${formattedNominal}</td>
                                    <td></td>
                                </tr>
                            `);
                        }

                        if (!data || data.rows.length === 0) {
                            let emptyRow = `
                                <tr class="no-data">
                                    <td colspan="${colSpan}" style="text-align: center; color: #888; font-size: 14px;">
                                        No data available
                                    </td>
                                </tr>
                            `;
                            $("#grid6 tbody").append(emptyRow);
                        }
                    }
                });

                $("#dialog-view").dialog("option", "title", "Detail Trip CIT");
                $("#dialog-view").dialog("open");

            },
            error: function (xhr, status, error) {
                showToast("error", "Terjadi kesalahan saat mengambil data.");
            }
        });
    }

       function resetForm3() {
    // Clear all form fields related to detail input
    $('#valuta_kode').val('').trigger('change');
    $('#denom_nama').val('');
    $('#denom').val('1');
    $('#total_lembar').val('');
    $('#kurs_tengah').val('');
    $('#total_nominal').val('');
    
    // Also clear any hidden fields if they exist
    $('#detail_id').val('');
    
    // Reset any select2 dropdowns if used
    if ($('#valuta_kode').hasClass('select2-hidden-accessible')) {
        $('#valuta_kode').val(null).trigger('change');
    }
    
    // Clear any validation messages or error states
    $('.form-control').removeClass('is-invalid');
    $('.invalid-feedback').remove();
    
    // Reset any other related elements
    $('#valuta_kode').focus();
}

    function load_content_idr() {

        $.ajax({
            url: 'get_content_idr.php',
            type: 'POST',
            dataType: 'json',
            data: '',
            success: function (response) {

                if (!response.status) {
                    showToast("error", response.message);
                }

                var div = $("#content_valuta_idr")
                div.html(response.data)

                document.querySelectorAll('.num').forEach(function(input) {
                    input.addEventListener('input', inputRupiah);
                });

            },
            error: function (xhr, status, error) {
                showToast("error", "Terjadi kesalahan saat mengambil data.");
            }
        });

    }
    
    function load_valuta(xid = '#p_valuta_kode3') {

        $.ajax({
            url: 'get_data_valuta.php',
            type: 'POST',
            dataType: 'json',
            data: '',
            success: function (response) {

                if (!response.status) {
                    showToast("error", response.message);
                }

                var select = $(xid)
                select.empty()
                select.html(response.data)
                select.trigger('chosen:updated');

            },
            error: function (xhr, status, error) {
                showToast("error", "Terjadi kesalahan saat mengambil data.");
            }
        });

    }

    function load_denom(xid1 = '#p_valuta_kode3', xid = '#p_denom3') {

        let p_valuta_kode3 = $(xid1).val();

        $.ajax({
            url: 'get_data_denom.php',
            type: 'POST',
            dataType: 'json',
            data: { p_valuta_kode3: p_valuta_kode3 },
            success: function (response) {

                if (!response.status) {
                    showToast("error", response.message);
                }

                var select = $(xid)
                select.empty()
                select.html(response.data)
                select.trigger('chosen:updated');

            },
            error: function (xhr, status, error) {
                showToast("error", "Terjadi kesalahan saat mengambil data.");
            }
        });

    }

function input_detail(p_id) {
    // Reset form first before loading new data
    resetForm3();
    
    // Clear any previous grid data
    if ($("#grid3").jqGrid('getGridParam', 'reccount') > 0) {
        $("#grid3").jqGrid('clearGridData');
    }
    if ($("#grid4").jqGrid('getGridParam', 'reccount') > 0) {
        $("#grid4").jqGrid('clearGridData');
    }
    
    $('#p_id3').val(p_id);
    
    // Load header info first
    loadHeaderInfo(p_id);
    
    // Destroy and recreate grids if they exist
    if ($("#grid3")[0].grid) {
        $("#grid3").jqGrid("GridUnload");
    }
    if ($("#grid4")[0].grid) {
        $("#grid4").jqGrid("GridUnload");
    }

    // Initialize IDR grid
    $("#grid3").jqGrid({
        url: "tabel_data_sub_json.php",
        postData: { p_id_hdr: p_id },
        datatype: "json",
        colModel: [
            { name: "NO", label: "NO.", key: true, align: "center", classes: 'word-wrap' },
            { name: "VALUTA_KODE", label: "VALUTA IDR", align: "center", classes: 'word-wrap' },
            { name: "TOTAL_LEMBAR", label: "TOTAL LEMBAR", align: "right", classes: 'word-wrap' },
            { name: "TOTAL_NOMINAL_RP", label: "TOTAL NOMINAL (Rp.)", align: "right", classes: 'word-wrap' },
            { name: "ID", label: "#", align: "center", formatter: actionFormatter, classes: 'word-wrap' }
        ],
        viewrecords: true,
        rowNum: 10,
        pager: "#pager3",
        rowList: [10, 50, 100, 1000],
        autowidth: true,
        sortname: "ID",
        sortorder: "DESC",
        emptyrecords: "",
        userDataOnFooter: true,
        loadComplete: function (data) {
            let grid = $("#grid3");
            let colSpan = grid.getGridParam("colModel").length;

            $("#subTotalRow3").remove();
            $("#grandTotalRow3").remove();

            // Calculate page subtotal
            var subtotal = 0;
            var subtotal_nominal = 0;
            for (var i = 0; i < data.rows.length; i++) {
                subtotal += parseFloat(data.rows[i].TOTAL_LEMBAR) || 0;
                subtotal_nominal += parseFloat(data.rows[i].TOTAL_NOMINAL) || 0;
            }

            // Show subtotal in footer
            if (subtotal > 0 && subtotal_nominal > 0) {
                grid.parents(".ui-jqgrid-bdiv").find("table.main-table3").append(`
                    <tr id="subTotalRow3" role="row" class="ui-widget-content jqgrow ui-row-ltr">
                        <td colspan="${colSpan-3}" style="text-align: right; font-weight: bold;">Sub Total:</td>
                        <td style="text-align: right;font-weight: bold;">${subtotal.toLocaleString()}</td>
                        <td style="text-align: right;font-weight: bold;">Rp. ${subtotal_nominal.toLocaleString()}</td>
                        <td></td>
                    </tr>
                `);
            }

            // Show grand total from server
            if (data.userData && data.userData.GRAND_TOTAL && data.userData.GRAND_TOTAL_NOMINAL) {
                grid.parents(".ui-jqgrid-bdiv").find("table.main-table3").append(`
                    <tr id="grandTotalRow3" role="row" class="ui-widget-content jqgrow ui-row-ltr">
                        <td colspan="${colSpan-3}" style="text-align: right; font-weight: bold;">Grand Total:</td>
                        <td style="text-align: right;font-weight: bold;">${data.userData.GRAND_TOTAL.toLocaleString()}</td>
                        <td style="text-align: right;font-weight: bold;">Rp. ${data.userData.GRAND_TOTAL_NOMINAL.toLocaleString()}</td>
                        <td></td>
                    </tr>
                `);
            }

            if (!data || data.rows.length === 0) {
                let emptyRow = `
                    <tr class="no-data">
                        <td colspan="${colSpan}" style="text-align: center; color: #888; font-size: 14px;">
                            No data available
                        </td>
                    </tr>
                `;
                $("#grid3 tbody").append(emptyRow);
            }
        }
    });

    // Initialize VALAS grid
    $("#grid4").jqGrid({
        url: "tabel_data_sub_json_valas.php",
        postData: { p_id_hdr: p_id },
        datatype: "json",
        colModel: [
            { name: "NO", label: "NO.", key: true, align: "center", classes: 'word-wrap' },
            { name: "VALUTA_KODE", label: "VALUTA ASING", align: "center", classes: 'word-wrap' },
            { name: "TOTAL_LEMBAR", label: "TOTAL LEMBAR", align: "right", classes: 'word-wrap' },
            { name: "TOTAL_NOMINAL_RP", label: "TOTAL NOMINAL (Rp.)", align: "right", classes: 'word-wrap' },
            { name: "ID", label: "#", align: "center", formatter: actionFormatter, classes: 'word-wrap' }
        ],
        viewrecords: true,
        rowNum: 10,
        pager: "#pager4",
        rowList: [10, 50, 100, 1000],
        autowidth: true,
        sortname: "ID",
        sortorder: "DESC",
        emptyrecords: "",
        userDataOnFooter: true,
        loadComplete: function (data) {
            let grid = $("#grid4");
            let colSpan = grid.getGridParam("colModel").length;

            $("#subTotalRow4").remove();
            $("#grandTotalRow4").remove();

            // Calculate page subtotal
            var subtotal = 0;
            var subtotal_nominal = 0;
            for (var i = 0; i < data.rows.length; i++) {
                subtotal += parseFloat(data.rows[i].TOTAL_LEMBAR) || 0;
                subtotal_nominal += parseFloat(data.rows[i].TOTAL_NOMINAL) || 0;
            }

            // Show subtotal in footer
            if (subtotal > 0 && subtotal_nominal > 0) {
                grid.parents(".ui-jqgrid-bdiv").find("table.main-table4").append(`
                    <tr id="subTotalRow4" role="row" class="ui-widget-content jqgrow ui-row-ltr">
                        <td colspan="${colSpan-3}" style="text-align: right; font-weight: bold;">Sub Total:</td>
                        <td style="text-align: right;font-weight: bold;">${subtotal.toLocaleString()}</td>
                        <td style="text-align: right;font-weight: bold;">Rp. ${subtotal_nominal.toLocaleString()}</td>
                        <td></td>
                    </tr>
                `);
            }

            // Show grand total from server
            if (data.userData && data.userData.GRAND_TOTAL && data.userData.GRAND_TOTAL_NOMINAL) {
                grid.parents(".ui-jqgrid-bdiv").find("table.main-table4").append(`
                    <tr id="grandTotalRow4" role="row" class="ui-widget-content jqgrow ui-row-ltr">
                        <td colspan="${colSpan-3}" style="text-align: right; font-weight: bold;">Grand Total:</td>
                        <td style="text-align: right;font-weight: bold;">${data.userData.GRAND_TOTAL.toLocaleString()}</td>
                        <td style="text-align: right;font-weight: bold;">Rp. ${data.userData.GRAND_TOTAL_NOMINAL.toLocaleString()}</td>
                        <td></td>
                    </tr>
                `);
            }

            if (!data || data.rows.length === 0) {
                let emptyRow = `
                    <tr class="no-data">
                        <td colspan="${colSpan}" style="text-align: center; color: #888; font-size: 14px;">
                            No data available
                        </td>
                    </tr>
                `;
                $("#grid4 tbody").append(emptyRow);
            }
        }
    });

    // Search functionality for VALAS grid
    $("#searchBox4").on("keyup", function () {
        let searchText = $(this).val().toLowerCase();
        let grid = $("#grid4");

        grid.jqGrid("setGridParam", {
            postData: { searchText: searchText, p_id_hdr: p_id },
            page: 1
        }).trigger("reloadGrid");
    });

    // Search functionality for IDR grid
    $("#searchBox3").on("keyup", function () {
        let searchText = $(this).val().toLowerCase();
        let grid = $("#grid3");

        grid.jqGrid("setGridParam", {
            postData: { searchText: searchText, p_id_hdr: p_id },
            page: 1
        }).trigger("reloadGrid");
    });

    function actionFormatter(cellvalue, options, rowObject) {
        let id = rowObject.ID;
        return `<a href="javascript:void(0)" onClick="hapus_detail(${id})"><img src="../images/ico/hapus.png" border="0" onMouseOver="showhint('Hapus Data !', this, event, '80px')" /></a>`;
    }

    // Load dropdown data
    load_valuta();
    load_content_idr();

    $("#dialog-input").dialog({
        title: "Input Detail Data",
        modal: true,
        width: $(window).width() - 20,
        height: $(window).height() - 20,
        position: { my: "center", at: "center", of: window },
        resizable: false,
        open: function() {
            $('.ui-dialog').css({
                width: '100%',
                height: '100%',
                maxWidth: '100%',
                maxHeight: '100%'
            });

            $('.ui-dialog-content').css({
                height: '100%',
                overflow: 'auto'
            });
        }
    }).dialog("open");
}

function loadHeaderInfo(p_id) {
    if ($("#grid5")[0].grid) {
        $("#grid5").jqGrid("GridUnload");
    }

    $("#grid5").jqGrid({
        url: "get_header_info.php",
        postData: { p_id: p_id },
        datatype: "json",
        colModel: [
            { name: "FIELD", label: "Field", align: "left", width: 150 },
            { name: "VALUE", label: "Value", align: "left", width: 200 }
        ],
        viewrecords: false,
        rowNum: -1,
        autowidth: true,
        height: 200,
        gridview: true,
        loadComplete: function (data) {
            if (!data || data.rows.length === 0) {
                $("#grid5 tbody").append(`
                    <tr class="no-data">
                        <td colspan="2" style="text-align: center; color: #888; font-size: 14px;">
                            No header information available
                        </td>
                    </tr>
                `);
            }
        }
    });
}

    $(document).ready(function () {

        let valasCounter = 1;

        function updateRemoveButtonVisibility() {
            if ($("#content_valas .valas-row").length > 0) {
                $("#p_remove_field3").show();
            } else {
                $("#p_remove_field3").hide();
            }
        }

        window.add_valas = function () {
            // let newRow = `
            //     <tr class="valas-row">
            //         <td align="center">
            //             <select name="p_valuta_kode3[]" id="p_valuta_kode3_${valasCounter}" class="chosen-select" required onchange="load_denom(\`#p_valuta_kode3_${valasCounter}\`, \`#p_denom3_${valasCounter}\`)" size="30"></select>
            //         </td>
            //         <td align="center">
            //             <select name="p_denom3[]" id="p_denom3_${valasCounter}" class="chosen-select" required size="30"></select>
            //         </td>
            //         <td align="center">
            //             <input type="number" name="p_total_lembar3_fix[]" value="" maxlength="100" size="30" autocomplete="off" required>
            //         </td>
            //     </tr>
            // `;

            let newRow = `
                <tr class="valas-row">
                    <td align="center">
                        <select name="p_valuta_kode3[]" id="p_valuta_kode3_${valasCounter}" class="chosen-select" required onchange="load_denom(\`#p_valuta_kode3_${valasCounter}\`, \`#p_denom3_${valasCounter}\`)" size="30"></select>
                    </td>
                    <td align="center" style="display:none">
                        <input type="text" name="p_denom3[]" id="p_denom3_${valasCounter}" value="1#*#1" required>
                    </td>
                    <td align="center">
                        <input type="number" name="p_total_lembar3_fix[]" value="" maxlength="100" size="30" autocomplete="off" required>
                    </td>
                </tr>
            `;


            $("#content_valas").append(newRow);

            load_valuta(`#p_valuta_kode3_${valasCounter}`)
            // load_denom(`#p_valuta_kode3_${valasCounter}`, `#p_denom3_${valasCounter}`)

            // $(`#p_valuta_kode3_${valasCounter}, #p_denom3_${valasCounter}`).chosen({
            //     no_results_text: "Data tidak ditemukan",
            //     width: "100%"
            // });
            $(`#p_valuta_kode3_${valasCounter}`).chosen({
                no_results_text: "Data tidak ditemukan",
                width: "100%"
            });

            valasCounter++;

            updateRemoveButtonVisibility();
        };

        window.remove_valas = function () {
            $("#content_valas .valas-row").last().remove();
            updateRemoveButtonVisibility();
        };

        updateRemoveButtonVisibility();
    });

    function formatRupiah(angka) {
        
        let number_string = angka.replace(/[^,\d]/g, '').toString(),
            split = number_string.split(','),
            sisa = split[0].length % 3,
            rupiah = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        
        if (ribuan) {
            let separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }

        
        rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
        return 'Rp ' + rupiah;
    }

    function hapusFormatRupiah(rupiah) {
        return rupiah.replace(/[^,\d]/g, '');
    }
    
    function inputRupiah(event) {
        let nilai = event.target.value;

        let dataId = event.target.getAttribute('data-id');

        event.target.value = formatRupiah(nilai);

        let nilaiAsli = hapusFormatRupiah(nilai);
        document.getElementById(`p_total_lembar3_fix_${dataId}`).value = nilaiAsli.replace(',', '.');
    }


   function submit_detail() {
    let form = document.getElementById("popupForm3");
    let requiredFields = {
        "Kode Valuta": "p_valuta_kode3[]",
        "Denom": "p_denom3[]"
    };

    let isValid = true;

    for (const [label, fieldName] of Object.entries(requiredFields)) {
        const inputs = document.querySelectorAll(`[name="${fieldName}"]`);
        const hasValue = Array.from(inputs).some(input => input.value.trim() !== "");
        
        if (!hasValue) {
            showToast("info", `Minimal satu input pada "${label}" harus diisi!`);
            isValid = false;
            break;
        }
    }

    if (isValid) {
        const inputsLembar = document.querySelectorAll(`[name="p_total_lembar3[]"]`);
        const inputsFix = document.querySelectorAll(`[name="p_total_lembar3_fix[]"]`);
        
        const hasLembar = Array.from(inputsLembar).some(input => input.value.trim() !== "");
        const hasFix = Array.from(inputsFix).some(input => input.value.trim() !== "");

        if (!hasLembar && !hasFix) {
            showToast("info", 'Minimal satu input pada "Nominal / Lembar (Valas)" harus diisi!');
            isValid = false;
        }
    }

    if (!isValid) return false;

    let formData = new FormData(form);
    
    // Console log all the form data before submitting
    console.log("--- FORM DATA TO BE SUBMITTED ---");
    console.log("Trip ID:", document.getElementById('p_id3').value);
    
    // Log all valuta codes
    const valutaCodes = document.querySelectorAll('[name="p_valuta_kode3[]"]');
    valutaCodes.forEach((input, index) => {
        console.log(`Valuta Code ${index + 1}:`, input.value);
    });
    
    // Log all denom values
    const denomValues = document.querySelectorAll('[name="p_denom3[]"]');
    denomValues.forEach((input, index) => {
        console.log(`Denom ${index + 1}:`, input.value);
    });
    
    // Log all total lembar values
    const totalLembarValues = document.querySelectorAll('[name="p_total_lembar3_fix[]"]');
    totalLembarValues.forEach((input, index) => {
        console.log(`Total Lembar ${index + 1}:`, input.value);
    });
    
    // Alternative way to log all form data entries
    for (let pair of formData.entries()) {
        console.log(pair[0] + ': ' + pair[1]);
    }
    console.log("--- END OF FORM DATA ---");

    $.ajax({
        url: 'trip_cit_add_detail.php',
        type: 'POST',
        dataType: 'json',
        data: formData,
        processData: false,
        contentType: false,
        success: function (response) {
            if (response.status) {
                showToast("success", response.message);
            } else {
                showToast("error", response.message);
            }
            reloadGrid();
            reloadGrid3();
            reloadGrid4();
            resetForm3();
        },
        error: function (xhr, status, error) {
            showToast("error", "Terjadi kesalahan saat tambah data.");
        }
    });
}

    function hapus_detail(p_id) {
        confirm("Apakah anda yakin ingin menghapus data ini?", function () {
            $.ajax({
                url: 'trip_cit_hapus_detail.php',
                type: 'POST',
                dataType: 'json',
                data: { p_id: p_id },
                success: function (response) {

                    if (response.status) {
                        showToast("success", response.message);
                    } else {
                        showToast("error", response.message);
                    }

                    reloadGrid()
                    reloadGrid3()
                    reloadGrid4()

                },
                error: function (xhr, status, error) {
                    showToast("error", "Terjadi kesalahan saat menghapus data.");
                }
            });
        });
    }

    function hapus(p_id) {
        confirm("Apakah anda yakin ingin menghapus data ini?", function () {
            $.ajax({
                url: 'trip_cit_hapus.php',
                type: 'POST',
                dataType: 'json',
                data: { p_id: p_id },
                success: function (response) {

                    if (response.status) {
                        showToast("success", response.message);
                    } else {
                        showToast("error", response.message);
                    }

                    reloadGrid()

                },
                error: function (xhr, status, error) {
                    showToast("error", "Terjadi kesalahan saat menghapus data.");
                }
            });
        });
    }

    $(document).ready(function () {

        let f_tgl_awal = '<?= $f_tgl_awal ?>'
        let f_tgl_akhir = '<?= $f_tgl_akhir ?>'
        let f_jenis = '<?= $f_jenis ?>'
        let f_kode_vendor = '<?= $f_kode_vendor ?>'

        $("#grid").jqGrid({
            url: "tabel_data_json.php",
            postData: { f_tgl_awal: f_tgl_awal, f_tgl_akhir: f_tgl_akhir, f_jenis: f_jenis, f_kode_vendor: f_kode_vendor },
            datatype: "json",
            colModel: [
                { name: "NO", label: "NO.", width: '40%', key: true, align: "center", classes: 'word-wrap' },
                { name: "TANGGAL", label: "TANGGAL", align: "left", classes: 'word-wrap', formatter: tglFormatter },
                { name: "NOMOR_OR", label: "NOMOR OR", align: "center", classes: 'word-wrap' },
                { name: "DARI_NAMA", label: "DARI", align: "left", formatter: dariFormatter, classes: 'word-wrap' },
                { name: "TUJUAN_NAMA", label: "KE", align: "left", formatter: keFormatter, classes: 'word-wrap' },
                { name: "PETUGAS_NAMA", label: "PETUGAS", align: "left", formatter: petugasFormatter, classes: 'word-wrap', width: '200' },
                { name: "TOTAL_LEMBAR", label: "ANGKUTAN", align: "left", formatter: angkutanFormatter, classes: 'word-wrap', width: '250' },
                { name: "ID", label: "#", align: "center", formatter: actionFormatter, classes: 'word-wrap' }
            ],
            viewrecords: true,
            rowNum: 10,
            pager: "#pager",
            rowList: [10, 50, 100, 1000],
            autowidth: true,
            sortname: "TANGGAL",
            sortorder: "DESC",
            emptyrecords: "",
            // footerrow: true,
            userDataOnFooter: true,
            loadComplete: function (data) {
                let grid = $("#grid");
                let colSpan = grid.getGridParam("colModel").length;

                $("#subTotalRow").remove();
                $("#grandTotalRow").remove();

                // Hitung subtotal per halaman
                var subtotal = 0;
                var subtotal_nominal = 0;
                var subtotal_idr = 0;
                var subtotal_valas = 0;
                var trip = 0;
                for (var i = 0; i < data.rows.length; i++) {
                    var value = parseFloat(data.rows[i].TOTAL_LEMBAR) || 0;
                    var value_nominal = parseFloat(data.rows[i].TOTAL_NOMINAL) || 0;
                    var value_idr = parseFloat(data.rows[i].TOTAL_IDR) || 0;
                    var value_valas = parseFloat(data.rows[i].TOTAL_VALAS) || 0;
                    subtotal += value;
                    subtotal_nominal += value_nominal;
                    subtotal_idr += value_idr;
                    subtotal_valas += value_valas;
                    trip++
                }

                if(subtotal > 0 && subtotal_nominal > 0){

                    // Tampilkan subtotal di footer

                    grid.parents(".ui-jqgrid-bdiv").find("table.main-table").append(`
                        <tr id="subTotalRow" role="row" class="ui-widget-content jqgrow ui-row-ltr">
                            <td colspan="6" style="text-align: right; font-weight: bold;">Sub Total:</td>
                            <td style="text-align: right;font-weight: bold;">
                                <table style="width:100%">
                                    <tr>
                                        <td>${trip}</td>
                                        <td>&nbsp;</td>
                                        <td>${Math.floor(subtotal).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".")}</td>
                                        <td>Rp. ${Math.floor(subtotal_nominal).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".")}</td>
                                    </tr>
                                </table>
                            </td>
                            <td></td>
                        </tr>
                    `);   
                }

                // Hitung Grand Total dari semua data yang ada
                var grandTotal_idr = 0;
                var grandTotal_valas = 0;
                var grandTotal_lembar = 0;
                var grandTotal_nominal = 0;
                var grandTotal_trip = 0;
                
                // Jika ada data dari server untuk grand total, gunakan itu
                if (data.userData && data.userData.GRAND_TOTAL_IDR !== undefined) {
                    grandTotal_idr = parseFloat(data.userData.GRAND_TOTAL_IDR) || 0;
                    grandTotal_valas = parseFloat(data.userData.GRAND_TOTAL_VALAS) || 0;
                    grandTotal_lembar = parseFloat(data.userData.GRAND_TOTAL) || 0;
                    grandTotal_nominal = parseFloat(data.userData.GRAND_TOTAL_NOMINAL) || 0;
                    grandTotal_trip = parseInt(data.userData.GRAND_TOTAL_TRIP) || 0;
                } else {
                    // Jika tidak ada data dari server, gunakan subtotal dari halaman ini saja
                    grandTotal_idr = subtotal_idr;
                    grandTotal_valas = subtotal_valas;
                    grandTotal_lembar = subtotal;
                    grandTotal_nominal = subtotal_nominal;
                    grandTotal_trip = trip;
                }

                // Tampilkan Grand Total jika ada data
                if (grandTotal_lembar > 0 && grandTotal_nominal > 0) {
                    grid.parents(".ui-jqgrid-bdiv").find("table.main-table").append(`
                        <tr id="grandTotalRow" role="row" class="ui-widget-content jqgrow ui-row-ltr">
                            <td colspan="6" style="text-align: right; font-weight: bold;">Grand Total:</td>
                            <td style="text-align: right;font-weight: bold;">
                                <table style="width:100%">
                                    <tr>
                                        <td colspan="4" style="background: #f0f0f0; padding: 3px;">
                                            <strong>IDR:</strong> Rp. ${Math.floor(subtotal_idr).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".")} | 
                                            <strong>Valas:</strong> Rp. ${Math.floor(subtotal_valas).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".")}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>${grandTotal_trip}</td>
                                        <td>&nbsp;</td>
                                        <td>${Math.floor(grandTotal_lembar).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".")}</td>
                                        <td>Rp. ${Math.floor(grandTotal_nominal).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".")}</td>
                                    </tr>
                                </table>
                            </td>
                            <td></td>
                        </tr>
                    `);
                }

                if (!data || data.rows.length === 0) {
                    let emptyRow = `
                        <tr class="no-data">
                            <td colspan="${colSpan}" style="text-align: center; color: #888; font-size: 14px;">
                                No data available
                            </td>
                        </tr>
                    `;

                    $("#grid tbody").append(emptyRow);
                }


                $(".ui-jqgrid tr.jqgrow td").css("white-space", "normal");
            }
        });


        //pencarian
        $("#searchBox").on("keyup", function () {
            let searchText = $(this).val().toLowerCase();
            let grid = $("#grid");

            grid.jqGrid("setGridParam", {
                postData: { searchText: searchText },
                page: 1
            }).trigger("reloadGrid");

        });

        function tglFormatter(cellvalue, options, rowObject) {
            let tgl = rowObject.TANGGAL;
            let jenis = rowObject.JENIS_NAMA;
            let vendor = rowObject.KODE_VENDOR;
            return `${tgl}<br>${jenis}<br>${vendor}`;
        }

        function dariFormatter(cellvalue, options, rowObject) {
            let nama = rowObject.DARI_NAMA;
            let lokasi = rowObject.DARI_LOKASI;
            return `${nama}<br>${lokasi}`;
        }

        function keFormatter(cellvalue, options, rowObject) {
            let nama = rowObject.TUJUAN_NAMA;
            let lokasi = rowObject.TUJUAN_LOKASI;
            return `${nama}<br>${lokasi}`;
        }

        function petugasFormatter(cellvalue, options, rowObject) {
            let nama_petugas = rowObject.PETUGAS_NAMA;
            let nip_petugas = rowObject.PETUGAS_NIP;
            let nama_pengawal = rowObject.PENGAWAL_NAMA;
            let nip_pengawal = rowObject.PENGAWAL_NIP;
            let nama_driver = rowObject.DRIVER_NAMA;
            let nip_driver = rowObject.DRIVER_NIP;

            let nama_kendaraan = rowObject.KENDARAAN_NAMA;
            let nopol_kendaraan = rowObject.KENDARAAN_NOPOL;

            return `<table style="width:100%">
                <tr>
                    <td>Petugas</td>
                    <td width="5%">:</td>
                    <td>${nama_petugas} - ${nip_petugas}</td>
                </tr>
                <tr>
                    <td>Pengawal</td>
                    <td width="5%">:</td>
                    <td>${nama_pengawal} - ${nip_pengawal}</td>
                </tr>
                <tr>
                    <td>Driver</td>
                    <td width="5%">:</td>
                    <td>${nama_driver} - ${nip_driver}</td>
                </tr>
                <tr>
                    <td>Kendaraan</td>
                    <td width="5%">:</td>
                    <td>${nama_kendaraan} - ${nopol_kendaraan}</td>
                </tr>
            </table>`;
        }

        function angkutanFormatter(cellvalue, options, rowObject) {
            let totalIDR = parseFloat(rowObject.TOTAL_IDR) || 0;
            let totalValas = parseFloat(rowObject.TOTAL_VALAS) || 0;
            
            let summary = `<div style="margin-bottom: 10px; padding: 5px; background: #f0f0f0; border-radius: 3px;">`;
            summary += `<strong>Total IDR:</strong> Rp. ${Math.floor(totalIDR).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".")}<br>`;
            summary += `<strong>Total Valas:</strong> Rp. ${Math.floor(totalValas).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".")}`;
            summary += `</div>`;
            
            return summary + rowObject.DETAIL;
        }

        function actionFormatter(cellvalue, options, rowObject) {
            let id = rowObject.ID;
            return `<a href="javascript:view(${id})"><img src="../images/ico/lihat.png" border="0" onMouseOver="showhint('Detail Data !', this, event, '80px')" /></a>&nbsp;<a href="javascript:edit(${id})"><img src="../images/ico/ubah.png" border="0" onMouseOver="showhint('Edit Data !', this, event, '80px')" /></a>&nbsp;<a href="javascript:void(0)" onClick="hapus(${id})"><img src="../images/ico/hapus.png" border="0" onMouseOver="showhint('Hapus Data !', this, event, '80px')" /></a>`;
        }

    });

    //reload grid
    function reloadGrid() {
        $("#grid").jqGrid('setGridParam', {
            datatype: 'json'
        }).trigger("reloadGrid", [{ current: true }]); // Agar tetap di halaman saat ini
    }

    function reloadGrid3() {
        $("#grid3").jqGrid('setGridParam', {
            datatype: 'json'
        }).trigger("reloadGrid", [{ current: true }]); // Agar tetap di halaman saat ini
    }
    
    function reloadGrid4() {
        $("#grid4").jqGrid('setGridParam', {
            datatype: 'json'
        }).trigger("reloadGrid", [{ current: true }]); // Agar tetap di halaman saat ini
    }

    const notyf = new Notyf({
        duration: 5000,
        position: { x: "center", y: "top" },
        types: [
            {
                type: "info",
                background: "#0078D7",
                icon: {
                    className: "fas fa-info-circle",
                    tagName: "i",
                    color: "white"
                }
            },
            {
                type: "warning",
                background: "#FFD700",
                icon: {
                    className: "fas fa-exclamation-triangle",
                    tagName: "i",
                    color: "white"
                }
            }
        ]
    });

    function showToast(type, txt) {
        notyf.open({
            type: type,
            message: txt
        });
    }

    $(function () {
        $("#dialog-confirm").dialog({
            autoOpen: false,
            resizable: true,
            height: "auto",
            width: "auto",
            modal: true,
            buttons: {
                "Ya": function () {
                    if (typeof $(this).data("callback") === "function") {
                        $(this).data("callback")(); // Jalankan aksi dinamis
                    }
                    $(this).dialog("close");
                },
                "Batal": function () {
                    $(this).dialog("close");
                }
            }
        });

        //dialog form
        $("#dialog-form").dialog({
            autoOpen: false,
            // height: "400",
            modal: true,
            // width: "auto",
            buttons: {
                "Submit": function () {
                    if (typeof $(this).data("callback") === "function") {
                        $(this).data("callback")(); // Jalankan aksi dinamis
                    }
                },
                "Tutup": function () {
                    $(this).dialog("close");
                }
            },
            open: function () {
                $(this).dialog("option", "width", $(window).width());
                $(this).dialog("option", "height", $(window).height());
            },
            resizeStop: function () {
                $(this).dialog("option", "width", $(window).width());
                $(this).dialog("option", "height", $(window).height());
            }
        });

        $("#popupForm input, #popupForm textarea").keypress(function (event) {
            if (event.which === 13) {  // 13 = Enter key
                event.preventDefault(); // Mencegah submit form default
                $(".ui-dialog-buttonpane button:contains('Submit')").click(); // Klik tombol "Submit"
            }
        });

        //dialog view
        $("#dialog-view").dialog({
            autoOpen: false,
            height: "auto",
            modal: true,
            width: "auto",
            buttons: {
                "Tutup": function () {
                    $(this).dialog("close");
                }
            }
        });

        //dialog input
        $("#dialog-input").dialog({
            autoOpen: false,
            modal: true,
            // buttons: {
            //     "Tutup": function () {
            //         $(this).dialog("close");
            //     }
            // },
            open: function () {
                $(this).dialog("option", "width", $(window).width());
                $(this).dialog("option", "height", $(window).height());
            },
            resizeStop: function () {
                $(this).dialog("option", "width", $(window).width());
                $(this).dialog("option", "height", $(window).height());
            }
        });


    });

    function confirm(txt, callback) {
        $("#dialog-text").text(txt);
        $("#dialog-confirm").data("callback", callback).dialog("open");
    }

    function upload_laju1() {
        $("#uploadForm")[0].reset();
        $("#upload_progress").hide();
        $("#progress_bar").css('width', '0%');
        
        $("#dialog-upload-laju1").dialog({
            title: "Upload Trip Laju 1",
            modal: true,
            width: 600,
            buttons: {
                "Upload": function() {
                    let fileInput = document.getElementById('excel_file');
                    if (!fileInput.files.length) {
                        showToast("error", "Pilih file Excel terlebih dahulu!");
                        return;
                    }
                    
                    let formData = new FormData(document.getElementById('uploadForm'));
                    $("#upload_progress").show();
                    $("#progress_text").text('Uploading...');
                    
                    $.ajax({
                        url: 'trip_cit_upload_laju1.php',
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        xhr: function() {
                            let xhr = new window.XMLHttpRequest();
                            xhr.upload.addEventListener("progress", function(evt) {
                                if (evt.lengthComputable) {
                                    let percentComplete = (evt.loaded / evt.total) * 100;
                                    $("#progress_bar").css('width', percentComplete + '%');
                                }
                            }, false);
                            return xhr;
                        },
                        success: function(response) {
                            try {
                                let result = typeof response === 'string' ? JSON.parse(response) : response;
                                if (result.status) {
                                    showToast("success", result.message);
                                    $("#dialog-upload-laju1").dialog("close");
                                    reloadGrid();
                                } else {
                                    showToast("error", result.message);
                                }
                            } catch(e) {
                                showToast("error", "Error parsing response: " + e.message);
                            }
                            $("#upload_progress").hide();
                        },
                        error: function(xhr, status, error) {
                            showToast("error", "Terjadi kesalahan saat upload: " + error);
                            $("#upload_progress").hide();
                        }
                    });
                },
                "Tutup": function() {
                    $(this).dialog("close");
                }
            }
        }).dialog("open");
    }

    $(".chosen-select").chosen({
        no_results_text: "Data tidak ditemukan",
        width: "100%"
    });

function loadHeaderInfo(p_id) {
    // Make AJAX call to get header data
    $.ajax({
        url: 'tabel_data_sub_json.php',
        type: 'GET',
        data: { p_id_hdr: p_id, get_header: true },
        dataType: 'json',
        success: function(response) {
            // Prepare header data with new field names
            var headerData = [
                { label: "Nomor OR", value: response.header.NOMOR_OR || "-" },
                { label: "Dari Nama", value: response.header.DARI_NAMA || "-" },
                { label: "Tujuan Nama", value: response.header.TUJUAN_NAMA || "-" }
            ];
            
            // Initialize or update grid5
            if ($("#grid5").jqGrid('getGridParam', 'datatype') === null) {
                $("#grid5").jqGrid({
                    datatype: "local",
                    data: headerData,
                    colModel: [
                        { 
                            name: "label", 
                            width: 150,
                            classes: "header-label",
                            cellattr: function() { 
                                return 'style="padding: 8px; background: #f5f5f5; font-weight: bold;"'; 
                            }
                        },
                        { 
                            name: "value", 
                            width: 250,
                            classes: "header-value",
                            cellattr: function() { 
                                return 'style="padding: 8px;"'; 
                            }
                        }
                    ],
                    autowidth: true,
                    height: "auto",
                    gridview: true,
                    rownumbers: false,
                    viewrecords: false,
                    pgbuttons: false,
                    pginput: false,
                    caption: false,
                    hidegrid: true,
                    loadComplete: function() {
                        // Remove grid headers and borders
                        $(".ui-jqgrid-hbox").hide();
                        $(".ui-jqgrid-btable").css({
                            "border": "1px solid #ddd",
                            "margin-bottom": "15px"
                        });
                    }
                });
            } else {
                // Clear and repopulate if grid exists
                $("#grid5").jqGrid("clearGridData");
                $.each(headerData, function(i, item) {
                    $("#grid5").jqGrid('addRowData', i+1, item);
                });
            }
        },
        error: function(xhr, status, error) {
            console.error("Error loading header data:", error);
        }
    });
}


</script>