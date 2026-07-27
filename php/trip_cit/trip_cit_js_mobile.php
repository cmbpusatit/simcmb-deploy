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
        document.location.href = "trip_cit_mobile.php"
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

                var select = $("#p_tagih_ke");
                select.empty();
                select.html(response.data);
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
  // Reset form and get filter values
  resetForm();
  const f_tgl_awal = $('#f_tgl_awal').val();
  const f_tgl_akhir = $('#f_tgl_akhir').val();

  // Set initial form values
  const currentDate = new Date().toISOString().split('T')[0];
  $('#p_tanggal').val(currentDate);
  $('#p_kendaraan_nama').val('Grand-Max');
  $('#p_nomor_or, #p_nomor_or_old').val('');
  $('#v_tagih_ke').text('-');
  $('#p_tagih_ke').val('');

  // Initialize dropdowns
  const initializeDropdowns = async () => {
    try {
      // Clean up filter dropdowns first
      safeSelect2Destroy('#f_jenis');
      safeSelect2Destroy('#f_kode_vendor');
      
      await loadDropdownData();
      initNasabahTujuanDropdowns();
      
    } catch (error) {
      console.error('Error initializing dropdowns:', error);
      showToast('error', 'Gagal memuat data dropdown');
    }
  };

  // Custom function to handle Nasabah and Tujuan dropdowns
  const initNasabahTujuanDropdowns = () => {
    // Load initial data for Tujuan
    load_nasabah_tujuan();

    // Set up change handlers
    $('#p_jenis, #p_kode_vendor').on('change', function() {
      load_nasabah_tujuan();
    });

    // Set up handler for when both nasabah and tujuan are selected
    $('#p_nasabah, #p_tujuan').on('change', function() {
      if ($('#p_nasabah').val() && $('#p_tujuan').val()) {
        load_nasabah();
      }
    });

    // Initialize Select2 for better mobile handling
    $('#p_nasabah, #p_tujuan').select2({
      dropdownParent: $('#dialog-form'),
      width: '100%',
      minimumResultsForSearch: 10
    });

    // Mobile-specific touch handling
    if (/Android|webOS|iPhone|iPad|iPod|BlackBerry/i.test(navigator.userAgent)) {
      $('#p_nasabah, #p_tujuan').on('select2:open', function() {
        setTimeout(() => {
          document.querySelector('.select2-search__field').focus();
        }, 100);
      });
    }
  };

  // Handle form submission
  const handleSubmit = async (e) => {
    e.preventDefault();

    if (!cek_form()) return;

    try {
      const formData = new FormData(document.getElementById('popupForm'));
      formData.append('p_tagih_ke', $('#p_tagih_ke').val());

      const response = await $.ajax({
        url: 'trip_cit_add.php',
        type: 'POST',
        dataType: 'json',
        data: formData,
        processData: false,
        contentType: false
      });

      if (response.status) {
        showToast('success', response.message);
        $("#dialog-form").dialog('close');
        reloadGrid(attachGridButtonHandlers);
        resetForm();
      } else {
        showToast('error', response.message);
      }
    } catch (error) {
      console.error('Submission error:', error);
      showToast('error', 'Terjadi kesalahan saat tambah data');
    }
  };

  // Configure dialog with responsive settings
  const dialogOptions = {
    title: "Tambah Trip CIT",
    modal: true,
    width: Math.min($(window).width() - 20, 1200),
    height: Math.min($(window).height() - 20, 800),
    position: { my: "center", at: "center", of: window },
    resizable: false,
    dialogClass: 'responsive-dialog',
    buttons: [
      {
        text: "Simpan",
        class: "btn btn-primary",
        click: handleSubmit
      },
      {
        text: "Tutup",
        class: "btn btn-secondary",
        click: function() {
          $(this).dialog('close');
        }
      }
    ],
    open: function() {
      // Set date constraints if available
      if (f_tgl_awal && f_tgl_akhir) {
        $('#p_tanggal').attr({ min: f_tgl_awal, max: f_tgl_akhir });
      }

      // Clean up any existing select2 instances safely
      $('[id^="p_"]').each(function() {
        safeSelect2Destroy(this);
      });

      // Initialize all dropdowns except nasabah and tujuan
      $('select').not('#p_nasabah, #p_tujuan').each(function() {
        $(this).select2({
          dropdownParent: $(this).closest('.ui-dialog'),
          width: '100%',
          minimumResultsForSearch: 10
        });
      });

      // Responsive dialog styling
      const $dialog = $(this).closest('.ui-dialog');
      $dialog.css({
        'max-width': '100%',
        'max-height': '100%',
        'position': 'fixed',
        'top': '0',
        'left': '0',
        'overflow': 'hidden'
      });

      $('.ui-dialog-content').css({
        'height': 'calc(100vh - 120px)',
        'overflow-y': 'auto',
        'overflow-x': 'hidden',
        'padding': '15px',
        'position': 'relative'
      });

      // Button panel styling - side by side buttons
      $('.ui-dialog-buttonpane').css({
        'display': 'flex',
        'justify-content': 'space-between',
        'padding': '10px 15px',
        'background': '#f5f5f5',
        'border-top': '1px solid #ddd'
      });

      $('.ui-dialog-buttonpane button').css({
        'width': '48%',
        'margin': '0',
        'padding': '8px',
        'font-size': '14px'
      });

      // Mobile-specific adjustments
      if (window.matchMedia('(max-width: 768px)').matches) {
        $dialog.css({
          'width': '100% !important',
          'height': '100% !important'
        });

        $('.ui-dialog-content').css({
          'height': 'calc(100vh - 140px)'
        });

        $('.ui-dialog-buttonpane button').css({
          'padding': '10px',
          'font-size': '15px'
        });
      }

      // Initialize dropdowns and attach handlers
      initializeDropdowns();
      attachGridButtonHandlers();
      
      // Force recalculate scrollable area
      setTimeout(() => {
        $('.ui-dialog-content').trigger('scroll');
      }, 100);
    },
    close: function() {
      // Clean up
      $('#p_tanggal').removeAttr('min').removeAttr('max');
      $('select').each(function() {
        safeSelect2Destroy(this);
      });
      $('#p_jenis, #p_kode_vendor').off('change');
      $('#p_nasabah, #p_tujuan').off('change');
      reloadGrid();
    }
  };

  // Open the dialog
  $("#dialog-form").dialog(dialogOptions).dialog('open');
}

// Helper function to reset form
// function resetForm() {
//     $('#popupForm')[0].reset();
//     $('.chosen-select').trigger('chosen:updated');
//     $('.form-control').removeClass('is-invalid');
//     $('.invalid-feedback').remove();
// }

// // Helper function to load dropdown data
// async function loadDropdownData() {
//     try {
//         // Your implementation for loading dropdown data
//         // Example: await $.get('get_dropdown_data.php');
//     } catch (error) {
//         console.error('Error loading dropdown data:', error);
//     }
// }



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

async function loadDropdownData() {
    const endpoints = {
        jenis: 'get_data_jenis.php',
        vendor: 'get_data_vendor.php'
    };

    try {
        // Load jenis and vendor dropdowns
        const promises = Object.entries(endpoints).map(async ([key, url]) => {
            try {
                const response = await $.getJSON(url);
                if (response && response.status && response.data) {
                    $(`#p_${key}`).html(response.data).trigger('chosen:updated');
                    console.log(`Dropdown ${key} loaded successfully`);
                } else {
                    console.warn(`Invalid response format for ${key}`, response);
                }
console.log(response);


            } catch (error) {
                console.error(`Failed to load ${key} dropdown:`, error);
            }
        });

        await Promise.all(promises);


        // Set up event handlers
        setupEventHandlers();


    } catch (error) {
        console.error('Error loading dropdown data:', error);
    }
}


$(document).ready(function() {
    // Load initial dropdown data
    $.getJSON('get_data_jenis.php', function(data) {
        if (data.status) {
            $('#p_jenis').html(data.data).trigger('chosen:updated');
        }
    });

    $.getJSON('get_data_vendor.php', function(data) {
        if (data.status) {
            $('#p_kode_vendor').html(data.data).trigger('chosen:updated');
        }
    });

    // Initialize dropdowns
    initDropdowns();
});

function setupEventHandlers() {
    // Handle "Ditagihkan Ke" auto-population
    $('#p_nasabah, #p_tujuan').on('change', function() {
        const nasabahText = $('#p_nasabah').select2('data')[0]?.text || '';
        const tujuanText = $('#p_tujuan').select2('data')[0]?.text || '';
        const tagihKe = nasabahText || tujuanText || '-';
        
        $('#v_tagih_ke').text(tagihKe);
        $('#p_tagih_ke').val(tagihKe);
    });

    // Nasabah-Tujuan relationship
    $('#p_nasabah, #p_tujuan').on('change', function() {
        if ($('#p_nasabah').val() && $('#p_tujuan').val()) {
            load_nasabah();
        }
    });

    // When jenis changes, reset dependent dropdowns
    $('#p_jenis').on('change', function() {
        $('#p_nasabah').val(null).trigger('change');
        $('#p_tujuan').val(null).trigger('change');
    });
}

// async function loadDropdownData() {
//     const endpoints = {
//         jenis: 'get_data_jenis.php',
//         vendor: 'get_data_vendor.php',
//         nasabah: 'get_data_nasabah.php',
//         tujuan: 'get_data_nasabah_tujuan.php',
//     };

    
// //     try {
// //         console.log('Starting to fetch dropdown data'); // Debug point 2
        
// //         const promises = Object.entries(endpoints).map(async ([key, url]) => {
// //             console.log(`Fetching ${key} from ${url}`); // Debug point 3
            
// //             try {
// //                 const response = await $.getJSON(url);
// //                 console.log(`${key} response:`, response); // Debug point 4
                
// //                 if (response && response.status && response.data) {
// //                     $(`#p_${key}`).html(response.data).trigger('chosen:updated');
// //                     console.log(`Dropdown ${key} loaded successfully`); // Debug point 5
// //                 } else {
// //                     console.warn(`Invalid response for ${key}:`, response);
// //                 }
// //             } catch (error) {
// //                 console.error(`Failed to load ${key}:`, error);
// //             }
// //         });

// //         await Promise.all(promises);
// //         console.log('All dropdowns loaded (or attempted)'); // Debug point 6
        
// //     } catch (error) {
// //         console.error('Critical error:', error);
// //     }
// // }

//     try {
//         const promises = Object.entries(endpoints).map(async ([key, url]) => {
//             try {
//                 const response = await $.getJSON(url);
//                 if (response && response.status && response.data) {
//                     $(`#p_${key}`).html(response.data).trigger('chosen:updated');
//                     console.log(`Dropdown ${key} loaded successfully`);
//                 } else {
//                     console.warn(`Invalid response format for ${key}`, response);
//                 }
//             } catch (error) {
//                 console.error(`Failed to load ${key} dropdown:`, error);
//             }
//         });

//         await Promise.all(promises);

//         $('#p_nasabah, #p_tujuan').off('change.tagih').on('change.tagih', function() {
//             const tagih = $('#p_nasabah option:selected').text() ||
//                         $('#p_tujuan option:selected').text() || '-';
//             $('#v_tagih_ke').text(tagih);
//             $('#p_tagih_ke').val(tagih);
//         });

//         $('#p_nasabah, #p_tujuan').off('change.nasabah').on('change.nasabah', function() {
//             if ($('#p_nasabah').val() && $('#p_tujuan').val()) {
//                 load_nasabah();
//             }
//         });

//     } catch (error) {
//         console.error('Error loading dropdown data:', error);
//     }
// }


$(document).ready(function() {
    // Initialize form dialog
    $("#dialog-form").dialog({
        autoOpen: false,
        modal: true,
        width: '90%',
        height: '90%',
        open: function() {
            loadDropdownData();
        },
        close: function() {
            // Reset form on close
            $('#popupForm')[0].reset();
            $('#p_nasabah, #p_tujuan').val(null).trigger('change');
        }
    });

    // Initialize chosen select for non-searchable dropdowns
    $('.chosen-select').chosen({
        width: '100%',
        disable_search_threshold: 10
    });
});

// Example function to open the form
function openTripForm() {
    $("#dialog-form").dialog("open");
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
    success: function (r) {
      if (!r.status) return showToast("error", r.message);

      $('#v_tanggal').text(formatTglIndo(r.data.TANGGAL));
      $('#v_nomor_or').text(r.data.NOMOR_OR);
      $('#v_kode_vendor').text(r.data.KODE_VENDOR);
      $('#v_jenis').text(r.data.JENIS_NAMA);
      $('#v_nasabah').text(`${r.data.DARI_NAMA} ${r.data.DARI_LOKASI}`);
      $('#v_tujuan').text(`${r.data.TUJUAN_NAMA} ${r.data.TUJUAN_LOKASI}`);
      $('#v_petugas').text(`${r.data.PETUGAS_NAMA} - ${r.data.PETUGAS_NIP}`);
      $('#v_pengawal').text(`${r.data.PENGAWAL_NAMA} - ${r.data.PENGAWAL_NIP}`);
      $('#v_driver').text(`${r.data.DRIVER_NAMA} - ${r.data.DRIVER_NIP}`);
      $('#v_kendaraan').text(`${r.data.KENDARAAN_NAMA} ${r.data.KENDARAAN_NOPOL}`);
      $('#v_keterangan').text(r.data.KETERANGAN);
      $('#v_tanggal_kurs').text(formatTglIndo(r.data.KURS_TANGGAL));
      $('#v_tagih_ke').text(`${r.data.NASABAH_NAMA} ${r.data.NASABAH_LOKASI}`);
      $('#v_created_by').text(r.data.CREATED_BY);
      $('#v_created_at').text(r.data.CREATED_AT);
      $('#v_updated_by').text(r.data.UPDATED_BY);
      $('#v_updated_at').text(r.data.UPDATED_AT);

      if ($("#grid2")[0].grid) $("#grid2").jqGrid("GridUnload");

      $("#grid2").jqGrid({
        url: "tabel_data_sub_json.php",
        postData: { p_id_hdr: p_id },
        datatype: "json",
        colModel: [
          { name: "NO", label: "NO.", key: true, align: "center", classes: 'word-wrap' },
          { name: "VALUTA_KODE", label: "VALUTA", align: "center", classes: 'word-wrap' },
          { name: "TOTAL_LEMBAR", label: "TOTAL LEMBAR", align: "right", classes: 'word-wrap' },
          { name: "TOTAL_NOMINAL_RP", label: "TOTAL NOMINAL (Rp.)", align: "right", classes: 'word-wrap' },
          { name: "ID", label: "#", align: "center", formatter: () => ``, classes: 'word-wrap' }
        ],
        viewrecords: true,
        rowNum: 10,
        pager: "#pager2",
        rowList: [10, 50, 100, 1000],
        autowidth: true,
        sortname: "ID",
        sortorder: "DESC",
        emptyrecords: "",
        loadComplete: function (d) {
          let g = $("#grid2"), cs = g.getGridParam("colModel").length;
          $("#subTotalRow2,#grandTotalRow2").remove();

          let st = 0, sn = 0;
          d.rows.forEach(i => {
            st += parseFloat(i.TOTAL_LEMBAR) || 0;
            sn += parseFloat(i.TOTAL_NOMINAL) || 0;
          });

          if (st > 0 && sn > 0) g.parents(".ui-jqgrid-bdiv").find("table.main-table2").append(`
            <tr id="subTotalRow2" class="ui-widget-content jqgrow ui-row-ltr">
              <td colspan="2" style="text-align:right;font-weight:bold;">Sub Total:</td>
              <td style="text-align:right;font-weight:bold;">${st.toLocaleString()}</td>
              <td style="text-align:right;font-weight:bold;">Rp. ${sn.toLocaleString()}</td>
              <td></td>
            </tr>`);

          if (d.userData?.GRAND_TOTAL && d.userData?.GRAND_TOTAL_NOMINAL)
            g.parents(".ui-jqgrid-bdiv").find("table.main-table2").append(`
            <tr id="grandTotalRow2" class="ui-widget-content jqgrow ui-row-ltr">
              <td colspan="2" style="text-align:right;font-weight:bold;">Grand Total:</td>
              <td style="text-align:right;font-weight:bold;">${d.userData.GRAND_TOTAL.toLocaleString()}</td>
              <td style="text-align:right;font-weight:bold;">Rp. ${d.userData.GRAND_TOTAL_NOMINAL.toLocaleString()}</td>
              <td></td>
            </tr>`);

          if (!d || d.rows.length === 0) $("#grid2 tbody").append(`
            <tr class="no-data">
              <td colspan="${cs}" style="text-align:center;color:#888;font-size:14px;">No data available</td>
            </tr>`);
        }
      });

      $("#searchBox2").off("keyup").on("keyup", function () {
        let s = $(this).val().toLowerCase();
        $("#grid2").jqGrid("setGridParam", { postData: { searchText: s }, page: 1 }).trigger("reloadGrid");
      });

      $("#dialog-view").dialog("option", "title", "Detail Trip CIT").dialog("open");
    },
    error: function () {
      showToast("error", "Terjadi kesalahan saat mengambil data.");
    }
  });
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

function input_detail(p_id) {
    // Debug: Check if modal CSS exists
    if (!$('#modern-dialog-css').length) {
        console.error('Modal CSS not loaded!');
        $('head').append(`
<style id="modern-dialog-css">
/* Main Dialog Container */
.modern-dialog {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 1050;
    display: none;
    justify-content: center;
    align-items: center;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* Overlay */
.dialog-overlay {
    background: rgba(0, 0, 0, 0.5);
    position: absolute;
    width: 100%;
    height: 100%;
    backdrop-filter: blur(2px);
}

/* Content Box */
.dialog-content {
    position: relative;
    background: white;
    width: 90%;
    max-width: 800px;
    max-height: 90vh;
    margin: 0 auto;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
    overflow-y: auto;
    z-index: 2;
}

/* Header */
.dialog-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 1px solid #eee;
}

.dialog-header h3 {
    margin: 0;
    color: #333;
    font-size: 1.5rem;
}

/* Close Button */
.close-btn {
    background: none;
    border: none;
    font-size: 1.8rem;
    cursor: pointer;
    color: #666;
    padding: 0 10px;
    line-height: 1;
}

.close-btn:hover {
    color: #333;
}

/* Form Sections */
.form-section {
    margin-bottom: 25px;
    padding: 15px;
    background: #f9f9f9;
    border-radius: 6px;
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
}

.section-header h4 {
    margin: 0;
    color: #444;
    font-size: 1.2rem;
}

/* Form Elements */
.modern-form label {
    display: block;
    margin-bottom: 5px;
    font-weight: 500;
    color: #555;
}

.modern-form input[type="text"],
.modern-form input[type="number"],
.modern-form select {
    width: 100%;
    padding: 8px 12px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 1rem;
    margin-bottom: 15px;
}

/* Button Styles */
.btn-add, .btn-remove {
    padding: 6px 12px;
    border-radius: 4px;
    font-size: 0.9rem;
    cursor: pointer;
    margin-left: 8px;
}

.btn-add {
    background-color: #28a745;
    color: white;
    border: 1px solid #28a745;
}

.btn-remove {
    background-color: #dc3545;
    color: white;
    border: 1px solid #dc3545;
}

/* Row Styles */
.valas-row, .idr-row {
    display: flex;
    gap: 15px;
    margin-bottom: 15px;
    align-items: flex-end;
    position: relative;
    padding: 10px;
    background: #fff;
    border-radius: 4px;
    border: 1px solid #eee;
}

.valas-row > div, .idr-row > div {
    flex: 1;
    min-width: 0;
}

/* Remove Row Button */
.btn-remove-row {
    position: absolute;
    right: -10px;
    top: -10px;
    width: 25px;
    height: 25px;
    border-radius: 50%;
    background: #dc3545;
    color: white;
    border: none;
    font-size: 14px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0;
}

/* Footer Buttons */
.form-footer {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 20px;
    padding-top: 15px;
    border-top: 1px solid #eee;
}

.btn-primary, .btn-secondary {
    padding: 8px 16px;
    border-radius: 4px;
    font-size: 1rem;
    cursor: pointer;
}

.btn-primary {
    background-color: #007bff;
    color: white;
    border: 1px solid #007bff;
}

.btn-secondary {
    background-color: #6c757d;
    color: white;
    border: 1px solid #6c757d;
}

/* Grid Section */
.grid-section {
    margin-top: 25px;
}

.responsive-grid {
    overflow-x: auto;
}

/* Search Box */
.search-box {
    position: relative;
    width: 200px;
}

.search-box input {
    width: 100%;
    padding: 8px 30px 8px 12px;
    border: 1px solid #ddd;
    border-radius: 4px;
}

.search-box i {
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    color: #999;
}

/* Mobile Responsiveness */
@media (max-width: 768px) {
    .dialog-content {
        width: 95%;
        padding: 15px;
    }
    
    .valas-row, .idr-row {
        flex-direction: column;
        gap: 10px;
    }
    
    .section-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }
    
    .button-group {
        align-self: flex-end;
    }
}

/* Animation */
@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

.modern-dialog {
    animation: fadeIn 0.3s ease-out;
}
</style>
        `);
    }
    if (!p_id) {
        console.error('input_detail: p_id is required');
        showToast('error', 'ID tidak valid');
        return;
    }

    // Check if mobile
    const isMobile = $(window).width() < 768;

    // Create modern dialog container if it doesn't exist
    if (!$('#modern-dialog-input').length) {
        createModernDialog(isMobile);
    }

    // Reset form and set ID
    $('#modern-popupForm3')[0].reset();
    $('#modern-p_id3').val(p_id);
    
    // Clear any previous grid data
    if ($("#modern-grid3").jqGrid('getGridParam', 'reccount') > 0) {
        $("#modern-grid3").jqGrid('clearGridData');
    }
    if ($("#modern-grid4").jqGrid('getGridParam', 'reccount') > 0) {
        $("#modern-grid4").jqGrid('clearGridData');
    }

    // Load header information
    loadHeaderInfo(p_id);

    // Initialize counters
    let valasCounter = 1;
    let idrCounter = 1;

    // Add initial rows
    addValasRow();
    addIdrRow();

    // Initialize Grids
    initializeIDRGrid(p_id, isMobile);
    initializeVALASGrid(p_id, isMobile);

    // Load necessary data
    load_valuta();
    load_denom();

    // Bind event handlers
    bindEventHandlers();

    // Show dialog with animation
    $('#modern-dialog-input')
        .fadeIn(300);

    // ========== HELPER FUNCTIONS ========== //

    function createModernDialog(isMobile) {
        $('body').append(`
            <div id="modern-dialog-input" class="modern-dialog" style="display:none;">
                <div class="dialog-overlay"></div>
                <div class="dialog-content">
                    <div class="dialog-header">
                        <h3>Input Detail Angkutan</h3>
                        <button class="close-btn">&times;</button>
                    </div>
                    <div class="dialog-body">
                        <form id="modern-popupForm3" class="modern-form">
                            <input type="hidden" name="p_id3" id="modern-p_id3">
                            
                            <div class="form-section">
                                <div class="section-header">
                                    <h4>Valuta Asing</h4>
                                    <div class="button-group">
                                        <button type="button" class="btn-add" id="modern-add-valas">+ Tambah</button>
                                        <button type="button" class="btn-remove" id="modern-remove-valas" style="display:none;">- Hapus</button>
                                    </div>
                                </div>
                                <div class="valas-container" id="modern-content-valas"></div>
                            </div>
                            
                            <div class="form-section">
                                <div class="section-header">
                                    <h4>Valuta IDR</h4>
                                    <div class="button-group">
                                        <button type="button" class="btn-add" id="modern-add-idr">+ Tambah</button>
                                        <button type="button" class="btn-remove" id="modern-remove-idr" style="display:none;">- Hapus</button>
                                    </div>
                                </div>
                                <div class="idr-container" id="modern-content-idr"></div>
                            </div>
                            
                            <div class="form-section grid-section">
                                <div class="section-header with-search">
                                    <h4>Angkutan IDR</h4>
                                    <div class="search-box">
                                        <input type="text" id="modern-searchBox3" placeholder="Cari...">
                                        <i class="fas fa-search"></i>
                                    </div>
                                </div>
                                <div class="responsive-grid" id="modern-grid3-container">
                                    <table id="modern-grid3"></table>
                                    <div id="modern-pager3"></div>
                                </div>
                            </div>
                            
                            <div class="form-section grid-section">
                                <div class="section-header with-search">
                                    <h4>Angkutan VALAS</h4>
                                    <div class="search-box">
                                        <input type="text" id="modern-searchBox4" placeholder="Cari...">
                                        <i class="fas fa-search"></i>
                                    </div>
                                </div>
                                <div class="responsive-grid" id="modern-grid4-container">
                                    <table id="modern-grid4"></table>
                                    <div id="modern-pager4"></div>
                                </div>
                            </div>
                            
                            <div class="form-footer">
                                <button type="button" class="btn-primary" id="modern-submit">Simpan</button>
                                <button type="button" class="btn-secondary" id="modern-close">Tutup</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        `);


         // Add essential modal behavior
    $('.dialog-overlay, .close-btn').on('click', function() {
        $('#modern-dialog-input').fadeOut(300);
    });
        // Add CSS for the dialog
        if (!$('#modern-dialog-css').length) {
            $('head').append(`
                <style id="modern-dialog-css">
                    /* CSS styles from previous implementation */
                </style>
            `);
        }
    }

    function addValasRow() {
        const rowId = `modern-valas-${valasCounter}`;
        const newRow = `
            <div class="valas-row" id="${rowId}">
                <div>
                    <label>Valuta</label>
                    <select name="p_valuta_kode3[]" id="p_valuta_kode3_${valasCounter}" class="valuta-select" required 
                            onchange="load_denom('#p_valuta_kode3_${valasCounter}', '#p_denom3_${valasCounter}')">
                        <option value="">Pilih Valuta</option>
                    </select>
                </div>
                <div style="display:none">
                    <input type="text" name="p_denom3[]" id="p_denom3_${valasCounter}" value="1#*#1" required>
                </div>
                <div>
                    <label>Jumlah Lembar</label>
                    <input type="number" name="p_total_lembar3_fix[]" placeholder="Masukkan jumlah" required>
                </div>
                ${valasCounter > 1 ? `<button type="button" class="btn-remove-row" onclick="removeRow('${rowId}')">×</button>` : ''}
            </div>
        `;
        
        $('#modern-content-valas').append(newRow);
        load_valuta(`#p_valuta_kode3_${valasCounter}`);
        
        // Initialize chosen select
        $(`#p_valuta_kode3_${valasCounter}`).chosen({
            no_results_text: "Data tidak ditemukan",
            width: "100%"
        });
        
        valasCounter++;
        updateRemoveButtons();
    }

    function addIdrRow() {
        const rowId = `modern-idr-${idrCounter}`;
        const newRow = `
            <div class="idr-row" id="${rowId}">
                <div>
                    <label>Denominasi IDR</label>
                    <select name="p_valuta_kode_idr[]" id="p_valuta_kode_idr_${idrCounter}" class="valuta-idr-select" required>
                        <option value="">Pilih Denom IDR</option>
                    </select>
                </div>
                <div>
                    <label>Jumlah Lembar</label>
                    <input type="number" name="p_total_lembar_idr[]" placeholder="Masukkan jumlah" min="1" required>
                </div>
                ${idrCounter > 1 ? `<button type="button" class="btn-remove-row" onclick="removeRow('${rowId}')">×</button>` : ''}
            </div>
        `;
        
        $('#modern-content-idr').append(newRow);
        load_idr_denominations(`#p_valuta_kode_idr_${idrCounter}`);
        
        // Initialize chosen select
        $(`#p_valuta_kode_idr_${idrCounter}`).chosen({
            no_results_text: "Data tidak ditemukan",
            width: "100%"
        });
        
        idrCounter++;
        updateRemoveButtons();
    }

    function load_idr_denominations(selector) {
        $.ajax({
            url: 'get_content_idr.php',
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.status && response.data) {
                    const select = $(selector);
                    select.empty().append('<option value="">Pilih Denom IDR</option>');
                    
                    // Parse the HTML response to extract denominations
                    const tempDiv = $('<div>').html(response.data);
                    const rows = tempDiv.find('tr').slice(1); // Skip header row
                    
                    rows.each(function() {
                        const cells = $(this).find('td');
                        if (cells.length >= 2) {
                            const kodeValuta = cells.eq(0).text().trim();
                            const denomText = cells.eq(1).text().trim();
                            const input = $(this).find('input[name="p_denom3[]"]');
                            const value = input.length ? input.val() : `${denomText.replace(/,/g, '')}#*#${denomText}`;
                            
                            select.append(`<option value="${value}">${denomText}</option>`);
                        }
                    });
                    
                    // Refresh chosen select
                    select.trigger('chosen:updated');
                } else {
                    showToast('error', response.message || 'Gagal memuat denominasi IDR');
                }
            },
            error: function(xhr, status, error) {
                showToast('error', 'Terjadi kesalahan saat memuat denominasi IDR');
            }
        });
    }

    function updateRemoveButtons() {
        // Update Valas remove button
        if ($("#modern-content-valas .valas-row").length > 1) {
            $("#modern-remove-valas").show();
        } else {
            $("#modern-remove-valas").hide();
        }

        // Update IDR remove button
        if ($("#modern-content-idr .idr-row").length > 1) {
            $("#modern-remove-idr").show();
        } else {
            $("#modern-remove-idr").hide();
        }
    }

    function removeLastValasRow() {
        $("#modern-content-valas .valas-row").last().remove();
        valasCounter--;
        updateRemoveButtons();
    }

    function removeLastIdrRow() {
        $("#modern-content-idr .idr-row").last().remove();
        idrCounter--;
        updateRemoveButtons();
    }

    function initializeIDRGrid(p_id, isMobile) {
        $("#modern-grid3").jqGrid({
            url: "tabel_data_sub_json.php",
            postData: { p_id_hdr: p_id },
            datatype: "json",
            colModel: [
                { name: "NO", label: "NO.", key: true, align: "center", width: isMobile ? 30 : 40 },
                { name: "VALUTA_KODE", label: "VALUTA IDR", align: "center", width: isMobile ? 80 : 100 },
                { name: "TOTAL_LEMBAR", label: "TOTAL LEMBAR", align: "right", width: isMobile ? 70 : 90 },
                { name: "TOTAL_NOMINAL_RP", label: "TOTAL NOMINAL (Rp.)", align: "right", width: isMobile ? 120 : 150 },
                { 
                    name: "ID", 
                    label: "#", 
                    align: "center", 
                    width: isMobile ? 40 : 50,
                    formatter: function(cellvalue) {
                        return `<i class="fas fa-trash-alt action-btn" onclick="hapus_detail(${cellvalue})" title="Hapus"></i>`;
                    }
                }
            ],
            viewrecords: true,
            rowNum: isMobile ? 5 : 10,
            pager: "#modern-pager3",
            autowidth: !isMobile,
            shrinkToFit: isMobile,
            sortname: "ID",
            sortorder: "DESC",
            userDataOnFooter: true,
            loadComplete: function(data) {
                buildModernSummaryRows("#modern-grid3", data, 3);
                
                if (!data || data.rows.length === 0) {
                    let colSpan = $("#modern-grid3").jqGrid('getGridParam', 'colModel').length;
                    let emptyRow = `
                        <tr class="no-data">
                            <td colspan="${colSpan}" style="text-align: center; color: #888; font-size: 14px;">
                                No data available
                            </td>
                        </tr>
                    `;
                    $("#modern-grid3 tbody").append(emptyRow);
                }
            },
            gridComplete: function() {
                if (isMobile) {
                    $(this).jqGrid('setGridWidth', $('#modern-grid3-container').width());
                }
            },
            loadError: function(xhr, status, error) {
                showToast("error", "Gagal memuat data IDR: " + status);
            }
        });
    }

    function initializeVALASGrid(p_id, isMobile) {
        $("#modern-grid4").jqGrid({
            url: "tabel_data_sub_json_valas.php",
            postData: { p_id_hdr: p_id },
            datatype: "json",
            colModel: [
                { name: "NO", label: "NO.", key: true, align: "center", width: isMobile ? 30 : 40 },
                { name: "VALUTA_KODE", label: "VALUTA ASING", align: "center", width: isMobile ? 80 : 100 },
                { name: "TOTAL_LEMBAR", label: "JUMLAH", align: "right", width: isMobile ? 70 : 90 },
                { name: "TOTAL_NOMINAL_RP", label: "TOTAL NOMINAL (Rp.)", align: "right", width: isMobile ? 120 : 150 },
                { 
                    name: "ID", 
                    label: "#", 
                    align: "center", 
                    width: isMobile ? 40 : 50,
                    formatter: function(cellvalue) {
                        return `<i class="fas fa-trash-alt action-btn" onclick="hapus_detail(${cellvalue})" title="Hapus"></i>`;
                    }
                }
            ],
            viewrecords: true,
            rowNum: isMobile ? 5 : 10,
            pager: "#modern-pager4",
            autowidth: !isMobile,
            shrinkToFit: isMobile,
            sortname: "ID",
            sortorder: "DESC",
            userDataOnFooter: true,
            loadComplete: function(data) {
                buildModernSummaryRows("#modern-grid4", data, 4);
                
                if (!data || data.rows.length === 0) {
                    let colSpan = $("#modern-grid4").jqGrid('getGridParam', 'colModel').length;
                    let emptyRow = `
                        <tr class="no-data">
                            <td colspan="${colSpan}" style="text-align: center; color: #888; font-size: 14px;">
                                No data available
                            </td>
                        </tr>
                    `;
                    $("#modern-grid4 tbody").append(emptyRow);
                }
            },
            gridComplete: function() {
                if (isMobile) {
                    $(this).jqGrid('setGridWidth', $('#modern-grid4-container').width());
                }
            },
            loadError: function(xhr, status, error) {
                showToast("error", "Gagal memuat data VALAS: " + status);
            }
        });
    }

    function buildModernSummaryRows(gridId, data, gridNum) {
        let grid = $(gridId);
        let colSpan = grid.getGridParam("colModel").length;

        $(`#subTotalRow${gridNum}`).remove();
        $(`#grandTotalRow${gridNum}`).remove();

        // Calculate page subtotal
        var subtotal = 0;
        var subtotal_nominal = 0;
        for (var i = 0; i < data.rows.length; i++) {
            subtotal += parseFloat(data.rows[i].TOTAL_LEMBAR) || 0;
            subtotal_nominal += parseFloat(data.rows[i].TOTAL_NOMINAL) || 0;
        }

        // Show subtotal in footer
        if (subtotal > 0 && subtotal_nominal > 0) {
            grid.parents(".ui-jqgrid-bdiv").find("table.main-table" + gridNum).append(`
                <tr id="subTotalRow${gridNum}" role="row" class="ui-widget-content jqgrow ui-row-ltr">
                    <td colspan="${colSpan-3}" style="text-align: right; font-weight: bold;">Sub Total:</td>
                    <td style="text-align: right;font-weight: bold;">${subtotal.toLocaleString()}</td>
                    <td style="text-align: right;font-weight: bold;">Rp. ${subtotal_nominal.toLocaleString()}</td>
                    <td></td>
                </tr>
            `);
        }

        // Show grand total from server
        if (data.userData && data.userData.GRAND_TOTAL && data.userData.GRAND_TOTAL_NOMINAL) {
            grid.parents(".ui-jqgrid-bdiv").find("table.main-table" + gridNum).append(`
                <tr id="grandTotalRow${gridNum}" role="row" class="ui-widget-content jqgrow ui-row-ltr">
                    <td colspan="${colSpan-3}" style="text-align: right; font-weight: bold;">Grand Total:</td>
                    <td style="text-align: right;font-weight: bold;">${data.userData.GRAND_TOTAL.toLocaleString()}</td>
                    <td style="text-align: right;font-weight: bold;">Rp. ${data.userData.GRAND_TOTAL_NOMINAL.toLocaleString()}</td>
                    <td></td>
                </tr>
            `);
        }
    }

function bindEventHandlers() {
    console.log('Binding event handlers...'); // Debug log
    
    // Add/remove rows
    $('#modern-add-valas').off('click').on('click', function() {
        console.log('Add Valas clicked'); // Debug log
        addValasRow();
    });
    
    $('#modern-remove-valas').off('click').on('click', function() {
        console.log('Remove Valas clicked'); // Debug log
        removeLastValasRow();
    });
    
    $('#modern-add-idr').off('click').on('click', function() {
        console.log('Add IDR clicked'); // Debug log
        addIdrRow();
    });
    
    $('#modern-remove-idr').off('click').on('click', function() {
        console.log('Remove IDR clicked'); // Debug log
        removeLastIdrRow();
    });

    // ... rest of the function
}

    function submit_detail() {
        try {
            // 1. Verify all required libraries are loaded
            if (typeof jQuery == 'undefined') {
                console.error('jQuery is not loaded');
                showToast("error", "Sistem error: jQuery tidak terdeteksi");
                return;
            }

            if (typeof $.ajax == 'undefined') {
                console.error('jQuery AJAX is not available');
                showToast("error", "Sistem error: Fitur AJAX tidak tersedia");
                return;
            }

            // 2. Get form elements with null checks
            let form = document.getElementById("modern-popupForm3");
            if (!form) {
                console.error('Form element not found');
                showToast("error", "Sistem error: Form tidak ditemukan");
                return;
            }

            let p_id = $('#modern-p_id3').val();
            if (!p_id) {
                console.error('Invalid header ID:', p_id);
                showToast("error", "ID header tidak valid");
                return;
            }

            // 3. Enhanced form data collection with validation
            let formData = new FormData(form);
            let formDataObj = {};
            
            try {
                for (let [key, value] of formData.entries()) {
                    if (!formDataObj[key]) formDataObj[key] = [];
                    formDataObj[key].push(value);
                }
                console.log("Form data to be submitted:", formDataObj);
            } catch (e) {
                console.error('Error processing form data:', e);
                showToast("error", "Sistem error: Gagal memproses data form");
                return;
            }

            // 4. Section validation with detailed logging
            const hasValas = $("#modern-content-valas .valas-row").length > 0;
            const hasIDR = $("#modern-content-idr .idr-row").length > 0;
            
            console.log(`Validation: hasValas=${hasValas}, hasIDR=${hasIDR}`);
            
            if (!hasValas && !hasIDR) {
                console.error('No currency rows found');
                showToast("error", "Minimal satu valuta asing atau IDR harus diisi");
                return;
            }

            // 5. Detailed field validation with null checks
            let validationErrors = [];
            
            if (hasValas) {
                // Safe valuta values check
                const valutaValues = $('[name="p_valuta_kode3[]"]').map(function() {
                    const val = $(this).val();
                    return val ? val.trim() : '';
                }).get();
                
                console.log('Valuta values:', valutaValues);
                
                if (!valutaValues.some(v => v)) {
                    validationErrors.push("Kode Valuta");
                    $('[name="p_valuta_kode3[]"]').first().addClass('error-field');
                }

                // Safe denom values check
                const denomValues = $('[name="p_denom3[]"]').map(function() {
                    const val = $(this).val();
                    return val ? val.trim() : '';
                }).get();
                
                if (!denomValues.some(v => v)) {
                    validationErrors.push("Denom");
                    $('[name="p_denom3[]"]').first().addClass('error-field');
                }
            }

            if (hasIDR) {
                // Safe IDR values check
                const idrValues = $('[name="p_valuta_kode_idr[]"]').map(function() {
                    const val = $(this).val();
                    return val ? val.trim() : '';
                }).get();
                
                if (!idrValues.some(v => v)) {
                    validationErrors.push("Valuta IDR");
                    $('[name="p_valuta_kode_idr[]"]').first().addClass('error-field');
                }
            }

            // 6. Check jumlah lembar with null checks
            let hasLembar = false;
            const lembarValues = $('[name^="p_total_lembar"]').map(function() {
                const val = $(this).val();
                return val ? val.trim() : '';
            }).get();
            
            if (!lembarValues.some(v => v)) {
                validationErrors.push("Jumlah Lembar");
                $('[name^="p_total_lembar"]').first().addClass('error-field');
            }

            if (validationErrors.length > 0) {
                console.error('Validation errors:', validationErrors);
                showToast("error", `Harap isi: ${validationErrors.join(', ')}`);
                return;
            }

            // 7. AJAX submission with enhanced error handling
            console.log('Submitting data...');
            
            $.ajax({
                url: 'trip_cit_add_detail.php',
                type: 'POST',
                dataType: 'json',
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    $('#modern-submit')
                        .prop('disabled', true)
                        .html('<i class="fas fa-spinner fa-spin"></i> Memproses...');
                },
                success: function(response) {
                    console.log('Server response:', response);
                    
                    if (!response) {
                        console.error('Empty response from server');
                        showToast("error", "Tidak ada respon dari server");
                        return;
                    }
                    
                    if (response.status) {
                        showToast("success", response.message || "Data berhasil disimpan");
                        $("#modern-grid3, #modern-grid4").trigger("reloadGrid");
                        $('#modern-dialog-input').hide();
                        
                        // Reset form after successful submission
                        $('#modern-popupForm3')[0].reset();
                        
                        // Clear dynamic rows (keep first row)
                        $("#modern-content-valas .valas-row:not(:first)").remove();
                        $("#modern-content-idr .idr-row:not(:first)").remove();
                        
                        // Reset counters
                        valasCounter = 1;
                        idrCounter = 1;
                    } else {
                        showToast("error", response.message || "Gagal menyimpan data");
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', {
                        status: status,
                        error: error,
                        responseText: xhr.responseText
                    });
                    
                    let errorMsg = "Terjadi kesalahan saat mengirim data";
                    
                    try {
                        const serverResponse = JSON.parse(xhr.responseText);
                        if (serverResponse && serverResponse.message) {
                            errorMsg = serverResponse.message;
                        }
                    } catch (e) {
                        console.log('Could not parse server response');
                    }
                    
                    showToast("error", errorMsg);
                },
                complete: function() {
                    $('#modern-submit')
                        .prop('disabled', false)
                        .html('Simpan');
                    $('.error-field').removeClass('error-field');
                }
            });

        } catch (e) {
            console.error('Unhandled exception:', e);
            showToast("error", "Terjadi kesalahan sistem: " + e.message);
        }
    }

    // Add error styling if not exists
    if (!$('style.error-style').length) {
        $('head').append(`
            <style class="error-style">
                .error-field {
                    border: 1px solid #ff0000 !important;
                    box-shadow: 0 0 5px rgba(255, 0, 0, 0.5) !important;
                }
            </style>
        `);
    }
}

// Global function to remove rows
window.removeRow = function(rowId) {
    $('#' + rowId).remove();
    // Update button visibility
    if ($("#modern-content-valas .valas-row").length <= 1) {
        $("#modern-remove-valas").hide();
    }
    if ($("#modern-content-idr .idr-row").length <= 1) {
        $("#modern-remove-idr").hide();
    }
};

// Initialize dropdowns
function initDropdowns() {
    // Initialize any dropdowns that need initialization
    $('.select2').select2(); // If using Select2
    // Or other dropdown initialization code
}

// Load IDR denominations
function load_idr_denominations(selector) {
    $(selector).empty().append('<option value="">Pilih Denom IDR</option>');
    
    // Example data - replace with your actual data source
    const denominations = [
        {value: '1000#*#1000', text: '1,000'},
        {value: '2000#*#2000', text: '2,000'},
        {value: '5000#*#5000', text: '5,000'},
        {value: '10000#*#10000', text: '10,000'},
        {value: '20000#*#20000', text: '20,000'},
        {value: '50000#*#50000', text: '50,000'},
        {value: '100000#*#100000', text: '100,000'}
    ];
    
    denominations.forEach(denom => {
        $(selector).append(`<option value="${denom.value}">Rp ${denom.text}</option>`);
    });
}

// Load valuta options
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

// Helper function to update remove buttons globally
function updateRemoveButtons() {
    // Handle Valas rows
    $('.valas-row').each(function(index) {
        const removeBtn = $(this).find('.btn-remove');
        if (index === 0) {
            removeBtn.remove();
        } else if (!removeBtn.length) {
            $(this).append(`<button type="button" class="btn-remove" onclick="removeValasRow('${$(this).attr('id')}')">Hapus</button>`);
        }
    });
    
    // Handle IDR rows
    $('.idr-row').each(function(index) {
        const removeBtn = $(this).find('.btn-remove');
        if (index === 0) {
            removeBtn.remove();
        } else if (!removeBtn.length) {
            $(this).append(`<button type="button" class="btn-remove" onclick="removeIdrRow('${$(this).attr('id')}')">Hapus</button>`);
        }
    });
}

// Format number with thousand separators
function formatNumberWithDots(input) {
    const value = input.value.replace(/\./g, '');
    const number = parseInt(value, 10);
    if (!isNaN(number)) {
        input.value = number.toLocaleString('id-ID');
        $(input).next('input[name^="p_total_lembar3_fix"]').val(number);
    }
}

// Build summary rows for grids
function buildModernSummaryRows(gridSelector, data, gridNumber) {
    const grid = $(gridSelector);
    const colModel = grid.jqGrid('getGridParam', 'colModel');
    const colSpan = colModel.length;
    
    // Remove existing summary rows
    $(`#subTotalRow${gridNumber}, #grandTotalRow${gridNumber}`).remove();
    
    // Calculate subtotals
    let subtotal = 0;
    let subtotal_nominal = 0;
    
    if (data.rows) {
        data.rows.forEach(row => {
            subtotal += parseFloat(row.TOTAL_LEMBAR) || 0;
            subtotal_nominal += parseFloat(row.TOTAL_NOMINAL_RP) || 0;
        });
    }
    
    // Add subtotal row if needed
    if (subtotal > 0 || subtotal_nominal > 0) {
        grid.closest('.ui-jqgrid-bdiv').find('table.ui-jqgrid-btable').append(`
            <tr id="subTotalRow${gridNumber}" class="summary-row">
                <td colspan="${colSpan-3}" style="text-align:right;font-weight:bold;">Sub Total:</td>
                <td style="text-align:right;font-weight:bold;">${subtotal.toLocaleString()}</td>
                <td style="text-align:right;font-weight:bold;">Rp ${subtotal_nominal.toLocaleString()}</td>
                <td></td>
            </tr>
        `);
    }
    
    // Add grand total row if available
    if (data.userData?.GRAND_TOTAL && data.userData?.GRAND_TOTAL_NOMINAL) {
        grid.closest('.ui-jqgrid-bdiv').find('table.ui-jqgrid-btable').append(`
            <tr id="grandTotalRow${gridNumber}" class="grand-total-row">
                <td colspan="${colSpan-3}" style="text-align:right;font-weight:bold;">Grand Total:</td>
                <td style="text-align:right;font-weight:bold;">${data.userData.GRAND_TOTAL.toLocaleString()}</td>
                <td style="text-align:right;font-weight:bold;">Rp ${data.userData.GRAND_TOTAL_NOMINAL.toLocaleString()}</td>
                <td></td>
            </tr>
        `);
    }
    
    // Add "no data" message if empty
    if (!data.rows || data.rows.length === 0) {
        grid.find('tbody').append(`
            <tr class="ui-state-hover">
                <td colspan="${colSpan}" style="text-align:center;color:#888;font-style:italic">
                    Tidak ada data
                </td>
            </tr>
        `);
    }
}


// Helper function for thousand separator formatting
function formatNumberWithDots(input) {
    const cursorPos = input.selectionStart;
    const origValue = input.value;
    
    // Remove all formatting
    let rawValue = origValue.replace(/[^\d]/g, '');
    
    // Store raw value in hidden field
    const hiddenField = $(input).next('input[type="hidden"]');
    hiddenField.val(rawValue);
    
    // Only format if there's a value
    if (rawValue.length > 0) {
        // Add thousand separators
        rawValue = parseInt(rawValue, 10).toString();
        const formattedValue = rawValue.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        input.value = formattedValue;
        
        // Adjust cursor position
        const newPos = cursorPos + (formattedValue.length - origValue.length);
        input.setSelectionRange(newPos, newPos);
    } else {
        input.value = '';
    }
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
            // ,
            // "Nominal / Lembar (Valas)": "p_total_lembar3[]"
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

                reloadGrid()
                reloadGrid3()
                reloadGrid4()
                resetForm3()

                // $("#dialog-input").dialog("close");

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
                { name: "NO", label: "NO.", key: true, align: "center", classes: 'word-wrap' },
                { name: "TANGGAL", label: "TANGGAL", align: "left", classes: 'word-wrap', formatter: tglFormatter },
                { name: "NOMOR_OR", label: "NOMOR OR", align: "center", classes: 'word-wrap' },
                { name: "DARI_NAMA", label: "DARI", align: "left", formatter: dariFormatter, classes: 'word-wrap' },
                { name: "TUJUAN_NAMA", label: "KE", align: "left", formatter: keFormatter, classes: 'word-wrap' },
                { name: "PETUGAS_NAMA", label: "PETUGAS", align: "left", formatter: petugasFormatter, classes: 'word-wrap'},
                { name: "TOTAL_LEMBAR", label: "ANGKUTAN", align: "left", formatter: angkutanFormatter, classes: 'word-wrap'},
                { name: "ID", label: "#", align: "center", formatter: actionFormatter, classes: 'word-wrap' }
            ],
            autowidth: false, // Disable autowidth
            shrinkToFit: false, // Disable shrinkToFit
            forceFit: false, // Disable forceFit
            width: '100%', // Set to 100% width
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
                var trip = 0;
                for (var i = 0; i < data.rows.length; i++) {
                    var value = parseFloat(data.rows[i].TOTAL_LEMBAR) || 0;
                    var value_nominal = parseFloat(data.rows[i].TOTAL_NOMINAL) || 0;
                    subtotal += value;
                    subtotal_nominal += value_nominal;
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
                                        <td>${subtotal.toLocaleString()}</td>
                                        <td>Rp. ${subtotal_nominal.toLocaleString()}</td>
                                    </tr>
                                </table>
                            </td>
                            <td></td>
                        </tr>
                    `);   
                }

                // Ambil Grand Total dari server dan buat baris tambahan
                if (data.userData && data.userData.GRAND_TOTAL && data.userData.GRAND_TOTAL_NOMINAL) {

                    grid.parents(".ui-jqgrid-bdiv").find("table.main-table").append(`
                        <tr id="grandTotalRow" role="row" class="ui-widget-content jqgrow ui-row-ltr">
                            <td colspan="6" style="text-align: right; font-weight: bold;">Grand Total:</td>
                            <td style="text-align: right;font-weight: bold;">
                                <table style="width:100%">
                                    <tr>
                                        <td>${data.userData.GRAND_TOTAL_TRIP}</td>
                                        <td>&nbsp;</td>
                                        <td>${data.userData.GRAND_TOTAL.toLocaleString()}</td>
                                        <td>Rp. ${data.userData.GRAND_TOTAL_NOMINAL.toLocaleString()}</td>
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

    return [
            `Petugas: ${rowObject.PETUGAS_NAMA} - ${rowObject.PETUGAS_NIP}`,
            `Pengawal: ${rowObject.PENGAWAL_NAMA} - ${rowObject.PENGAWAL_NIP}`,
            `Driver: ${rowObject.DRIVER_NAMA} - ${rowObject.DRIVER_NIP}`,
            `Kendaraan: ${rowObject.KENDARAAN_NAMA} - ${rowObject.KENDARAAN_NOPOL}`
        ].join(' | ');
        }

        function angkutanFormatter(cellvalue, options, rowObject) {

            return rowObject.DETAIL;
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

    $(".chosen-select").chosen({
        no_results_text: "Data tidak ditemukan",
        width: "100%"
    });

function loadHeaderInfo(p_id) {

    $.ajax({
        url: 'tabel_data_sub_json.php',
        type: 'GET',
        data: { p_id_hdr: p_id, get_header: true },
        dataType: 'json',
        success: function (resp) {

            /* ── 1. Data yang sudah diparse ───────────────────────────── */
            const header = {
                nomor_or : resp?.header?.NOMOR_OR     || '-',
                dari     : resp?.header?.DARI_NAMA    || '-',
                tujuan   : resp?.header?.TUJUAN_NAMA  || '-'
            };

            /* ── 2. Versi 100% mobile (tabel biasa) ───────────────────── */
            $('#or_number_m') .text(header.nomor_or);
            $('#dari_nama_m') .text(header.dari);
            $('#tujuan_nama_m').text(header.tujuan);

            /* ── 3. Versi desktop (jqGrid) ────────────────────────────── */
            const headerData = [
                { label:'Nomor OR',   value: header.nomor_or },
                { label:'Dari Nama',  value: header.dari     },
                { label:'Tujuan Nama',value: header.tujuan   }
            ];

            if ($('#grid5')[0]?.grid) {
                /* grid sudah ada – kosongkan lalu isi lagi */
                $('#grid5').jqGrid('clearGridData');
                headerData.forEach((r,i)=>$('#grid5').jqGrid('addRowData', i+1, r));
            } else {
                /* grid belum ada – inisialisasi */
                $('#grid5').jqGrid({
                    datatype : 'local',
                    data     : headerData,
                    colModel : [
                        { name:'label', width:170, sortable:false,
                          cellattr:()=>'style="font-weight:bold;padding:8px;background:#f5f5f5;"' },
                        { name:'value', sortable:false,
                          cellattr:()=>'style="padding:8px;"' }
                    ],
                    autowidth  : true,
                    shrinkToFit: true,
                    height     : 'auto',
                    viewrecords: false,
                    rownumbers : false,
                    gridview   : true,
                    pgbuttons  : false,
                    caption    : false,
                    pginput    : false,
                    hidegrid   : true,
                    loadComplete: ()=>{
                        /* hilangkan header kolom */
                        $('#gview_grid5 .ui-jqgrid-hdiv').hide();
                        $('#grid5').css({border:'1px solid #ddd', 'margin-bottom':'15px'});
                    }
                });
            }

        },
        error: (xhr,_,err)=>console.error('loadHeaderInfo →', err)
    });
}

</script>

    <!-- Mobile-specific JS enhancements -->
    <script>
    $(document).ready(function() {
        // Enhance touch targets for mobile
        $('select, input, button, a').css({
            'min-height': '44px', // Apple recommends at least 44px for touch targets
            'touch-action': 'manipulation' // Disables double-tap zoom
        });
        
        // Make dialogs more mobile-friendly
        $(window).on('resize', function() {
            $('.ui-dialog').css({
                'width': '90%',
                'left': '5%',
                'max-width': 'none'
            });
        }).trigger('resize');
        
        // Initialize chosen select with mobile considerations
        $(".chosen-select").chosen({
            disable_search_threshold: 10,
            width: '100%',
            allow_single_deselect: true
        });
    });
    
    // Existing functions (tambah, refresh, etc.) remain the same
    </script>