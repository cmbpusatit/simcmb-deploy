<link rel="stylesheet" type="text/css" href="../style/style.css">
<link rel="stylesheet" type="text/css" href="../style/tooltips.css">

<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/free-jqgrid@4.15.5/css/ui.jqgrid.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/css/all.min.css">
<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.8.7/chosen.min.css">


<script language="javascript" src="../script/tooltips.js"></script>
<script language="javascript" src="../script/tools.js"></script>

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/free-jqgrid@4.15.5/js/jquery.jqgrid.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.8.7/chosen.jquery.min.js"></script>

<style>

    /* .ui-jqgrid {
        width: 100% !important;
    }
    .ui-jqgrid-view,
    .ui-jqgrid-hdiv,
    .ui-jqgrid-bdiv,
    .ui-jqgrid-pager {
        width: 100% !important;
    } */

    .ui-jqgrid .loading {
        background: #133959 !important;
        color: white !important;
        font-size: 16px;
        font-weight: bold;
        padding: 10px;
        border-radius: 2px;
        border-color: #133959 !important;
    }

    .ui-jqgrid-htable th {
        color: white !important;
        background-image: url('../style/style/formbg2.gif') !important;
        font-weight: bold !important;
    }

    .ui-jqgrid .ui-jqgrid-htable th div {
        color: white !important;
        /* Warna teks dan ikon */
    }

    .ui-jqgrid .ui-jqgrid-htable th .s-ico {
        filter: brightness(0) invert(1) !important;
        /* Ubah ikon menjadi putih */
    }

    .custom-toast {
        color: white !important;
        /* Warna teks */
    }

    .notyf__message {
        font-weight: bold !important;
    }

    /* Kelas khusus untuk kolom dengan word-wrap */
    .word-wrap {
        white-space: normal !important;
        word-wrap: break-word !important;
    }
    /* Add this to your trip_cit_css.php or style section */
.main-table5 {
    border-collapse: collapse !important;
}

.main-table5 .ui-jqgrid-btable {
    border: none !important;
}

.main-table5 .ui-jqgrid-btable tr {
    border-bottom: 1px solid #ddd;
}

.header-label {
    font-weight: bold;
    background-color: #f5f5f5 !important;
}

.header-value {
    padding-left: 10px !important;
}

/* Remove jqGrid borders and headers */
#grid5 .ui-jqgrid-hdiv, 
#grid5 .ui-jqgrid-pager, 
#grid5 .ui-jqgrid-titlebar {
    display: none !important;
}

#grid5 .ui-jqgrid-btable {
    border: 1px solid #ddd !important;
    margin-bottom: 15px !important;
    width: 100% !important;
}

#grid5 .ui-jqgrid-btable tr td {
    border-right: none !important;
    border-bottom: 1px solid #ddd !important;
}
        /* Base reset for mobile */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        
        body {
            font-family: 'Verdana', Arial, Helvetica, sans-serif;
            font-size: 14px;
            line-height: 1.5;
            color: #333;
            background-color: #f5f5f5;
            padding: 10px;
        }
        
        /* Responsive container */
        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 10px;
        }
        
        /* Header styles */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #ddd;
        }
        
        .page-title {
            font-size: 1.5rem;
            color: #133959;
            display: flex;
            align-items: center;
        }
        
        .page-title:before {
            content: "";
            display: inline-block;
            width: 20px;
            height: 20px;
            background-color: #133959;
            margin-right: 10px;
        }
        
        /* Breadcrumb */
        .breadcrumb {
            font-size: 0.8rem;
            margin-bottom: 15px;
        }
        
        /* Filter form - responsive */
        .filter-form {
            background: #fff;
            padding: 15px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        
        .form-row {
            display: flex;
            flex-wrap: wrap;
            margin-bottom: 10px;
        }
        
        .form-group {
            flex: 1 1 200px;
            margin: 5px 0;
            min-width: 150px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        
        .form-control {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        
        select.form-control {
            height: 36px;
        }
        
        /* Action buttons */
        .action-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 15px;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            padding: 8px 12px;
            background-color: #133959;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-size: 14px;
            border: none;
            cursor: pointer;
        }
        
        .btn img {
            margin-right: 5px;
        }
        
        /* Search box */
        .search-box {
            width: 100%;
            max-width: 300px;
            padding: 8px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        
        /* Dialog styles - responsive */
        .ui-dialog {
            max-width: 95vw !important;
            width: 100% !important;
        }
        
        .dialog-content {
            padding: 15px;
        }
        
        .dialog-row {
            display: flex;
            flex-wrap: wrap;
            margin-bottom: 10px;
        }
        
        .dialog-col {
            flex: 1 1 200px;
            margin: 5px 0;
        }
        
        /* Table adjustments for mobile */
        .main-table {
            width: 100% !important;
        }
        
        /* Responsive grid adjustments */
        @media (max-width: 768px) {
            .form-row {
                flex-direction: column;
            }
            
            .form-group {
                flex: 1 1 100%;
            }
            
            .action-buttons {
                justify-content: center;
            }
            
            .page-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .dialog-row {
                flex-direction: column;
            }
            
            /* Date range on mobile */
            .date-range {
                display: flex;
                flex-direction: column;
            }
            
            .date-range .form-control {
                margin-bottom: 5px;
            }
        }

        .table-responsive {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        margin-bottom: 20px;
    }
    
    .main-table {
        width: 100% !important;
    }
    
    .ui-jqgrid .ui-jqgrid-btable {
        width: 100% !important;
    }
    
    .ui-jqgrid tr.jqgrow td {
        white-space: normal !important;
        word-wrap: break-word;
        vertical-align: top;
        padding: 5px;
    }
    
    .ui-jqgrid .ui-jqgrid-htable th {
        white-space: normal !important;
        word-wrap: break-word;
        padding: 5px;
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .ui-jqgrid .ui-jqgrid-view {
            width: 100% !important;
        }
        
        .ui-jqgrid .ui-jqgrid-bdiv {
            overflow-x: auto !important;
        }
        
        .ui-jqgrid .ui-jqgrid-htable {
            width: auto !important;
        }
        
        .ui-jqgrid .ui-jqgrid-btable {
            width: auto !important;
        }
    }
    
    /* Custom formatters styling */
    .action-buttons {
        display: flex;
        justify-content: center;
        gap: 5px;
    }
    
    .action-buttons a {
        display: inline-block;
        padding: 2px 5px;
        color: #133959;
        text-decoration: none;
    }
    
    .action-buttons a:hover {
        opacity: 0.8;
    }
    
    /* Footer styling */
    #subTotalRow td, #grandTotalRow td {
        background-color: #f5f5f5 !important;
        font-weight: bold;
    }
    
    /* Empty data message */
    .no-data td {
        text-align: center !important;
        color: #888 !important;
        font-style: italic !important;
        padding: 20px !important;
    }

      #dialog-input {
        padding: 10px;
        font-family: Arial, sans-serif;
    }

    .dialog-section {
        margin-bottom: 20px;
    }

    .form-row {
        display: flex;
        flex-direction: column;
        margin-bottom: 10px;
    }

    .form-row label {
        margin-bottom: 4px;
        font-weight: bold;
    }

    .form-row input[type="text"],
    .form-row select {
        padding: 6px;
        font-size: 14px;
        border-radius: 4px;
        border: 1px solid #ccc;
    }

    .form-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 10px;
    }

    .form-actions.center {
        justify-content: center;
    }

    .form-actions button {
        padding: 8px 12px;
        font-size: 14px;
        background-color: #2e86de;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }

    .form-actions button:hover {
        background-color: #1b4f72;
    }

    .table-wrapper {
        overflow-x: auto;
        margin-bottom: 10px;
    }

    .main-table3, .main-table4 {
        width: 100%;
        border-collapse: collapse;
    }

    .note {
        font-size: 12px;
        color: #555;
        text-align: center;
        margin-top: 10px;
    }

    .search-box {
        width: 100%;
        padding: 6px;
        font-size: 14px;
        margin-bottom: 10px;
    }

    @media (min-width: 768px) {
        .form-row {
            flex-direction: row;
            align-items: center;
        }

        .form-row label {
            width: 30%;
            margin-bottom: 0;
        }

        .form-row input, .form-row select {
            width: 70%;
        }
    }

    /* ===== POP‑UP “Tambah Trip” ===== */
#dialog-form .dialog-row{
    display:flex;
    flex-wrap:wrap;          /* kolom otomatis turun ke bawah jika sempit */
    gap:12px;                /* jarak antar‑kolom */
    margin-bottom:12px;      /* jarak antar‑row */
}

#dialog-form .dialog-col{
    flex: 1 1 46%;           /* ~2 kolom di layar lebar, turun ke 1 kolom di HP */
    min-width: 220px;
    display:flex;
    flex-direction:column;
}

#dialog-form .dialog-col-full{
    flex: 1 1 100%;
}

#dialog-form label{
    margin-bottom:4px;
    font-weight:bold;
}

#dialog-form .form-control,
#dialog-form select{
    padding:6px 8px;
    font-size:14px;
    width:100%;
    box-sizing:border-box;
}

#dialog-form textarea{
    resize:vertical;
}

@media (max-width:768px){
    #dialog-form .dialog-col{
        flex:1 1 100%;
    }
}
        
        /* Print styles */
        @media print {
            .no-print {
                display: none !important;
            }
            
            body {
                background: none;
                padding: 0;
            }
        }
    </style>