// tampilkan_data_trip.js - Complete implementation with id_jenis but showing jenis_nama

// Helper functions
function formatCurrency(amount) {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0
  }).format(amount).replace('IDR', 'Rp.');
}

function formatNumber(num, decimals = 0) {
  return new Intl.NumberFormat('id-ID', {
    minimumFractionDigits: decimals,
    maximumFractionDigits: decimals
  }).format(num);
}

function formatDate(dateStr) {
  if (!dateStr) return '';
  const date = new Date(dateStr);
  return date.toLocaleDateString('id-ID', {
    day: '2-digit',
    month: '2-digit',
    year: 'numeric'
  });
}

// Update the refreshToMainPage function to preserve all current filters
function refreshToMainPage() {
  // Bersihkan localStorage saat refresh
  localStorage.removeItem('tripFilters');
  
  const baseUrl = 'https://drc.simcmbonline.com/erp/php/trip_cit/mobile/trip_cit_mobile.php';
  const params = new URLSearchParams();
  
  // Preserve all current filters
  if (currentFilters.jenis) {
    params.set('f_jenis', currentFilters.jenis);
  }
  if (currentFilters.vendor) {
    params.set('f_kode_vendor', currentFilters.vendor);
  }
  if (currentFilters.startDate) {
    params.set('f_tgl_awal', currentFilters.startDate);
  }
  if (currentFilters.endDate) {
    params.set('f_tgl_akhir', currentFilters.endDate);
  }
  
  window.location.href = baseUrl + (params.toString() ? `?${params.toString()}` : '');
}

// State variables
let currentPage = 1;
let itemsPerPage = 10;
let totalRecords = 0;
let currentFilters = {
  jenis: '',
  vendor: '',
  startDate: '',
  endDate: ''
};
let currentSort = {
  column: 'TANGGAL',
  direction: 'DESC'
};
let filterTimeout = null;

// Filter Loading Functions
function loadJenisFilter() {
  return new Promise((resolve, reject) => {
    const apiUrl = '/erp/php/trip_cit/mobile/php/get_jenis_options.php';
    
    fetch(apiUrl)
      .then(response => {
        if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
        return response.json();
      })
      .then(data => {
        const jenisFilter = document.getElementById('jenisFilter');
        if (data.status&& Array.isArray(data.data)) {
          // Store the options with id_jenis as value and jenis_nama as text
          const options = data.data.map(item => 
            `<option value="${item.id_jenis}">${item.jenis_nama}</option>`
          ).join('');

          
          
          jenisFilter.innerHTML = '<option value="">Semua Jenis</option>' + options;
          window.jenisOptions = data.data;
          
          // Create a map for quick lookup
          window.jenisMap = {};
          data.data.forEach(item => {
            window.jenisMap[item.id_jenis] = item.jenis_nama;
          });
          
          // Set initial filter from URL
          const urlParams = new URLSearchParams(window.location.search);
          const jenisFromUrl = urlParams.get('f_jenis');
          if (jenisFromUrl) {
            jenisFilter.value = jenisFromUrl;
            currentFilters.jenis = jenisFromUrl;
          }
          jenisFilter.innerHTML = data.data;
          
          resolve();
        } else {
        }
      })
      .catch(error => {
        console.error('Error loading jenis filter:', error);
        document.getElementById('jenisFilter').innerHTML = 
          `<option value="">Error: ${error.message}</option>`;
        reject(error);
      });
  });
}

function loadVendorFilter() {
  return new Promise((resolve, reject) => {
    fetch('/erp/php/trip_cit/mobile/php/get_vendor_options.php')
      .then(response => {
        if (!response.ok) throw new Error('HTTP Error: ' + response.status);
        return response.json();
      })
      .then(data => {
        const vendorFilter = document.getElementById('vendorFilter');
        if (data.status) {
          vendorFilter.innerHTML = '<option value="">Semua Vendor</option>' + data.data;
          
          const urlParams = new URLSearchParams(window.location.search);
          const vendorFromUrl = urlParams.get('f_kode_vendor');
          if (vendorFromUrl) {
            vendorFilter.value = vendorFromUrl;
            currentFilters.vendor = vendorFromUrl;
          }
          
          resolve();
        } else {
          throw new Error(data.message);
        }
      })
      .catch(error => {
        console.error('Error loading vendor filter:', error);
        document.getElementById('vendorFilter').innerHTML =
          `<option value="">Error: ${error.message}</option>`;
        reject(error);
      });
  });
}

// Filter Application with Debounce
function applyFiltersWithDebounce() {
  if (filterTimeout) {
    clearTimeout(filterTimeout);
  }
  
  filterTimeout = setTimeout(() => {
    applyFilters();
  }, 500);
}

function applyFilters() {
  const jenisFilter = document.getElementById('jenisFilter');
  const vendorFilter = document.getElementById('vendorFilter');
  const startDateFilter = document.getElementById('startDateFilter');
  const endDateFilter = document.getElementById('endDateFilter');

  currentFilters = {
    jenis: jenisFilter ? jenisFilter.value : '',
    vendor: vendorFilter ? vendorFilter.value : '',
    startDate: startDateFilter ? startDateFilter.value : '',
    endDate: endDateFilter ? endDateFilter.value : ''
  };

  // Simpan filter ke localStorage
  localStorage.setItem('tripFilters', JSON.stringify(currentFilters));

  updateURLWithFilters();
  currentPage = 1;
  loadTableData(currentPage);
}

function updateURLWithFilters() {
  const url = new URL(window.location.href);
  const params = url.searchParams;
  
  if (currentFilters.jenis) {
    // Store the id_jenis in URL but show jenis_nama in filter
    params.set('f_jenis', currentFilters.jenis);
  } else {
    params.delete('f_jenis');
  }
  
  if (currentFilters.vendor) {
    params.set('f_kode_vendor', currentFilters.vendor);
  } else {
    params.delete('f_kode_vendor');
  }
  
  if (currentFilters.startDate) {
    params.set('f_tgl_awal', currentFilters.startDate);
  } else {
    params.delete('f_tgl_awal');
  }
  
  if (currentFilters.endDate) {
    params.set('f_tgl_akhir', currentFilters.endDate);
  } else {
    params.delete('f_tgl_akhir');
  }
  
  window.history.pushState({}, '', url.toString());
}

function getFilterText(filterType, value) {
  if (!value) return '';
  
  if (filterType === 'jenis' && window.jenisMap) {
    return window.jenisMap[value] || value;
  }
  
  if (filterType === 'vendor') {
    const tempDiv = document.createElement('div');
    tempDiv.innerHTML = window.vendorOptions || '';
    const option = tempDiv.querySelector(`option[value="${value}"]`);
    return option ? option.textContent : value;
  }
  
  return value;
}

function loadTableData(page = 1) {
  currentPage = page;
  const tbody = document.getElementById('tableBody');
  if (!tbody) return;
  
  tbody.innerHTML = '<tr><td colspan="8" class="text-center">Loading data...</td></tr>';

  const queryString = buildFilterQueryString();
  
  fetch(`/erp/php/trip_cit/mobile/php/get_table_data.php?${queryString}`)
    .then(response => {
      if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
      return response.json();
    })
    .then(data => {
      if (!data.rows) throw new Error('Invalid response format - missing rows');
      
      totalRecords = data.records || 0;
      renderTable(data.rows);
      
      const totalPages = Math.ceil(totalRecords / itemsPerPage);
      createPagination(totalPages, currentPage);
      
      if (data.userData) updateGrandTotals(data.userData);
    })
    .catch(error => {
      console.error('Error loading table data:', error);
      tbody.innerHTML = `
        <tr><td colspan="8" class="text-center text-danger">
          Error: ${error.message} 
          <button onclick="loadTableData()" class="btn btn-sm btn-warning ms-2">
            <i class="bi bi-arrow-clockwise"></i> Retry
          </button>
        </td></tr>`;
    });
}

function updateGrandTotals(userData) {
  const grandTotalEl = document.getElementById('grandTotal');
  const grandTotalNominalEl = document.getElementById('grandTotalNominal');
  const grandTotalTripEl = document.getElementById('grandTotalTrip');
  
  if (grandTotalEl) grandTotalEl.textContent = formatNumber(userData.GRAND_TOTAL || 0);
  if (grandTotalNominalEl) grandTotalNominalEl.textContent = formatCurrency(userData.GRAND_TOTAL_NOMINAL || 0);
  if (grandTotalTripEl) grandTotalTripEl.textContent = formatNumber(userData.GRAND_TOTAL_TRIP || 0);
}

// Pagination functions
function addPaginationItem(container, text, enabled, page, isActive = false) {
  const li = document.createElement('li');
  li.className = `page-item ${!enabled ? 'disabled' : ''} ${isActive ? 'active' : ''}`;
  li.innerHTML = enabled && page
    ? `<a class="page-link" href="#" onclick="goToPage(${page}); return false;">${text}</a>`
    : `<span class="page-link">${text}</span>`;
  container.appendChild(li);
}

function updateItemsPerPageSelector() {
  const selector = document.getElementById('itemsPerPageSelector');
  if (selector) selector.value = itemsPerPage;
}

function createPagination(totalPages, currentPage) {
  const pg = document.getElementById('pagination');
  if (!pg) return;
  
  pg.innerHTML = '';

  addPaginationItem(pg, '1', currentPage !== 1, 1, currentPage === 1);

  if (currentPage > 4) addPaginationItem(pg, '...', false);

  const start = Math.max(2, currentPage - 2);
  const end = Math.min(totalPages - 1, currentPage + 2);

  for (let i = start; i <= end; i++) {
    if (i > 1 && i < totalPages) {
      addPaginationItem(pg, i.toString(), i !== currentPage, i, i === currentPage);
    }
  }

  if (currentPage < totalPages - 3) addPaginationItem(pg, '...', false);

  if (totalPages > 1) {
    addPaginationItem(pg, totalPages.toString(), currentPage !== totalPages, totalPages, currentPage === totalPages);
  }

  const startRecord = (currentPage - 1) * itemsPerPage + 1;
  const endRecord = Math.min(currentPage * itemsPerPage, totalRecords);
  const recordInfo = document.getElementById('recordInfo');
  if (recordInfo) {
    recordInfo.textContent = `Menampilkan ${startRecord}-${endRecord} dari ${totalRecords} data`;
  }
}

function buildFilterQueryString() {
  const params = new URLSearchParams();
  params.append('page', currentPage);
  params.append('rows', itemsPerPage);
  params.append('sort', currentSort.column);
  params.append('order', currentSort.direction);

  if (currentFilters.jenis) params.append('f_jenis', currentFilters.jenis);
  if (currentFilters.vendor) params.append('f_kode_vendor', currentFilters.vendor);
  if (currentFilters.startDate) params.append('f_tgl_awal', currentFilters.startDate);
  if (currentFilters.endDate) params.append('f_tgl_akhir', currentFilters.endDate);

  return params.toString();
}

// Sort functions
function toggleSort(column) {
  if (currentSort.column === column) {
    currentSort.direction = currentSort.direction === 'ASC' ? 'DESC' : 'ASC';
  } else {
    currentSort.column = column;
    currentSort.direction = 'ASC';
  }
  updateSortIndicators();
  loadTableData(currentPage);
}

function updateSortIndicators() {
  const headers = document.querySelectorAll('th[data-sort]');
  headers.forEach(header => {
    const sortIcons = header.querySelectorAll('.sort-icons i');
    sortIcons.forEach(icon => icon.classList.remove('sort-active'));
    
    if (header.dataset.sort === currentSort.column) {
      const activeIcon = header.querySelector(`.sort-${currentSort.direction.toLowerCase()}`);
      if (activeIcon) activeIcon.classList.add('sort-active');
    }
  });
}

// Table functions
function renderTable(rows) {
  const tbody = document.getElementById('tableBody');
  if (!tbody) return;
  
  tbody.innerHTML = '';
  
  if (rows.length === 0) {
    tbody.innerHTML = '<tr><td colspan="8" class="text-center">Tidak ada data ditemukan</td></tr>';
    return;
  }

  rows.forEach((item, i) => {
    const formattedDate = item.TANGGAL ? formatDate(item.TANGGAL) : '';
    const formattedTotal = item.TOTAL_NOMINAL ? formatCurrency(item.TOTAL_NOMINAL) : 'Rp. 0';
    const row = document.createElement('tr');
    row.innerHTML = `
      <td class="text-center">${item.NO || ((currentPage - 1) * itemsPerPage + i + 1)}</td>
      <td data-column="TANGGAL">${formattedDate}</td>
      <td data-column="NOMOR_OR" style="width: 180px; min-width: 180px;">${item.NOMOR_OR||''}</td>
      <td data-column="DARI" style="width: 210px; min-width: 210px;">
        <div class="fw-bold">${item.DARI_NAMA||''}</div>
        ${item.DARI_LOKASI?`<small class="text-muted">${item.DARI_LOKASI}</small>`:''}
      </td>
      <td data-column="KE" style="width: 200px; min-width: 200px;">
        <div class="fw-bold">${item.TUJUAN_NAMA||''}</div>
        ${item.TUJUAN_LOKASI?`<small class="text-muted">${item.TUJUAN_LOKASI}</small>`:''}
      </td>
      <td data-column="PETUGAS" style="width: 280px; min-width: 280px;">
        <div><b>Petugas:</b> ${item.PETUGAS_NAMA||'-'} ${item.PETUGAS_NIP||''}</div>
        <div><b>Pengawal:</b> ${item.PENGAWAL_NAMA||'-'} ${item.PENGAWAL_NIP||''}</div>
        <div><b>Driver:</b> ${item.DRIVER_NAMA||'-'} ${item.DRIVER_NIP||''}</div>
        <div><b>Kendaraan:</b> ${item.KENDARAAN_NAMA||'-'} ${item.KENDARAAN_NOPOL?`(${item.KENDARAAN_NOPOL})`:''}</div>
      </td>
      <td data-column="ANGKUTAN" style="width: 200px; min-width: 200px;">
        <div class="fw-bold d-flex justify-content-between align-items-center">
          Angkutan:
          <button class="btn btn-sm btn-outline-secondary ms-2" onclick="showAngkutanDetails('${item.ID}')">
            <i class="bi bi-box-arrow-up-right"></i>
          </button>
        </div>
        <div class="ps-2">
          ${item.TOTAL_LEMBAR?`<div>Lembar: ${item.TOTAL_LEMBAR}</div>`:''}
          <div>Nilai: ${formattedTotal}</div>
        </div>
      </td>
        <td class="text-center">
            <div class="btn-group btn-group-sm">
                <button class="btn btn-outline-primary" onclick="showEditModal(event, '${item.ID}')">
                    <i class="bi bi-pencil"></i>
                </button>
                <button class="btn btn-outline-info" onclick="viewRow('${item.ID}')">
                    <i class="bi bi-eye"></i>
                </button>
                <button class="btn btn-outline-danger" onclick="deleteRow('${item.ID}')">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        </td>`;
    tbody.appendChild(row);
  });
}

// Navigation functions
function goToPage(page) { 
  loadTableData(page);
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

function viewRow(id) { 
  console.log('View', id);
  window.location.href = `trip_cit_mobile_view.php?id=${id}`;
}

function deleteRow(id) {
  console.log('Deleting ID:', id);
  if (confirm('Yakin hapus data ini?')) {
    fetch('https://drc.simcmbonline.com/erp/php/trip_cit/mobile/php/hapus_trip_cit.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({ ID: id })
    })
    .then(response => response.json())
    .then(data => {
      if (data.status === true) {
        alert(data.message);
        loadTableData(currentPage);
      } else {
        alert('Gagal hapus: ' + data.message);
      }
    })
    .catch(error => {
      console.error('Fetch error:', error);
      alert('Terjadi kesalahan koneksi atau server.');
    });
  }
}

function getCurrentTripFilters() {
  return {
    jenis: currentFilters.jenis,
    vendor: currentFilters.vendor,
    startDate: currentFilters.startDate,
    endDate: currentFilters.endDate
  };
}

// Initialize the application
document.addEventListener('DOMContentLoaded', function() {
  // Set up pagination controls
  const paginationContainer = document.querySelector('.d-flex.justify-content-between.align-items-center.mt-3.flex-wrap.gap-2');
  if (paginationContainer) {
    paginationContainer.innerHTML = `
      <div class="d-flex align-items-center gap-2">
        <span>Show:</span>
        <select id="itemsPerPageSelector" class="form-select form-select-sm" style="width: 80px;">
          <option value="10">10</option>
          <option value="25">25</option>
          <option value="50">50</option>
          <option value="100">100</option>
        </select>
        <span id="recordInfo">Menampilkan 0-0 dari 0 data</span>
      </div>
      <nav class="overflow-auto">
        <ul id="pagination" class="pagination pagination-sm mb-0 text-nowrap"></ul>
      </nav>
    `;

    document.getElementById('itemsPerPageSelector').addEventListener('change', function() {
      itemsPerPage = parseInt(this.value);
      currentPage = 1;
      loadTableData(currentPage);
    });
  }

  // Set up sortable headers with icons
  const tableHeaders = document.querySelectorAll('th[data-sort]');
  tableHeaders.forEach(header => {
    const column = header.dataset.sort;
    header.innerHTML = `
      ${header.textContent.trim()}
      <span class="sort-icons float-end">
        <i class="fas fa-arrow-up sort-asc" data-column="${column}"></i>
        <i class="fas fa-arrow-down sort-desc" data-column="${column}"></i>
      </span>
    `;
    
    header.querySelectorAll('.sort-asc, .sort-desc').forEach(icon => {
      icon.addEventListener('click', function(e) {
        e.stopPropagation();
        const column = this.getAttribute('data-column');
        const direction = this.classList.contains('sort-asc') ? 'asc' : 'desc';
        
        currentSort.column = column;
        currentSort.direction = direction.toUpperCase();
        updateSortIndicators();
        loadTableData(currentPage);
      });
    });
  });

  updateItemsPerPageSelector();

  loadTableData(currentPage); // <-- Add this line to load data ASAP

  // Set default date range
  const startDateFilter = document.getElementById('startDateFilter');
  const endDateFilter = document.getElementById('endDateFilter');

  if (startDateFilter && endDateFilter) {
    const today = new Date();
    const firstDayOfMonth = new Date(today.getFullYear(), today.getMonth(), 1);
    
    const formatForInput = date => {
      const year = date.getFullYear();
      const month = String(date.getMonth() + 1).padStart(2, '0');
      const day = String(date.getDate()).padStart(2, '0');
      return `${year}-${month}-${day}`;
    };
    
    startDateFilter.value = formatForInput(firstDayOfMonth);
    endDateFilter.value = formatForInput(today);

    currentFilters.startDate = startDateFilter.value;
    currentFilters.endDate = endDateFilter.value;

    startDateFilter.addEventListener('change', applyFiltersWithDebounce);
    endDateFilter.addEventListener('change', applyFiltersWithDebounce);
  }

  // Set up filter event listeners
  document.getElementById('refreshButton')?.addEventListener('click', refreshToMainPage);
  document.getElementById('jenisFilter')?.addEventListener('change', applyFiltersWithDebounce);
  document.getElementById('vendorFilter')?.addEventListener('change', applyFiltersWithDebounce);

  window.getCurrentTripFilters = getCurrentTripFilters;

  // Load filters and initialize
  Promise.all([
    loadJenisFilter(),
    loadVendorFilter()
  ]).then(() => {
    // Check URL for initial filters
    const urlParams = new URLSearchParams(window.location.search);
    
    if (urlParams.has('f_tgl_awal') && startDateFilter) {
      startDateFilter.value = urlParams.get('f_tgl_awal');
      currentFilters.startDate = startDateFilter.value;
    }
    
    if (urlParams.has('f_tgl_akhir') && endDateFilter) {
      endDateFilter.value = urlParams.get('f_tgl_akhir');
      currentFilters.endDate = endDateFilter.value;
    }
    
    applyFilters();

  if (hasUrlFilters) {
    applyFilters();
  }

  }).catch(error => {
    console.error('Error loading filters:', error);
    loadTableData(1);
  });
});