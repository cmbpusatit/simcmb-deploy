const DdFields = (function() {
    // Configuration for different field types
    const fieldConfigs = {
        jenis: {
            url: '/erp/php/trip_cit/mobile/php/get_jenis_options.php',
            placeholder: "Pilih atau ketik jenis trip",
            minimumInputLength: 0,
            idField: 'id_jenis',
            textField: 'jenis_nama'
        },
        kode_vendor: {
            url: '/erp/php/trip_cit/mobile/php/get_vendor_options.php',
            placeholder: "Pilih atau ketik kode vendor",
            minimumInputLength: 0,
            idField: 'kode_vendor',
            textField: 'nama_vendor'
        },
        nasabah: {
            url: '/erp/php/trip_cit/mobile/php/get_nasabah_options.php',
            placeholder: "Pilih atau ketik nasabah",
            minimumInputLength: 0,
            idField: 'id_nasabah',
            textField: 'nama_nasabah'
        },
        tujuan: {
            url: '/erp/php/trip_cit/mobile/php/get_nasabah_options.php',
            placeholder: "Pilih atau ketik tujuan",
            minimumInputLength: 0,
            idField: 'id_nasabah',
            textField: 'nama_nasabah'
        },
        petugas: {
            url: '/erp/php/trip_cit/mobile/php/get_petugas_options.php',
            placeholder: "Pilih atau ketik petugas",
            minimumInputLength: 0,
            idField: 'id_petugas',
            textField: 'nama_petugas'
        },
        driver: {
            url: '/erp/php/trip_cit/mobile/php/get_petugas_options.php',
            placeholder: "Pilih atau ketik driver",
            minimumInputLength: 0,
            idField: 'id_petugas',
            textField: 'nama_petugas'
        }
    };

    function init(selector, fieldType, initialValue = '', initialText = '') {
        console.log(`Initializing ${selector} (${fieldType}) with:`, {
            initialValue: initialValue,
            initialText: initialText
        });

        // Get base config for this field type
        const baseConfig = fieldConfigs[fieldType] || {};
        
        // Special handling for ditagihkan_ke
        if (fieldType === 'ditagihkan_ke') {
            return $(selector).select2({
                theme: 'bootstrap-5',
                placeholder: "Pilih ditagihkan ke",
                dropdownParent: $(selector).closest('.modal-content') || $(document.body),
                width: '100%',
                allowClear: true,
                disabled: true,
                minimumInputLength: 0
            });
        }
        
        // Default configuration for other fields
        const defaults = {
            theme: 'bootstrap-5',
            placeholder: baseConfig.placeholder,
            dropdownParent: $(selector).closest('.modal-content') || $(document.body),
            width: '100%',
            allowClear: true,
            ajax: {
                url: baseConfig.url,
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    return {
                        search: params.term,
                        mobile: window.innerWidth < 768,
                        get_text_for_value: initialValue
                    };
                },
                processResults: function(response) {
                    // Check if response is valid
                    if (!response) {
                        console.error('Empty response from server');
                        return { results: [] };
                    }

                    // Handle different response formats
                    let dataArray = [];
                    
                    if (response.status === false) {
                        console.error('Server returned error:', response.message);
                        return { results: [] };
                    }
                    
                    if (Array.isArray(response.data)) {
                        dataArray = response.data;
                    } else if (response.data && Array.isArray(response.data.data)) {
                        dataArray = response.data.data;
                    } else if (typeof response.data === 'string') {
                        // Handle HTML string response
                        try {
                            const tempDiv = document.createElement('div');
                            tempDiv.innerHTML = response.data;
                            dataArray = Array.from(tempDiv.querySelectorAll('option'))
                                .filter(opt => opt.value)
                                .map(opt => ({
                                    id: opt.value,
                                    text: opt.textContent
                                }));
                        } catch (e) {
                            console.error('Error parsing HTML options:', e);
                            return { results: [] };
                        }
                    } else {
                        console.error('Unexpected response format:', response);
                        return { results: [] };
                    }

                    // Special handling for jenis field to show jenis_nama as text
                    if (fieldType === 'jenis') {
                        return {
                            results: dataArray.map(item => ({
                                id: item.id_jenis || item.id || item.value,
                                text: item.jenis_nama || item.text || item.label || item.nama || item.kode || ''
                            }))
                        };
                    }

                    // Default handling for other fields
                    return {
                        results: dataArray.map(item => ({
                            id: item[baseConfig.idField] || item.id || item.value,
                            text: item[baseConfig.textField] || item.text || item.label || item.nama || item.kode || ''
                        }))
                    };
                },
                cache: true
            },
            minimumInputLength: baseConfig.minimumInputLength
        };

        // Destroy existing instance if any
        if ($(selector).hasClass('select2-hidden-accessible')) {
            $(selector).select2('destroy');
        }

        // Initialize Select2
        const select2Instance = $(selector).select2(defaults)
            .on('select2:open', function() {
                setTimeout(function() {
                    document.querySelector('.select2-search__field').focus();
                }, 0);
            });

        // If initial value is provided, set it
        if (initialValue) {
            if (initialText) {
                // If we have both value and text, just create the option
                const $option = $('<option selected>')
                    .val(initialValue)
                    .text(initialText);
                $(selector).empty().append($option).trigger('change');
            } else {
                // Fetch the text for the value from server
                $.ajax({
                    url: baseConfig.url,
                    data: {
                        get_text_for_value: initialValue,
                        field_type: fieldType
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response && response.data) {
                            let text = '';
                            
                            if (typeof response.data === 'string') {
                                const tempDiv = document.createElement('div');
                                tempDiv.innerHTML = response.data;
                                const option = tempDiv.querySelector(`option[value="${initialValue}"]`);
                                if (option) text = option.textContent;
                            } 
                            else if (Array.isArray(response.data)) {
                                const item = response.data.find(i => 
                                    (i[baseConfig.idField] || i.id || i.value) === initialValue
                                );
                                if (item) {
                                    if (fieldType === 'jenis') {
                                        text = item.jenis_nama || item.text || item.label || item.nama || item.kode || '';
                                    } else {
                                        text = item[baseConfig.textField] || item.text || item.label || item.nama || item.kode || '';
                                    }
                                }
                            }
                            
                            if (text) {
                                $(selector).empty().append(
                                    $('<option selected>')
                                        .val(initialValue)
                                        .text(text)
                                ).trigger('change');
                            }
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error fetching text for value:', error);
                    }
                });
            }
        }

        return select2Instance;
    }

    return {
        init: init,
        destroy: function(selector) {
            if ($(selector).hasClass('select2-hidden-accessible')) {
                $(selector).select2('destroy');
            }
        }
    };
})();