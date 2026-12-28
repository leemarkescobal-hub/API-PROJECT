<?php
require_once __DIR__ . '/includes/page-init.php';
page_require_user(['owner'], 'homestay-login.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#f2f5fa">
  <link rel="icon" type="image/png" href="assets/logo.png">
  <title>Homestay Owner Dashboard | TURISTA</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">  <link href="assets/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="assets/css/turista.css" rel="stylesheet">
  
</head>
<body class="page-homestay-dashboard">
  <div class="app-shell">
    <aside class="sidebar" aria-label="Homestay owner navigation">
      <a class="brand" href="index.php" aria-label="TURISTA home">
        <img src="assets/logo.png" alt="" class="brand-logo">
        <span><img src="assets/turistatext.png" alt="TURISTA" class="brand-wordmark"><span class="brand-subtitle">Santa Monica, Siargao</span></span>
      </a>
      <div class="owner-box"><img class="owner-avatar" id="owner-avatar" src="assets/logo.png" alt="Homestay owner profile photo"><div><span class="owner-role">Host portal</span><div class="owner-name" id="sidebar-owner">Owner workspace</div><div class="owner-property" id="sidebar-property">Property portal</div></div></div>
      <div class="nav-label" data-approved-only>Host workspace <span class="float-end">4 features</span></div>
      <nav class="side-nav">
        <a class="side-link active" href="homestay-dashboard.php" aria-current="page"><i class="bi bi-grid-1x2"></i><span>Host Dashboard</span></a>
        <a class="side-link" href="homestay-guest-logbook.php" data-approved-only><i class="bi bi-journal-text"></i><span>Guest Logbook</span><span class="nav-count" id="guest-log-count">0</span></a>
        <a class="side-link" href="property-rooms.php" data-approved-only><i class="bi bi-house"></i><span>Property &amp; Rooms</span></a>
        <a class="side-link" href="homestay-monthly-report.php" data-approved-only><i class="bi bi-file-earmark-bar-graph"></i><span>Monthly Report</span></a>
      </nav>
      <div class="sidebar-note"><strong><i class="bi bi-info-circle me-1"></i>Database records</strong><br>Owner registration and guest stays are stored in TURISTA.</div>
      <a class="side-exit" id="sign-out" href="index.php"><i class="bi bi-box-arrow-left me-1"></i>Sign out</a>
    </aside>
    <main class="main" id="overview">
      <header class="topbar">
        <div class="title-group"><div class="title-icon"><i class="bi bi-house-heart"></i></div><div><h1>Host Front Desk Dashboard</h1><p id="topbar-subtitle">Guest arrivals and property occupancy</p></div></div>
        <div class="topbar-actions"><span class="today-chip"><i class="bi bi-calendar3 me-1"></i><span id="today-date"></span></span><a class="switch-role" href="index.php"><i class="bi bi-arrow-left-right me-1"></i>Switch Role</a><button class="btn btn-sm btn-teal" type="button" id="add-guest" data-approved-only><i class="bi bi-person-plus me-1"></i>Check In Guest</button></div>
      </header>
      <div class="content" id="dashboard-content">
        <section class="welcome">
          <div class="welcome-copy"><div class="welcome-kicker"><i class="bi bi-house-heart me-1"></i>Homestay host console <span class="ms-2" id="welcome-location"></span></div><h2 id="welcome-title">Your Homestay</h2><p id="welcome-subtitle">Property details and guest logbook</p><div class="welcome-meta"><span id="welcome-owner"></span><span class="mx-1">·</span><span id="welcome-permit">Registration details</span><span class="mx-1">·</span><span id="welcome-rate">Nightly rate not set</span></div></div>
          <div class="welcome-side"><span class="review-badge review-pending" id="review-badge">Loading status</span><button class="btn btn-teal" type="button" id="hero-checkin" data-approved-only><i class="bi bi-person-plus me-1"></i>Check In Guest</button></div>
        </section>
        <div class="status-notice" id="status-notice" role="status" aria-live="polite"></div>
        <section class="kpi-grid" aria-label="Property summary" data-approved-only>
          <article class="kpi"><div class="kpi-head"><div class="kpi-label">My total guests logged</div><span class="kpi-icon"><i class="bi bi-people"></i></span></div><strong class="kpi-value"><span id="guest-count">0</span> <small>pax</small></strong><span class="kpi-foot"><span class="pill">Saved guest arrivals</span></span></article>
          <article class="kpi"><div class="kpi-head"><div class="kpi-label">Active room occupancy</div><span class="kpi-icon"><i class="bi bi-house-check"></i></span></div><strong class="kpi-value" id="current-count">0 / 0</strong><span class="kpi-foot"><span id="occupancy-foot">Rooms currently in use</span></span></article>
          <article class="kpi"><div class="kpi-head"><div class="kpi-label">Total guest-nights</div><span class="kpi-icon gold"><i class="bi bi-calendar2-check"></i></span></div><strong class="kpi-value" id="guest-nights">0</strong><span class="kpi-foot">Guests × nights stayed</span></article>
          <article class="kpi"><div class="kpi-head"><div class="kpi-label">Recorded guest payments</div><span class="kpi-icon"><i class="bi bi-cash-coin"></i></span></div><strong class="kpi-value" id="estimated-revenue">₱—</strong><span class="kpi-foot" id="revenue-foot">Total entered at check-in</span></article>
        </section>
        <section class="panel" id="property-profile" aria-labelledby="occupancy-title" data-approved-only>
          <div class="panel-header"><div><h2 class="panel-title" id="occupancy-title"><i class="bi bi-bar-chart-steps me-1 text-success"></i>Room Status &amp; Occupancy Board</h2><div class="panel-subtitle" id="occupancy-subtitle">Room occupancy from saved guest stays</div></div><div class="d-flex align-items-center gap-3 flex-wrap justify-content-end"><div class="room-legend"><span><i class="bi bi-circle-fill occupied-dot me-1"></i>Occupied (<span id="occupied-rooms">0</span>)</span><span><i class="bi bi-circle-fill available-dot me-1"></i>Available (<span id="available-rooms">0</span>)</span></div><a class="btn btn-sm btn-light border" href="property-rooms.php"><i class="bi bi-house-gear me-1"></i>Property &amp; Rooms</a></div></div>
          <div class="room-grid" id="room-grid"></div>
          <div class="occupancy-summary"><div><strong id="capacity-summary">0 of 0 guests staying</strong><div class="occupancy-track" role="progressbar" aria-label="Current room occupancy" aria-valuemin="0" aria-valuemax="0" aria-valuenow="0" id="occupancy-progress"><div class="occupancy-fill" id="occupancy-fill"></div></div><div class="occupancy-caption" id="occupancy-caption">No current occupancy recorded</div></div><span><span id="capacity-count">0</span> registered guest capacity</span></div>
        </section>
        <section class="panel" id="guest-log" aria-labelledby="guest-title" data-approved-only>
          <div class="panel-header"><div><h2 class="panel-title" id="guest-title"><i class="bi bi-journal-check me-1 text-success"></i>Recent Guest Check-ins</h2><div class="panel-subtitle">Guest arrivals logged at your front desk</div></div><a class="view-all-guests" id="view-all-guests" href="homestay-guest-logbook.php">View full guest logbook <i class="bi bi-arrow-right"></i></a></div>
          <div class="guest-table-wrap"><table class="table guest-table align-middle"><thead><tr><th scope="col">Reference No.</th><th scope="col">Lead guest</th><th scope="col">Stay dates</th><th scope="col">Nationalities (M/F)</th><th scope="col">Room assigned</th><th scope="col">Party size</th><th scope="col">Paid (PHP)</th></tr></thead><tbody id="guest-rows"></tbody></table></div>
          <p class="alert-message" id="dashboard-message" role="status" aria-live="polite"></p>
        </section>
        <section class="monthly-report-callout" id="monthly-report" aria-label="Monthly lodging summary" data-approved-only>
          <div><strong><i class="bi bi-file-earmark-spreadsheet me-1"></i>Monthly lodging summary</strong><p>Use your saved guest stays to prepare your monthly summary. The report is not automatically submitted to the Municipal Tourism Office.</p></div>
          <a class="btn btn-teal btn-sm" href="homestay-monthly-report.php"><i class="bi bi-file-earmark-bar-graph me-1"></i>Open monthly report</a>
        </section>
        <details class="panel property-details">
          <summary>
            <span class="property-details-summary-main">
              <span class="property-details-summary-icon"><i class="bi bi-house-gear" aria-hidden="true"></i></span>
              <span><strong>Property details &amp; photos</strong><small>Registration information and uploaded images</small></span>
            </span>
            <span class="property-details-toggle"><span class="show-label">View details</span><span class="hide-label">Hide details</span><i class="bi bi-chevron-down" aria-hidden="true"></i></span>
          </summary>
          <div class="property-details-body">
            <section class="property-info-section" aria-labelledby="property-info-title">
              <header class="property-section-heading">
                <div><h3 id="property-info-title">Registration information</h3><p>Details submitted for your homestay</p></div>
              </header>
              <div class="profile-grid" id="profile-grid"></div>
            </section>
            <section class="property-gallery-section" aria-labelledby="property-gallery-title">
              <header class="property-section-heading">
                <div><h3 id="property-gallery-title">Property photos</h3><p>Images included with your registration</p></div>
                <span class="photo-count" id="property-photo-count">0 photos</span>
              </header>
              <div class="photos" id="property-photos" aria-label="Uploaded property photos"></div>
            </section>
            <section class="property-documents-section" aria-labelledby="property-documents-title">
              <header class="property-section-heading">
                <div><h3 id="property-documents-title">Uploaded documents</h3><p>See which files the Municipal Tourism Office has opened</p></div>
                <span class="document-review-legend"><i class="bi bi-eye" aria-hidden="true"></i> Officer review</span>
              </header>
              <div class="owner-document-list" id="owner-document-list"></div>
            </section>
            <div class="property-detail-actions">
              <a class="btn btn-sm btn-light border" href="homestay-registration-edit.php"><i class="bi bi-arrow-up-right-square me-1"></i>Update application</a>
              <a class="btn btn-sm btn-light border" href="property-rooms.php" data-approved-only><i class="bi bi-house-gear me-1"></i>Update rooms</a>
              <a class="btn btn-sm btn-light border" href="index.php#registry" data-approved-only><i class="bi bi-buildings me-1"></i>Public directory</a>
              <button class="btn btn-sm btn-light border" type="button" id="print-dashboard" data-approved-only><i class="bi bi-printer me-1"></i>Print guest log</button>
            </div>
          </div>
        </details>
      </div>
      <footer class="app-footer"><strong>TURISTA · Homestay Owner Workspace</strong><span>Property and guest stay records are stored in the TURISTA database.</span></footer>
    </main>
  </div>
  <dialog id="guest-dialog" aria-labelledby="guest-dialog-title">
    <form id="guest-form">
      <header class="dialog-header">
        <div class="dialog-heading">
          <span class="dialog-heading-icon" aria-hidden="true"><i class="bi bi-person-plus"></i></span>
          <div><span class="dialog-kicker">Front desk · New stay</span><h2 id="guest-dialog-title">Add guest arrival</h2><p>Enter the lead guest and stay details to check them in.</p></div>
        </div>
        <button class="dialog-close" type="button" data-close aria-label="Close dialog"><i class="bi bi-x-lg"></i></button>
      </header>
      <div class="dialog-body">
        <h3 class="form-section-title"><i class="bi bi-person-vcard" aria-hidden="true"></i>Lead guest</h3>
        <div class="mb-3"><label for="guest-name" class="form-label">Full name <span class="text-danger">*</span></label><input class="form-control" id="guest-name" name="name" maxlength="100" autocomplete="name" placeholder="Name of the lead guest" required></div>
        <fieldset class="visitor-breakdown mt-3" aria-describedby="visitor-count-help">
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
        <h3 class="form-section-title stay-section"><i class="bi bi-calendar2-check" aria-hidden="true"></i>Stay details</h3>
        <div class="row g-3">
          <div class="col-6 col-md-3"><label for="guest-number" class="form-label">Total visitors <span class="text-danger">*</span></label><input class="form-control" type="number" id="guest-number" name="guests" min="1" max="1000" step="1" readonly required><div class="field-hint">Calculated from visitor counts</div></div>
          <div class="col-6 col-md-3"><label for="guest-room" class="form-label">Room <span class="text-danger">*</span></label><select class="form-select" id="guest-room" name="room" required></select><div class="field-hint">Select room</div></div>
          <div class="col-6 col-md-3"><label for="guest-arrival" class="form-label">Check-in <span class="text-danger">*</span></label><input class="form-control" type="date" id="guest-arrival" name="arrival" required><div class="field-hint">Arrival date</div></div>
          <div class="col-6 col-md-3"><label for="guest-departure" class="form-label">Check-out <span class="text-danger">*</span></label><input class="form-control" type="date" id="guest-departure" name="departure" required><div class="field-hint">Departure date</div></div>
        </div>
        <div class="mt-3"><label for="guest-payment" class="form-label">Amount paid for this stay (PHP) <span class="text-danger">*</span></label><input class="form-control" type="number" id="guest-payment" name="paymentAmount" min="0" max="10000000" step="0.01" inputmode="decimal" placeholder="0.00" required><div class="field-hint">Enter the total paid for the stay; enter 0 if no payment was collected.</div></div>
        <p class="alert-message mb-0" id="guest-dialog-message" role="status" aria-live="polite"></p>
      </div>
      <footer class="dialog-actions">
        <span class="dialog-actions-note"><i class="bi bi-shield-check me-1"></i>Guest details are saved in the TURISTA database.</span>
        <div class="dialog-action-buttons"><button class="btn btn-light border" type="button" data-close>Cancel</button><button class="btn btn-teal" type="submit"><i class="bi bi-check2 me-1"></i>Save guest stay</button></div>
      </footer>
    </form>
  </dialog>
  <script src="assets/js/turista-store.js"></script>
  <script src="assets/js/turista-ui.js"></script>
  <script src="assets/js/turista-nationality-form.js"></script>
  <script>
    const dashboardMessage = document.getElementById('dashboard-message');
    const guestRows = document.getElementById('guest-rows');
    const roomGrid = document.getElementById('room-grid');
    const roomSelect = document.getElementById('guest-room');
    const guestDialog = document.getElementById('guest-dialog');
    const guestForm = document.getElementById('guest-form');
    const dateFormat = new Intl.DateTimeFormat('en-PH', { dateStyle: 'medium' });
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    document.getElementById('today-date').textContent = dateFormat.format(today);
    let ownerRegistration;
    let allGuestLogs;
    const nationalityForm = window.TURISTA_NATIONALITY_FORM.create({
      listId: 'nationality-list',
      addButtonId: 'add-nationality',
      guestCountId: 'guest-number',
      domesticTotalId: 'visitor-domestic-total',
      internationalTotalId: 'visitor-international-total',
      grandTotalId: 'visitor-grand-total'
    });

    function showMissingRegistration(message) {
      const content = document.getElementById('dashboard-content');
      document.getElementById('add-guest').hidden = true;
      document.getElementById('review-badge').hidden = true;
      content.replaceChildren();
      const empty = document.createElement('section');
      empty.className = 'missing-state';
      const icon = document.createElement('i');
      icon.className = 'bi bi-person-lock text-success fs-1';
      const title = document.createElement('h2');
      title.textContent = 'Owner profile not available';
      const description = document.createElement('p');
      description.className = 'text-secondary small';
      description.textContent = message;
      const login = document.createElement('a');
      login.className = 'btn btn-teal mt-2';
      login.href = 'homestay-login.php';
      login.textContent = 'Return to owner sign in';
      empty.append(icon, title, description, login);
      content.append(empty);
    }
    function getStatus(registration) {
      if (registration.reviewStatus === 'approved') return 'Approved';
      if (registration.reviewStatus === 'rejected') return 'Rejected';
      return 'Pending review';
    }
    function roomLabel(roomNumber) {
      const details = Array.isArray(ownerRegistration.roomDetails) ? ownerRegistration.roomDetails : [];
      const room = details.find(function (item) { return item && Number(item.number) === Number(roomNumber); });
      return room && typeof room.name === 'string' && room.name.trim()
        ? room.name.trim() : 'Room ' + roomNumber;
    }
    function stayNights(guest) {
      return Math.max(0, Math.round((new Date(guest.departure + 'T00:00:00') - new Date(guest.arrival + 'T00:00:00')) / 86400000));
    }
    function isGuestStaying(guest) {
      return new Date(guest.arrival + 'T00:00:00') <= today && new Date(guest.departure + 'T00:00:00') > today;
    }
    function renderProfile() {
      document.getElementById('sidebar-owner').textContent = ownerRegistration.ownerName;
      document.getElementById('sidebar-property').textContent = ownerRegistration.name;
      if (ownerRegistration.profilePhoto) document.getElementById('owner-avatar').src = ownerRegistration.profilePhoto;
      document.getElementById('welcome-title').textContent = ownerRegistration.name;
      document.getElementById('welcome-owner').textContent = 'Proprietor: ' + ownerRegistration.ownerName;
      document.getElementById('welcome-subtitle').textContent = 'Brgy. ' + ownerRegistration.barangay + ', Santa Monica';
      document.getElementById('topbar-subtitle').textContent = 'Guest arrivals and room monitoring for ' + ownerRegistration.name;
      document.getElementById('welcome-location').textContent = '· Brgy. ' + ownerRegistration.barangay;
      document.getElementById('welcome-permit').textContent = 'Registration ID: ' + ownerRegistration.id;
      const rate = Number(ownerRegistration.standardRate) || 0;
      document.getElementById('welcome-rate').textContent = rate > 0
        ? 'Standard rate: ' + new Intl.NumberFormat('en-PH', { style: 'currency', currency: 'PHP', maximumFractionDigits: 0 }).format(rate) + ' / night'
        : 'Standard rate not set';
      window.TURISTA_UI.animateCount(document.getElementById('capacity-count'), ownerRegistration.capacity);
      document.getElementById('occupancy-subtitle').textContent = ownerRegistration.name + ' · ' + ownerRegistration.rooms + ' registered rooms';
      const status = getStatus(ownerRegistration);
      const badge = document.getElementById('review-badge');
      badge.textContent = status;
      badge.className = 'review-badge ' + (status === 'Approved' ? 'review-approved' : status === 'Rejected' ? 'review-rejected' : 'review-pending');
      const notice = document.getElementById('status-notice');
      notice.className = 'status-notice registration-status-panel' +
        (status === 'Approved' ? ' approved' : status === 'Rejected' ? ' rejected' : '');

      const documentTypes = Array.isArray(ownerRegistration.documentTypes)
        ? ownerRegistration.documentTypes
        : [];
      const requiredDocumentCount = 3;
      const documentsComplete = documentTypes.length >= requiredDocumentCount;
      const registeredAt = ownerRegistration.registeredAt
        ? new Intl.DateTimeFormat('en-PH', { dateStyle: 'medium', timeStyle: 'short' }).format(new Date(ownerRegistration.registeredAt))
        : 'Submission date unavailable';
      const reviewedAt = ownerRegistration.reviewedAt
        ? new Intl.DateTimeFormat('en-PH', { dateStyle: 'medium', timeStyle: 'short' }).format(new Date(ownerRegistration.reviewedAt))
        : '';

      const card = document.createElement('div');
      card.className = 'registration-status-card';

      const summary = document.createElement('div');
      summary.className = 'registration-status-summary';
      const icon = document.createElement('span');
      icon.className = 'registration-status-icon';
      icon.innerHTML = status === 'Approved'
        ? '<i class="bi bi-check-lg" aria-hidden="true"></i>'
        : status === 'Rejected'
          ? '<i class="bi bi-exclamation-lg" aria-hidden="true"></i>'
          : '<i class="bi bi-hourglass-split" aria-hidden="true"></i>';

      const summaryCopy = document.createElement('div');
      summaryCopy.className = 'registration-status-copy';
      const eyebrow = document.createElement('span');
      eyebrow.textContent = 'REGISTRATION STATUS';
      const title = document.createElement('strong');
      title.textContent = status === 'Approved'
        ? 'Your homestay is approved'
        : status === 'Rejected'
          ? 'Your registration needs attention'
          : documentsComplete
            ? 'Your application is being reviewed'
            : 'Your application needs documents';
      const reviewNote = typeof ownerRegistration.reviewNote === 'string'
        ? ownerRegistration.reviewNote.trim()
        : '';
      const message = document.createElement('span');
      message.textContent = status === 'Approved'
        ? 'Your homestay is active in the public directory. Updates to your application will be reviewed.'
        : status === 'Rejected'
          ? reviewNote
            ? 'The Municipal Tourism Office left a note with information about this decision.'
            : 'Review the officer feedback and update your application.'
          : documentsComplete
            ? 'The Municipal Tourism Office is checking your application.'
            : 'Add missing documents or correct your details to complete your application.';
      summaryCopy.append(eyebrow, title, message);
      if (reviewNote) {
        const noteCard = document.createElement('div');
        noteCard.className = 'registration-owner-review-note';
        const noteLabel = document.createElement('strong');
        noteLabel.innerHTML = '<i class="bi bi-chat-left-text me-1" aria-hidden="true"></i>Note from Municipal Tourism Office';
        const noteText = document.createElement('p');
        noteText.textContent = reviewNote;
        noteCard.append(noteLabel, noteText);
        summaryCopy.append(noteCard);
      }

      const statusChip = document.createElement('span');
      statusChip.className = 'registration-status-chip';
      statusChip.textContent = status === 'Approved'
        ? 'Approved'
        : status === 'Rejected'
          ? 'Changes requested'
          : documentsComplete
            ? 'Under review'
            : 'Documents needed';
      summary.append(icon, summaryCopy, statusChip);

      const actionArea = document.createElement('div');
      actionArea.className = 'registration-status-action-area';
      const actionCopy = document.createElement('div');
      actionCopy.className = 'registration-status-action-copy';
      const actionTitle = document.createElement('strong');
      actionTitle.textContent = status === 'Approved'
        ? 'Need to update your application?'
        : status === 'Rejected'
          ? 'Ready to make corrections?'
          : 'Need to update your details or documents?';
      const actionDetail = document.createElement('span');
      actionDetail.textContent = status === 'Approved'
        ? 'Changes will be sent to the Municipal Tourism Office for review.'
        : 'You can change your details and replace or add documents.';
      actionCopy.append(actionTitle, actionDetail);
      const updateLink = document.createElement('a');
      updateLink.className = 'registration-status-action';
      updateLink.href = 'homestay-registration-edit.php';
      updateLink.innerHTML = '<span>Update application</span><i class="bi bi-arrow-right" aria-hidden="true"></i>';
      actionArea.append(actionCopy, updateLink);

      const timeline = document.createElement('section');
      timeline.className = 'registration-timeline';
      const timelineHeading = document.createElement('h3');
      timelineHeading.textContent = 'Application progress';
      const steps = document.createElement('ol');
      steps.className = 'registration-timeline-steps';

      function addRegistrationStep(label, detail, stepState) {
        const step = document.createElement('li');
        step.className = 'registration-timeline-step ' + stepState;
        const marker = document.createElement('span');
        marker.className = 'registration-timeline-marker';
        marker.innerHTML = stepState === 'done'
          ? '<i class="bi bi-check-lg" aria-hidden="true"></i>'
          : stepState === 'attention'
            ? '<i class="bi bi-exclamation-lg" aria-hidden="true"></i>'
            : '<span aria-hidden="true"></span>';
        const copy = document.createElement('div');
        const stepLabel = document.createElement('strong');
        stepLabel.textContent = label;
        const stepDetail = document.createElement('span');
        stepDetail.textContent = detail;
        copy.append(stepLabel, stepDetail);
        step.append(marker, copy);
        steps.append(step);
      }

      addRegistrationStep('Submitted', registeredAt, 'done');
      addRegistrationStep(
        'Documents',
        documentTypes.length + ' of ' + requiredDocumentCount + ' required files received',
        documentsComplete || status !== 'Pending review' ? 'done' : 'attention'
      );
      addRegistrationStep(
        'Municipal review',
        status === 'Pending review'
          ? documentsComplete ? 'Review in progress' : 'Waiting for documents'
          : 'Profile review complete',
        status === 'Pending review'
          ? documentsComplete ? 'current' : 'pending'
          : 'done'
      );
      addRegistrationStep(
        status === 'Rejected' ? 'Changes requested' : 'Decision',
        status === 'Approved'
          ? (reviewedAt || 'Approved and active')
          : status === 'Rejected'
            ? (reviewedAt || 'Contact the Municipal Tourism Office')
            : 'Waiting for officer decision',
        status === 'Approved' ? 'done' : status === 'Rejected' ? 'attention' : 'pending'
      );

      timeline.append(timelineHeading, steps);
      card.append(summary, actionArea, timeline);
      notice.replaceChildren(card);
      const detailGroups = [
        {
          title: 'Property',
          fields: [
            ['Property name', ownerRegistration.name],
            ['Property type', ownerRegistration.type],
            ['Business name', ownerRegistration.businessName || 'Not provided']
          ]
        },
        {
          title: 'Location & contact',
          fields: [
            ['Complete address', ownerRegistration.address],
            ['Barangay', ownerRegistration.barangay],
            ['Owner / representative', ownerRegistration.ownerName],
            ['Relationship', ownerRegistration.ownerRole],
            ['Email address', ownerRegistration.email],
            ['Mobile number', ownerRegistration.phone]
          ]
        },
        {
          title: 'Capacity & rate',
          fields: [
            ['Rooms', ownerRegistration.rooms + ' rooms'],
            ['Guest capacity', ownerRegistration.capacity + ' guests'],
            ['Standard room rate', rate > 0
              ? rate.toLocaleString('en-PH', { style: 'currency', currency: 'PHP' }) + ' per night'
              : 'Not provided']
          ]
        }
      ];
      const grid = document.getElementById('profile-grid');
      grid.replaceChildren();
      detailGroups.forEach(function (group) {
        const groupElement = document.createElement('section');
        groupElement.className = 'property-info-group';
        const heading = document.createElement('h4');
        heading.textContent = group.title;
        const fields = document.createElement('div');
        fields.className = 'property-info-fields';
        group.fields.forEach(function (field) {
          const row = document.createElement('div');
          row.className = 'profile-field';
          const label = document.createElement('span');
          label.textContent = field[0];
          const value = document.createElement('strong');
          value.textContent = String(field[1] || 'Not provided');
          row.append(label, value);
          fields.append(row);
        });
        groupElement.append(heading, fields);
        grid.append(groupElement);
      });
      const photos = document.getElementById('property-photos');
      photos.replaceChildren();
      let photoCount = 0;
      if (Array.isArray(ownerRegistration.photos)) ownerRegistration.photos.forEach(function (source, index) {
        if (typeof source !== 'string' || !source.startsWith('data:image/jpeg;base64,')) return;
        const card = document.createElement('figure');
        card.className = 'property-photo-card';
        const image = document.createElement('img');
        image.src = source;
        image.alt = ownerRegistration.name + ' property photo ' + (index + 1);
        image.loading = 'lazy';
        image.decoding = 'async';
        const caption = document.createElement('figcaption');
        caption.textContent = 'Photo ' + (index + 1);
        card.append(image, caption);
        photos.append(card);
        photoCount += 1;
      });
      document.getElementById('property-photo-count').textContent =
        photoCount + ' photo' + (photoCount === 1 ? '' : 's');
      if (!photoCount) {
        const empty = document.createElement('div');
        empty.className = 'empty-photo-state';
        const icon = document.createElement('i');
        icon.className = 'bi bi-images';
        icon.setAttribute('aria-hidden', 'true');
        const message = document.createElement('span');
        message.textContent = 'No property photos uploaded';
        empty.append(icon, message);
        photos.append(empty);
      }

      const ownerDocuments = Array.isArray(ownerRegistration.supportingDocuments)
        ? ownerRegistration.supportingDocuments
        : [];
      const documentList = document.getElementById('owner-document-list');
      documentList.replaceChildren();
      [
        { type: 'business_permit', label: 'Business / Mayor’s Permit' },
        { type: 'dti_registration', label: 'DTI Registration' },
        { type: 'dot_accreditation', label: 'DOT Accreditation' }
      ].forEach(function (definition) {
        const documentRecord = ownerDocuments.find(function (item) {
          return item.type === definition.type;
        });
        const row = document.createElement('article');
        row.className = 'owner-document-card' + (documentRecord ? ' uploaded' : ' missing');

        const icon = document.createElement('span');
        icon.className = 'owner-document-icon';
        icon.innerHTML = '<i class="bi bi-file-earmark-pdf" aria-hidden="true"></i>';

        const details = document.createElement('div');
        details.className = 'owner-document-details';
        const label = document.createElement('strong');
        label.textContent = definition.label;
        const filename = document.createElement('span');
        filename.textContent = documentRecord
          ? documentRecord.fileName || 'PDF submitted'
          : 'No file uploaded';
        details.append(label, filename);

        const state = document.createElement('div');
        state.className = 'owner-document-status';
        const stateLabel = document.createElement('span');
        stateLabel.className = 'owner-document-status-label';
        const stateDetail = document.createElement('small');
        if (!documentRecord) {
          state.classList.add('not-uploaded');
          stateLabel.textContent = 'Not uploaded';
          stateDetail.textContent = 'Required document';
        } else if (documentRecord.viewedAt) {
          row.classList.add('viewed');
          state.classList.add('viewed');
          stateLabel.textContent = 'Viewed by tourism officer';
          const viewedAt = new Intl.DateTimeFormat('en-PH', {
            dateStyle: 'medium',
            timeStyle: 'short'
          }).format(new Date(documentRecord.viewedAt));
          stateDetail.textContent = (documentRecord.viewedBy || 'Municipal Tourism Office') + ' · ' + viewedAt;
        } else {
          state.classList.add('not-viewed');
          stateLabel.textContent = 'Not viewed yet';
          stateDetail.textContent = 'Awaiting officer review';
        }
        state.append(stateLabel, stateDetail);
        row.append(icon, details, state);

        if (documentRecord) {
          const openLink = document.createElement('a');
          openLink.className = 'owner-document-open';
          openLink.href = window.TURISTA_API.documentUrl(
            'owner', ownerRegistration.id, definition.type
          );
          openLink.target = '_blank';
          openLink.rel = 'noopener';
          openLink.setAttribute('aria-label', 'Open your ' + definition.label + ' PDF');
          openLink.innerHTML = '<i class="bi bi-box-arrow-up-right" aria-hidden="true"></i><span>Open</span>';
          row.append(openLink);
        }
        documentList.append(row);
      });
    }
    function applyApprovalGate() {
      const approved = ownerRegistration.reviewStatus === 'approved';
      document.querySelectorAll('[data-approved-only]').forEach(function (element) {
        element.hidden = !approved;
      });
      if (!approved) document.querySelector('.property-details').open = true;
    }
    function renderGuests() {
      const guests = allGuestLogs[ownerRegistration.id];
      const roomCount = Math.max(0, Number(ownerRegistration.rooms) || 0);
      const activeGuests = guests.filter(isGuestStaying);
      const activeRoomNumbers = new Set(activeGuests.map(function (guest) {
        const number = Number(guest.room);
        return Number.isInteger(number) && number >= 101 && number < 101 + roomCount ? String(number) : '';
      }).filter(Boolean));
      const currentGuests = activeGuests.reduce(function (sum, guest) { return sum + (Number(guest.guests) || 0); }, 0);
      window.TURISTA_UI.animateCount(document.getElementById('guest-count'),
        guests.reduce(function (sum, guest) { return sum + (Number(guest.guests) || 0); }, 0));
      document.getElementById('guest-log-count').textContent = String(guests.length);
      window.TURISTA_UI.animateCount(document.getElementById('current-count'), activeRoomNumbers.size, function (count) {
        return Math.round(count).toLocaleString('en-PH') + ' / ' + roomCount.toLocaleString('en-PH');
      });
      document.getElementById('occupancy-foot').textContent = currentGuests + ' guests currently staying';
      const guestNights = guests.reduce(function (sum, guest) { return sum + ((Number(guest.guests) || 0) * stayNights(guest)); }, 0);
      const roomNights = guests.reduce(function (sum, guest) { return sum + stayNights(guest); }, 0);
      window.TURISTA_UI.animateCount(document.getElementById('guest-nights'), guestNights);
      document.getElementById('capacity-summary').textContent = currentGuests + ' of ' + ownerRegistration.capacity + ' guests staying';
      const occupiedRooms = Math.min(activeRoomNumbers.size, roomCount);
      window.TURISTA_UI.animateCount(document.getElementById('occupied-rooms'), occupiedRooms);
      window.TURISTA_UI.animateCount(document.getElementById('available-rooms'), Math.max(0, roomCount - occupiedRooms));
      document.getElementById('occupancy-caption').textContent = occupiedRooms
        ? Math.round(occupiedRooms / roomCount * 100) + '% of registered rooms currently occupied'
        : 'No current room occupancy recorded';
      const occupancyPercent = roomCount > 0 ? Math.min(100, Math.round(occupiedRooms / roomCount * 100)) : 0;
      document.getElementById('occupancy-fill').style.width = occupancyPercent + '%';
      const progress = document.getElementById('occupancy-progress');
      progress.setAttribute('aria-valuemax', String(roomCount));
      progress.setAttribute('aria-valuenow', String(occupiedRooms));
      const recordedPayments = guests.reduce(function (sum, guest) { return sum + (Number(guest.paymentAmount) || 0); }, 0);
      const receiptFormatter = new Intl.NumberFormat('en-PH', {
        style: 'currency', currency: 'PHP', maximumFractionDigits: 2
      });
      window.TURISTA_UI.animateCount(document.getElementById('estimated-revenue'), recordedPayments, function (amount) {
        return receiptFormatter.format(amount);
      });
      document.getElementById('revenue-foot').textContent = 'Recorded payments · ' + roomNights + ' room-nights';
      roomGrid.replaceChildren();
      for (let index = 0; index < roomCount; index += 1) {
        const roomNumber = String(index + 101);
        const currentGuest = activeGuests.find(function (guest) { return String(guest.room || '') === roomNumber; });
        const card = document.createElement('article');
        card.className = 'room-card ' + (currentGuest ? 'occupied' : 'available');
        const cardTop = document.createElement('div');
        cardTop.className = 'room-card-top';
        const number = document.createElement('span');
        number.className = 'room-number';
        number.textContent = roomLabel(roomNumber);
        const state = document.createElement('span');
        state.className = 'room-state';
        state.textContent = currentGuest ? 'Occupied' : 'Available';
        cardTop.append(number, state);
        const title = document.createElement('h3');
        title.textContent = currentGuest ? 'Guest stay' : 'Guest room';
        const guest = document.createElement('div');
        guest.className = 'room-guest';
        guest.textContent = currentGuest
          ? currentGuest.name + ' · ' + currentGuest.guests + ' pax · until ' + dateFormat.format(new Date(currentGuest.departure + 'T00:00:00'))
          : 'Ready for check-in';
        card.append(cardTop, title, guest);
        if (!currentGuest) {
          const checkin = document.createElement('button');
          checkin.className = 'btn btn-sm btn-success';
          checkin.type = 'button';
          checkin.dataset.roomCheckin = roomNumber;
          checkin.innerHTML = '<i class="bi bi-plus-lg me-1"></i>Check In Here';
          card.append(checkin);
        }
        roomGrid.append(card);
      }
      roomSelect.replaceChildren();
      for (let index = 0; index < roomCount; index += 1) {
        const roomNumber = String(index + 101);
        const option = document.createElement('option');
        option.value = roomNumber;
        option.textContent = roomLabel(roomNumber) + ' (' + roomNumber + ')';
        roomSelect.append(option);
      }
      guestRows.replaceChildren();
      if (!guests.length) {
        const row = document.createElement('tr');
        const cell = document.createElement('td');
        cell.colSpan = 7;
        cell.innerHTML = '<div class="empty-state"><i class="bi bi-journal-plus" aria-hidden="true"></i>No guest arrivals recorded for this property yet.</div>';
        row.append(cell);
        guestRows.append(row);
        document.getElementById('view-all-guests').hidden = true;
        return;
      }
      const sortedGuests = guests.slice().sort(function (a, b) { return b.arrival.localeCompare(a.arrival); });
      const visibleGuests = sortedGuests.slice(0, 5);
      const viewAllButton = document.getElementById('view-all-guests');
      viewAllButton.hidden = guests.length === 0;
      viewAllButton.innerHTML = 'View all ' + guests.length + ' guest logs <i class="bi bi-arrow-right"></i>';
      visibleGuests.forEach(function (guest) {
        const row = document.createElement('tr');
        const nationalitySummary = Array.isArray(guest.nationalities) && guest.nationalities.length
          ? guest.nationalities.map(function (entry) {
            return entry.nationality + ' M' + entry.male + '/F' + entry.female;
          }).join(' · ')
          : 'Nationality not recorded';
        const values = [
          guest.id || 'Database record',
          guest.name,
          dateFormat.format(new Date(guest.arrival + 'T00:00:00')) + ' to ' + dateFormat.format(new Date(guest.departure + 'T00:00:00')),
          nationalitySummary,
          guest.room ? roomLabel(guest.room) : 'Not assigned',
          String(guest.guests) + ' pax',
          new Intl.NumberFormat('en-PH', { style: 'currency', currency: 'PHP' }).format(Number(guest.paymentAmount) || 0)
        ];
        values.forEach(function (value, index) {
          const cell = document.createElement('td');
          cell.textContent = value;
          if (index === 0) cell.className = 'reference-number';
          row.append(cell);
        });
        guestRows.append(row);
      });
    }
    (async function initializeOwnerDashboard() {
      try {
        const data = await window.TURISTA_API.getOwner();
        ownerRegistration = data.owner;
        allGuestLogs = {};
        allGuestLogs[ownerRegistration.id] = data.guests;
        renderProfile();
        applyApprovalGate();
        renderGuests();
      } catch (error) {
        console.error('Unable to load homestay owner dashboard data.', error);
        showMissingRegistration(error.message || 'The owner profile could not be loaded. Sign in again.');
      }
      if (!ownerRegistration) return;
      function openCheckIn(roomNumber) {
        dashboardMessage.textContent = '';
        document.getElementById('guest-dialog-message').textContent = '';
        guestForm.reset();
        nationalityForm.reset();
        document.getElementById('visitor-count-help').textContent = 'Add one row for each nationality in the booking, then enter its male and female visitor counts. Filipino is domestic; every other nationality is international.';
        if (roomNumber) roomSelect.value = String(roomNumber);
        const arrivalInput = document.getElementById('guest-arrival');
        const departureInput = document.getElementById('guest-departure');
        const localDate = today.getFullYear() + '-' + String(today.getMonth() + 1).padStart(2, '0') + '-' + String(today.getDate()).padStart(2, '0');
        const tomorrow = new Date(today);
        tomorrow.setDate(tomorrow.getDate() + 1);
        const nextLocalDate = tomorrow.getFullYear() + '-' + String(tomorrow.getMonth() + 1).padStart(2, '0') + '-' + String(tomorrow.getDate()).padStart(2, '0');
        arrivalInput.value = localDate;
        departureInput.value = nextLocalDate;
        guestDialog.showModal();
      }
      document.getElementById('add-guest').addEventListener('click', function () { openCheckIn(); });
      document.getElementById('hero-checkin').addEventListener('click', function () { openCheckIn(); });
      roomGrid.addEventListener('click', function (event) {
        const button = event.target.closest('[data-room-checkin]');
        if (button) openCheckIn(button.dataset.roomCheckin);
      });
      guestForm.addEventListener('submit', async function (event) {
        event.preventDefault();
        if (!guestForm.reportValidity()) return;
        const nationalityResult = nationalityForm.read();
        if (nationalityResult.error) {
          document.getElementById('guest-dialog-message').textContent = nationalityResult.error;
          return;
        }
        const form = new FormData(guestForm);
        const arrival = String(form.get('arrival'));
        const departure = String(form.get('departure'));
        const guestCount = Number(form.get('guests'));
        const room = String(form.get('room'));
        if (departure <= arrival) {
          dashboardMessage.textContent = 'Departure date must be after the arrival date.';
          return;
        }
        const roomAlreadyBooked = allGuestLogs[ownerRegistration.id].some(function (guest) {
          return String(guest.room || '') === room && arrival < guest.departure && departure > guest.arrival;
        });
        if (roomAlreadyBooked) {
          dashboardMessage.textContent = roomLabel(room) + ' already has a guest stay during those dates. Choose another room or adjust the stay.';
          return;
        }
        if (!Number.isInteger(guestCount) || guestCount < 1 || guestCount > ownerRegistration.capacity) {
          document.getElementById('guest-dialog-message').textContent = 'Guest count must be between 1 and the registered capacity of ' + ownerRegistration.capacity + '.';
          return;
        }
        if (nationalityResult.total !== guestCount) {
          document.getElementById('guest-dialog-message').textContent = 'Nationality and male/female counts must account for every visitor in the party.';
          return;
        }
        const entry = {
          name: String(form.get('name')).trim(),
          guests: guestCount,
          nationalities: nationalityResult.entries,
          room: room,
          arrival: arrival,
          departure: departure,
          paymentAmount: Number(form.get('paymentAmount'))
        };
        try {
          const result = await window.TURISTA_API.request('guest-records', { method: 'POST', body: entry });
          allGuestLogs[ownerRegistration.id].push(result.guest);
          renderGuests();
          guestDialog.close();
        } catch (error) {
          document.getElementById('guest-dialog-message').textContent = error.message || 'Could not save this guest stay.';
          console.error('Unable to save homestay guest stay.', error);
        }
      });
    }());
    document.querySelectorAll('[data-close]').forEach(function (button) {
      button.addEventListener('click', function () { guestDialog.close(); });
    });
    const printDashboardButton = document.getElementById('print-dashboard');
    if (printDashboardButton) printDashboardButton.addEventListener('click', function () { window.print(); });
  </script>
</body>
</html>
