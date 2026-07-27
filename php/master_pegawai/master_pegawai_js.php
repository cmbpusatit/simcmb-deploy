<script>

    function refresh() {
        document.location.href = "master_pegawai_index.php"
    }

    function resetForm() {
        $("#popupForm")[0].reset();
        $("#p_id").val("");
        $("#popupForm .chosen-select").empty().val('').trigger("chosen:updated"); 
        load_vendor()
        load_jabatan()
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

        return true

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
    
    load_jabatan()
    function load_jabatan() {

        let f_jabatan = '<?= $f_jabatan ?>';

        $.ajax({
            url: 'get_data_jabatan.php',
            type: 'POST',
            dataType: 'json',
            data: { f_jabatan: f_jabatan },
            success: function (response) {

                if (!response.status) {
                    showToast("error", response.message);
                }

                var select = $("#f_jabatan")
                select.empty()
                select.html(response.data)
                select.trigger('chosen:updated');

            },
            error: function (xhr, status, error) {
                showToast("error", "Terjadi kesalahan saat mengambil data.");
            }
        });

        $.ajax({
            url: 'get_data_jabatan.php?noall=1',
            type: 'POST',
            dataType: 'json',
            data: { f_jabatan: f_jabatan },
            success: function (response) {

                if (!response.status) {
                    showToast("error", response.message);
                }

                var select = $("#p_jabatan")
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
        $("#dialog-form").dialog("option", "title", "Tambah Master Pegawai");
        $("#dialog-form").data("callback", function () {

            if (cek_form()) {

                let formData = new FormData(document.getElementById("popupForm"));

                $.ajax({
                    url: 'master_pegawai_add.php',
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

    function edit(p_id) {
        resetForm()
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

                let select = $('#p_kode_vendor')
                select.val(response.data.KODE_VENDOR)
                select.trigger('chosen:updated');

                let select1 = $('#p_jabatan')
                select1.val(response.data.JABATAN_ID)
                select1.trigger('chosen:updated');

                $('#p_nama').val(response.data.NAMA)
                $('#p_nip').val(response.data.NIP)
                $('#p_nik').val(response.data.NIK)
                $('#p_no_hp').val(response.data.NO_HP)

                $("#dialog-form").dialog("option", "title", "Edit Master Pegawai");
                $("#dialog-form").data("callback", function () {

                    if (cek_form()) {

                        let formData = new FormData(document.getElementById("popupForm"));

                        $.ajax({
                            url: 'master_pegawai_add.php',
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


                $('#v_kode_vendor').text(response.data.KODE_VENDOR)
                $('#v_jabatan').text(response.data.JABATAN_NAMA)
                $('#v_nama').text(response.data.NAMA)
                $('#v_nip').text(response.data.NIP)
                $('#v_nik').text(response.data.NIK)
                $('#v_no_hp').text(response.data.NO_HP)
                $('#v_created_by').text(response.data.CREATED_BY)
                $('#v_created_at').text(response.data.CREATED_AT)
                $('#v_updated_by').text(response.data.UPDATED_BY)
                $('#v_updated_at').text(response.data.UPDATED_AT)

                $("#dialog-view").dialog("option", "title", "Detail Master Pegawai");
                $("#dialog-view").dialog("open");

            },
            error: function (xhr, status, error) {
                showToast("error", "Terjadi kesalahan saat mengambil data.");
            }
        });
    }

    function hapus(p_id) {
        confirm("Apakah anda yakin ingin menghapus data ini?", function () {
            $.ajax({
                url: 'master_pegawai_hapus.php',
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

        let f_kode_vendor = '<?= $f_kode_vendor ?>'
        let f_jabatan = '<?= $f_jabatan ?>'

        $("#grid").jqGrid({
            url: "tabel_data_json.php",
            postData: { f_kode_vendor: f_kode_vendor, f_jabatan: f_jabatan },
            datatype: "json",
            colModel: [
                { name: "NO", label: "NO.", width: "20%", key: true, align: "center", classes: 'word-wrap' },
                { name: "KODE_VENDOR", label: "KODE VENDOR", align: "center", classes: 'word-wrap' },
                { name: "JABATAN_NAMA", label: "JABATAN", align: "center", classes: 'word-wrap' },
                { name: "NAMA", label: "NAMA", align: "center", classes: 'word-wrap' },
                { name: "NIP", label: "NIP", align: "center", classes: 'word-wrap' },
                { name: "NIK", label: "NIK", align: "center", classes: 'word-wrap' },
                { name: "NO_HP", label: "NO. HP", align: "center", classes: 'word-wrap' },
                { name: "PASSWORD", label: "PASSWORD", align: "center", formatter: userFormatter, classes: 'word-wrap' },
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


        function userFormatter(cellvalue, options, rowObject) {
            let password = rowObject.PASSWORD ?? '';
            return `${password}`;
        }
        
        function actionFormatter(cellvalue, options, rowObject) {
            let id = rowObject.ID;
            return `<a href="javascript:void(0)" onClick="generate_pass(${id})"><img src="../images/ico/refresh.png" border="0" onMouseOver="showhint('Generate Password Mobile !', this, event, '80px')" /></a>&nbsp;<a href="javascript:view(${id})"><img src="../images/ico/lihat.png" border="0" onMouseOver="showhint('Detail Data !', this, event, '80px')" /></a>&nbsp;<a href="javascript:edit(${id})"><img src="../images/ico/ubah.png" border="0" onMouseOver="showhint('Edit Data !', this, event, '80px')" /></a>&nbsp;<a href="javascript:void(0)" onClick="hapus(${id})"><img src="../images/ico/hapus.png" border="0" onMouseOver="showhint('Hapus Data !', this, event, '80px')" /></a>`;
        }

    });

    function generate_pass(id) {

        confirm("Apakah anda yakin \"Generate Password Mobile\" data ini?", function () {
            $.ajax({
                url: 'generate_pass.php',
                type: 'POST',
                dataType: 'json',
                data: { p_id: id },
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

    //reload grid
    function reloadGrid() {
        $("#grid").jqGrid('setGridParam', {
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
            resizable: false,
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
            height: 300,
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
            width: 400,
            buttons: {
                "Tutup": function () {
                    $(this).dialog("close");
                }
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