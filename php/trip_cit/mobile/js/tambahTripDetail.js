let currentTripModal = null;
let currentHeaderId = null;

function showAngkutanDetails(id) {
  currentHeaderId = id;
  
  // Clean up any existing modal
  if (currentTripModal) {
    currentTripModal.hide();
    document.getElementById('angkutanDetailModal').remove();
    currentTripModal = null;
  }

  fetch(`https://drc.simcmbonline.com/erp/php/trip_cit/mobile/php/get_table_data.php?id=${id}`)
    .then(response => response.json())
    .then(data => {
      const trip = data.rows[0];
      const modalHTML = `
      <div class="modal fade" id="angkutanDetailModal" tabindex="-1" aria-labelledby="angkutanDetailModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
          <div class="modal-content">
            <div class="modal-header py-2 bg-primary text-white">
              <div class="d-flex flex-column w-100">
                <h6 class="modal-title mb-1" id="angkutanDetailModalLabel">
                  <span class="badge bg-light text-dark small">OR: ${trip.NOMOR_OR}</span>
                </h6>
                <div class="d-flex align-items-center">
                  <div class="me-2">
                    <span class="badge bg-white text-primary small">Dari:</span>
                    <span class="small ms-1 text-white">${trip.DARI_NAMA}</span>
                  </div>
                  <i class="bi bi-arrow-right small text-white mx-1"></i>
                  <div>
                    <span class="badge bg-white text-primary small">Ke:</span>
                    <span class="small ms-1 text-white">${trip.TUJUAN_NAMA}</span>
                  </div>
                </div>
              </div>
              <button type="button" class="btn-close btn-close-white btn-close-sm" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body p-2">
              <ul class="nav nav-tabs nav-tabs-sm mb-2" id="angkutanTabs" role="tablist">
                <li class="nav-item" role="presentation">
                  <button class="nav-link active py-1 px-2 small" id="idr-tab" data-bs-toggle="tab" data-bs-target="#idr-content" type="button" role="tab" aria-controls="idr-content" aria-selected="true">
                    <i class="bi bi-currency-rupee me-1"></i>IDR
                  </button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link py-1 px-2 small" id="valas-tab" data-bs-toggle="tab" data-bs-target="#valas-content" type="button" role="tab" aria-controls="valas-content" aria-selected="false">
                    <i class="bi bi-currency-dollar me-1"></i>VALAS
                  </button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link py-1 px-2 small" id="details-tab" data-bs-toggle="tab" data-bs-target="#details-content" type="button" role="tab" aria-controls="details-content" aria-selected="false">
                    <i class="bi bi-list-check me-1"></i>Details
                  </button>
                </li>
              </ul>
              
              <div class="tab-content" id="angkutanTabContent">
                <!-- IDR Tab Content -->
                <div class="tab-pane fade show active" id="idr-content" role="tabpanel" aria-labelledby="idr-tab">
                  <div class="table-responsive">
                    <table class="table table-sm table-bordered mb-1">
                      <thead class="table-light">
                        <tr>
                          <th class="text-center small">Kode</th>
                          <th class="text-center small">Denomination</th>
                          <th class="text-center small">Total (Rp)</th>
                        </tr>
                      </thead>
                      <tbody id="idr-denominations" class="small"></tbody>
                      <tfoot>
                        <tr>
                          <th colspan="2" class="text-end small">Total:</th>
                          <th class="text-end small" id="idr-total">Rp 0</th>
                        </tr>
                      </tfoot>
                    </table>
                  </div>
                </div>
                
                <!-- Valas Tab Content -->
                <div class="tab-pane fade" id="valas-content" role="tabpanel" aria-labelledby="valas-tab">
                  <div class="d-flex flex-column gap-2" id="valas-container">
                    <button type="button" class="btn btn-primary btn-sm" id="addValasBtn">
                      <i class="bi bi-plus-circle me-1"></i> Tambah Valas
                    </button>
                    <div class="text-center py-4" id="valas-empty-state">
                      <i class="bi bi-currency-dollar fs-3 text-muted"></i>
                      <p class="text-muted mt-1 small">Belum ada valas yang ditambahkan</p>
                    </div>
                  </div>
                </div>

                <!-- Details Tab with Separated Tables -->
                <div class="tab-pane fade" id="details-content" role="tabpanel" aria-labelledby="details-tab">
                  <div class="table-responsive">
                    <div class="d-flex justify-content-between mb-2">
                      <div class="btn-group btn-group-sm">
                        <button class="btn btn-outline-secondary" id="refreshDetailsBtn">
                          <i class="bi bi-arrow-clockwise"></i> Refresh
                        </button>
                      </div>
                    </div>
                    
                    <!-- IDR Table -->
                    <div class="mb-4">
                      <h6 class="fw-bold">IDR Details</h6>
                      <table class="table table-sm table-bordered table-hover mb-1">
                        <thead class="table-light">
                          <tr>
                            <th class="text-center small">No</th>
                            <th class="text-center small">Denomination</th>
                            <th class="text-center small">Quantity</th>
                            <th class="text-center small">Total (Rp)</th>
                            <th class="text-center small">Action</th>
                          </tr>
                        </thead>
                        <tbody id="idr-details-body" class="small"></tbody>
                        <tfoot>
                          <tr class="table-active">
                            <th colspan="2" class="text-end small">Total Quantity:</th>
                            <th class="text-end small" id="idr-total-quantity">0</th>
                            <th class="text-end small" id="idr-total-nominal">Rp 0</th>
                            <th></th>
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                    
                    <!-- Valas Table -->
                    <div class="mb-4">
                      <h6 class="fw-bold">Foreign Currency Details</h6>
                      <table class="table table-sm table-bordered table-hover mb-1">
                        <thead class="table-light">
                          <tr>
                            <th class="text-center small">No</th>
                            <th class="text-center small">Currency</th>
                            <th class="text-center small">Quantity</th>
                            <th class="text-center small">Total (Rp)</th>
                            <th class="text-center small">Action</th>
                          </tr>
                        </thead>
                        <tbody id="valas-details-body" class="small"></tbody>
                        <tfoot>
                          <tr class="table-active">
                            <th colspan="2" class="text-end small">Total Quantity:</th>
                            <th class="text-end small" id="valas-total-quantity">0</th>
                            <th class="text-end small" id="valas-total-nominal">Rp 0</th>
                            <th></th>
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                    
                    <!-- Grand Total Card -->
                    <div class="card mb-3">
                      <div class="card-body p-2">
                        <div class="row">
                          <div class="col-6 text-end fw-bold">Total IDR:</div>
                          <div class="col-6 text-end" id="combined-idr-total">Rp 0</div>
                          <div class="col-6 text-end fw-bold">Total Valas (in Rp):</div>
                          <div class="col-6 text-end" id="combined-valas-total">Rp 0</div>
                          <div class="col-6 text-end fw-bold">Grand Total:</div>
                          <div class="col-6 text-end fw-bold" id="combined-grand-total">Rp 0</div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            
            <div class="modal-footer py-1 px-2 bg-light">
              <div class="btn-group btn-group-sm w-100" role="group">
                <button type="button" class="btn btn-outline-primary" id="prevTab">
                  <i class="bi bi-chevron-left me-1"></i> Previous
                </button>
                <button type="button" class="btn btn-outline-primary" id="nextTab">
                  Next <i class="bi bi-chevron-right ms-1"></i>
                </button>
              </div>
              <div class="d-flex w-100 mt-2">
                <button type="button" class="btn btn-success btn-sm flex-grow-1 me-1" id="saveBtn">
                  <i class="bi bi-save me-1"></i> Simpan
                </button>
                <button type="button" class="btn btn-secondary btn-sm flex-grow-1" data-bs-dismiss="modal">
                  <i class="bi bi-x-lg me-1"></i> Tutup
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>`;
      
      document.body.insertAdjacentHTML('beforeend', modalHTML);
      currentTripModal = new bootstrap.Modal(document.getElementById('angkutanDetailModal'));
      currentTripModal.show();
      
      // Initialize all event listeners and load data
      initModalEventListeners(id, trip);
      fetchIDRDenominations();
      loadDetailsData(trip.ID);
    })
    .catch(error => {
      console.error('Error:', error);
      showErrorToast('Failed to load trip details');
    });
}

function initModalEventListeners(id, trip) {
  // Tab navigation
  const prevTabBtn = document.getElementById('prevTab');
  const nextTabBtn = document.getElementById('nextTab');
  const tabList = [document.getElementById('idr-tab'), document.getElementById('valas-tab'), document.getElementById('details-tab')];
  
  function updateTabButtons() {
    const activeTab = document.querySelector('#angkutanTabs .nav-link.active');
    const activeIndex = tabList.findIndex(tab => tab === activeTab);
    
    prevTabBtn.disabled = activeIndex === 0;
    nextTabBtn.disabled = activeIndex === tabList.length - 1;
  }
  
  prevTabBtn.addEventListener('click', () => {
    const activeTab = document.querySelector('#angkutanTabs .nav-link.active');
    const activeIndex = tabList.findIndex(tab => tab === activeTab);
    if (activeIndex > 0) {
      new bootstrap.Tab(tabList[activeIndex - 1]).show();
    }
  });
  
  nextTabBtn.addEventListener('click', () => {
    const activeTab = document.querySelector('#angkutanTabs .nav-link.active');
    const activeIndex = tabList.findIndex(tab => tab === activeTab);
    if (activeIndex < tabList.length - 1) {
      new bootstrap.Tab(tabList[activeIndex + 1]).show();
    }
  });
  
  document.getElementById('angkutanTabs').addEventListener('shown.bs.tab', updateTabButtons);
  updateTabButtons();
  
  // Add Valas button
  document.getElementById('addValasBtn')?.addEventListener('click', addNewValasCard);
  
  // Refresh button
  document.getElementById('refreshDetailsBtn')?.addEventListener('click', () => {
    loadDetailsData(trip.ID);
  });
  
  // Save button
  document.getElementById('saveBtn')?.addEventListener('click', () => {
    const formData = prepareSubmitData(trip.ID);
    submitData(formData, trip.ID);
  });
  
  // Add event listener for IDR denomination inputs
  document.getElementById('idr-denominations')?.addEventListener('input', (e) => {
    if (e.target.classList.contains('denomination-input')) {
      updateIDRTotal();
    }
  });
}

function updateIDRTotal() {
  const inputs = document.querySelectorAll('#idr-denominations .denomination-input');
  let total = 0;
  
  inputs.forEach(input => {
    const value = parseFloat(input.value) || 0;
    const denom = parseFloat(input.dataset.denom) || 0;
    total += value * denom;
  });
  
  document.getElementById('idr-total').textContent = `Rp ${total.toLocaleString('id-ID')}`;
}

function loadDetailsData(pIdHdr) {
  console.log('Starting loadDetailsData with pIdHdr:', pIdHdr);
  
  const idrTbody = document.getElementById('idr-details-body');
  const valasTbody = document.getElementById('valas-details-body');
  
  // Show loading states
  idrTbody.innerHTML = `<tr><td colspan="5" class="text-center py-3"><div class="spinner-border spinner-border-sm"></div></td></tr>`;
  valasTbody.innerHTML = `<tr><td colspan="5" class="text-center py-3"><div class="spinner-border spinner-border-sm"></div></td></tr>`;

  fetch(`https://drc.simcmbonline.com/erp/php/trip_cit/mobile/php/get_data_detail.php?p_id_hdr=${pIdHdr}`)
    .then(response => response.json())
    .then(data => {
      console.log('API Response Data:', data);
      
      idrTbody.innerHTML = '';
      valasTbody.innerHTML = '';
      
      let idrTotalNominal = 0;
      let valasTotalNominal = 0;
      let idrTotalQty = 0;
      let valasTotalQty = 0;

      let idrRowNumber = 1;
      let valasRowNumber = 1;

      // Process data rows
      data.rows.forEach((row, index) => {
        const nominal = parseFloat(row.TOTAL_NOMINAL) || 0;
        const qty = Number((row.TOTAL_LEMBAR || '0').toString().replace(/\./g, ''));

        // Display IDR rows
        if (row.VALUTA_KODE.startsWith('IDR')) {
          idrTotalNominal += nominal;
          idrTotalQty += qty;
          
          idrTbody.innerHTML += `
            <tr>
              <td class="text-center">${idrRowNumber++}</td>
              <td>${row.VALUTA_KODE}</td>
              <td class="text-end">${row.TOTAL_LEMBAR}</td>
              <td class="text-end">Rp ${nominal.toLocaleString('id-ID')}</td>
              <td class="text-center">
                <button class="btn btn-sm btn-outline-danger" onclick="deleteDetailItem(${row.ID}, ${pIdHdr})">
                  <i class="bi bi-trash"></i>
                </button>
              </td>
            </tr>`;
        } 
        // Display Valas (non-IDR) rows
        else {
          valasTotalNominal += nominal;
          valasTotalQty += qty;
          
          valasTbody.innerHTML += `
            <tr>
              <td class="text-center">${valasRowNumber++}</td>
              <td>${row.VALUTA_KODE}</td>
              <td class="text-end">${row.TOTAL_LEMBAR}</td>
              <td class="text-end">Rp ${nominal.toLocaleString('id-ID')}</td>
              <td class="text-center">
                <button class="btn btn-sm btn-outline-danger" onclick="deleteDetailItem(${row.ID}, ${pIdHdr})">
                  <i class="bi bi-trash"></i>
                </button>
              </td>
            </tr>`;
        }
      });
      

      // Update totals display
      document.getElementById('idr-total-quantity').textContent = idrTotalQty.toLocaleString('id-ID');
      document.getElementById('valas-total-quantity').textContent = valasTotalQty.toLocaleString('id-ID');
      document.getElementById('idr-total-nominal').textContent = `Rp ${idrTotalNominal.toLocaleString('id-ID')}`;
      document.getElementById('valas-total-nominal').textContent = `Rp ${valasTotalNominal.toLocaleString('id-ID')}`;
      document.getElementById('combined-idr-total').textContent = `Rp ${idrTotalNominal.toLocaleString('id-ID')}`;
      document.getElementById('combined-valas-total').textContent = `Rp ${valasTotalNominal.toLocaleString('id-ID')}`;
      document.getElementById('combined-grand-total').textContent = `Rp ${(idrTotalNominal + valasTotalNominal).toLocaleString('id-ID')}`;

      // Show empty states if no data
      if (idrRowNumber === 1) {
        idrTbody.innerHTML = `<tr><td colspan="5" class="text-center text-muted py-3">No IDR denominations found</td></tr>`;
      }
      
      if (valasRowNumber === 1) {
        valasTbody.innerHTML = `<tr><td colspan="5" class="text-center text-muted py-3">No foreign currencies found</td></tr>`;
      }
    })
    .catch(error => {
      console.error('Error:', error);
      idrTbody.innerHTML = `<tr><td colspan="5" class="text-center text-danger py-3">Error loading IDR details</td></tr>`;
      valasTbody.innerHTML = `<tr><td colspan="5" class="text-center text-danger py-3">Error loading Valas details</td></tr>`;
    });
}

function fetchIDRDenominations() {
  fetch('https://drc.simcmbonline.com/erp/php/trip_cit/mobile/php/get_valuta_idr.php')
    .then(response => {
      if (!response.ok) throw new Error('Network response was not ok');
      return response.json();
    })
    .then(data => {
      const tbody = document.getElementById('idr-denominations');

      if (data.status && data.data?.length > 0) {
        tbody.innerHTML = data.data.map(item => `
          <tr>
            <td class="text-center">${item.denom}</td>
            <td class="text-center">Rp ${parseInt(item.denom).toLocaleString('id-ID')}</td>
            <td class="text-center">
              <input type="number" class="form-control form-control-sm text-end denomination-input" 
                     name="idr_${item.denom}" data-denom="${item.denom}"
                     placeholder="0" min="0" step="1" value="0">
            </td>
          </tr>
        `).join('');
      } else {
        tbody.innerHTML = `
          <tr>
            <td colspan="3" class="text-center text-warning">
              No IDR denominations found.
            </td>
          </tr>
        `;
      }
      
      // Initialize total calculation
      updateIDRTotal();
    })
    .catch(error => {
      console.error('Error fetching IDR denominations:', error);
      document.getElementById('idr-denominations').innerHTML = `
        <tr>
          <td colspan="3" class="text-center text-danger">
            Failed to load data: ${error.message}
          </td>
        </tr>
      `;
    });
}

function addNewValasCard() {
  fetch('https://drc.simcmbonline.com/erp/php/trip_cit/mobile/php/get_valas_kode.php')
    .then(response => {
      if (!response.ok) throw new Error('Network response was not ok');
      return response.json();
    })
    .then(data => {
      if (data.status && data.data) {
        const emptyState = document.getElementById('valas-empty-state');
        if (emptyState) emptyState.style.display = 'none';
        
        const cardId = 'valas-card-' + Date.now();
        const cardHTML = `
          <div class="card valas-card" id="${cardId}">
            <div class="card-header py-1 px-2 d-flex justify-content-between align-items-center">
              <span class="small">New Currency</span>
              <button type="button" class="btn-close btn-close-sm" aria-label="Close" data-card-id="${cardId}"></button>
            </div>
            <div class="card-body p-2">
              <div class="row g-2">
                <div class="col-md-6">
                  <label class="form-label small mb-1">Currency Code</label>
                  <select class="form-select form-select-sm valas-kode">
                    ${data.data}
                  </select>
                  <input type="hidden" class="valas-denom" value="1">
                </div>
                <div class="col-md-6">
                  <label class="form-label small mb-1">Quantity</label>
                  <input type="text" class="form-control form-control-sm text-end valas-jumlah" 
                         placeholder="0" min="0" value="0" oninput="formatCurrency(this)">
                </div>
              </div>
            </div>
          </div>
        `;
        
        const container = document.getElementById('valas-container');
        const addBtn = document.getElementById('addValasBtn');
        container.insertBefore(createElementFromHTML(cardHTML), addBtn);
        
        const card = document.getElementById(cardId);
        const closeBtn = card.querySelector('.btn-close');
        const kodeSelect = card.querySelector('.valas-kode');
        const denomInput = card.querySelector('.valas-denom');
        
        // Always set denomination to 1 for all currencies
        kodeSelect.addEventListener('change', function() {
          denomInput.value = '1';
        });
        
        closeBtn.addEventListener('click', function() {
          const cardId = this.getAttribute('data-card-id');
          const card = document.getElementById(cardId);
          if (card) {
            card.remove();
            const valasCards = document.querySelectorAll('.valas-card');
            if (valasCards.length === 0 && emptyState) {
              emptyState.style.display = 'block';
            }
          }
        });
      } else {
        console.error('Invalid data format:', data);
        alert('Failed to load currency codes');
      }
    })
    .catch(error => {
      console.error('Error loading currency codes:', error);
      alert('Failed to load currency codes: ' + error.message);
    });
}

function prepareSubmitData(pIdHdr) {
  const formData = new FormData();
  formData.append('p_id3', pIdHdr);
  
  const p_valuta_kode3 = [];
  const p_denom3 = [];
  const p_total_lembar3_fix = [];

  // Process IDR denominations
  const idrInputs = document.querySelectorAll('#idr-denominations input.denomination-input');
  idrInputs.forEach(input => {
    const value = input.value.trim();
    const denom = input.dataset.denom;
    
    if (value && value !== '0' && denom) {
      p_valuta_kode3.push('IDR');
      p_denom3.push(`${denom}#*#Rp ${denom}`);
      p_total_lembar3_fix.push(value);
    }
  });

  // Process Valas currencies
  const valasCards = document.querySelectorAll('.valas-card');
  valasCards.forEach(card => {
    const kodeSelect = card.querySelector('.valas-kode');
    const jumlahInput = card.querySelector('.valas-jumlah');
    const denomInput = card.querySelector('.valas-denom');
    
    if (kodeSelect && jumlahInput && denomInput) {
      const kode = kodeSelect.value;
      const jumlah = jumlahInput.value.replace(/\./g, ''); // Remove thousand separators
      const denom = denomInput.value;
      
      if (kode && jumlah && jumlah !== '0') {
        p_valuta_kode3.push(kode);
        p_denom3.push(`${denom}#*#${kode} ${denom}`);
        p_total_lembar3_fix.push(jumlah);
      }
    }
  });

  // Log the data before submitting
  console.log('Data to be submitted:', {
    p_id3: pIdHdr,
    p_valuta_kode3: p_valuta_kode3,
    p_denom3: p_denom3,
    p_total_lembar3_fix: p_total_lembar3_fix
  });

  // Add arrays to formData
  p_valuta_kode3.forEach((value, index) => {
    formData.append(`p_valuta_kode3[${index}]`, value);
  });
  
  p_denom3.forEach((value, index) => {
    formData.append(`p_denom3[${index}]`, value);
  });
  
  p_total_lembar3_fix.forEach((value, index) => {
    formData.append(`p_total_lembar3_fix[${index}]`, value);
  });

  return formData;
}

function createElementFromHTML(htmlString) {
  const div = document.createElement('div');
  div.innerHTML = htmlString.trim();
  return div.firstChild;
}

function submitData(formData, pIdHdr) {
  fetch('https://drc.simcmbonline.com/erp/php/trip_cit/mobile/php/save_data_detail.php', {
    method: 'POST',
    body: formData
  })
  .then(response => {
    if (!response.ok) throw new Error('Network response was not ok');
    return response.json();
  })
  .then(data => {
    if (data.status) {
      showSaveSuccessToast(data.message);
      loadDetailsData(pIdHdr);
      
      // Switch to details tab after successful save
      const detailsTab = document.getElementById('details-tab');
      if (detailsTab) new bootstrap.Tab(detailsTab).show();
      
      // Reset IDR inputs
      const idrInputs = document.querySelectorAll('#idr-denominations input.denomination-input');
      idrInputs.forEach(input => {
        input.value = '0';
      });
      updateIDRTotal();
    } else {
      showErrorToast(data.message || 'Failed to save data');
    }
  })
  .catch(error => {
    console.error('Error submitting data:', error);
    showErrorToast('Failed to submit data. Please try again.');
  });
}

function deleteDetailItem(detailId, pIdHdr) {
  if (!confirm('Are you sure you want to delete this item?')) return;

  // Create form data to send the ID
  const formData = new FormData();
  formData.append('p_id', detailId);

  fetch('https://drc.simcmbonline.com/erp/php/trip_cit/mobile/php/delete_data_detail.php', {
    method: 'POST',
    body: formData
  })
  .then(response => {
    if (!response.ok) throw new Error('Network response was not ok');
    return response.json();
  })
  .then(data => {
    if (data.status) {
      showSaveSuccessToast(data.message);
      loadDetailsData(pIdHdr);
    } else {
      showErrorToast(data.message || 'Failed to delete item');
    }
  })
  .catch(error => {
    console.error('Error deleting item:', error);
    showErrorToast('Failed to delete item. Please try again.');
  });
}

function showSaveSuccessToast(message = 'Data saved successfully!') {
  const toastHTML = `
    <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
      <div class="toast show" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="toast-header bg-success text-white py-1 px-2">
          <strong class="me-auto small">Success</strong>
          <button type="button" class="btn-close btn-close-white btn-sm" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body small">${message}</div>
      </div>
    </div>
  `;
  document.body.insertAdjacentHTML('beforeend', toastHTML);
  setTimeout(() => document.querySelector('.toast')?.remove(), 3500);
}

function showErrorToast(message) {
  const toastHTML = `
    <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
      <div class="toast show" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="toast-header bg-danger text-white py-1 px-2">
          <strong class="me-auto small">Error</strong>
          <button type="button" class="btn-close btn-close-white btn-sm" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body small">${message}</div>
      </div>
    </div>
  `;
  document.body.insertAdjacentHTML('beforeend', toastHTML);
  setTimeout(() => document.querySelector('.toast')?.remove(), 3500);
}

// Make functions available globally
window.showAngkutanDetails = showAngkutanDetails;
window.deleteDetailItem = deleteDetailItem;