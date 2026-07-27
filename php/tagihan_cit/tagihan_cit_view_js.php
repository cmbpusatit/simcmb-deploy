<script>

    function refresh() {
        document.location.href = "tagihan_cit_view.php"
    }

    function resetForm() {
        $("#popupForm")[0].reset();
        $("#p_id").val("");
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

    function cetak_zip(p_id) {
        var url = "cetak_zip.php?p_id=" + encodeURIComponent(p_id);
        window.open(url, '_blank');
    }


    function edit(p_id, p_periode) {
        resetForm()
        $.ajax({
            url: 'get_data_by_id.php',
            type: 'POST',
            dataType: 'json',
            data: { p_id: p_id, p_periode: p_periode },
            success: function (response) {

                if (!response.status) {
                    showToast("error", response.message);
                    return false
                }

                $('#p_id').val(response.data.ID)
                $('#p_periode').val(response.data.PERIODE)

                let surat_kepada = `${response.data.NAMA}\n${response.data.LOKASI}`
                $('#p_surat_kepada').text(surat_kepada)

                $("#dialog-form").dialog("option", "title", "Cetak Pengantar Tagihan");
                $("#dialog-form").data("callback", function () {

                    if (cek_form()) {

                        let formData = new FormData(document.getElementById("popupForm"));

                        $.ajax({
                            url: 'tagihan_cit_add.php',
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

    function view(p_id, p_periode) {
        $.ajax({
            url: 'get_data_by_id.php',
            type: 'POST',
            dataType: 'json',
            data: { p_id: p_id, p_periode: p_periode },
            success: function (response) {

                if (!response.status) {
                    showToast("error", response.message);
                    return false
                }

                // $('#v_nomor_surat').text(response.data.NO_SURAT)
                // $('#v_up_nama').text(response.data.UP_NAMA)

                if ($("#grid2")[0].grid) {
                    $("#grid2").jqGrid("GridUnload");
                }

                $("#grid2").jqGrid({
                    url: "tabel_data_sub_view_json.php",
                    postData: { p_id_hdr: p_id, p_periode: p_periode },
                    datatype: "json",
                    colModel: [
                        { name: "NO", label: "NO.", key: true, align: "center", classes: 'word-wrap', width : '25%' },
                        { name: "TANGGAL", label: "TANGGAL", align: "center", classes: 'word-wrap' },
                        { name: "NOMOR_OR", label: "NOMOR OR", align: "center", classes: 'word-wrap', width : '80%' },
                        { name: "NASABAH_NAMA", label: "DARI", align: "center", classes: 'word-wrap' },
                        { name: "TUJUAN_NAMA", label: "KE", align: "center", classes: 'word-wrap' },
                        { name: "TOTAL_NOMINAL_RP", label: "PICKUP RUPIAH", align: "right", classes: 'word-wrap' },
                        { name: "TOTAL_NOMINAL_ASING", label: "PICKUP UANG ASING", align: "right", classes: 'word-wrap' },
                        { name: "TOTAL_PICKUP", label: "TOTAL PICKUP", align: "right", classes: 'word-wrap' },
                        { name: "TOTAL_PREMI_CIT", label: "PREMI CIT", align: "right", classes: 'word-wrap' },
                        { name: "TOTAL_INVOICE", label: "FEE INVOICE", align: "right", classes: 'word-wrap' },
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

                        $("#subTotalRow2").remove();
                        $("#grandTotalRow2").remove();

                        // Hitung subtotal per halaman
                        var subtotal_rp = 0;
                        var subtotal_valas = 0;
                        var subtotal_premi_cit = 0;
                        var subtotal_pickup = 0;
                        var subtotal_invoice = 0;
                        for (var i = 0; i < data.rows.length; i++) {
                            subtotal_rp += parseFloat(data.rows[i].TOTAL_NOMINAL_RP1) || 0;
                            subtotal_valas += parseFloat(data.rows[i].TOTAL_NOMINAL_ASING1) || 0;
                            subtotal_premi_cit += parseFloat(data.rows[i].TOTAL_PREMI_CIT1) || 0;
                            subtotal_pickup += parseFloat(data.rows[i].TOTAL_PICKUP1) || 0;
                            subtotal_invoice += parseFloat(data.rows[i].TOTAL_INVOICE1) || 0;
                        }


                        // Tampilkan subtotal di footer

                        if(subtotal_rp > 0 || subtotal_valas > 0 || subtotal_premi_cit > 0 || subtotal_pickup > 0 || subtotal_invoice > 0){

                            grid.parents(".ui-jqgrid-bdiv").find("table.main-table2").append(`
                                <tr id="subTotalRow2" role="row" class="ui-widget-content jqgrow ui-row-ltr">
                                    <td colspan="5" style="text-align: right; font-weight: bold;">Sub Total:</td>
                                    <td style="text-align: right;font-weight: bold;">${subtotal_rp.toLocaleString()}</td>
                                    <td style="text-align: right;font-weight: bold;">Rp. ${subtotal_valas.toLocaleString()}</td>
                                    <td style="text-align: right;font-weight: bold;">Rp. ${subtotal_pickup.toLocaleString()}</td>
                                    <td style="text-align: right;font-weight: bold;">Rp. ${subtotal_premi_cit.toLocaleString()}</td>
                                    <td style="text-align: right;font-weight: bold;">Rp. ${subtotal_invoice.toLocaleString()}</td>
                                    <td></td>
                                </tr>
                            `);

                        }

                        // Ambil Grand Total dari server dan buat baris tambahan
                        if (data.userData && (data.userData.GRAND_TOTAL_RP || data.userData.GRAND_TOTAL_VALAS || data.userData.GRAND_TOTAL_PREMI_CIT || data.userData.GRAND_TOTAL_PICKUP || data.userData.GRAND_TOTAL_INVOICE)) {

                            grid.parents(".ui-jqgrid-bdiv").find("table.main-table2").append(`
                                <tr id="grandTotalRow2" role="row" class="ui-widget-content jqgrow ui-row-ltr">
                                    <td colspan="5" style="text-align: right; font-weight: bold;">Grand Total:</td>
                                    <td style="text-align: right;font-weight: bold;">${data.userData.GRAND_TOTAL_RP.toLocaleString()}</td>
                                    <td style="text-align: right;font-weight: bold;">Rp. ${data.userData.GRAND_TOTAL_VALAS.toLocaleString()}</td>
                                    <td style="text-align: right;font-weight: bold;">Rp. ${data.userData.GRAND_TOTAL_PICKUP.toLocaleString()}</td>
                                    <td style="text-align: right;font-weight: bold;">Rp. ${data.userData.GRAND_TOTAL_PREMI_CIT.toLocaleString()}</td>
                                    <td style="text-align: right;font-weight: bold;">Rp. ${data.userData.GRAND_TOTAL_INVOICE.toLocaleString()}</td>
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

                $("#dialog-view").dialog("option", "title", "Detail Tagihan CIT");
                $("#dialog-view").dialog("open");

            },
            error: function (xhr, status, error) {
                showToast("error", "Terjadi kesalahan saat mengambil data.");
            }
        });
    }

    $(document).ready(function () {

        let p_bulan = '<?= $p_bulan ?>'
        let p_tahun = '<?= $p_tahun ?>'

        $("#grid").jqGrid({
            url: "tabel_data_view_json.php",
            postData: { p_bulan: p_bulan, p_tahun: p_tahun },
            datatype: "json",
            colModel: [
                { name: "NO", label: "NO.", width: "20%", key: true, align: "center", classes: 'word-wrap' },
                { name: "PERIODE", label: "PERIODE", align: "center", classes: 'word-wrap', formatter: periodeFormatter },
                { name: "NAMA", label: "KLIEN", align: "left", classes: 'word-wrap', formatter: klienFormatter },
                { name: "TGL_SPK", label: "SPK", align: "left", classes: 'word-wrap', formatter: spkFormatter },
                { name: "TRIP", label: "TRIP", align: "center", formatter: tripFormatter, classes: 'word-wrap' },
                { name: "NO_SURAT", label: "SURAT", align: "left", formatter: suratFormatter, classes: 'word-wrap' },
                { name: "TOTAL_TAGIHAN", label: "TAGIHAN", align: "right", classes: 'word-wrap' },
                { name: "ID", label: "#", align: "center", formatter: actionFormatter, classes: 'word-wrap' }
            ],
            viewrecords: true,
            rowNum: 10,
            pager: "#pager",
            rowList: [10, 50, 100, 1000],
            autowidth: true,
            sortname: "PERIODE",
            sortorder: "DESC",
            emptyrecords: "",
            loadComplete: function (data) {
                let grid = $("#grid");
                let colSpan = grid.getGridParam("colModel").length;

                $("#subTotalRow").remove();
                $("#grandTotalRow").remove();

                // Hitung subtotal per halaman
                var subtotal_nominal = 0;
                for (var i = 0; i < data.rows.length; i++) {
                    var value_nominal = parseFloat(data.rows[i].TOTAL_TAGIHAN_ORI) || 0;
                    subtotal_nominal += value_nominal;
                }

                if(subtotal_nominal > 0){

                    // Tampilkan subtotal di footer

                    grid.parents(".ui-jqgrid-bdiv").find("table.main-table").append(`
                        <tr id="subTotalRow" role="row" class="ui-widget-content jqgrow ui-row-ltr">
                            <td colspan="6" style="text-align: right; font-weight: bold;">Sub Total:</td>
                            <td style="text-align: right;font-weight: bold;">
                                <table style="width:100%">
                                    <tr>
                                        <td>Rp. ${subtotal_nominal.toLocaleString()}</td>
                                    </tr>
                                </table>
                            </td>
                            <td></td>
                        </tr>
                    `);   
                }

                // Ambil Grand Total dari server dan buat baris tambahan
                console.log(data.userData.GRAND_TOTAL_TAGIHAN)
                if (data.userData && data.userData.GRAND_TOTAL_TAGIHAN) {

                    grid.parents(".ui-jqgrid-bdiv").find("table.main-table").append(`
                        <tr id="grandTotalRow" role="row" class="ui-widget-content jqgrow ui-row-ltr">
                            <td colspan="6" style="text-align: right; font-weight: bold;">Grand Total:</td>
                            <td style="text-align: right;font-weight: bold;">
                                <table style="width:100%">
                                    <tr>
                                        <td>Rp. ${data.userData.GRAND_TOTAL_TAGIHAN.toLocaleString()}</td>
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


        function spkFormatter(cellvalue, options, rowObject) {
            let spk = 'No. '+rowObject.NO_SPK+' <br> Tgl. '+rowObject.TGL_SPK_INDO;
            return spk;
        }

        function klienFormatter(cellvalue, options, rowObject) {
            let klien = rowObject.NAMA+' <br> '+rowObject.LOKASI;
            return klien;
        }

        function periodeFormatter(cellvalue, options, rowObject) {
            let periode_nama = rowObject.PERIODE_NAMA;
            return periode_nama;
        }
        
        function tripFormatter(cellvalue, options, rowObject) {
            let id = rowObject.ID_HDR;
            let trip = rowObject.TRIP;
            let periode = rowObject.PERIODE;
            return `<a href="javascript:view(${id}, '${periode}')">${trip}</a>`;
        }

        function suratFormatter(cellvalue, options, rowObject) {
            let surat = '-'
            if(rowObject.NO_SURAT){
                surat = 'No. '+rowObject.NO_SURAT+' <br> U.P '+rowObject.UP_NAMA;
            }
            return surat;
        }
        
        function actionFormatter(cellvalue, options, rowObject) {
            let id = rowObject.ID;
            let periode = rowObject.PERIODE;
            let act = ''

            if(!rowObject.NO_SURAT){
                act = `<a href="javascript:edit(${id}, '${periode}')"><img src="../images/ico/ubah.png" border="0" onMouseOver="showhint('Edit Data !', this, event, '80px')" /></a>`
            }else{
                let id_hdr = rowObject.ID_HDR;
                act = `<a href="javascript:cetak_zip(${id_hdr})"><img src="../images/ico/print.png" border="0" onMouseOver="showhint('Cetak Tagihan !', this, event, '80px')" /></a>`
            }

            return act;
        }

    });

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
            height: "auto",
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
            width: "100%",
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