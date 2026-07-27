<script>

    function getDateTimeYmdhis() {
        let now = new Date();

        let year    = now.getFullYear();
        let month   = String(now.getMonth() + 1).padStart(2, '0'); // 01-12
        let day     = String(now.getDate()).padStart(2, '0'); // 01-31
        let hours   = String(now.getHours()).padStart(2, '0'); // 00-23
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
        document.location.href = "master_nasabah_index.php"
    }

    function resetForm() {
        $("#popupForm")[0].reset();
        $("#p_id").val("");
        $("#popupForm .chosen-select").val('').trigger("chosen:updated"); 
        $("#existing_file_info").hide();
        $("#existing_spk_file").val("");
        load_jenis()
        load_vendor()
    }
   
    function resetUpload() {
        $("#popupUpload")[0].reset();
    }

    function resetForm3() {
        $("#popupForm3")[0].reset();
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
        
        // Validasi file upload jika ada
        var fileInput = document.getElementById('p_spk_file');
        if (fileInput && fileInput.files.length > 0) {
            var file = fileInput.files[0];
            var maxSize = 10 * 1024 * 1024; // 10MB
            var allowedTypes = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png'];
            var fileExt = file.name.split('.').pop().toLowerCase();
            
            if (file.size > maxSize) {
                showToast("error", "Ukuran file terlalu besar. Maksimal 10MB.");
                return false;
            }
            
            if (!allowedTypes.includes(fileExt)) {
                showToast("error", "Tipe file tidak diizinkan. Gunakan: " + allowedTypes.join(', '));
                return false;
            }
        }

        return true;
    }
    
    function cek_form_upload() {
        let p_hdr = $('#p_upload_header').val();
        let p_dtl = $('#p_upload_detail').val();

        if ((p_hdr.length > 0 && p_dtl.length > 0) || (p_hdr.length === 0 && p_dtl.length === 0)) {
            showToast("info", "Mohon isi salah satu field \"Upload Nasabah Header\" atau \"Upload Nasabah Detail\" !");
            return false;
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

    function tambah() {
        resetForm()
        $("#dialog-form").dialog("option", "title", "Tambah Master Nasabah");
        $("#dialog-form").data("callback", function () {

            if (cek_form()) {

                let formData = new FormData(document.getElementById("popupForm"));

                $.ajax({
                    url: 'master_nasabah_add.php',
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

                        $("#dialog-form").dialog("close");

                    },
                    error: function (xhr, status, error) {
                        showToast("error", "Terjadi kesalahan saat tambah data.");
                    }
                });
            }

        }).dialog("open");
    }
    
    function upload() {
        resetUpload()
        $("#dialog-upload").dialog("option", "title", "Upload Master Nasabah");
        $("#dialog-upload").data("callback", function () {

            if (cek_form_upload()) {

                let formData = new FormData(document.getElementById("popupUpload"));

                $.ajax({
                    url: 'master_nasabah_upload.php',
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

                        $("#dialog-upload").dialog("close");

                    },
                    error: function (xhr, status, error) {
                        showToast("error", "Terjadi kesalahan saat upload data.");
                    }
                });
            }

        }).dialog("open");
    }

    function edit(p_id) {
        resetForm()
        $("#p_jenis").chosen();
        $("#p_kode_vendor").chosen();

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

                $('#p_id').val(response.data.ID)

                var select1 = $('#p_jenis')
                select1.val(response.data.ID_JENIS)
                select1.trigger('chosen:updated');

                var select2 = $('#p_kode_vendor')
                var vendorCodes = response.data.KODE_VENDOR ? response.data.KODE_VENDOR.split(',') : [];
                select2.val(vendorCodes)
                select2.trigger('chosen:updated');

                $('#p_nama').val(response.data.NAMA)
                $('#p_lokasi').val(response.data.LOKASI)
                $('#p_spk_no').val(response.data.SPK_NO)
                
                // Handle existing SPK file
                if(response.data.SPK_FILE && response.data.SPK_FILE.trim() !== '') {
                    $('#existing_spk_file').val(response.data.SPK_FILE)
                    $('#current_file_name').text(response.data.SPK_FILE)
                    $('#current_file_link').attr('href', `../../upload/${response.data.SPK_FILE}?t=${getDateTimeYmdhis()}`)
                    $('#existing_file_info').show()
                } else {
                    $('#existing_spk_file').val('')
                    $('#existing_file_info').hide()
                }
                
                $('#p_berlaku_mulai').val(response.data.BERLAKU_MULAI)
                $('#p_berlaku_sampai').val(response.data.BERLAKU_SAMPAI)
                $('#p_premi_cit').val(response.data.PREMI_CIT)
                $('#p_premi_cis').val(response.data.PREMI_CIS)
                $('#p_fee_ol').val(response.data.FEE_OL)
                $('#p_fee_invoice').val(response.data.FEE_INVOICE)
                $('#p_jasa_simpan').val(response.data.JASA_SIMPAN)
                $('#p_harga_jasa_simpan').val(response.data.HARGA_JASA_SIMPAN)
                $('#p_harga_fix').val(response.data.HARGA_FIX)
                $('#p_keterangan').val(response.data.KETERANGAN)   
                
                // var select3 = $('#p_valas')
                // select3.val(response.data.VALAS)
                // select3.trigger('chosen:updated');



                $("#dialog-form").dialog("option", "title", "Edit Master Nasabah");
                $("#dialog-form").data("callback", function () {

                    if (cek_form()) {

                        let formData = new FormData(document.getElementById("popupForm"));

                        $.ajax({
                            url: 'master_nasabah_add.php',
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

                $('#v_jenis').text(response.data.NAMA_JENIS)
                $('#v_kode_vendor').text(response.data.KODE_VENDOR)
                $('#v_nama').text(response.data.NAMA)
                $('#v_lokasi').text(response.data.LOKASI)
                $('#v_spk_no').text(response.data.SPK_NO)

                if(response.data.SPK_FILE){
                    $('#v_spk_file').html(`<a href="../../upload/${response.data.SPK_FILE}?t=${getDateTimeYmdhis()}" target="_blank">Lihat File</a>`)
                }else{
                    $('#v_spk_file').text(`Tidak ada file`)
                }

                $('#v_berlaku_mulai').text(formatTglIndo(response.data.BERLAKU_MULAI))
                $('#v_berlaku_sampai').text(formatTglIndo(response.data.BERLAKU_SAMPAI))
                $('#v_premi_cit').text(response.data.PREMI_CIT)
                $('#v_premi_cis').text(response.data.PREMI_CIS)
                $('#v_fee_ol').text(response.data.FEE_OL_RP)
                $('#v_fee_invoice').text(response.data.FEE_INVOICE_RP)
                $('#v_jasa_simpan').text(response.data.JASA_SIMPAN)
                $('#v_harga_jasa_simpan').text(response.data.HARGA_JASA_SIMPAN_RP)
                $('#v_harga_fix').text(response.data.HARGA_FIX_RP)
                $('#v_keterangan').text(response.data.KETERANGAN)
                // $('#v_valas').text(response.data.VALAS_NAMA)

                $('#v_created_by').text(response.data.CREATED_BY)
                $('#v_created_at').text(response.data.CREATED_AT)
                $('#v_updated_by').text(response.data.UPDATED_BY)
                $('#v_updated_at').text(response.data.UPDATED_AT)

                if ($("#grid2")[0].grid) {
                    $("#grid2").jqGrid("GridUnload");
                }

                $("#grid2").jqGrid({
                    url: "tabel_data_sub_json.php",
                    postData: { p_id_hdr: p_id},
                    datatype: "json",
                    colModel: [
                        { name: "NO", label: "NO.", key: true, align: "center", classes: 'word-wrap' },
                        { name: "NAMA", label: "NAMA", align: "center", classes: 'word-wrap' },
                        { name: "LOKASI", label: "LOKASI", align: "center", classes: 'word-wrap' },
                        { name: "ID", label: "#", align: "center", formatter: actionFormatter, classes: 'word-wrap' }
                    ],
                    viewrecords: true,
                    rowNum: 10,
                    pager: "#pager2",
                    rowList: [10, 50, 100, 1000],
                    autowidth: true,
                    sortname: "ID",
                    sortorder: "DESC",
                    emptyrecords: "",
                    loadComplete: function (data) {
                        let grid = $("#grid2");
                        let colSpan = grid.getGridParam("colModel").length;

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
                    // let id = rowObject.ID;
                    // return `<a href="javascript:void(0)" onClick="hapus(${id})"><img src="../images/ico/hapus.png" border="0" onMouseOver="showhint('Hapus Data !', this, event, '80px')" /></a>`;

                    return ``;
                }

                $("#dialog-view").dialog("option", "title", "Detail Master Nasabah");
                $("#dialog-view").dialog("open");

            },
            error: function (xhr, status, error) {
                showToast("error", "Terjadi kesalahan saat mengambil data.");
            }
        });
    }
    
    function input_detail(p_id) {

        $('#p_id3').val(p_id)

        if ($("#grid3")[0].grid) {
            $("#grid3").jqGrid("GridUnload");
        }

        $("#grid3").jqGrid({
            url: "tabel_data_sub_json.php",
            postData: { p_id_hdr: p_id},
            datatype: "json",
            colModel: [
                { name: "NO", label: "NO.", key: true, align: "center", classes: 'word-wrap' },
                { name: "NAMA", label: "NAMA", align: "left", classes: 'word-wrap' },
                { name: "LOKASI", label: "LOKASI", align: "left", classes: 'word-wrap' },
                { name: "FEE_INVOICE", label: "FEE INVOICE (Rp.)", align: "right", classes: 'word-wrap' },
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
            loadComplete: function (data) {
                let grid = $("#grid3");
                let colSpan = grid.getGridParam("colModel").length;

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


        //pencarian
        $("#searchBox3").on("keyup", function () {
            let searchText = $(this).val().toLowerCase();
            let grid = $("#grid3");

            grid.jqGrid("setGridParam", {
                postData: { searchText: searchText },
                page: 1
            }).trigger("reloadGrid");

        });

        function actionFormatter(cellvalue, options, rowObject) {
            let id = rowObject.ID;
            return `<a href="javascript:void(0)" onClick="hapus_detail(${id})"><img src="../images/ico/hapus.png" border="0" onMouseOver="showhint('Hapus Data !', this, event, '80px')" /></a>`;
        }

        $("#dialog-input").dialog("option", "title", "Input Sub Nasabah");
        $("#dialog-input").dialog("open");
    }

    function submit_detail(){

        var form = document.popupForm3;

        // Menelusuri semua elemen input dalam form yang memiliki atribut required
        for (var i = 0; i < form.elements.length; i++) {
            var el = form.elements[i];

            // Lewati elemen dengan ID 'p_id3' dan elemen yang tidak memiliki atribut 'required'
            if (el.id === "p_id3" || !el.hasAttribute('required')) continue;

            // Ambil nilai elemen
            var value = el.value.trim();

            // Validasi: jika elemen kosong
            if (value.length == 0) {
                showToast("info", el.id.replace('p_', '').replace('_', ' ') + " tidak boleh kosong..");
                el.focus();
                return false;
            }
        }

        let formData = new FormData(document.getElementById("popupForm3"));

        $.ajax({
            url: 'master_nasabah_add_detail.php',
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
                url: 'master_nasabah_hapus_detail.php',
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
                url: 'master_nasabah_hapus.php',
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

        let f_jenis = '<?= $f_jenis ?>'
        let f_kode_vendor = '<?= $f_kode_vendor ?>'

        $("#grid").jqGrid({
            url: "tabel_data_json.php",
            postData: { f_jenis: f_jenis, f_kode_vendor: f_kode_vendor },
            datatype: "json",
            colModel: [
                { name: "NO", label: "NO.", width: '40%', key: true, align: "center", classes: 'word-wrap' },
                { name: "NAMA_JENIS", label: "JENIS", align: "center", classes: 'word-wrap' },
                { name: "KODE_VENDOR", label: "KODE VENDOR", align: "center", classes: 'word-wrap' },
                { name: "NAMA", label: "NAMA", align: "left", classes: 'word-wrap' },
                { name: "LOKASI", label: "LOKASI", align: "left", classes: 'word-wrap' },
                { name: "SPK_NO", label: "NO. SPK", align: "left", formatter: spkFormatter, classes: 'word-wrap' },
                { name: "BERLAKU_SAMPAI", label: "BERLAKU", align: "left", formatter: berlakuFormatter, classes: 'word-wrap' },
                { name: "PREMI_CIT", label: "PREMI (%)", align: "center", formatter: premiFormatter, classes: 'word-wrap' },
                { name: "JASA_SIMPAN", label: "JASA SIMPAN", align: "center", classes: 'word-wrap' },
                { name: "HARGA_JASA_SIMPAN_RP", label: "HARGA JASA SIMPAN", align: "center", classes: 'word-wrap' },
                { name: "HARGA_FIX_RP", label: "HARGA FIX", align: "center", classes: 'word-wrap' },
                { name: "FEE_OL_RP", label: "FEE OVER LIMIT", align: "center", classes: 'word-wrap' },
                { name: "FEE_INVOICE_RP", label: "FEE INVOICE", align: "center", classes: 'word-wrap' },
                { name: "KETERANGAN", label: "KET.", align: "left", classes: 'word-wrap' },
                { name: "SUB", label: "SUB NASABAH", align: "center", formatter: subFormatter, classes: 'word-wrap' },
                { name: "ID", label: "#", align: "center", formatter: actionFormatter, classes: 'word-wrap' }
            ],
            viewrecords: true,
            rowNum: 10,
            pager: "#pager",
            rowList: [10, 50, 100, 1000],
            autowidth: true,
            sortname: "ID",
            sortorder: "DESC",
            emptyrecords: "",
            loadComplete: function (data) {
                let grid = $("#grid");
                let colSpan = grid.getGridParam("colModel").length;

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


        function spkFormatter(cellvalue, options, rowObject) {
            let no = rowObject.SPK_NO;
            let file = rowObject.SPK_FILE;

            var ret;

            if (file) {
                ret = `<a href="../../upload/${file}?t=${getDateTimeYmdhis()}" target="_blank">${no}</a>`
            } else {
                ret = `<p>${no}</p>`
            }

            return ret;
        }

        function berlakuFormatter(cellvalue, options, rowObject) {
            let mulai = rowObject.BERLAKU_MULAI;
            let sampai = rowObject.BERLAKU_SAMPAI;
            return `<p>${formatTglIndo(mulai)} s/d ${formatTglIndo(sampai)}</p>`;
        }

        function premiFormatter(cellvalue, options, rowObject) {
            let cit = rowObject.PREMI_CIT;
            let cis = rowObject.PREMI_CIS;

            return `<p>CIT : ${cit}<br>CIS : ${cis}</p>`;
        }

        function subFormatter(cellvalue, options, rowObject) {
            let id = rowObject.ID;
            let sub = rowObject.SUB;
            return `<a href="javascript:input_detail(${id})">${sub}</a>`;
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
            height: "400",
            modal: true,
            width: "auto",
            buttons: {
                "Submit": function () {
                    if (typeof $(this).data("callback") === "function") {
                        $(this).data("callback")(); // Jalankan aksi dinamis
                    }
                },
                "Tutup": function () {
                    $(this).dialog("close");
                }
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
            height: "auto",
            modal: true,
            width: "auto",
            buttons: {
                "Tutup": function () {
                    $(this).dialog("close");
                }
            }
        });
        
        //dialog upload
        $("#dialog-upload").dialog({
            autoOpen: false,
            height: "auto",
            modal: true,
            width: "800",
            buttons: {
                "Submit": function () {
                    if (typeof $(this).data("callback") === "function") {
                        $(this).data("callback")(); // Jalankan aksi dinamis
                    }
                },
                "Tutup": function () {
                    $(this).dialog("close");
                }
            }
        });

        $("#popupUpload input").keypress(function (event) {
            if (event.which === 13) {  // 13 = Enter key
                event.preventDefault(); // Mencegah submit form default
                $(".ui-dialog-buttonpane button:contains('Submit')").click(); // Klik tombol "Submit"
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

</script>