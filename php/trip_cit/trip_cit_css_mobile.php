<style>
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

/* ---------- header-info table responsive ---------- */
#header-info {
    width:100%;
    border-collapse:collapse;
    margin-bottom:15px;
}
#header-info td{border:1px solid #ddd;padding:8px;font-size:13px}
#header-info td.label{font-weight:600;background:#f5f5f5;width:35%}

@media (min-width:577px){         /* > mobile  → sembunyikan versi tabel */
  #header-info{display:none}
}
@media (max-width:576px){         /* mobile    → sembunyikan jqGrid */
  #grid5, #gbox_grid5{display:none !important}
}

.dialog-content {
    padding: 10px;
    font-size: 13px;
}

.dialog-row {
    display: flex;
    flex-wrap: wrap;
    margin-bottom: 6px;
    gap: 10px;
}

.dialog-col {
    flex: 1 1 48%;
    min-width: 200px;
}

.dialog-col-full {
    flex: 1 1 100%;
}

.dialog-col label,
.dialog-col-full label {
    display: block;
    font-weight: bold;
    margin-bottom: 2px;
}

.dialog-col p,
.dialog-col-full p {
    margin: 0;
    padding: 2px 6px;
    background-color: #f9f9f9;
    border-radius: 3px;
}

.search-box {
    width: 100%;
    padding: 6px 10px;
    margin-bottom: 8px;
    box-sizing: border-box;
}

#dialog-view .dialog-content {
  font-size: 13px;
  line-height: 1.4;
  padding: 10px;
}

#dialog-view label {
  font-weight: bold;
  font-size: 12px;
  margin-bottom: 2px;
  display: inline-block;
}

#dialog-view p {
  margin: 2px 0 8px;
  font-size: 13px;
  padding: 4px 6px;
  background-color: #f9f9f9;
  border-radius: 4px;
}

#dialog-view h4 {
  margin-top: 15px;
  font-size: 14px;
  font-weight: bold;
}

#dialog-view input.search-box {
  font-size: 13px;
  padding: 5px 8px;
  margin-bottom: 10px;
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