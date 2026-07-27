$(document).ready(function() {
    console.log('Initializing tambahTrip.js');
    
    // Base URL for API endpoints
    const BASE_API_URL = '/erp/php/trip_cit/mobile/php/';
    
    // Get saved filters from localStorage
    const savedFilters = JSON.parse(localStorage.getItem('tripFilters')) || {};
    
    // Get filter values from URL parameters or saved filters
    const urlParams = new URLSearchParams(window.location.search);
    const jenisFilter = urlParams.get('f_jenis') || savedFilters.jenis || '';
    const vendorFilter = urlParams.get('f_kode_vendor') || savedFilters.vendor || '';
    
    let jenisText = '';
    let vendorText = '';

    // Initialize all dropdown fields with potential filter values
    DdFields.init('#p_jenis', 'jenis', jenisFilter, jenisText);
    DdFields.init('#p_kode_vendor', 'kode_vendor', vendorFilter, vendorText);
    DdFields.init('#p_nasabah', 'nasabah');
    DdFields.init('#p_tujuan', 'tujuan');
    DdFields.init('#p_petugas', 'petugas');
    DdFields.init('#p_driver', 'driver');
    
    // Date field implementation with locked month/year
    const dateInput = $('#p_tanggal');
    const dateContainer = dateInput.parent();
    
    function updateLockedDate() {
        const now = new Date();
        const currentYear = now.getFullYear();
        const currentMonth = now.getMonth();
        const currentDay = now.getDate();
        
        const formattedDate = `${currentYear}-${String(currentMonth + 1).padStart(2, '0')}-${String(currentDay).padStart(2, '0')}`;
        dateInput.val(formattedDate);
        
        const daysInMonth = new Date(currentYear, currentMonth + 1, 0).getDate();
        dateInput.attr('min', `${currentYear}-${String(currentMonth + 1).padStart(2, '0')}-01`);
        dateInput.attr('max', `${currentYear}-${String(currentMonth + 1).padStart(2, '0')}-${daysInMonth}`);
    }

    updateLockedDate();
    
    dateInput.on('input change', function() {
        const selectedDate = new Date(this.value);
        const now = new Date();
        
        if (selectedDate.getMonth() !== now.getMonth() || 
            selectedDate.getFullYear() !== now.getFullYear()) {
            updateLockedDate();
        }
    });

    setInterval(updateLockedDate, 3600000);
    
    // Initialize ditagihkan_ke separately
    const $ditagihkanSelect = $('#p_ditagihkan_ke').select2({
        theme: 'bootstrap-5',
        placeholder: "Pilih ditagihkan ke",
        dropdownParent: $('#p_ditagihkan_ke').closest('.modal-content') || $(document.body),
        width: '100%',
        allowClear: true,
        disabled: true
    });
    
    // Handle modal events
    $('#modalTambahData').on('hidden.bs.modal', function() {
        // Clear localStorage and refresh without parameters
        localStorage.removeItem('tripFilters');
        window.location.href = 'https://drc.simcmbonline.com/erp/php/trip_cit/mobile/trip_cit_mobile.php';
    });
    
    // Handle form submission
    $('#formTambahData').on('submit', function(e) {
        e.preventDefault();
        submitTripForm();
    });
    
    // When nasabah or tujuan changes, update ditagihkan_ke options
    $('#p_nasabah, #p_tujuan').on('change', function() {
        updateDitagihkanOptions();
    });
    
    function updateDitagihkanOptions() {
        const nasabahVal = $('#p_nasabah').val();
        const tujuanVal = $('#p_tujuan').val();
        const $ditagihkanSelect = $('#p_ditagihkan_ke');
        
        $ditagihkanSelect.empty().trigger('change');
        
        if (nasabahVal && tujuanVal) {
            try {
                const nasabahParts = nasabahVal.split('#*#');
                const tujuanParts = tujuanVal.split('#*#');
                
                if (nasabahParts.length >= 6 && tujuanParts.length >= 6) {
                    const options = [
                        {
                            id: nasabahVal,
                            text: `${nasabahParts[4]} - ${nasabahParts[5]}`
                        },
                        {
                            id: tujuanVal,
                            text: `${tujuanParts[4]} - ${tujuanParts[5]}`
                        }
                    ];
                    
                    if ($ditagihkanSelect.hasClass('select2-hidden-accessible')) {
                        $ditagihkanSelect.select2('destroy');
                    }
                    
                    options.forEach(option => {
                        $ditagihkanSelect.append(new Option(option.text, option.id, false, false));
                    });
                    
                    $ditagihkanSelect.select2({
                        theme: 'bootstrap-5',
                        placeholder: "Pilih ditagihkan ke",
                        dropdownParent: $ditagihkanSelect.closest('.modal-content') || $(document.body),
                        width: '100%',
                        allowClear: true
                    }).prop('disabled', false).trigger('change');
                } else {
                    $ditagihkanSelect.prop('disabled', true).trigger('change');
                }
            } catch (e) {
                console.error('Error updating ditagihkan options:', e);
                $ditagihkanSelect.prop('disabled', true).trigger('change');
            }
        } else {
            $ditagihkanSelect.prop('disabled', true).trigger('change');
        }
    }
    
function submitTripForm() {
    // Show loading state
    const submitBtn = $('#modalTambahData').find('button[onclick="tambahTrip()"]');
    submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i> Menyimpan...');
    
    // Validate all required fields first
    let isValid = true;
    $('#formTambahData [required]').each(function() {
        if (!$(this).val()) {
            $(this).addClass('is-invalid');
            isValid = false;
        } else {
            $(this).removeClass('is-invalid');
        }
    });
    
    if (!isValid) {
        alert('Harap isi semua field yang wajib diisi');
        submitBtn.prop('disabled', false).html('<i class="fas fa-save me-1"></i> Simpan');
        return;
    }

    // Create FormData object to properly handle form submission
    const formData = new FormData(document.getElementById('formTambahData'));
    
    // Convert FormData to object for logging
    const formDataObj = {};
    formData.forEach((value, key) => {
        formDataObj[key] = value;
    });
    
    console.group('Form Submission Data');
    console.log('Raw FormData:', formDataObj);
    console.log('Decoded Values:', {
        nasabah: formDataObj.p_nasabah ? formDataObj.p_nasabah.split('#*#') : null,
        tujuan: formDataObj.p_tujuan ? formDataObj.p_tujuan.split('#*#') : null,
        petugas: formDataObj.p_petugas ? formDataObj.p_petugas.split('#*#') : null,
        driver: formDataObj.p_driver ? formDataObj.p_driver.split('#*#') : null
    });
    console.groupEnd();
    
    const apiUrl = BASE_API_URL + 'save_trip.php';
    
    $.ajax({
        url: apiUrl,
        method: 'POST',
        data: formData,
        processData: false,  // Important for FormData
        contentType: false,  // Important for FormData
        dataType: 'json',
        success: function(response) {
            if (response && response.status) {
                alert('Trip berhasil ditambahkan');
                $('#modalTambahData').modal('hide');
                localStorage.removeItem('tripFilters');
                window.location.href = 'https://drc.simcmbonline.com/erp/php/trip_cit/mobile/trip_cit_mobile.php';
            } else {
                const errorMsg = response && response.message ? response.message : 'Gagal menambahkan trip tanpa pesan error';
                alert('Gagal: ' + errorMsg);
            }
        },
        error: function(xhr, status, error) {
            let errorMsg = 'Terjadi kesalahan saat mengirim data';
            if (xhr.responseText) {
                try {
                    const errResponse = JSON.parse(xhr.responseText);
                    errorMsg = errResponse.message || errorMsg;
                } catch (e) {
                    errorMsg = xhr.responseText;
                }
            }
            alert(errorMsg);
            console.error('Error details:', status, error, xhr);
        },
        complete: function() {
            submitBtn.prop('disabled', false).html('<i class="fas fa-save me-1"></i> Simpan');
        }
    });
}
    
    // Define the tambahTrip function that's called from the button
    window.tambahTrip = function() {
        submitTripForm();
    };
});