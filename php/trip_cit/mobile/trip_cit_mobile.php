<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trip Cit</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Select2 with Bootstrap 5 Theme -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">

    <!-- jQuery (required for Select2) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        .filter-container {
            background-color: #f8f9fa;
            border-radius: 0.5rem;
            padding: 1.5rem;
            box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,0.075);
        }
        .form-label {
            font-weight: 500;
            margin-bottom: 0.5rem;
        }
        .input-group-text {
            background-color: #e9ecef;
        }

        /* Base Select2 Styles */
        .select2-container--default .select2-selection--single {
            height: calc(1.5em + 0.5rem + 2px);
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
            line-height: 1.5;
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
            transition: all 0.3s ease;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: calc(1.5em + 0.5rem + 2px);
        }

        .select2-container--default .select2-results__option--highlighted[aria-selected] {
            background-color: #0d6efd;
            color: white;
        }

        .select2-result-item {
            padding: 8px 12px;
        }

        /* Dropdown container styles */
        .select2-container--default .select2-results > .select2-results__options {
            max-height: 200px;
            overflow-y: auto;
        }

        /* Desktop Styles (min-width: 992px) */
        @media (min-width: 992px) {
            .select2-container--default .select2-selection--single {
                min-width: 200px;
            }
            
            .select2-dropdown {
                min-width: 300px;
            }
            
            .select2-result-item {
                padding: 10px 15px;
                font-size: 0.9rem;
            }
        }

        /* Select2 Bootstrap 5 Theme Adjustments */
        .select2-container--bootstrap-5 .select2-selection {
            min-height: calc(1.5em + 0.5rem + 2px);
            padding: 0.25rem 0.5rem;
        }

        /* Fix for Select2 dropdown in modal */
        .modal .select2-container--bootstrap-5 .select2-dropdown {
            z-index: 1060 !important; /* Higher than modal's default z-index */
        }

        /* Fix for input height to match Bootstrap */
        .select2-container--bootstrap-5 .select2-selection {
            min-height: 38px;
            padding: 0.375rem 0.75rem;
        }

            .filter-container {
        background-color: #f8f9fa;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

            @media (max-width: 768px) {
        .filter-container {
            padding: 15px;
        }
    }
    #idr-denominations input {
        width: 100px;
        margin: 0 auto;
        text-align: center;
    }

    #idr-denominations td {
        vertical-align: middle;
        padding: 0.3rem;
    }

    .currency-input {
        text-align: right;
        direction: ltr;
    }

    /* For Firefox */
    .currency-input::-webkit-outer-spin-button,
    .currency-input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    /* For other browsers */
    .currency-input[type=number] {
        -moz-appearance: textfield;
    }

    .btn-teal {
        background-color: #2a4cd5;
        border-color: #2a4cd5;
        color: white;
    }

    .select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__choice {
        display: flex;
        align-items: center;
    }

    .select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__choice__remove {
        order: 2;
        margin-left: auto;
    }

    label {
        display: block;
        margin-bottom: 8px;
    }
    .form-control-sm {
        height: calc(1.5em + 0.5rem + 2px);
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
        line-height: 1.5;
    }
    .invalid-feedback {
        display: none;
        width: 100%;
        margin-top: 0.25rem;
        font-size: 0.875em;
        color: #dc3545;
    }
    .is-invalid {
        border-color: #dc3545;
    }
    .is-invalid ~ .invalid-feedback {
        display: block;
    }
    .toast {
    position: fixed;
    bottom: 20px;
    right: 20px;
    min-width: 250px;
    z-index: 10000;
    opacity: 1;
    transition: opacity 0.5s ease-in-out;
    }

    .toast.hide {
    opacity: 0;
    }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand" style="background-color: #2a4cd5;">
        <div class="container-fluid justify-content-center">
            <span class="navbar-brand mb-0 h1 text-white mx-auto">Trip CIT</span>
        </div>
    </nav>

<div class="container py-4">
    <div class="filter-container mx-auto" style="max-width: 1200px;">
        <form class="row g-3 align-items-end justify-content-center">
            <!-- Jenis Dropdown -->
            <div class="col-md-3 col-sm-6">
                <label for="jenisFilter" class="form-label">Jenis</label>
                <select class="form-select" id="jenisFilter">
                    <option value="" selected>Loading...</option>
                </select>
            </div>
            
            <!-- Kode Vendor Dropdown -->
            <div class="col-md-3 col-sm-6">
                <label for="vendorFilter" class="form-label">Kode Vendor</label>
                <select class="form-select" id="vendorFilter">
                    <option value="">Loading...</option>
                </select>
            </div>

            <!-- Periode Date Range -->
            <div class="col-md-4 col-sm-12">
                <label class="form-label">Periode</label>
                <div class="input-group">
                    <input type="date" class="form-control" id="startDateFilter" aria-label="Tanggal awal">
                    <span class="input-group-text">s/d</span>
                    <input type="date" class="form-control" id="endDateFilter" aria-label="Tanggal akhir">
                </div>
            </div>
        </form>
    </div>
</div>
    <div class="container py-1">
        <div class="card shadow-sm">
            <div class="btn-group">
                <!-- Tombol Add -->
                <button class="btn btn-teal btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahData">
                    <i class="bi bi-plus-circle me-1"></i> Add
                </button>

<!-- Modal Tambah Data -->
<div class="modal fade" id="modalTambahData" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-plus-circle me-2"></i>Tambah Trip
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body p-3">
                <form id="formTambahData" class="needs-validation" novalidate>
                    <div class="row g-2">
                        <!-- Jenis Input -->
                        <div class="col-12 col-md-6 mb-3">
                            <label for="p_jenis" class="form-label small mb-1">
                                Jenis 
                                <span class="text-danger">*</span>
                            </label>
                            <select class="form-select form-select-sm" id="p_jenis" name="p_jenis" required>
                                <option value="" selected disabled>Pilih atau ketik jenis trip</option>
                            </select>
                            <div class="invalid-feedback">Harap pilih jenis trip</div>
                        </div>
                        
                        <!-- Kode Vendor Input -->
                        <div class="col-12 col-md-6">
                            <label for="p_kode_vendor" class="form-label small mb-1">
                                Kode Vendor <span class="text-danger">*</span>
                            </label>
                            <select class="form-select form-select-sm" id="p_kode_vendor" name="p_kode_vendor" required>
                                <option value="" selected disabled>Pilih atau ketik kode vendor</option>
                            </select>
                            <div class="invalid-feedback">Harap pilih kode vendor</div>
                        </div>
                        
                        <!-- Nasabah Input -->
                        <div class="col-12 col-md-6">
                            <label for="p_nasabah" class="form-label small mb-1">
                                Nasabah <span class="text-danger">*</span>
                            </label>
                            <select class="form-select form-select-sm" id="p_nasabah" name="p_nasabah" required>
                                <option value="" selected disabled>Pilih atau ketik nasabah</option>
                            </select>
                            <div class="invalid-feedback">Harap pilih nasabah</div>
                        </div>
                        
                        <!-- Tujuan Input -->
                        <div class="col-12 col-md-6">
                            <label for="p_tujuan" class="form-label small mb-1">
                                Tujuan <span class="text-danger">*</span>
                            </label>
                            <select class="form-select form-select-sm" id="p_tujuan" name="p_tujuan" required>
                                <option value="" selected disabled>Pilih atau ketik tujuan</option>
                            </select>
                            <div class="invalid-feedback">Harap pilih tujuan</div>
                        </div>
                        
                        <!-- Tanggal -->
                        <div class="col-12 col-md-6">
                            <label for="p_tanggal" class="form-label small mb-1">
                                 Tanggal
                                <span class="text-danger">*</span>
                            </label>
                            <input type="date" class="form-control form-control-sm" id="p_tanggal" name="p_tanggal" required>
                            <div class="invalid-feedback">Harap isi tanggal</div>
                        </div>
                        
                        <!-- Nomor OR -->
                        <div class="col-12 col-md-6">
                            <label for="p_nomor_or" class="form-label small mb-1">
                                 Nomor OR
                                <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control form-control-sm" id="p_nomor_or" name="p_nomor_or" required>
                            <div class="invalid-feedback">Harap isi nomor OR</div>
                        </div>
                        
                        <!-- Petugas Input -->
                        <div class="col-12 col-md-6">
                            <label for="p_petugas" class="form-label small mb-1">
                                Petugas <span class="text-danger">*</span>
                            </label>
                            <select class="form-select form-select-sm" id="p_petugas" name="p_petugas" required>
                                <option value="" selected disabled>Pilih atau ketik petugas</option>
                            </select>
                            <div class="invalid-feedback">Harap pilih petugas</div>
                        </div>
                        
                        <!-- Pengawal -->
                        <div class="col-12 col-md-6">
                            <label for="p_pengawal" class="form-label small mb-1">
                                 Pengawal
                            </label>
                            <input type="text" class="form-control form-control-sm" id="p_pengawal" name="p_pengawal" placeholder="Nama pengawal (jika ada)">
                        </div>
                        
                        <!-- Nama Kendaraan (default Grand-Max) -->
                        <div class="col-12 col-md-6">
                            <label for="p_kendaraan_nama" class="form-label small mb-1">
                                 Nama Kendaraan
                            </label>
                            <input type="text" class="form-control form-control-sm bg-light" id="p_kendaraan_nama" name="p_kendaraan_nama" value="Grand-Max" readonly>
                        </div>
                        
                        <!-- Driver Input -->
                        <div class="col-12 col-md-6">
                            <label for="p_driver" class="form-label small mb-1">
                                Driver <span class="text-danger">*</span>
                            </label>
                            <select class="form-select form-select-sm" id="p_driver" name="p_driver" required>
                                <option value="" selected disabled>Pilih atau ketik driver</option>
                            </select>
                            <div class="invalid-feedback">Harap pilih driver</div>
                        </div>
                        
                        <!-- Nopol Kendaraan -->
                        <div class="col-12 col-md-6">
                            <label for="p_kendaraan_nopol" class="form-label small mb-1">
                                 Nomor Polisi Kendaraan
                                <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control form-control-sm" id="p_kendaraan_nopol" name="p_kendaraan_nopol" required placeholder="Contoh: B 1234 ABC">
                            <div class="invalid-feedback">Harap isi nomor polisi</div>
                        </div>
                        
                        <!-- Ditagihkan Ke Input -->
                        <div class="col-12 col-md-6">
                            <label for="p_ditagihkan_ke" class="form-label small mb-1">
                                Ditagihkan Ke <span class="text-danger">*</span>
                            </label>
                            <select class="form-select form-select-sm" id="p_ditagihkan_ke" name="p_ditagihkan_ke" required>
                                <option value="" selected disabled>Pilih atau ketik ditagihkan ke</option>
                            </select>
                            <div class="invalid-feedback">Harap pilih ditagihkan ke</div>
                        </div>

                        <!-- Keterangan -->
                        <div class="col-12">
                            <label for="p_keterangan" class="form-label small mb-1">
                                 Keterangan
                            </label>
                            <textarea class="form-control form-control-sm" id="p_keterangan" name="p_keterangan" rows="2" placeholder="Tambahkan keterangan (opsional)"></textarea>
                        </div>
                    </div>
                </form>
            </div>
            
            <div class="modal-footer bg-light py-2">
                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Batal
                </button>
                <button type="button" class="btn btn-sm btn-primary" onclick="tambahTrip()">
                    <i class="fas fa-save me-1"></i> Simpan
                </button>
            </div>
        </div>
    </div>
</div>

                <button id="refreshButton" class="btn btn-teal btn-sm">
                <i class="bi bi-arrow-clockwise me-1"></i> Refresh
                </button>
            </div>
        </div>
    </div>

    <div class="container-fluid my-3">
    <div class="row mb-2">
        <div class="col-12 col-md-6 mb-2">
        <div class="input-group">
            <input type="text" id="searchInput" class="form-control" placeholder="Cari Data..." />
            <button class="btn btn-outline-secondary" onclick="searchTable()">Cari</button>
        </div>
        </div>
        <div class="col-12 col-md-6 d-flex justify-content-md-end align-items-start gap-2 flex-wrap">
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-striped mb-0" id="tripTable">
            <thead class="table-light text-center">
                <tr>
                <th>No</th>
                <th class="text-center" style="cursor: pointer;" onclick="sortTableBy('TANGGAL')">
                    Tanggal
                    <span id="sort-icon-TANGGAL"></span>
                </th>
                <th data-sort="NOMOR_OR">NOMOR OR</th>
                <th data-sort="DARI">DARI</th>
                <th data-sort="KE">KE</th>
                <th data-sort="PETUGAS">PETUGAS</th>
                <th data-sort="ANGKUTAN">ANGKUTAN</th>
                <th >ACTION</th>
                </tr>
            </thead>
            <tbody id="tableBody">
                <!-- Data will be loaded here via JS -->
            </tbody>
            </table>
        </div>
        </div>
    </div>

      <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
          <div id="recordInfo" class="d-flex align-items-center gap-2">
              <span>Menampilkan 0 dari 0 data</span>
              <div class="dropdown">
                  <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" id="perPageDropdown" data-bs-toggle="dropdown">
                      10 per halaman
                  </button>
                  <ul class="dropdown-menu">
                      <li><a class="dropdown-item" href="#" onclick="changePerPage(10)">10 per halaman</a></li>
                      <li><a class="dropdown-item" href="#" onclick="changePerPage(25)">25 per halaman</a></li>
                      <li><a class="dropdown-item" href="#" onclick="changePerPage(50)">50 per halaman</a></li>
                      <li><a class="dropdown-item" href="#" onclick="changePerPage(100)">100 per halaman</a></li>
                  </ul>
              </div>
          </div>
          <nav class="overflow-auto">
              <ul id="pagination" class="pagination pagination-sm mb-0 text-nowrap">
                  <!-- Pagination will be loaded here -->
              </ul>
          </nav>
      </div>
    </div>



<div class="modal fade" id="angkutanModal" tabindex="-1" aria-labelledby="angkutanModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="angkutanModalLabel">Detail Angkutan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
            <div class="table-responsive">
              <table class="table table-striped table-hover">
                <thead>
                  <tr>
                    <th width="5%">No</th>
                    <th>Valuta</th>
                    <th>Denom</th>
                    <th class="text-end">Lembar</th>
                    <th class="text-end">Total</th>
                    <th width="10%">Aksi</th>
                  </tr>
                </thead>
                <tbody id="angkutanTableBody"></tbody>
                <tfoot>
                  <tr>
                    <th colspan="3" class="text-end">Total:</th>
                    <th class="text-end" id="totalLembarFooter">0</th>
                    <th></th>
                    <th class="text-end" id="totalNominalFooter">Rp. 0</th>
                    <th></th>
                  </tr>
                </tfoot>
              </table>
            </div>
          </div>
          
          <div class="table-responsive">
            <table class="table table-striped table-hover">
              <thead>
                <tr>
                  <th width="5%">No</th>
                  <th>Valuta</th>
                  <th>Denom</th>
                  <th class="text-end">Lembar</th>
                  <th class="text-end">Total (IDR)</th>
                  <th width="10%">Aksi</th>
                </tr>
              </thead>
              <tbody id="valasTableBody"></tbody>
              <tfoot>
                <tr>
                  <th colspan="3" class="text-end">Total:</th>
                  <th class="text-end" id="totalLembarFooterValas">0</th>
                  <th class="text-end" id="totalNominalFooterValas">Rp. 0</th>
                  <th></th>
                </tr>
              </tfoot>
            </table>
          </div>
        </div>
      <div class="modal-footer">
            <button type="button" class="btn btn-secondary" style="background-color: green;" data-bs-dismiss="modal">Simpan</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

    <!-- jQuery FIRST -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- THEN Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- THEN Select2 -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- Local JavaScripts -->
     <script src="js/loadFilters.js"></script>
     <script src="js/tampilkan_data_trip.js"></script>
     <script src="js/tambahTrip.js"></script>
     <script src="js/tambahTripDetail.js"></script>
     <script src="js/ddFields.js"></script>
     <script src="js/editTrip.js"></script>
     <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
</body>
</html>