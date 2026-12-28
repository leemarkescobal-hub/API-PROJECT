<?php
require_once __DIR__ . '/includes/page-init.php';
page_require_approved_owner();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#f3f6fa">
  <link rel="icon" type="image/png" href="assets/logo.png">
  <title>Guest Logbook | TURISTA</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">  <link href="assets/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="assets/css/turista.css" rel="stylesheet">
  
</head>
<body class="page-homestay-guest-logbook">
  <div class="app-shell">
    <aside class="sidebar" aria-label="Homestay owner navigation">
      <a class="brand" href="index.php" aria-label="TURISTA home">
        <img src="assets/logo.png" alt="" class="brand-logo">
        <span><img src="assets/turistatext.png" alt="TURISTA" class="brand-wordmark"><span class="brand-subtitle">Santa Monica, Siargao</span></span>
      </a>
      <div class="owner-box"><img class="owner-avatar" id="owner-avatar" src="assets/logo.png" alt="Homestay owner profile photo"><div><span class="owner-role">Host portal</span><div class="owner-name" id="sidebar-owner">Owner workspace</div><div class="owner-property" id="sidebar-property">Property portal</div></div></div>
      <div class="nav-label"><span>Host workspace</span><span>4 features</span></div>
      <nav class="side-nav">
        <a class="side-link" href="homestay-dashboard.php"><i class="bi bi-grid-1x2"></i><span>Host Dashboard</span></a>
        <a class="side-link active" href="homestay-guest-logbook.php" aria-current="page"><i class="bi bi-journal-text"></i><span>Guest Logbook</span><span class="nav-count" id="guest-log-count">0</span></a>
        <a class="side-link" href="property-rooms.php"><i class="bi bi-house"></i><span>Property &amp; Rooms</span></a>
        <a class="side-link" href="homestay-monthly-report.php"><i class="bi bi-file-earmark-bar-graph"></i><span>Monthly Report</span></a>
      </nav>
      <div class="sidebar-note"><strong><i class="bi bi-info-circle me-1"></i>Database records</strong><br>Guest stays are stored in the TURISTA database.</div>
      <a class="side-exit" id="sign-out" href="index.php"><i class="bi bi-box-arrow-left me-1"></i>Sign out</a>
    </aside>
    <main class="main">
      <header class="topbar">
        <div class="title-group"><div class="title-icon"><i class="bi bi-journal-check"></i></div><div><h1>Homestay Guest Logbook</h1><p id="property-subtitle">Guest arrivals and stay records</p></div></div>
        <div class="topbar-actions"><span class="today-chip"><i class="bi bi-calendar3 me-1"></i><span id="today-date"></span></span><button class="btn btn-sm btn-teal" type="button" id="add-guest"><i class="bi bi-person-plus me-1"></i>Add Guest</button></div>
      </header>
      <div class="content" id="page-content">
        <section class="page-heading">
          <div><div class="eyebrow"><i class="bi bi-house-heart me-1"></i>Host workspace</div><h2>Guest Logbook</h2><p>Manage and review guest stays recorded for your property.</p></div>
          <div class="page-actions d-flex gap-2"><button class="btn btn-light border btn-sm" type="button" id="export-csv"><i class="bi bi-download me-1"></i>Export CSV</button><button class="btn btn-light border btn-sm" type="button" id="print-log"><i class="bi bi-printer me-1"></i>Print</button></div>
        </section>
        <div class="notice" role="note"><i class="bi bi-shield-lock" aria-hidden="true"></i><span>Guest details are personal information. Only authorized homestay owners can manage their guest stays.</span></div>
        <div class="d-flex justify-content-end mb-2"><span class="property-chip"><i class="bi bi-buildings"></i><span id="property-chip">Current property</span></span></div>
        <section class="stats" aria-label="Guest logbook summary">
          <article class="stat"><div class="stat-top"><span class="stat-label">Guest entries</span><span class="stat-icon"><i class="bi bi-journal-check"></i></span></div><strong class="stat-value" id="entry-count">0</strong><span class="stat-foot">Saved arrival records</span></article>
          <article class="stat"><div class="stat-top"><span class="stat-label">Total guests</span><span class="stat-icon"><i class="bi bi-people"></i></span></div><strong class="stat-value" id="total-guests">0</strong><span class="stat-foot">Guest party sizes combined</span></article>
          <article class="stat"><div class="stat-top"><span class="stat-label">Currently staying</span><span class="stat-icon"><i class="bi bi-house-check"></i></span></div><strong class="stat-value" id="staying-count">0</strong><span class="stat-foot">Guests checked in today</span></article>
          <article class="stat"><div class="stat-top"><span class="stat-label">Guest-nights</span><span class="stat-icon"><i class="bi bi-moon-stars"></i></span></div><strong class="stat-value" id="guest-nights">0</strong><span class="stat-foot">Guests × nights stayed</span></article>
        </section>
        <section class="panel" aria-labelledby="table-title">
          <div class="panel-header"><div><h2 class="panel-title" id="table-title"><i class="bi bi-list-ul text-success me-1"></i>Guest stays</h2><div class="panel-subtitle">Search, filter, update, or remove a saved guest record.</div></div><span class="property-chip"><i class="bi bi-list-check"></i><span id="record-count">0 records</span></span></div>
          <div class="filters">
            <div class="search-filter input-group"><span class="input-group-text bg-white"><i class="bi bi-search text-secondary"></i></span><input class="form-control" id="search-guest" type="search" placeholder="Search guest, nationality, room, or reference" aria-label="Search guest records"></div>
            <select class="form-select" id="status-filter" aria-label="Filter by stay status"><option value="all">All stay statuses</option><option value="staying">Currently staying</option><option value="upcoming">Upcoming</option><option value="departed">Departed</option></select>
            <button class="btn btn-light border btn-sm" type="button" id="clear-filters"><i class="bi bi-x-circle me-1"></i>Clear filters</button>
          </div>
          <div class="table-wrap"><table class="table guest-table align-middle"><thead><tr><th scope="col">Reference</th><th scope="col">Lead guest</th><th scope="col">Stay dates</th><th scope="col">Nationalities (M/F)</th><th scope="col">Room</th><th scope="col">Party</th><th scope="col">Paid (PHP)</th><th scope="col">Status</th><th scope="col">Actions</th></tr></thead><tbody id="guest-rows"></tbody></table></div>
          <div class="table-footer"><span id="visible-count">Showing 0 records</span><span id="last-updated">Database record log</span></div>
          <p class="alert-message" id="page-message" role="status" aria-live="polite"></p>
        </section>
      </div>
      <footer class="footer"><strong>TURISTA · Homestay Owner Workspace</strong><span>Guest information is available to authorized municipal staff.</span></footer>
    </main>
  </div>
  <dialog id="guest-dialog" aria-labelledby="guest-dialog-title">
    <form id="guest-form">
      <header class="dialog-header"><div><h2 id="guest-dialog-title">Add guest arrival</h2><p id="guest-dialog-subtitle">Record a guest stay at your homestay.</p></div><button class="btn-close" type="button" data-close aria-label="Close dialog"></button></header>
      <div class="dialog-body">
        <input type="hidden" name="recordId" id="record-id">
        <div class="mb-3"><label for="guest-name" class="form-label">Lead guest name</label><input class="form-control" id="guest-name" name="name" maxlength="100" autocomplete="name" required></div>
        <fieldset class="visitor-breakdown mb-3" aria-describedby="visitor-count-help">
          <legend class="form-label">Visitor nationality breakdown</legend>
          <p class="visitor-breakdown-help" id="visitor-count-help">Add one row for each nationality in the booking, then enter its male and female visitor counts. Filipino is domestic; every other nationality is international.</p>
          <datalist id="nationality-options">
            <option value="Filipino"></option><option value="German"></option><option value="Austrian"></option><option value="American"></option>
            <option value="Australian"></option><option value="British"></option><option value="Canadian"></option><option value="Chinese"></option>
            <option value="French"></option><option value="Indian"></option><option value="Indonesian"></option><option value="Italian"></option>
            <option value="Japanese"></option><option value="Korean"></option><option value="Malaysian"></option><option value="New Zealander"></option>
            <option value="Singaporean"></option><option value="Spanish"></option><option value="Thai"></option><option value="Vietnamese"></option>
          </datalist>
          <div class="nationality-list" id="nationality-list" aria-label="Guest nationalities"></div>
          <div class="nationality-actions"><button class="btn btn-light border btn-sm" type="button" id="add-nationality"><i class="bi bi-plus-lg me-1"></i>Add nationality</button></div>
          <div class="visitor-count-totals" aria-live="polite" aria-atomic="true">
            <span>Domestic <strong id="visitor-domestic-total">0</strong></span>
            <span>International <strong id="visitor-international-total">0</strong></span>
            <span class="visitor-total-grand">Total visitors <strong id="visitor-grand-total">0</strong></span>
          </div>
        </fieldset>
        <div class="row g-3">
          <div class="col-sm-3"><label for="guest-number" class="form-label">Total visitors</label><input class="form-control" type="number" id="guest-number" name="guests" min="1" step="1" readonly required><div class="form-text">Calculated from the visitor counts.</div></div>
          <div class="col-sm-3"><label for="guest-room" class="form-label">Room assigned</label><select class="form-select" id="guest-room" name="room" required></select></div>
          <div class="col-sm-3"><label for="guest-arrival" class="form-label">Arrival date</label><input class="form-control" type="date" id="guest-arrival" name="arrival" required></div>
          <div class="col-sm-3"><label for="guest-departure" class="form-label">Departure date</label><input class="form-control" type="date" id="guest-departure" name="departure" required></div>
        </div>
        <div class="mt-3"><label for="guest-payment" class="form-label">Amount paid for this stay (PHP) <span class="text-danger">*</span></label><input class="form-control" type="number" id="guest-payment" name="paymentAmount" min="0" max="10000000" step="0.01" inputmode="decimal" placeholder="0.00" required><div class="form-text">Enter the total amount the guest paid for the stay. Enter 0 if no payment was collected.</div></div>
        <p class="alert-message mb-0" id="dialog-message" role="status" aria-live="polite"></p>
      </div>
      <footer class="dialog-actions"><button class="btn btn-light border btn-sm" type="button" data-close>Cancel</button><button class="btn btn-teal btn-sm" id="save-guest" type="submit">Save guest</button></footer>
    </form>
  </dialog>
  <script src="assets/js/turista-store.js"></script>
  <script src="assets/js/turista-ui.js"></script>
  <script src="assets/js/turista-nationality-form.js"></script>
  <script>
    const pageContent = document.getElementById('page-content');
    const guestRows = document.getElementById('guest-rows');
    const guestDialog = document.getElementById('guest-dialog');
    const guestForm = document.getElementById('guest-form');
    const roomSelect = document.getElementById('guest-room');
    const dateFormat = new Intl.DateTimeFormat('en-PH', { dateStyle: 'medium' });
    const today = new Date();
    today.setHours(0,0,0,0);
    document.getElementById('today-date').textContent = dateFormat.format(today);
    let ownerRegistration;
    let allGuestLogs;
    let logUpdatedAt = new Date();
    const nationalityForm = window.TURISTA_NATIONALITY_FORM.create({
      listId: 'nationality-list',
      addButtonId: 'add-nationality',
      guestCountId: 'guest-number',
      domesticTotalId: 'visitor-domestic-total',
      internationalTotalId: 'visitor-international-total',
      grandTotalId: 'visitor-grand-total'
    });

    function roomLabel(roomNumber) {
      const details = Array.isArray(ownerRegistration.roomDetails) ? ownerRegistration.roomDetails : [];
      const room = details.find(function (item) { return item && Number(item.number) === Number(roomNumber); });
      return room && typeof room.name === 'string' && room.name.trim()
        ? room.name.trim() : 'Room ' + roomNumber;
    }
    function toLocalDate(date) {
      return date.getFullYear() + '-' + String(date.getMonth()+1).padStart(2,'0') + '-' + String(date.getDate()).padStart(2,'0');
    }
    function stayStatus(guest) {
      if (new Date(guest.arrival + 'T00:00:00') <= today && new Date(guest.departure + 'T00:00:00') > today) return 'staying';
      if (new Date(guest.arrival + 'T00:00:00') > today) return 'upcoming';
      return 'departed';
    }
    function nightCount(guest) {
      return Math.max(0,Math.round((new Date(guest.departure+'T00:00:00')-new Date(guest.arrival+'T00:00:00'))/86400000));
    }
    function makeMissingState(message) {
      document.getElementById('add-guest').hidden = true;
      document.getElementById('export-csv').hidden = true;
      const section = document.createElement('section');
      section.className = 'missing-state';
      const icon = document.createElement('i');
      icon.className = 'bi bi-person-lock text-success fs-1';
      const heading = document.createElement('h2');
      heading.textContent = 'Owner profile not available';
      const description = document.createElement('p');
      description.className = 'small text-secondary';
      description.textContent = message;
      const login = document.createElement('a');
      login.className = 'btn btn-teal btn-sm mt-2';
      login.href = 'homestay-login.php';
      login.textContent = 'Return to owner sign in';
      section.append(icon,heading,description,login);
      pageContent.replaceChildren(section);
    }
    function makeCell(row, text, className) {
      const cell = document.createElement('td');
      cell.textContent = text;
      if (className) cell.className = className;
      row.append(cell);
      return cell;
    }
    function rowButton(label, icon, className, action, recordId) {
      const button = document.createElement('button');
      button.type = 'button';
      button.className = 'icon-button' + (className ? ' ' + className : '');
      button.setAttribute('aria-label',label);
      button.title = label;
      button.dataset.action = action;
      button.dataset.recordId = recordId;
      const glyph = document.createElement('i');
      glyph.className = 'bi ' + icon;
      button.append(glyph);
      return button;
    }
    function renderStats(guests) {
      const staying = guests.filter(function (guest) { return stayStatus(guest) === 'staying'; });
      window.TURISTA_UI.animateCount(document.getElementById('entry-count'), guests.length);
      window.TURISTA_UI.animateCount(document.getElementById('total-guests'),
        guests.reduce(function (sum, guest) { return sum + (Number(guest.guests)||0); },0));
      window.TURISTA_UI.animateCount(document.getElementById('staying-count'),
        staying.reduce(function (sum, guest) { return sum + (Number(guest.guests)||0); },0));
      window.TURISTA_UI.animateCount(document.getElementById('guest-nights'),
        guests.reduce(function (sum, guest) { return sum + (Number(guest.guests)||0)*nightCount(guest); },0));
      document.getElementById('record-count').textContent = guests.length + (guests.length === 1 ? ' record' : ' records');
      document.getElementById('guest-log-count').textContent = String(guests.length);
      document.getElementById('last-updated').textContent = 'Updated ' + new Intl.DateTimeFormat('en-PH',{dateStyle:'medium',timeStyle:'short'}).format(logUpdatedAt);
    }
    function renderLog() {
      const guests = allGuestLogs[ownerRegistration.id];
      renderStats(guests);
      const query = document.getElementById('search-guest').value.trim().toLowerCase();
      const filter = document.getElementById('status-filter').value;
      const filtered = guests.slice().sort(function(a,b){ return b.arrival.localeCompare(a.arrival); }).filter(function(guest) {
        const matchesStatus = filter === 'all' || stayStatus(guest) === filter;
        const nationalityText = Array.isArray(guest.nationalities)
          ? guest.nationalities.map(function (entry) { return entry.nationality; }).join(' ')
          : '';
        const searchable = [guest.id,guest.name,guest.room,nationalityText].join(' ').toLowerCase();
        return matchesStatus && (!query || searchable.includes(query));
      });
      guestRows.replaceChildren();
      if (!filtered.length) {
        const row = document.createElement('tr');
        const cell = document.createElement('td');
        cell.colSpan = 9;
        cell.className = 'empty-state';
        const icon = document.createElement('i');
        icon.className = 'bi ' + (guests.length ? 'bi-search' : 'bi-journal-plus');
        const text = document.createTextNode(guests.length ? 'No guest records match your search or status filter.' : 'No guest arrivals recorded yet. Select “Add Guest” to create the first entry.');
        cell.append(icon,text);
        row.append(cell);
        guestRows.append(row);
      } else {
        filtered.forEach(function(guest) {
          const row = document.createElement('tr');
          makeCell(row,guest.id || 'Database record','reference');
          makeCell(row, guest.name, 'guest-name');
          makeCell(row,dateFormat.format(new Date(guest.arrival+'T00:00:00'))+' – '+dateFormat.format(new Date(guest.departure+'T00:00:00')));
          const nationalities = Array.isArray(guest.nationalities) ? guest.nationalities : [];
          const maleTotal = nationalities.length
            ? nationalities.reduce(function (sum, entry) { return sum + Number(entry.male || 0); }, 0)
            : Number(guest.municipalityMale || 0) + Number(guest.provinceMale || 0) +
              Number(guest.otherProvinceMale || 0) + Number(guest.foreignMale || 0);
          const femaleTotal = nationalities.length
            ? nationalities.reduce(function (sum, entry) { return sum + Number(entry.female || 0); }, 0)
            : Number(guest.municipalityFemale || 0) + Number(guest.provinceFemale || 0) +
              Number(guest.otherProvinceFemale || 0) + Number(guest.foreignFemale || 0);
          const nationalitySummary = nationalities.length
            ? nationalities.map(function (entry) {
              return entry.nationality + ' ' + (Number(entry.male || 0) + Number(entry.female || 0)) +
                ' (M' + (entry.male || 0) + '/F' + (entry.female || 0) + ')';
            }).join(' · ')
            : 'Nationality not recorded';
          const breakdownCell = makeCell(row, nationalitySummary);
          breakdownCell.title = 'Male ' + maleTotal + ' / Female ' + femaleTotal;
          makeCell(row,guest.room ? roomLabel(guest.room) : 'Not assigned');
          makeCell(row,String(guest.guests)+' pax');
          makeCell(row,new Intl.NumberFormat('en-PH',{style:'currency',currency:'PHP'}).format(Number(guest.paymentAmount)||0));
          const statusCell = document.createElement('td');
          const badge = document.createElement('span');
          const status = stayStatus(guest);
          badge.className = 'status status-'+status;
          badge.textContent = status === 'staying' ? 'Staying' : status === 'upcoming' ? 'Upcoming' : 'Departed';
          statusCell.append(badge);
          row.append(statusCell);
          const actions = document.createElement('td');
          const group = document.createElement('div');
          group.className = 'row-actions';
          group.append(rowButton('Edit guest','bi-pencil','edit','edit',guest.id));
          group.append(rowButton('Delete guest','bi-trash','delete','delete',guest.id));
          actions.append(group);
          row.append(actions);
          guestRows.append(row);
        });
      }
      document.getElementById('visible-count').textContent = 'Showing ' + filtered.length + ' of ' + guests.length + ' records';
    }
    function fillRooms(selectedRoom) {
      roomSelect.replaceChildren();
      const rooms = Math.max(0,Number(ownerRegistration.rooms)||0);
      for (let index=0; index<rooms; index+=1) {
        const room = String(index+101);
        const option = document.createElement('option');
        option.value = room;
        option.textContent = roomLabel(room) + ' (' + room + ')';
        roomSelect.append(option);
      }
      if (selectedRoom) roomSelect.value = String(selectedRoom);
    }
    function openForm(guest, room) {
      guestForm.reset();
      nationalityForm.reset();
      document.getElementById('dialog-message').textContent = '';
      document.getElementById('visitor-count-help').textContent = 'Add one row for each nationality in the booking, then enter its male and female visitor counts. Filipino is domestic; every other nationality is international.';
      document.getElementById('record-id').value = guest ? guest.id : '';
      document.getElementById('guest-dialog-title').textContent = guest ? 'Edit guest stay' : 'Add guest arrival';
      document.getElementById('guest-dialog-subtitle').textContent = guest ? 'Update this saved guest stay.' : 'Record a guest stay at your homestay.';
      document.getElementById('save-guest').textContent = guest ? 'Save changes' : 'Save guest';
      fillRooms(guest ? guest.room : room);
      if (guest) {
        document.getElementById('guest-name').value = guest.name || '';
        if (Array.isArray(guest.nationalities) && guest.nationalities.length) {
          nationalityForm.reset(guest.nationalities);
        } else {
          document.getElementById('visitor-count-help').textContent = 'This older record has no nationality details. Add each nationality and its male/female counts before saving changes.';
          nationalityForm.update();
        }
        document.getElementById('guest-arrival').value = guest.arrival;
        document.getElementById('guest-departure').value = guest.departure;
        document.getElementById('guest-payment').value = Number(guest.paymentAmount) || 0;
      } else {
        nationalityForm.update();
        const tomorrow = new Date(today);
        tomorrow.setDate(tomorrow.getDate()+1);
        document.getElementById('guest-arrival').value = toLocalDate(today);
        document.getElementById('guest-departure').value = toLocalDate(tomorrow);
      }
      guestDialog.showModal();
    }
    function overlapsAnotherStay(room, arrival, departure, excludedId) {
      return allGuestLogs[ownerRegistration.id].some(function(guest) {
        return guest.id !== excludedId && String(guest.room||'') === room && arrival < guest.departure && departure > guest.arrival;
      });
    }
    function csvValue(value) { return '"'+String(value == null ? '' : value).replace(/"/g,'""')+'"'; }
    function exportCsv() {
      const headers = [
        'Reference','Guest name','Nationality breakdown (M/F)','Party size',
        'Room','Arrival','Departure','Amount paid (PHP)','Status'
      ];
      const guests = allGuestLogs[ownerRegistration.id].slice().sort(function(a,b){ return b.arrival.localeCompare(a.arrival); });
      const rows = guests.map(function(guest) {
        return [
          guest.id,guest.name,
          Array.isArray(guest.nationalities) ? guest.nationalities.map(function (entry) {
            return entry.nationality + ': M' + entry.male + '/F' + entry.female;
          }).join('; ') : '',
          guest.guests,
          guest.room ? roomLabel(guest.room) : '',guest.arrival,guest.departure,
          Number(guest.paymentAmount)||0,stayStatus(guest)
        ].map(csvValue).join(',');
      });
      const blob = new Blob(['\uFEFF'+[headers.map(csvValue).join(','),...rows].join('\r\n')],{type:'text/csv;charset=utf-8'});
      const url = URL.createObjectURL(blob);
      const link = document.createElement('a');
      link.href = url;
      link.download = 'homestay-guest-log-'+toLocalDate(today)+'.csv';
      link.click();
      URL.revokeObjectURL(url);
    }
    (async function initializeGuestLogbook() {
      try {
        const data = await window.TURISTA_API.getOwner();
        ownerRegistration = data.owner;
        allGuestLogs = {};
        allGuestLogs[ownerRegistration.id] = data.guests;
        document.getElementById('sidebar-owner').textContent = ownerRegistration.ownerName;
        document.getElementById('sidebar-property').textContent = ownerRegistration.name;
        if (ownerRegistration.profilePhoto) document.getElementById('owner-avatar').src = ownerRegistration.profilePhoto;
        document.getElementById('property-subtitle').textContent = ownerRegistration.name+' · Brgy. '+ownerRegistration.barangay;
        document.getElementById('property-chip').textContent = ownerRegistration.name;
        fillRooms();
        renderLog();
        document.getElementById('add-guest').addEventListener('click',function(){openForm();});
        document.getElementById('search-guest').addEventListener('input',renderLog);
        document.getElementById('status-filter').addEventListener('change',renderLog);
        document.getElementById('clear-filters').addEventListener('click',function(){
          document.getElementById('search-guest').value='';
          document.getElementById('status-filter').value='all';
          renderLog();
        });
        document.getElementById('export-csv').addEventListener('click',exportCsv);
        document.getElementById('print-log').addEventListener('click',function(){window.print();});
        guestRows.addEventListener('click',async function(event){
          const button = event.target.closest('[data-action]');
          if (!button) return;
          const guest = allGuestLogs[ownerRegistration.id].find(function(record){return record.id===button.dataset.recordId;});
          if (!guest) {
            document.getElementById('page-message').textContent='That guest record is no longer available. Refresh the logbook and try again.';
            return;
          }
          if (button.dataset.action==='edit') openForm(guest);
          if (button.dataset.action==='delete' && window.confirm('Delete the guest log for '+guest.name+'? This cannot be undone.')) {
            const guestList = allGuestLogs[ownerRegistration.id];
            const index = guestList.findIndex(function(record){return record.id===guest.id;});
            try {
              await window.TURISTA_API.request('guest-records', { method: 'DELETE', body: { id: guest.id } });
              guestList.splice(index,1);
              logUpdatedAt = new Date();
              renderLog();
            } catch (error) {
              document.getElementById('page-message').textContent = error.message || 'The guest record could not be deleted.';
              console.error('Unable to delete homestay guest stay.', error);
            }
          }
        });
        guestForm.addEventListener('submit',async function(event){
          event.preventDefault();
          document.getElementById('dialog-message').textContent='';
          if (!guestForm.reportValidity()) return;
          const nationalityResult = nationalityForm.read();
          if (nationalityResult.error) {
            document.getElementById('dialog-message').textContent = nationalityResult.error;
            return;
          }
          const form = new FormData(guestForm);
          const recordId = String(form.get('recordId')||'');
          const arrival = String(form.get('arrival'));
          const departure = String(form.get('departure'));
          const room = String(form.get('room'));
          const guestCount = Number(form.get('guests'));
          const guestList = allGuestLogs[ownerRegistration.id];
          const existing = recordId ? guestList.find(function(guest){return guest.id===recordId;}) : null;
          if (departure <= arrival) {
            document.getElementById('dialog-message').textContent='Departure date must be after the arrival date.';
            return;
          }
          if (!room || Number(room)<101 || Number(room)>=101+Number(ownerRegistration.rooms)) {
            document.getElementById('dialog-message').textContent='Choose a valid registered guest room.';
            return;
          }
          if (overlapsAnotherStay(room,arrival,departure,recordId)) {
            document.getElementById('dialog-message').textContent=roomLabel(room)+' already has a guest stay during those dates. Choose another room or adjust the stay.';
            return;
          }
          if (!Number.isInteger(guestCount) || guestCount<1 || guestCount>Number(ownerRegistration.capacity)) {
            document.getElementById('dialog-message').textContent='Party size must be between 1 and the registered guest capacity of '+ownerRegistration.capacity+'.';
            return;
          }
          const nationalityTotal = nationalityResult.entries.reduce(function (sum, entry) {
            return sum + entry.male + entry.female;
          }, 0);
          if (nationalityTotal !== guestCount) {
            document.getElementById('dialog-message').textContent='Nationality and male/female counts must account for every visitor in the party.';
            return;
          }
          const record = {
            name: String(form.get('name')).trim(),
            guests: guestCount,
            nationalities: nationalityResult.entries,
            paymentAmount: Number(form.get('paymentAmount')),
            room: room,
            arrival: arrival,
            departure: departure
          };
          try {
            const result = await window.TURISTA_API.request('guest-records', {
              method: existing ? 'PUT' : 'POST',
              body: Object.assign({}, record, existing ? { id: existing.id } : {})
            });
            if (existing) {
              const index = guestList.findIndex(function(guest){return guest.id===existing.id;});
              guestList[index] = result.guest;
            } else {
              guestList.push(result.guest);
            }
            logUpdatedAt = new Date();
            renderLog();
            guestDialog.close();
          } catch (error) {
            document.getElementById('dialog-message').textContent = error.message || 'The guest record could not be saved.';
            console.error('Unable to save homestay guest stay.', error);
          }
        });
      } catch(error) {
        console.error('Unable to load homestay guest logbook.',error);
        makeMissingState(error.message || 'The owner profile or guest records could not be loaded. Sign in again.');
      }
    }());
    document.querySelectorAll('[data-close]').forEach(function(button){button.addEventListener('click',function(){guestDialog.close();});});
  </script>
</body>
</html>
