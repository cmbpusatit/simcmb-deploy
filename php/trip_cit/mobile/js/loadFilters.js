function loadJenisFilter() {
  // Use absolute path to avoid confusion
  const apiUrl = '/erp/php/trip_cit/mobile/php/get_jenis_options.php';
  
  fetch(apiUrl, {
    headers: {
      'Accept': 'application/json',
      'Content-Type': 'application/json'
    }
  })
  .then(response => {
    // First check if the response is OK (200-299)
    if (!response.ok) {
      throw new Error(`HTTP error! status: ${response.status}`);
    }
    
    // Check content type to ensure it's JSON
    const contentType = response.headers.get('content-type');
    if (!contentType || !contentType.includes('application/json')) {
      throw new Error("Response wasn't JSON");
    }
    
    return response.json();
  })
  .then(data => {
    if(data.status) {
      document.getElementById('jenisFilter').innerHTML = data.data;
    } else {
      throw new Error(data.message || 'Unknown error from server');
    }
  })
  .catch(error => {
    console.error('Fetch Error:', error);
    document.getElementById('jenisFilter').innerHTML = `
      <option value="">Error: ${error.message}</option>
    `;
  });
}

document.addEventListener('DOMContentLoaded', loadJenisFilter);

function loadVendorFilter() {
  fetch('/erp/php/trip_cit/mobile/php/get_vendor_options.php')
    .then(response => {
      if (!response.ok) throw new Error('HTTP Error: ' + response.status);
      return response.json();
    })
    .then(data => {
      if (data.status) {
        document.getElementById('vendorFilter').innerHTML = data.data;
      } else {
        throw new Error(data.message);
      }
    })
    .catch(error => {
      console.error('Error loading vendor filter:', error);
      document.getElementById('vendorFilter').innerHTML =
        `<option value="">Error: ${error.message}</option>`;
    });
}

document.addEventListener('DOMContentLoaded', loadVendorFilter);

function applyFilters() {
  const jenisFilter = document.getElementById('jenisFilter');
  const vendorFilter = document.getElementById('vendorFilter');
  const dateInputs = document.querySelectorAll('input[type="date"]');

  currentFilters = {
    jenis: jenisFilter ? jenisFilter.value : '',
    vendor: vendorFilter ? vendorFilter.value : '',
    startDate: dateInputs[0] ? dateInputs[0].value : '',
    endDate: dateInputs[1] ? dateInputs[1].value : ''
  };

  // Reset to first page when applying new filters
  currentPage = 1;
  loadTableData(currentPage);
}

function buildFilterQueryString() {
  let queryParams = `page=${currentPage}&per_page=${itemsPerPage}`;
  
  if (currentFilters.jenis) {
    queryParams += `&jenis=${encodeURIComponent(currentFilters.jenis)}`;
  }
  
  if (currentFilters.vendor) {
    queryParams += `&vendor=${encodeURIComponent(currentFilters.vendor)}`;
  }
  
  if (currentFilters.startDate) {
    queryParams += `&start_date=${encodeURIComponent(currentFilters.startDate)}`;
  }
  
  if (currentFilters.endDate) {
    queryParams += `&end_date=${encodeURIComponent(currentFilters.endDate)}`;
  }
  
  return queryParams;
}