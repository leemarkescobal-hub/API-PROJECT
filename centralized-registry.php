<?php
require_once __DIR__ . '/includes/page-init.php';
page_require_user(['officer', 'admin'], 'officer-login.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#f2f5fa">
  <link rel="icon" type="image/png" href="assets/logo.png">
  <title>Centralized Registry | TURISTA</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">  <link href="assets/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="assets/css/turista.css" rel="stylesheet">
  
</head>
<body class="page-centralized-registry">
  <div class="app-shell">
    <aside class="sidebar" aria-label="Officer dashboard navigation">
      <a class="brand text-decoration-none" href="officer-dashboard.php#overview" aria-label="Municipal dashboard">
        <img src="assets/logo.png" alt="" class="brand-logo">
        <span><img src="assets/turistatext.png" alt="TURISTA" class="brand-wordmark"><span class="brand-subtitle">Santa Monica, Siargao</span></span>
      </a>
      <div class="user-box">
        <img src="assets/santamonica.png" alt="Santa Monica seal" class="avatar">
        <div><div class="user-name" data-officer-name>Loading officer…</div><span class="user-role" data-officer-role>Municipal officer</span><div class="user-office">Santa Monica</div><button class="officer-profile-link" type="button" aria-haspopup="dialog" aria-controls="officer-profile-dialog" data-officer-profile-open>View profile</button></div>
      </div>
      <div class="nav-label"><span>Municipal workspace</span><span>6 modules</span></div>
      <nav class="side-nav">
        <a class="side-link" href="officer-dashboard.php#overview"><i class="bi bi-grid-1x2"></i><span>Municipal Dashboard</span></a>
        <a class="side-link" href="homestay-registrations.php"><i class="bi bi-house-add"></i><span>New Homestay Registrations</span></a>
        <a class="side-link" href="monthly-report.php"><i class="bi bi-file-earmark-bar-graph"></i><span>Report</span></a>
        <a class="side-link active" href="centralized-registry.php" aria-current="page"><i class="bi bi-people"></i><span>Centralized Registry</span></a>
        <a class="side-link" href="homestay-directory.php"><i class="bi bi-house"></i><span>Homestays Directory</span></a>
        <a class="side-link" href="analytics.php"><i class="bi bi-graph-up-arrow"></i><span>Tourism Analytics</span></a>
      </nav>
      <a class="side-exit" id="officer-sign-out" href="officer-login.php"><i class="bi bi-box-arrow-left me-1"></i>Sign out</a>
    </aside>

    <main class="main">
      <header class="topbar">
        <div class="title-group">
          <div class="title-icon" aria-hidden="true"><i class="bi bi-person-vcard-fill"></i></div>
          <div><span class="topbar-kicker">Municipal tourism office</span><h1>Centralized Registry</h1><p>Tourist arrivals reported across municipal homestays</p></div>
        </div>
        <span class="connection-badge"><i class="bi bi-shield-check me-1"></i>Officer-only municipal records</span>
      </header>

      <div class="content">
        <div class="notice" role="status"><i class="bi bi-info-circle" aria-hidden="true"></i><span>Guest stays reported by approved homestays are read-only to municipal staff. Visitor categories are based on the saved nationality counts.</span></div>

        <section class="stats-grid" aria-label="Tourist arrival overview">
          <article class="stat-card"><span class="stat-label">Tourist arrivals</span><i class="stat-icon bi bi-person-hearts" aria-hidden="true"></i><strong class="stat-value" id="arrival-total">0</strong><small class="stat-note">All listed guest arrivals</small></article>
          <article class="stat-card"><span class="stat-label">Homestays reporting</span><i class="stat-icon bi bi-house-heart-fill" aria-hidden="true"></i><strong class="stat-value" id="homestay-total">0</strong><small class="stat-note">Properties with arrival entries</small></article>
          <article class="stat-card"><span class="stat-label">Domestic visitors</span><i class="stat-icon bi bi-geo-alt-fill" aria-hidden="true"></i><strong class="stat-value" id="domestic-total">0</strong><small class="stat-note">Filipino nationality counts</small></article>
          <article class="stat-card"><span class="stat-label">International visitors</span><i class="stat-icon bi bi-globe-asia-australia" aria-hidden="true"></i><strong class="stat-value" id="international-total">0</strong><small class="stat-note">Other nationality counts</small></article>
        </section>

        <section class="registry-card" aria-labelledby="registry-title">
          <header class="registry-heading">
            <div><h2 id="registry-title">Central tourist arrival register</h2><p>Guest records submitted by homestays across Santa Monica.</p></div>
            <div class="heading-actions">
              <button class="btn btn-light border" type="button" id="export-csv"><i class="bi bi-download me-1"></i>Export arrivals</button>
              <button class="btn btn-teal" type="button" id="add-arrival" hidden><i class="bi bi-plus-lg me-1"></i>Add arrival</button>
            </div>
          </header>
          <div class="filters" role="search" aria-label="Filter tourist arrivals">
            <div class="search-wrap"><i class="bi bi-search" aria-hidden="true"></i><input class="form-control" id="registry-search" type="search" placeholder="Search guest, homestay, nationality, or ID" aria-label="Search arrivals"></div>
            <select class="form-select" id="homestay-filter" aria-label="Filter by homestay"><option value="">All homestays</option></select>
            <select class="form-select" id="visitor-type-filter" aria-label="Filter by visitor type">
              <option value="">Domestic and international</option><option value="Domestic">Domestic</option><option value="International">International</option><option value="Mixed">Mixed</option>
            </select>
            <button class="btn btn-light border reset-btn" type="button" id="reset-filters"><i class="bi bi-arrow-counterclockwise me-1"></i>Reset</button>
          </div>
          <div class="table-meta"><span>Showing <strong id="visible-count">0</strong> of <strong id="total-count">0</strong> arrivals</span><span><i class="bi bi-sort-down me-1"></i>Most recent arrivals first · table scrolls horizontally on small screens</span></div>
          <div class="table-wrap">
            <table class="registry-table">
              <thead>
                <tr><th scope="col">Tourist / Record ID</th><th scope="col">Homestay / Barangay</th><th scope="col">Nationality breakdown</th><th scope="col">Age / Gender</th><th scope="col">Arrival</th><th scope="col">Departure</th><th scope="col">Stay status</th><th scope="col">Details</th></tr>
              </thead>
              <tbody id="registry-rows"></tbody>
            </table>
          </div>
          <footer class="registry-footer"><span><i class="bi bi-shield-exclamation me-1"></i>Guest details are personal information. Access is limited to authorized municipal staff.</span><span>Owner-submitted records are read-only here.</span></footer>
        </section>
        <div id="action-message" role="status" aria-live="polite"></div>
        <div class="bottom-links"><a class="back-link" href="officer-dashboard.php"><i class="bi bi-arrow-left me-1"></i>Back to municipal dashboard</a><a class="back-link" href="monthly-report.php">Open report <i class="bi bi-arrow-right ms-1"></i></a></div>
      </div>
      <footer class="app-footer">
        <div><strong>TURISTA · Santa Monica Homestay Tourism Monitoring System</strong><span>Municipal Tourism Office · Local Government Unit of Santa Monica, Siargao Island</span></div>
        <span>Central tourist arrival register<br>Owner-submitted guest stays from approved properties.</span>
      </footer>
    </main>
  </div>

  <dialog id="arrival-dialog" aria-labelledby="arrival-dialog-title">
    <form id="arrival-form">
      <header class="dialog-header">
        <div><h2 id="arrival-dialog-title">Add tourist arrival</h2><p>Municipal staff review guest stays submitted by approved homestays; this form is not a separate saved record.</p></div>
        <button class="dialog-close" type="button" data-close-dialog aria-label="Close dialog"><i class="bi bi-x-lg"></i></button>
      </header>
      <div class="dialog-body">
        <div class="field full"><label for="new-name">Tourist full name</label><input class="form-control" id="new-name" name="name" required maxlength="100" autocomplete="name"></div>
        <div class="field full"><label for="new-homestay">Homestay</label><select class="form-select" id="new-homestay" name="homestay" required></select></div>
        <div class="field"><label for="new-barangay">Barangay</label><input class="form-control" id="new-barangay" name="barangay" readonly required></div>
        <div class="field"><label for="new-visitor-type">Visitor type</label><select class="form-select" id="new-visitor-type" name="visitorType" required><option value="Domestic">Domestic</option><option value="International">International</option></select></div>
        <div class="field full"><label for="new-origin">Province / country of residence</label><input class="form-control" id="new-origin" name="origin" required maxlength="100" placeholder="e.g., Surigao del Norte or Japan"></div>
        <div class="field"><label for="new-age-group">Age group</label><select class="form-select" id="new-age-group" name="ageGroup" required><option value="Under 18">Under 18</option><option value="18–24">18–24</option><option value="25–34" selected>25–34</option><option value="35–44">35–44</option><option value="45–54">45–54</option><option value="55–64">55–64</option><option value="65+">65+</option></select></div>
        <div class="field"><label for="new-gender">Gender</label><select class="form-select" id="new-gender" name="gender" required><option value="Female">Female</option><option value="Male">Male</option><option value="Prefer not to say">Prefer not to say</option></select></div>
        <div class="field"><label for="new-arrival">Arrival date</label><input class="form-control" id="new-arrival" name="arrival" type="date" required></div>
        <div class="field"><label for="new-departure">Departure date</label><input class="form-control" id="new-departure" name="departure" type="date" required></div>
      </div>
      <footer class="dialog-actions"><button class="btn btn-light border" type="button" data-close-dialog>Cancel</button><button class="btn btn-teal" type="submit">Add temporary arrival</button></footer>
    </form>
  </dialog>
  <dialog id="details-dialog" aria-labelledby="details-title">
    <header class="dialog-header">
      <div><h2 id="details-title">Tourist arrival details</h2><p id="details-id"></p></div>
      <button class="dialog-close" type="button" data-close-dialog aria-label="Close dialog"><i class="bi bi-x-lg"></i></button>
    </header>
    <div class="detail-grid" id="details-grid"></div>
    <footer class="dialog-actions"><button class="btn btn-light border" type="button" data-close-dialog>Close</button></footer>
  </dialog>
  <?php require __DIR__ . '/includes/officer-profile-dialog.php'; ?>

  <script src="assets/js/turista-store.js"></script>
  <script src="assets/js/turista-officer.js"></script>
  <script src="assets/js/turista-ui.js"></script>
  <script>
    /* The registry is derived from approved owner guest stays. */
    const homestays = [];
    const records   = [];
    const rows = document.getElementById('registry-rows');
    const searchInput = document.getElementById('registry-search');
    const homestayFilter = document.getElementById('homestay-filter');
    const visitorTypeFilter = document.getElementById('visitor-type-filter');
    const actionMessage = document.getElementById('action-message');
    const arrivalDialog = document.getElementById('arrival-dialog');
    const detailsDialog = document.getElementById('details-dialog');
    const arrivalForm = document.getElementById('arrival-form');

    function fillHomestayOptions(select) {
      homestays.forEach(function (homestay) {
        const option = document.createElement('option');
        option.value = homestay.name;
        option.textContent = homestay.name;
        select.append(option);
      });
    }
    fillHomestayOptions(homestayFilter);
    fillHomestayOptions(document.getElementById('new-homestay'));
    const newHomestaySelect = document.getElementById('new-homestay');
    const newBarangayInput = document.getElementById('new-barangay');

    function updateNewBarangay() {
      const homestay = homestays.find(function (item) { return item.name === newHomestaySelect.value; });
      newBarangayInput.value = homestay ? homestay.barangay : '';
    }
    newHomestaySelect.addEventListener('change', updateNewBarangay);
    updateNewBarangay();

    function updateStats() {
      const totalGuests  = records.reduce(function (sum, r) { return sum + (r.guests || 1); }, 0);
      const domesticCount = records.reduce(function (sum, record) {
        return sum + (Number(record.domesticGuests) || 0);
      }, 0);
      const internationalCount = records.reduce(function (sum, record) {
        return sum + (Number(record.internationalGuests) || 0);
      }, 0);
      window.TURISTA_UI.animateCount(document.getElementById('arrival-total'), totalGuests);
      window.TURISTA_UI.animateCount(document.getElementById('homestay-total'), new Set(records.map(function (r) { return r.homestay; })).size);
      window.TURISTA_UI.animateCount(document.getElementById('domestic-total'), domesticCount);
      window.TURISTA_UI.animateCount(document.getElementById('international-total'), internationalCount);
    }

    function getStayStatus(record) {
      const today = new Date();
      today.setHours(0, 0, 0, 0);
      const arrival = new Date(record.arrival + 'T00:00:00');
      const departure = new Date(record.departure + 'T00:00:00');
      if (arrival > today) return 'Scheduled';
      if (departure <= today) return 'Checked out';
      return 'Checked in';
    }

    function formatDate(date) {
      return new Date(date + 'T00:00:00').toLocaleDateString('en-PH', { day: 'numeric', month: 'short', year: 'numeric' });
    }

    function renderRecords() {
      const query = searchInput.value.trim().toLowerCase();
      const selectedHomestay = homestayFilter.value;
      const selectedVisitorType = visitorTypeFilter.value;
      const filtered = records.filter(function (record) {
        const searchable = [record.id, record.name, record.homestay, record.barangay, record.nationalitySummary, record.visitorType].join(' ').toLowerCase();
        const matchesVisitorType = !selectedVisitorType || record.visitorType === selectedVisitorType ||
          (record.visitorType === 'Mixed' && ['Domestic', 'International'].includes(selectedVisitorType));
        return (!query || searchable.includes(query)) && (!selectedHomestay || record.homestay === selectedHomestay) && matchesVisitorType;
      }).sort(function (first, second) {
        return second.arrival.localeCompare(first.arrival);
      });
      rows.replaceChildren();
      filtered.forEach(function (record) {
        const row = document.createElement('tr');
        const nameCell = document.createElement('td');
        const name = document.createElement('span');
        name.className = 'listing-name';
        name.textContent = record.name;
        const id = document.createElement('span');
        id.className = 'listing-id';
        id.textContent = record.id;
        nameCell.append(name, id);
        const homestayCell = document.createElement('td');
        const homestayName = document.createElement('span');
        homestayName.className = 'listing-name';
        homestayName.textContent = record.homestay;
        const barangay = document.createElement('span');
        barangay.className = 'listing-id';
        barangay.textContent = 'Brgy. ' + record.barangay;
        homestayCell.append(homestayName, barangay);
        const nationalityCell = document.createElement('td');
        nationalityCell.textContent = record.nationalitySummary || 'Not recorded';
        const visitorType = document.createElement('span');
        visitorType.className = 'listing-id';
        visitorType.textContent = record.visitorType;
        nationalityCell.append(visitorType);
        const demographicCell = document.createElement('td');
        demographicCell.textContent = record.ageGroup;
        const gender = document.createElement('span');
        gender.className = 'listing-id';
        gender.textContent = record.gender;
        demographicCell.append(gender);
        const arrivalCell = document.createElement('td');
        arrivalCell.textContent = formatDate(record.arrival);
        const departureCell = document.createElement('td');
        departureCell.textContent = formatDate(record.departure);
        const statusCell = document.createElement('td');
        const status = getStayStatus(record);
        const statusBadge = document.createElement('span');
        statusBadge.className = 'status-pill ' + (status === 'Checked in' ? 'status-active' : status === 'Scheduled' ? 'status-review' : 'status-inactive');
        const statusIcon = document.createElement('i');
        statusIcon.className = 'bi ' + (status === 'Checked in' ? 'bi-check-circle-fill' : status === 'Scheduled' ? 'bi-clock-fill' : 'bi-check-circle');
        statusIcon.setAttribute('aria-hidden', 'true');
        const statusText = document.createElement('span');
        statusText.textContent = status;
        statusBadge.append(statusIcon, statusText);
        statusCell.append(statusBadge);
        const actionCell = document.createElement('td');
        const action = document.createElement('button');
        action.className = 'row-action';
        action.type = 'button';
        const actionIcon = document.createElement('i');
        actionIcon.className = 'bi bi-arrow-up-right-square';
        actionIcon.setAttribute('aria-hidden', 'true');
        const actionText = document.createElement('span');
        actionText.textContent = 'View details';
        action.append(actionText, actionIcon);
        action.setAttribute('aria-label', 'View arrival details for ' + record.name);
        action.addEventListener('click', function () { showDetails(record); });
        actionCell.append(action);
        row.append(nameCell, homestayCell, nationalityCell, demographicCell, arrivalCell, departureCell, statusCell, actionCell);
        rows.append(row);
      });
      if (!filtered.length) {
        const row = document.createElement('tr');
        const cell = document.createElement('td');
        cell.className = 'empty-state';
        cell.colSpan = 8;
        cell.textContent = 'No records match your search or filters.';
        row.append(cell);
        rows.append(row);
      }
      document.getElementById('visible-count').textContent = String(filtered.length);
      document.getElementById('total-count').textContent = String(records.length);
      updateStats();
    }

    function showDetails(record) {
      document.getElementById('details-id').textContent = 'Arrival record ' + record.id;
      const details = [
        ['Tourist', record.name],
        ['Homestay', record.homestay],
        ['Barangay', record.barangay],
        ['Visitor type', record.visitorType],
        ['Nationalities', record.nationalitySummary || 'Not recorded'],
        ['Age group', record.ageGroup],
        ['Gender', record.gender],
        ['Arrival date', formatDate(record.arrival)],
        ['Departure date', formatDate(record.departure)],
        ['Stay status', getStayStatus(record)],
        ['Party size', String(record.guests)],
        ['Record source', 'Guest stay submitted by the homestay owner and stored in the TURISTA database']
      ];
      const grid = document.getElementById('details-grid');
      grid.replaceChildren();
      details.forEach(function (detail) {
        const item = document.createElement('div');
        item.className = 'detail-item';
        const label = document.createElement('span');
        label.textContent = detail[0];
        const value = document.createElement('strong');
        value.textContent = detail[1];
        item.append(label, value);
        grid.append(item);
      });
      detailsDialog.showModal();
    }

    [searchInput, homestayFilter, visitorTypeFilter].forEach(function (control) {
      control.addEventListener(control === searchInput ? 'input' : 'change', renderRecords);
    });
    document.getElementById('reset-filters').addEventListener('click', function () {
      searchInput.value = '';
      homestayFilter.value = '';
      visitorTypeFilter.value = '';
      renderRecords();
    });
    document.getElementById('add-arrival').addEventListener('click', function () {
      arrivalForm.reset();
      updateNewBarangay();
      const today = new Date();
      const tomorrow = new Date(today);
      tomorrow.setDate(tomorrow.getDate() + 1);
      const toInputDate = function (date) {
        return [date.getFullYear(), String(date.getMonth() + 1).padStart(2, '0'), String(date.getDate()).padStart(2, '0')].join('-');
      };
      document.getElementById('new-arrival').value = toInputDate(today);
      document.getElementById('new-departure').value = toInputDate(tomorrow);
      arrivalDialog.showModal();
    });
    arrivalForm.addEventListener('submit', function (event) {
      event.preventDefault();
      const formData = new FormData(arrivalForm);
      const newRecord = {
        id: 'SM-GST-' + String(Date.now()).slice(-6),
        name: String(formData.get('name')).trim(),
        homestay: String(formData.get('homestay')),
        barangay: String(formData.get('barangay')),
        visitorType: String(formData.get('visitorType')),
        origin: String(formData.get('origin')).trim(),
        ageGroup: String(formData.get('ageGroup')),
        gender: String(formData.get('gender')),
        arrival: String(formData.get('arrival')),
        departure: String(formData.get('departure'))
      };
      if (!newRecord.name || !newRecord.homestay || !newRecord.barangay || !newRecord.origin || !newRecord.arrival || !newRecord.departure) {
        actionMessage.textContent = 'Complete the required guest, homestay, origin, and stay-date fields.';
        return;
      }
      if (newRecord.departure <= newRecord.arrival) {
        actionMessage.textContent = 'Departure date must be after the arrival date.';
        return;
      }
      records.unshift(newRecord);
      searchInput.value = '';
      homestayFilter.value = '';
      visitorTypeFilter.value = '';
      arrivalDialog.close();
      actionMessage.textContent = 'Temporary tourist arrivals are not saved. Use an approved homestay guest record.';
      renderRecords();
    });
    document.getElementById('export-csv').addEventListener('click', function () {
      const query = searchInput.value.trim().toLowerCase();
      const filtered = records.filter(function (record) {
        const searchable = [record.id, record.name, record.homestay, record.barangay, record.nationalitySummary, record.visitorType].join(' ').toLowerCase();
        const selectedVisitorType = visitorTypeFilter.value;
        const matchesVisitorType = !selectedVisitorType || record.visitorType === selectedVisitorType ||
          (record.visitorType === 'Mixed' && ['Domestic', 'International'].includes(selectedVisitorType));
        return (!query || searchable.includes(query)) && (!homestayFilter.value || record.homestay === homestayFilter.value) && matchesVisitorType;
      });
      const escapeCsv = function (value) { return '"' + String(value).replace(/"/g, '""') + '"'; };
      const lines = [
        ['Arrival Record ID', 'Tourist Name', 'Homestay', 'Barangay', 'Visitor Type', 'Nationality Breakdown', 'Age Group', 'Gender', 'Arrival Date', 'Departure Date', 'Stay Status'].map(escapeCsv).join(',')
      ].concat(filtered.map(function (record) {
        return [record.id, record.name, record.homestay, record.barangay, record.visitorType, record.nationalitySummary, record.ageGroup, record.gender, record.arrival, record.departure, getStayStatus(record)].map(escapeCsv).join(',');
      }));
      const blob = new Blob(['\uFEFF' + lines.join('\r\n')], { type: 'text/csv;charset=utf-8' });
      const url = URL.createObjectURL(blob);
      const link = document.createElement('a');
      link.href = url;
      link.download = 'turista-central-tourist-arrivals.csv';
      document.body.append(link);
      link.click();
      link.remove();
      URL.revokeObjectURL(url);
      actionMessage.textContent = 'Exported ' + filtered.length + ' database guest stay records to CSV.';
    });
    document.querySelectorAll('[data-close-dialog]').forEach(function (button) {
      button.addEventListener('click', function () { button.closest('dialog').close(); });
    });
    [arrivalDialog, detailsDialog].forEach(function (dialog) {
      dialog.addEventListener('click', function (event) {
        if (event.target === dialog) dialog.close();
      });
    });
    // Show loading state immediately
    (function () {
      const loadingRow = document.createElement('tr');
      const loadingCell = document.createElement('td');
      loadingCell.colSpan = 8;
      loadingCell.className = 'empty-state';
      loadingCell.textContent = 'Loading guest stay records…';
      loadingRow.append(loadingCell);
      rows.append(loadingRow);
    }());

    // Remove the "add arrival" dialog — officers view only, owners submit records
    document.getElementById('arrival-dialog').remove();
    const addBtn = document.getElementById('add-arrival');
    if (addBtn) addBtn.remove();

    // Load approved guest stays from the database.
    window.TURISTA_OFFICER.requireOfficer().then(async function (officer) {
      if (!officer) return;
      try {
        const data = await window.TURISTA_API.request('municipal-data');

        // Populate homestay list from approved properties only
        data.properties
          .filter(function (p) { return p.reviewStatus === 'approved'; })
          .forEach(function (p) {
            homestays.push({ name: p.name, barangay: p.barangay, id: p.id });
          });

        // Populate registry rows from approved properties.
        data.guests.forEach(function (guest) {
          const domesticGuests = (Number(guest.domesticMale) || 0) + (Number(guest.domesticFemale) || 0);
          const internationalGuests = (Number(guest.internationalMale) || 0) + (Number(guest.internationalFemale) || 0);
          const nationalities = Array.isArray(guest.nationalities) ? guest.nationalities : [];
          const maleGuests = nationalities.length
            ? nationalities.reduce(function (sum, entry) { return sum + (Number(entry.male) || 0); }, 0)
            : (Number(guest.domesticMale) || 0) + (Number(guest.internationalMale) || 0);
          const femaleGuests = nationalities.length
            ? nationalities.reduce(function (sum, entry) { return sum + (Number(entry.female) || 0); }, 0)
            : (Number(guest.domesticFemale) || 0) + (Number(guest.internationalFemale) || 0);
          const nationalitySummary = nationalities.map(function (entry) {
            return entry.nationality + ' (M' + entry.male + '/F' + entry.female + ')';
          }).join(' · ');
          records.push({
            id:          guest.id,
            name:        guest.name,
            homestay:    guest.propertyName,
            propertyId:  guest.propertyId,
            barangay:    guest.barangay,
            nationalitySummary: nationalitySummary,
            visitorType: domesticGuests > 0 && internationalGuests > 0 ? 'Mixed' :
              domesticGuests > 0 ? 'Domestic' : internationalGuests > 0 ? 'International' : '—',
            domesticGuests: domesticGuests,
            internationalGuests: internationalGuests,
            ageGroup:    '—',
            gender:      'Male: ' + maleGuests + ' · Female: ' + femaleGuests,
            arrival:     guest.arrival,
            departure:   guest.departure,
            guests:      guest.guests
          });
        });

        // Rebuild the homestay filter from current database records.
        homestayFilter.replaceChildren(new Option('All homestays', ''));
        fillHomestayOptions(homestayFilter);

        actionMessage.textContent = records.length + ' guest stay record(s) loaded from the database.';
        updateStats();
        renderRecords();

      } catch (error) {
        actionMessage.textContent = error.message || 'Could not load guest records from the database.';
        console.error('Central registry load failed:', error);
        rows.replaceChildren();
        const errRow = document.createElement('tr');
        const errCell = document.createElement('td');
        errCell.colSpan = 8;
        errCell.className = 'empty-state';
        errCell.textContent = 'Could not load records: ' + (error.message || 'Unknown error');
        errRow.append(errCell);
        rows.append(errRow);
      }
    });
  </script>
</body>
</html>
