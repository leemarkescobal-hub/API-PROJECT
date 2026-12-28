<?php
require_once __DIR__ . '/includes/page-init.php';
page_require_user(['officer', 'admin'], 'officer-login.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#f3f6fb">
  <link rel="icon" type="image/png" href="assets/logo.png">
  <title>New Homestay Registrations | TURISTA</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="assets/css/turista.css" rel="stylesheet">
</head>
<body class="page-officer-dashboard page-homestay-registrations">
  <div class="app-shell">
    <aside class="sidebar" aria-label="Officer dashboard navigation">
      <a class="brand" href="officer-dashboard.php#overview" aria-label="Municipal dashboard">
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
        <a class="side-link active" href="homestay-registrations.php" aria-current="page"><i class="bi bi-house-add"></i><span>New Homestay Registrations</span></a>
        <a class="side-link" href="monthly-report.php"><i class="bi bi-file-earmark-bar-graph"></i><span>Report</span></a>
        <a class="side-link" href="centralized-registry.php"><i class="bi bi-people"></i><span>Centralized Registry</span></a>
        <a class="side-link" href="homestay-directory.php"><i class="bi bi-house"></i><span>Homestays Directory</span></a>
        <a class="side-link" href="analytics.php"><i class="bi bi-graph-up-arrow"></i><span>Tourism Analytics</span></a>
      </nav>
      <a class="side-exit" id="officer-sign-out" href="officer-login.php"><i class="bi bi-box-arrow-left me-1"></i>Sign out</a>
    </aside>
    <main class="main">
      <header class="topbar">
        <div class="topbar-title">
          <div class="title-icon" aria-hidden="true"><i class="bi bi-house-add"></i></div>
          <div><h1>New Homestay Registrations</h1><div class="topbar-sub">Review owner applications and required supporting documents</div></div>
        </div>
        <span class="connection-badge" id="connection-badge"><i class="bi bi-check-circle me-1"></i>Loading registrations</span>
      </header>
      <div class="main-content">
        <div class="notice" id="registration-message" data-state="loading" role="status" aria-live="polite"><i class="bi bi-info-circle" aria-hidden="true"></i><span>Loading registration records…</span></div>
        <section class="registrations-hero" aria-labelledby="registration-hero-title">
          <div class="registrations-hero-copy">
            <span class="registrations-hero-eyebrow"><i class="bi bi-shield-check" aria-hidden="true"></i> Municipal application center</span>
            <h2 id="registration-hero-title">Homestay registrations</h2>
            <p>Review new property applications, verify supporting documents, and keep every decision organized.</p>
            <span class="registrations-hero-note"><i class="bi bi-file-earmark-check" aria-hidden="true"></i> Required documents must be opened before approval</span>
          </div>
          <div class="registrations-hero-art" aria-hidden="true">
            <span class="registrations-hero-orbit"></span>
            <i class="bi bi-house-check-fill"></i>
          </div>
        </section>
        <section class="registration-stats" aria-label="Homestay registration totals">
          <article class="registration-stat registration-stat-total">
            <span class="registration-stat-icon"><i class="bi bi-buildings" aria-hidden="true"></i></span>
            <span class="registration-stat-label">Total applications</span>
            <strong class="registration-stat-value" id="total-registration-count">—</strong>
            <span class="registration-stat-note">All submitted records</span>
          </article>
          <article class="registration-stat registration-stat-pending">
            <span class="registration-stat-icon"><i class="bi bi-hourglass-split" aria-hidden="true"></i></span>
            <span class="registration-stat-label">Awaiting review</span>
            <strong class="registration-stat-value" id="pending-registration-count">—</strong>
            <span class="registration-stat-note">Needs an officer decision</span>
          </article>
          <article class="registration-stat registration-stat-reviewed">
            <span class="registration-stat-icon"><i class="bi bi-check2-circle" aria-hidden="true"></i></span>
            <span class="registration-stat-label">Reviewed</span>
            <strong class="registration-stat-value" id="reviewed-registration-count">—</strong>
            <span class="registration-stat-note">Approved or rejected</span>
          </article>
        </section>
        <section class="panel registration-module-panel" aria-labelledby="registration-module-title">
          <div class="panel-header registration-module-header">
            <div>
              <span class="registration-section-kicker">Review workspace</span>
              <h2 class="panel-title" id="registration-module-title">Application queue</h2>
              <div class="panel-subtitle">Search applications and review each submission before deciding.</div>
            </div>
            <span class="registration-queue-badge" id="registration-summary"><i class="bi bi-clock-history" aria-hidden="true"></i>Loading…</span>
          </div>
          <div class="filter-bar registration-filter-bar" aria-label="Filter homestay registrations">
            <label class="search-box registration-search-box">
              <i class="bi bi-search" aria-hidden="true"></i>
              <input class="form-control" id="registration-search" type="search" placeholder="Search by homestay, owner, or barangay" aria-label="Search registrations">
            </label>
            <label class="registration-status-control" for="registration-status-filter">
              <span>Status</span>
              <select class="form-select" id="registration-status-filter" aria-label="Filter registrations by status">
                <option value="">All statuses</option>
                <option value="pending">Pending</option>
                <option value="approved">Approved</option>
                <option value="rejected">Rejected</option>
              </select>
            </label>
          </div>
          <div class="results-line registration-results-line">
            <span>Showing <strong id="visible-count">0</strong> of <strong id="record-count">0</strong> applications</span>
            <span><i class="bi bi-lock" aria-hidden="true"></i> Officer-only records</span>
          </div>
          <div class="registration-table-wrap">
            <table class="registration-table">
              <caption class="visually-hidden">Submitted homestay registration applications</caption>
              <thead>
                <tr>
                  <th scope="col">Homestay / Applicant</th>
                  <th scope="col">Location</th>
                  <th scope="col">Capacity</th>
                  <th scope="col">Submitted</th>
                  <th scope="col">Status</th>
                  <th scope="col"><span class="visually-hidden">Actions</span></th>
                </tr>
              </thead>
              <tbody id="registration-list" aria-live="polite"></tbody>
            </table>
          </div>
        </section>
        <div class="bottom-links"><a class="back-link" href="officer-dashboard.php"><i class="bi bi-arrow-left me-1"></i>Back to municipal dashboard</a><a class="back-link" href="homestay-directory.php">Open homestays directory <i class="bi bi-arrow-right ms-1"></i></a></div>
      </div>
      <footer class="footer"><div><strong>TURISTA · Homestay Registration Review</strong><br><small>Municipal Tourism Office · Santa Monica, Surigao del Norte</small></div><small>Officer-only application records</small></footer>
    </main>
  </div>
  <?php require __DIR__ . '/includes/officer-profile-dialog.php'; ?>
  <dialog class="officer-profile-dialog registration-review-dialog" id="registration-review-dialog" aria-labelledby="registration-review-title">
    <header class="officer-profile-header">
      <div class="registration-review-title-block">
        <span class="registration-review-eyebrow"><i class="bi bi-clipboard-check" aria-hidden="true"></i> Application review</span>
        <h2 id="registration-review-title">Review homestay registration</h2>
        <p>Confirm the property details and open each required document before deciding.</p>
      </div>
      <button class="officer-profile-close" type="button" data-review-close aria-label="Close registration review"><i class="bi bi-x-lg"></i></button>
    </header>
    <div class="registration-review-body">
      <div class="registration-review-details-grid">
        <div class="registration-review-info-column">
          <section class="registration-review-property" aria-labelledby="registration-review-property-title">
            <div class="registration-review-section-heading">
              <div><span class="registration-review-kicker">Listing</span><h3 id="registration-review-property-title">Property details</h3></div>
              <span class="registration-review-section-icon"><i class="bi bi-house-check" aria-hidden="true"></i></span>
            </div>
            <dl class="officer-profile-details" id="registration-review-property-details"></dl>
          </section>
          <section class="registration-review-owner" aria-labelledby="registration-review-owner-title">
            <div class="registration-review-section-heading">
              <div><span class="registration-review-kicker">Applicant</span><h3 id="registration-review-owner-title">Owner details</h3></div>
              <span class="registration-review-section-icon"><i class="bi bi-person-vcard" aria-hidden="true"></i></span>
            </div>
            <dl class="officer-profile-details" id="registration-review-owner-details"></dl>
          </section>
        </div>
        <section class="registration-review-documents" aria-labelledby="submitted-documents-title">
          <div class="registration-review-section-heading">
            <div><h3 id="submitted-documents-title">Required documents</h3><p id="registration-review-instructions">Open each received PDF to enable approval.</p></div>
            <span class="registration-review-document-count" id="registration-review-document-count"></span>
          </div>
          <div id="registration-review-document-list"></div>
        </section>
      </div>
      <section class="registration-review-note-panel" aria-labelledby="registration-review-note-title">
        <div>
          <h3 id="registration-review-note-title">Note to homestay owner</h3>
          <p>Share what is still needed or explain the review decision. The owner can see this note on their dashboard.</p>
        </div>
        <label class="visually-hidden" for="registration-review-note">Review note for the owner</label>
        <textarea class="form-control" id="registration-review-note" maxlength="1000" rows="3" placeholder="Add an update or explain what needs attention"></textarea>
        <small>Optional · Up to 1,000 characters</small>
      </section>
    </div>
    <footer class="officer-profile-footer registration-review-footer">
      <button class="btn btn-light border" type="button" data-review-close>Close</button>
      <button class="btn btn-outline-success" id="review-save-note" type="button" data-review="pending">Save note</button>
      <button class="btn btn-outline-danger" id="review-reject" type="button" data-review="rejected">Reject</button>
      <button class="btn btn-success" id="review-approve" type="button" data-review="approved" disabled>Approve</button>
    </footer>
  </dialog>
  <dialog class="officer-profile-dialog registration-action-dialog" id="registration-edit-dialog" aria-labelledby="registration-edit-title">
    <header class="officer-profile-header">
      <div>
        <span class="registration-action-kicker"><i class="bi bi-pencil-square" aria-hidden="true"></i> Correct a decision</span>
        <h2 id="registration-edit-title">Edit application decision</h2>
        <p id="registration-edit-property-name"></p>
      </div>
      <button class="officer-profile-close" type="button" data-edit-close aria-label="Close edit decision"><i class="bi bi-x-lg"></i></button>
    </header>
    <form id="registration-edit-form">
      <div class="registration-action-body">
        <div class="registration-current-decision">
          <span>Current status</span>
          <strong id="registration-edit-current-status"></strong>
        </div>
        <label class="registration-action-field" for="registration-edit-status">
          <span>Change status to</span>
          <select class="form-select" id="registration-edit-status" required></select>
        </label>
        <label class="registration-action-field" for="registration-edit-note">
          <span>Correction note <small>Optional</small></span>
          <textarea class="form-control" id="registration-edit-note" maxlength="1000" rows="3" placeholder="Explain why this decision is being corrected"></textarea>
        </label>
        <p class="registration-action-hint"><i class="bi bi-info-circle" aria-hidden="true"></i> Returning an application to pending sends it through the normal document review process again.</p>
      </div>
      <footer class="officer-profile-footer registration-action-footer">
        <button class="btn btn-light border" type="button" data-edit-close>Cancel</button>
        <button class="btn btn-success" type="submit"><i class="bi bi-arrow-repeat me-1" aria-hidden="true"></i>Continue</button>
      </footer>
    </form>
  </dialog>
  <dialog class="officer-profile-dialog registration-action-dialog registration-confirm-dialog" id="registration-confirm-dialog" aria-labelledby="registration-confirm-title">
    <header class="officer-profile-header">
      <div>
        <span class="registration-action-kicker"><i class="bi bi-shield-exclamation" aria-hidden="true"></i> Confirmation required</span>
        <h2 id="registration-confirm-title">Confirm this action</h2>
      </div>
      <button class="officer-profile-close" type="button" data-confirm-close aria-label="Cancel confirmation"><i class="bi bi-x-lg"></i></button>
    </header>
    <div class="registration-action-body">
      <p class="registration-confirm-message" id="registration-confirm-message"></p>
      <label class="registration-action-field" id="registration-rejection-note-field" for="registration-rejection-note" hidden>
        <span>Reason for rejection <small>Optional</small></span>
        <textarea class="form-control" id="registration-rejection-note" maxlength="1000" rows="3" placeholder="Add a reason for the applicant"></textarea>
      </label>
    </div>
    <footer class="officer-profile-footer registration-action-footer">
      <button class="btn btn-light border" type="button" data-confirm-close>Cancel</button>
      <button class="btn btn-success" id="confirm-registration-action" type="button">Confirm</button>
    </footer>
  </dialog>
  <script src="assets/js/turista-store.js"></script>
  <script src="assets/js/turista-officer.js"></script>
  <script src="assets/js/turista-ui.js"></script>
  <script>
    const registrationList = document.getElementById('registration-list');
    const registrationDialog = document.getElementById('registration-review-dialog');
    const editDialog = document.getElementById('registration-edit-dialog');
    const confirmationDialog = document.getElementById('registration-confirm-dialog');
    const reviewDocumentList = document.getElementById('registration-review-document-list');
    const reviewApproveButton = document.getElementById('review-approve');
    const reviewInstructions = document.getElementById('registration-review-instructions');
    const reviewNoteInput = document.getElementById('registration-review-note');
    const searchInput = document.getElementById('registration-search');
    const statusFilter = document.getElementById('registration-status-filter');
    const editStatusSelect = document.getElementById('registration-edit-status');
    const confirmationButton = document.getElementById('confirm-registration-action');
    const rejectionNoteField = document.getElementById('registration-rejection-note-field');
    const rejectionNoteInput = document.getElementById('registration-rejection-note');
    const documentDefinitions = [
      { type: 'business_permit', label: 'Business / Mayor’s Permit' },
      { type: 'dti_registration', label: 'DTI Registration' },
      { type: 'dot_accreditation', label: 'DOT Accreditation' }
    ];
    const registrationsDate = new Intl.DateTimeFormat('en-PH', { dateStyle: 'medium' });
    let properties = [];
    let viewedReviewDocuments = new Set();
    let decisionToConfirm = null;

    function emptyMessage(container, text) {
      const row = document.createElement('tr');
      const cell = document.createElement('td');
      cell.colSpan = 6;
      const message = document.createElement('div');
      message.className = 'registration-empty-state';
      const icon = document.createElement('span');
      icon.className = 'registration-empty-icon';
      icon.innerHTML = '<i class="bi bi-inbox" aria-hidden="true"></i>';
      const title = document.createElement('strong');
      title.textContent = 'Nothing to show yet';
      const detail = document.createElement('p');
      detail.textContent = text;
      message.append(icon, title, detail);
      cell.append(message);
      row.append(cell);
      container.replaceChildren(row);
    }

    function renderRegistrations() {
      const query = searchInput.value.trim().toLowerCase();
      const selectedStatus = statusFilter.value;
      const filtered = properties.filter(function (property) {
        const searchable = [property.name, property.ownerName, property.barangay, property.email]
          .filter(Boolean).join(' ').toLowerCase();
        return (!query || searchable.includes(query)) &&
          (!selectedStatus || property.reviewStatus === selectedStatus);
      });
      document.getElementById('visible-count').textContent = String(filtered.length);
      document.getElementById('record-count').textContent = String(properties.length);
      registrationList.replaceChildren();
      if (!filtered.length) {
        emptyMessage(registrationList, properties.length ? 'No registrations match these filters.' : 'No homestay registrations have been submitted.');
        return;
      }
      filtered.forEach(function (property) {
        const row = document.createElement('tr');
        row.className = 'registration-table-row';
        const propertyCell = document.createElement('td');
        const propertyIdentity = document.createElement('div');
        propertyIdentity.className = 'registration-table-property';
        const icon = document.createElement('span');
        icon.className = 'registration-table-icon';
        icon.innerHTML = '<i class="bi bi-house-heart" aria-hidden="true"></i>';
        const propertyCopy = document.createElement('div');
        propertyCopy.className = 'registration-table-property-copy';
        const name = document.createElement('h3');
        name.textContent = property.name;
        const owner = document.createElement('p');
        owner.textContent = property.ownerName;
        propertyCopy.append(name, owner);
        propertyIdentity.append(icon, propertyCopy);
        propertyCell.append(propertyIdentity);

        const locationCell = document.createElement('td');
        const location = document.createElement('span');
        location.className = 'registration-table-main-value';
        location.textContent = property.barangay ? 'Brgy. ' + property.barangay : 'Not provided';
        const address = document.createElement('span');
        address.className = 'registration-table-sub-value';
        address.textContent = property.address || 'Address not provided';
        locationCell.append(location, address);

        const capacityCell = document.createElement('td');
        const capacity = document.createElement('span');
        capacity.className = 'registration-table-main-value';
        capacity.textContent = (property.rooms || 0) + ' rooms';
        const guestCapacity = document.createElement('span');
        guestCapacity.className = 'registration-table-sub-value';
        guestCapacity.textContent = (property.capacity || 0) + ' guests';
        capacityCell.append(capacity, guestCapacity);

        const registeredAt = property.registeredAt ? new Date(String(property.registeredAt).replace(' ', 'T')) : null;
        const submittedCell = document.createElement('td');
        submittedCell.className = 'registration-table-date';
        submittedCell.textContent = registeredAt && !Number.isNaN(registeredAt.getTime())
          ? registrationsDate.format(registeredAt)
          : 'Unavailable';

        const statusCell = document.createElement('td');
        const status = document.createElement('span');
        status.className = 'registration-table-status ' + property.reviewStatus;
        status.textContent = property.reviewStatus;
        statusCell.append(status);

        const actionsCell = document.createElement('td');
        if (property.reviewStatus === 'pending') {
          const reviewButton = document.createElement('button');
          reviewButton.type = 'button';
          reviewButton.className = 'registration-review-action';
          reviewButton.dataset.reviewOpen = property.id;
          reviewButton.innerHTML = '<i class="bi bi-clipboard-check" aria-hidden="true"></i><span>Review</span>';
          actionsCell.append(reviewButton);
        } else {
          const editButton = document.createElement('button');
          editButton.type = 'button';
          editButton.className = 'registration-review-action registration-edit-action';
          editButton.dataset.editRegistration = property.id;
          editButton.innerHTML = '<i class="bi bi-pencil-square" aria-hidden="true"></i><span>Edit decision</span>';
          actionsCell.append(editButton);
        }
        row.append(propertyCell, locationCell, capacityCell, submittedCell, statusCell, actionsCell);
        registrationList.append(row);
      });
    }

    function renderReviewDetails(containerId, fields) {
      const container = document.getElementById(containerId);
      container.replaceChildren();
      fields.forEach(function (field) {
        const row = document.createElement('div');
        const label = document.createElement('dt');
        label.textContent = field[0];
        const value = document.createElement('dd');
        value.textContent = String(field[1] || 'Not provided');
        row.append(label, value);
        container.append(row);
      });
    }

    function openRegistrationReview(registrationId) {
      const property = properties.find(function (item) {
        return String(item.id) === String(registrationId) && item.reviewStatus === 'pending';
      });
      if (!property) return;

      renderReviewDetails('registration-review-property-details', [
        ['Homestay', property.name],
        ['Address', property.address],
        ['Barangay', property.barangay],
        ['Accommodation', property.type],
        ['Rooms and capacity', property.rooms + ' rooms · ' + property.capacity + ' guests'],
        ['Business name', property.businessName],
        ['Permit number', property.permitNumber]
      ]);
      renderReviewDetails('registration-review-owner-details', [
        ['Owner / representative', property.ownerName],
        ['Email', property.email],
        ['Phone', property.phone]
      ]);

      const availableDocuments = Array.isArray(property.documentTypes) ? property.documentTypes : [];
      viewedReviewDocuments = new Set();
      reviewDocumentList.replaceChildren();
      let allDocumentsAvailable = true;
      let receivedCount = 0;
      documentDefinitions.forEach(function (definition) {
        const row = document.createElement('div');
        row.className = 'registration-review-document';
        const icon = document.createElement('span');
        icon.className = 'registration-review-document-icon';
        icon.innerHTML = '<i class="bi bi-file-earmark-pdf" aria-hidden="true"></i>';
        const description = document.createElement('div');
        description.className = 'registration-review-document-description';
        const label = document.createElement('strong');
        label.textContent = definition.label;
        const detail = document.createElement('span');
        detail.textContent = 'PDF · Required';
        description.append(label, detail);
        const status = document.createElement('span');
        status.className = 'registration-review-document-status';
        status.dataset.documentStatus = definition.type;
        const actions = document.createElement('div');
        actions.className = 'registration-review-document-actions';
        if (availableDocuments.includes(definition.type)) {
          receivedCount += 1;
          status.classList.add('received');
          status.textContent = 'Received';
          const reviewState = document.createElement('span');
          reviewState.className = 'registration-review-document-state';
          reviewState.dataset.documentState = definition.type;
          reviewState.textContent = 'Not opened';
          const link = document.createElement('a');
          link.href = window.TURISTA_API.documentUrl(
            'municipal', property.id, definition.type
          );
          link.className = 'registration-review-open';
          link.target = '_blank';
          link.rel = 'noopener';
          link.dataset.documentType = definition.type;
          link.innerHTML = '<i class="bi bi-eye" aria-hidden="true"></i> Review PDF';
          description.append(reviewState);
          actions.append(status, link);
          row.append(icon, description, actions);
        } else {
          allDocumentsAvailable = false;
          status.classList.add('missing');
          status.textContent = 'Missing';
          actions.append(status);
          row.append(icon, description, actions);
        }
        reviewDocumentList.append(row);
      });
      reviewApproveButton.dataset.registrationId = property.id;
      document.getElementById('review-reject').dataset.registrationId = property.id;
      document.getElementById('review-save-note').dataset.registrationId = property.id;
      reviewNoteInput.value = property.reviewNote || '';
      reviewApproveButton.disabled = !allDocumentsAvailable;
      document.getElementById('registration-review-document-count').textContent =
        receivedCount + ' of ' + documentDefinitions.length + ' received';
      reviewInstructions.textContent = allDocumentsAvailable
        ? 'Open and review each received PDF before approving.'
        : 'Approval is unavailable until all three required PDFs are submitted.';
      registrationDialog.showModal();
    }

    async function loadRegistrations() {
      try {
        const session = await window.TURISTA_OFFICER.requireOfficer();
        if (!session) return;
        const data = await window.TURISTA_API.request('municipal-data');
        properties = (data.properties || []).filter(function (property) { return !property.isDemoSample; });
        const pending = properties.filter(function (property) { return property.reviewStatus === 'pending'; }).length;
        const reviewed = properties.length - pending;
        document.getElementById('total-registration-count').textContent = String(properties.length);
        document.getElementById('pending-registration-count').textContent = String(pending);
        document.getElementById('reviewed-registration-count').textContent = String(reviewed);
        document.getElementById('registration-summary').innerHTML =
          '<i class="bi bi-clock-history" aria-hidden="true"></i>' + pending + ' awaiting review';
        const connectionBadge = document.getElementById('connection-badge');
        connectionBadge.className = 'connection-badge is-connected';
        connectionBadge.innerHTML = '<i class="bi bi-check-circle me-1" aria-hidden="true"></i>Database records loaded';
        const message = document.getElementById('registration-message');
        message.dataset.state = 'ready';
        message.querySelector('span').textContent =
          pending ? pending + ' application(s) are waiting for municipal review.' : 'No applications are waiting for review.';
        renderRegistrations();
      } catch (error) {
        const connectionBadge = document.getElementById('connection-badge');
        connectionBadge.className = 'connection-badge is-error';
        connectionBadge.innerHTML = '<i class="bi bi-exclamation-circle me-1" aria-hidden="true"></i>Database unavailable';
        const message = document.getElementById('registration-message');
        message.dataset.state = 'error';
        message.querySelector('span').textContent =
          error.message || 'Homestay registration records could not be loaded.';
        emptyMessage(registrationList, 'Please refresh this page after checking your connection.');
        console.error('Failed to load homestay registration records.', error);
      }
    }

    function openDecisionEditor(registrationId) {
      const property = properties.find(function (item) {
        return String(item.id) === String(registrationId) && item.reviewStatus !== 'pending';
      });
      if (!property) return;

      const propertyName = document.getElementById('registration-edit-property-name');
      propertyName.textContent = property.name;
      propertyName.dataset.registrationId = property.id;
      document.getElementById('registration-edit-current-status').textContent = property.reviewStatus;
      editStatusSelect.replaceChildren();
      const allowedStatuses = property.reviewStatus === 'approved'
        ? [{ value: 'pending', label: 'Pending — return to review' }, { value: 'rejected', label: 'Rejected' }]
        : [{ value: 'pending', label: 'Pending — return to review' }];
      allowedStatuses.forEach(function (status) {
        const option = document.createElement('option');
        option.value = status.value;
        option.textContent = status.label;
        editStatusSelect.append(option);
      });
      document.getElementById('registration-edit-note').value = '';
      editDialog.showModal();
    }

    function requestDecisionConfirmation(registrationId, status, note, source) {
      const property = properties.find(function (item) {
        return String(item.id) === String(registrationId);
      });
      if (!property) return;

      decisionToConfirm = {
        registrationId: String(registrationId),
        status: status,
        note: note || '',
        source: source
      };
      const title = document.getElementById('registration-confirm-title');
      const message = document.getElementById('registration-confirm-message');
      if (source === 'review') {
        title.textContent = status === 'approved'
          ? 'Confirm approval'
          : status === 'rejected' ? 'Confirm rejection' : 'Confirm note';
        message.textContent = status === 'approved'
          ? 'Approve ' + property.name + '? This will activate the homestay in the system.'
          : status === 'rejected'
            ? 'Reject ' + property.name + '? You can add an optional reason below.'
            : 'Save this note to ' + property.name + '’s dashboard without changing its pending status?';
        rejectionNoteField.hidden = status !== 'rejected';
        rejectionNoteInput.value = '';
        confirmationButton.textContent = status === 'approved'
          ? 'Confirm approval'
          : status === 'rejected' ? 'Confirm rejection' : 'Save note';
      } else {
        title.textContent = 'Confirm decision change';
        message.textContent = 'Change ' + property.name + ' from ' + property.reviewStatus +
          ' to ' + status + '?';
        rejectionNoteField.hidden = true;
        confirmationButton.textContent = 'Confirm change';
      }
      confirmationButton.className = 'btn ' + (status === 'rejected' ? 'btn-danger' : 'btn-success');
      confirmationDialog.showModal();
    }

    async function saveConfirmedDecision() {
      if (!decisionToConfirm) return;
      const decision = decisionToConfirm;
      const note = decision.source === 'review' && decision.status === 'rejected'
        ? rejectionNoteInput.value.trim()
        : decision.note;
      confirmationButton.disabled = true;
      try {
        await window.TURISTA_API.request('municipal-data', {
          method: 'PATCH',
          body: { registrationId: decision.registrationId, status: decision.status, note: note }
        });
        confirmationDialog.close();
        if (decision.source === 'review') registrationDialog.close();
        if (decision.source === 'edit') editDialog.close();
        await loadRegistrations();
      } catch (error) {
        window.alert(error.message || 'The review decision could not be saved.');
        console.error('Homestay approval decision failed.', error);
      } finally {
        confirmationButton.disabled = false;
      }
    }

    searchInput.addEventListener('input', renderRegistrations);
    statusFilter.addEventListener('change', renderRegistrations);
    registrationList.addEventListener('click', function (event) {
      const reviewButton = event.target.closest('button[data-review-open]');
      if (reviewButton) {
        openRegistrationReview(reviewButton.dataset.reviewOpen);
        return;
      }
      const editButton = event.target.closest('button[data-edit-registration]');
      if (editButton) openDecisionEditor(editButton.dataset.editRegistration);
    });
    registrationDialog.addEventListener('click', function (event) {
      const closeButton = event.target.closest('[data-review-close]');
      if (closeButton) {
        registrationDialog.close();
        return;
      }
      const documentLink = event.target.closest('a[data-document-type]');
      if (documentLink) {
        viewedReviewDocuments.add(documentLink.dataset.documentType);
        const status = reviewDocumentList.querySelector('[data-document-status="' + documentLink.dataset.documentType + '"]');
        const reviewState = reviewDocumentList.querySelector('[data-document-state="' + documentLink.dataset.documentType + '"]');
        if (status && reviewState) {
          status.classList.remove('received');
          status.classList.add('opened');
          status.textContent = 'Opened';
          reviewState.textContent = 'PDF opened for review';
        }
        reviewApproveButton.disabled = viewedReviewDocuments.size !== documentDefinitions.length;
        if (!reviewApproveButton.disabled) reviewInstructions.textContent = 'All three PDFs have been opened. You can now approve this registration.';
        return;
      }
      const button = event.target.closest('button[data-review][data-registration-id]');
      if (button) {
        const note = button.dataset.review === 'pending' ? reviewNoteInput.value.trim() : '';
        const property = properties.find(function (item) {
          return String(item.id) === String(button.dataset.registrationId);
        });
        if (button.dataset.review === 'pending' &&
            note === String(property && property.reviewNote || '').trim()) {
          window.alert('There are no changes to save.');
          return;
        }
        requestDecisionConfirmation(
          button.dataset.registrationId,
          button.dataset.review,
          note,
          'review'
        );
      }
    });
    document.getElementById('registration-edit-form').addEventListener('submit', function (event) {
      event.preventDefault();
      if (!editDialog.open) return;
      requestDecisionConfirmation(
        document.getElementById('registration-edit-property-name').dataset.registrationId,
        editStatusSelect.value,
        document.getElementById('registration-edit-note').value.trim(),
        'edit'
      );
    });
    editDialog.addEventListener('click', function (event) {
      if (event.target.closest('[data-edit-close]')) editDialog.close();
    });
    confirmationDialog.addEventListener('click', function (event) {
      if (event.target.closest('[data-confirm-close]')) confirmationDialog.close();
    });
    confirmationDialog.addEventListener('close', function () {
      decisionToConfirm = null;
      rejectionNoteInput.value = '';
    });
    confirmationButton.addEventListener('click', saveConfirmedDecision);
    loadRegistrations();
  </script>
</body>
</html>
