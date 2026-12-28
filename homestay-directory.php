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
  <title>Homestays Directory | TURISTA</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">  <link href="assets/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="assets/css/turista.css" rel="stylesheet">
  
</head>
<body class="page-homestay-directory">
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
        <a class="side-link" href="homestay-registrations.php"><i class="bi bi-house-add"></i><span>New Homestay Registrations</span></a>
        <a class="side-link" href="monthly-report.php"><i class="bi bi-file-earmark-bar-graph"></i><span>Report</span></a>
        <a class="side-link" href="centralized-registry.php"><i class="bi bi-people"></i><span>Centralized Registry</span></a>
        <a class="side-link active" href="homestay-directory.php" aria-current="page"><i class="bi bi-house"></i><span>Homestays Directory</span></a>
        <a class="side-link" href="analytics.php"><i class="bi bi-graph-up-arrow"></i><span>Tourism Analytics</span></a>
      </nav>
      <a class="side-exit" id="officer-sign-out" href="officer-login.php"><i class="bi bi-box-arrow-left me-1"></i>Sign out</a>
    </aside>

    <main class="main">
      <header class="topbar">
        <div class="title-group"><div class="title-icon" aria-hidden="true"><i class="bi bi-house-heart"></i></div><div><h1>Homestays Directory</h1><p>Browse accommodation profiles across Santa Monica</p></div></div>
        <span class="connection-badge"><i class="bi bi-shield-check me-1"></i>Officer-only municipal records</span>
      </header>
      <div class="content">
        <div class="notice" role="status"><i class="bi bi-info-circle" aria-hidden="true"></i><span>Pending properties are visible only to authorized municipal officers; public listings include approved properties only.<span id="directory-data-message" class="directory-data-message" role="status" aria-live="polite"></span></span></div>
        <section class="summary-row" aria-labelledby="directory-heading">
          <div><h2 id="directory-heading">Accommodation directory</h2><p>Review property profiles, locations, room capacity, and record status.</p></div>
          <div class="summary-actions"><a class="btn btn-light border" href="centralized-registry.php"><i class="bi bi-buildings me-1"></i>Manage registry</a><button class="btn btn-teal" id="print-directory" type="button"><i class="bi bi-printer me-1"></i>Print directory</button></div>
        </section>
        <section class="stats-grid" aria-label="Directory summary">
          <article class="stat-card"><span class="stat-label">Listed properties</span><i class="stat-icon bi bi-houses" aria-hidden="true"></i><strong class="stat-value" id="total-properties">0</strong></article>
          <article class="stat-card"><span class="stat-label">Room capacity</span><i class="stat-icon bi bi-door-open" aria-hidden="true"></i><strong class="stat-value" id="total-rooms">0</strong></article>
          <article class="stat-card"><span class="stat-label">Active records</span><i class="stat-icon bi bi-check2-circle" aria-hidden="true"></i><strong class="stat-value" id="active-properties">0</strong></article>
        </section>
        <section class="filter-bar" aria-label="Filter homestays directory">
          <div class="search-box"><i class="bi bi-search" aria-hidden="true"></i><input class="form-control" id="directory-search" type="search" placeholder="Search property, owner, or record ID" aria-label="Search directory"></div>
          <select class="form-select" id="barangay-filter" aria-label="Filter by barangay"><option value="">All barangays</option></select>
          <select class="form-select" id="status-filter" aria-label="Filter by status"><option value="">All statuses</option><option>Active</option><option>For verification</option><option>Inactive</option></select>
          <button class="btn btn-light border reset-filters" id="reset-filters" type="button"><i class="bi bi-arrow-counterclockwise me-1"></i>Reset</button>
        </section>
        <div class="results-line"><span>Showing <strong id="visible-count">0</strong> of <strong id="record-count">0</strong> properties</span><span>Records require confirmation by the Municipal Tourism Office</span></div>
        <section class="directory-grid" id="directory-grid" aria-label="Homestay property profiles"></section>
        <div class="bottom-links"><a class="back-link" href="officer-dashboard.php"><i class="bi bi-arrow-left me-1"></i>Back to municipal dashboard</a><a class="back-link" href="centralized-registry.php">Open centralized registry <i class="bi bi-arrow-right ms-1"></i></a></div>
      </div>
      <footer class="app-footer"><div><strong>TURISTA · Santa Monica Homestay Tourism Monitoring System</strong><span>Municipal Tourism Office · Local Government Unit of Santa Monica, Siargao Island</span></div><span>Registration details are supplied by property owners and require municipal verification.</span></footer>
    </main>
  </div>

  <?php require __DIR__ . '/includes/officer-profile-dialog.php'; ?>
  <dialog class="directory-profile-dialog" id="details-dialog" aria-labelledby="details-title">
    <header class="dialog-header directory-profile-header">
      <div class="directory-profile-heading">
        <span class="directory-edit-kicker">Property record</span>
        <div class="directory-profile-title-row">
          <h2 id="details-title">Property profile</h2>
          <span class="directory-profile-status" id="directory-profile-status"></span>
        </div>
        <p id="details-reference"></p>
      </div>
      <button class="dialog-close" type="button" data-close aria-label="Close property editor"><i class="bi bi-x-lg"></i></button>
    </header>
    <div class="directory-profile-body">
      <section class="directory-profile-section" aria-labelledby="directory-information-title">
        <div class="directory-profile-section-heading">
          <div>
            <h3 id="directory-information-title">Property information</h3>
            <p>Registration, owner, capacity, and municipal record details.</p>
          </div>
          <i class="bi bi-buildings" aria-hidden="true"></i>
        </div>
        <div class="details-grid" id="details-grid"></div>
      </section>
      <div class="directory-profile-management-grid">
        <div class="directory-photo-gallery" id="directory-photo-gallery" aria-label="Uploaded property photos"></div>
        <section class="directory-documents directory-profile-section" id="directory-documents" aria-label="Submitted supporting documents"></section>
        <section class="directory-review-panel directory-profile-section" aria-labelledby="directory-review-title">
          <div class="directory-profile-section-heading">
            <div>
              <h3 id="directory-review-title">Municipal review</h3>
              <p>Update status and keep a review note.</p>
            </div>
            <i class="bi bi-clipboard-check" aria-hidden="true"></i>
          </div>
          <div class="directory-review-fields">
            <div class="directory-status-field">
              <label for="directory-review-status">Record status</label>
              <select class="form-select" id="directory-review-status" aria-label="Municipal record status">
                <option value="pending">For verification</option>
                <option value="approved">Active / Approved</option>
                <option value="rejected">Inactive / Rejected</option>
              </select>
            </div>
            <div class="directory-status-field">
              <label for="directory-review-note">Review note <span>Optional</span></label>
              <textarea class="form-control" id="directory-review-note" maxlength="1000" rows="3" placeholder="Add a review note"></textarea>
            </div>
          </div>
          <p class="directory-status-help"><i class="bi bi-info-circle" aria-hidden="true"></i>Property information is supplied by registered operators and is subject to municipal review.</p>
          <p class="directory-status-error" id="status-edit-message" role="status" aria-live="polite" hidden></p>
        </section>
      </div>
    </div>
    <footer class="dialog-actions directory-profile-footer">
      <button class="btn btn-light border" type="button" data-close>Cancel</button>
      <button class="btn btn-teal" id="save-directory-status" type="button">Save changes</button>
    </footer>
  </dialog>
  <dialog class="directory-photos-dialog" id="directory-photos-dialog" aria-labelledby="directory-photos-title">
    <header class="directory-photos-header">
      <div>
        <span class="directory-edit-kicker">Property gallery</span>
        <h2 id="directory-photos-title"></h2>
        <p id="directory-photos-count"></p>
      </div>
      <button class="dialog-close" type="button" data-close aria-label="Close property photos"><i class="bi bi-x-lg"></i></button>
    </header>
    <div class="directory-photos-grid" id="directory-photos-grid"></div>
    <footer class="directory-photos-footer">
      <button class="btn btn-light border" type="button" data-close>Close gallery</button>
    </footer>
  </dialog>

  <script src="assets/js/turista-store.js"></script>
  <script src="assets/js/turista-officer.js"></script>
  <script src="assets/js/turista-ui.js"></script>
  <script>
    window.TURISTA_OFFICER.requireOfficer();
    const properties = [];
    const directoryDataMessage = document.getElementById('directory-data-message');
    const grid = document.getElementById('directory-grid');
    const search = document.getElementById('directory-search');
    const barangayFilter = document.getElementById('barangay-filter');
    const statusFilter = document.getElementById('status-filter');
    const detailsDialog = document.getElementById('details-dialog');
    const photosDialog = document.getElementById('directory-photos-dialog');
    let selectedStatusProperty = null;
    const documentDefinitions = [
      { type: 'business_permit', label: 'Business / Mayor’s Permit' },
      { type: 'dti_registration', label: 'DTI Registration' },
      { type: 'dot_accreditation', label: 'DOT Accreditation' }
    ];

    Array.from(new Set(properties.map(function (property) { return property.barangay; }))).sort().forEach(function (barangay) {
      const option = document.createElement('option');
      option.value = barangay;
      option.textContent = 'Brgy. ' + barangay;
      barangayFilter.append(option);
    });

    function updateSummary() {
      window.TURISTA_UI.animateCount(document.getElementById('total-properties'), properties.length);
      window.TURISTA_UI.animateCount(document.getElementById('total-rooms'),
        properties.reduce(function (sum, property) { return sum + property.rooms; }, 0));
      window.TURISTA_UI.animateCount(document.getElementById('active-properties'),
        properties.filter(function (property) { return property.status === 'Active'; }).length);
    }

    function getPropertyPhotos(property) {
      const photos = Array.isArray(property.photos)
        ? property.photos.filter(function (source) {
          return typeof source === 'string' && source.startsWith('data:image/');
        })
        : [];
      if (photos.length) return photos;
      return typeof property.image === 'string' && property.image.startsWith('data:image/')
        ? [property.image]
        : [];
    }

    function showPropertyPhotos(property) {
      const photos = getPropertyPhotos(property);
      if (!photos.length) return;

      document.getElementById('directory-photos-title').textContent = property.name;
      document.getElementById('directory-photos-count').textContent =
        photos.length + (photos.length === 1 ? ' photo' : ' photos');
      const gallery = document.getElementById('directory-photos-grid');
      gallery.replaceChildren();
      photos.forEach(function (source, index) {
        const figure = document.createElement('figure');
        figure.className = 'directory-photo-view-card';
        const photo = document.createElement('img');
        photo.src = source;
        photo.alt = property.name + ' property photo ' + (index + 1);
        photo.loading = 'lazy';
        const caption = document.createElement('figcaption');
        caption.textContent = 'Photo ' + (index + 1) + ' of ' + photos.length;
        figure.append(photo, caption);
        gallery.append(figure);
      });
      photosDialog.showModal();
    }

    function makeCard(property) {
      const card = document.createElement('article');
      card.className = 'stay-card';
      const image = document.createElement('div');
      image.className = 'stay-image';
      const propertyPhotos = getPropertyPhotos(property);
      if (propertyPhotos.length) {
        const photo = document.createElement('img');
        photo.src = propertyPhotos[0];
        photo.alt = property.name + ' property photo';
        photo.loading = 'lazy';
        image.append(photo);
      } else {
        image.classList.add('stay-image-placeholder');
        const imageIcon = document.createElement('i');
        imageIcon.className = 'bi ' + property.icon;
        imageIcon.setAttribute('aria-hidden', 'true');
        image.append(imageIcon);
      }
      const status = document.createElement('span');
      status.className = 'status-pill status-' + (property.status === 'Active' ? 'active' : property.status === 'Inactive' ? 'inactive' : 'review');
      status.textContent = property.status;
      image.append(status);
      if (propertyPhotos.length) {
        const photoButton = document.createElement('button');
        photoButton.className = 'stay-photo-viewer';
        photoButton.type = 'button';
        photoButton.setAttribute('aria-label', 'View ' + propertyPhotos.length + ' photos for ' + property.name);
        const photoIcon = document.createElement('i');
        photoIcon.className = 'bi bi-images';
        photoIcon.setAttribute('aria-hidden', 'true');
        const photoText = document.createElement('span');
        photoText.textContent = 'View ' + propertyPhotos.length + (propertyPhotos.length === 1 ? ' photo' : ' photos');
        photoButton.append(photoIcon, photoText);
        photoButton.addEventListener('click', function () { showPropertyPhotos(property); });
        image.append(photoButton);
      }

      const body = document.createElement('div');
      body.className = 'stay-body';
      const titleRow = document.createElement('div');
      titleRow.className = 'stay-title-row';
      const titleGroup = document.createElement('div');
      const title = document.createElement('h3');
      title.className = 'stay-name';
      title.textContent = property.name;
      const id = document.createElement('span');
      id.className = 'stay-id';
      id.textContent = property.id;
      titleGroup.append(title, id);
      const dot = document.createElement('span');
      dot.className = 'dot-badge' + (property.dot === 'Yes' ? '' : ' not-recorded');
      dot.textContent = property.dot === 'Yes' ? 'DOT ACCREDITED' : 'NOT RECORDED';
      titleRow.append(titleGroup, dot);

      const location = document.createElement('div');
      location.className = 'stay-location';
      location.innerHTML = '<i class="bi bi-geo-alt-fill" aria-hidden="true"></i>';
      const locationText = document.createElement('span');
      locationText.textContent = 'Barangay ' + property.barangay + ' · Santa Monica';
      location.append(locationText);

      const meta = document.createElement('div');
      meta.className = 'stay-meta';
      const rooms = document.createElement('span');
      rooms.innerHTML = '<i class="bi bi-door-open" aria-hidden="true"></i> ';
      rooms.append(document.createTextNode(property.rooms + ' rooms'));
      const capacity = document.createElement('span');
      capacity.innerHTML = '<i class="bi bi-people" aria-hidden="true"></i> ';
      capacity.append(document.createTextNode(property.capacity ? property.capacity + ' guests' : 'Capacity not provided'));
      meta.append(rooms, capacity);

      const actions = document.createElement('div');
      actions.className = 'card-actions';
      const ownerDetails = document.createElement('div');
      ownerDetails.className = 'owner-details';
      const owner = document.createElement('span');
      owner.className = 'owner-name';
      owner.textContent = property.owner === 'Not provided' ? 'Owner details not provided' : property.owner + (property.ownerRole ? ' · ' + property.ownerRole : '');
      ownerDetails.append(owner);
      if (property.ownerEmail) {
        const email = document.createElement('span');
        email.className = 'owner-contact';
        email.textContent = property.ownerEmail;
        ownerDetails.append(email);
      }
      if (property.ownerPhone) {
        const phone = document.createElement('span');
        phone.className = 'owner-contact';
        phone.textContent = property.ownerPhone;
        ownerDetails.append(phone);
      }
      const button = document.createElement('button');
      button.className = 'view-details';
      button.type = 'button';
      button.textContent = 'View profile';
      button.setAttribute('aria-label', 'View profile for ' + property.name);
      button.addEventListener('click', function () { showDetails(property); });
      const cardActions = document.createElement('div');
      cardActions.className = 'directory-card-buttons';
      const editButton = document.createElement('button');
      editButton.className = 'edit-property-status';
      editButton.type = 'button';
      editButton.textContent = 'Edit';
      editButton.setAttribute('aria-label', 'Edit status for ' + property.name);
      editButton.addEventListener('click', function () { showDetails(property); });
      cardActions.append(editButton, button);
      actions.append(ownerDetails, cardActions);
      body.append(titleRow, location, meta, actions);
      card.append(image, body);
      return card;
    }

    function renderDirectory() {
      const query = search.value.trim().toLowerCase();
      const filtered = properties.filter(function (property) {
        const matchesText = !query || [property.name, property.owner, property.ownerEmail, property.ownerPhone, property.id, property.barangay].join(' ').toLowerCase().includes(query);
        return matchesText &&
          (!barangayFilter.value || property.barangay === barangayFilter.value) &&
          (!statusFilter.value || property.status === statusFilter.value);
      });
      grid.replaceChildren();
      if (filtered.length) filtered.forEach(function (property) { grid.append(makeCard(property)); });
      else {
        const empty = document.createElement('div');
        empty.className = 'empty-state';
        empty.innerHTML = '<i class="bi bi-search" aria-hidden="true"></i>No properties match the current search or filters.';
        grid.append(empty);
      }
      document.getElementById('visible-count').textContent = String(filtered.length);
      document.getElementById('record-count').textContent = String(properties.length);
      updateSummary();
    }

    function showDetails(property) {
      selectedStatusProperty = property;
      document.getElementById('details-title').textContent = property.name;
      document.getElementById('details-reference').textContent = 'Registry reference ' + property.id;
      const currentStatus = property.reviewStatus || (property.status === 'Active'
        ? 'approved'
        : property.status === 'Inactive'
          ? 'rejected'
          : 'pending');
      const statusLabels = {
        pending: 'For verification',
        approved: 'Active / Approved',
        rejected: 'Inactive / Rejected'
      };
      const profileStatus = document.getElementById('directory-profile-status');
      profileStatus.textContent = statusLabels[currentStatus] || property.status || 'Not recorded';
      profileStatus.className = 'directory-profile-status ' + currentStatus;
      document.getElementById('directory-review-status').value = currentStatus;
      document.getElementById('directory-review-note').value = property.reviewNote || '';
      const editMessage = document.getElementById('status-edit-message');
      editMessage.textContent = '';
      editMessage.hidden = true;
      const groups = [
        {
          title: 'Property & location',
          icon: 'bi-geo-alt',
          fields: [
            ['Barangay', property.barangay],
            ['Property type', property.type || 'Not provided'],
            ['Complete address', property.address || ('Barangay ' + property.barangay + ', Santa Monica')]
          ]
        },
        {
          title: 'Owner & contact',
          icon: 'bi-person-lines-fill',
          fields: [
            ['Owner / representative', property.owner || 'Not provided'],
            ['Relationship to property', property.ownerRole || 'Not provided'],
            ['Email address', property.ownerEmail || 'Not provided'],
            ['Mobile number', property.ownerPhone || 'Not provided']
          ]
        },
        {
          title: 'Capacity & rates',
          icon: 'bi-door-open',
          fields: [
            ['Room capacity', String(property.rooms) + ' rooms'],
            ['Guest capacity', property.capacity ? String(property.capacity) + ' guests' : 'Not provided'],
            ['Standard room rate', property.standardRate > 0 ? new Intl.NumberFormat('en-PH', { style: 'currency', currency: 'PHP' }).format(property.standardRate) + ' per night' : 'Not provided'],
            ['Property photos', property.photoCount ? property.photoCount + ' photo' + (property.photoCount === 1 ? '' : 's') + ' on file' : 'No registration photos']
          ]
        },
        {
          title: 'Registration & municipal record',
          icon: 'bi-file-earmark-check',
          fields: [
            ['Business registration name', property.businessName || 'Not provided'],
            ['Business permit number', property.permitNumber || 'Not provided'],
            ['DOT accreditation', 'Not recorded; verification process not configured'],
            ['Municipal record', property.status],
            ['Last updated', property.updatedAt ? new Intl.DateTimeFormat('en-PH', { dateStyle: 'medium', timeStyle: 'short' }).format(new Date(property.updatedAt)) : 'Not recorded'],
            ['Data source', property.dataSource || 'Municipal database record']
          ]
        }
      ];
      const details = document.getElementById('details-grid');
      details.replaceChildren();
      groups.forEach(function (group) {
        const section = document.createElement('section');
        section.className = 'directory-info-group';
        const heading = document.createElement('h4');
        const icon = document.createElement('i');
        icon.className = 'bi ' + group.icon;
        icon.setAttribute('aria-hidden', 'true');
        heading.append(icon, document.createTextNode(group.title));
        const fields = document.createElement('div');
        fields.className = 'directory-info-fields';
        group.fields.forEach(function (entry) {
          const item = document.createElement('div');
          item.className = 'detail-item';
          const label = document.createElement('span');
          label.textContent = entry[0];
          const value = document.createElement('strong');
          value.textContent = entry[1];
          item.append(label, value);
          fields.append(item);
        });
        section.append(heading, fields);
        details.append(section);
      });
      const gallery = document.getElementById('directory-photo-gallery');
      gallery.replaceChildren();
      if (Array.isArray(property.photos) && property.photos.length) {
        const heading = document.createElement('h3');
        heading.textContent = 'Property photos';
        gallery.append(heading);
        property.photos.forEach(function (source, index) {
          if (typeof source !== 'string' || !source.startsWith('data:image/')) return;
          const photo = document.createElement('img');
          photo.src = source;
          photo.alt = property.name + ' property photo ' + (index + 1);
          photo.loading = 'lazy';
          gallery.append(photo);
        });
        gallery.hidden = gallery.querySelectorAll('img').length === 0;
      } else {
        gallery.hidden = true;
      }
      const documentSection = document.getElementById('directory-documents');
      documentSection.replaceChildren();
      const documents = Array.isArray(property.supportingDocuments) ? property.supportingDocuments : [];
      const documentHeading = document.createElement('h3');
      documentHeading.textContent = 'Submitted documents';
      documentSection.append(documentHeading);
      const documentList = document.createElement('div');
      documentList.className = 'directory-document-list';
      documentDefinitions.forEach(function (definition) {
        const documentRecord = documents.find(function (item) { return item.type === definition.type; });
        const row = document.createElement('div');
        row.className = 'directory-document';
        const label = document.createElement('strong');
        label.textContent = definition.label;
        if (documentRecord) {
          const link = document.createElement('a');
          link.href = window.TURISTA_API.documentUrl(
            'municipal', property.id, definition.type
          );
          link.target = '_blank';
          link.rel = 'noopener';
          link.textContent = documentRecord.fileName || 'Open submitted PDF';
          link.setAttribute('aria-label', 'Open ' + definition.label + ': ' + link.textContent);
          row.append(label, link);
        } else {
          const missing = document.createElement('span');
          missing.textContent = 'Not submitted';
          row.append(label, missing);
        }
        documentList.append(row);
      });
      documentSection.append(documentList);
      detailsDialog.showModal();
    }

    [search, barangayFilter, statusFilter].forEach(function (control) {
      control.addEventListener(control === search ? 'input' : 'change', renderDirectory);
    });
    document.getElementById('reset-filters').addEventListener('click', function () {
      search.value = '';
      barangayFilter.value = '';
      statusFilter.value = '';
      renderDirectory();
    });
    document.getElementById('print-directory').addEventListener('click', function () { window.print(); });
    document.querySelectorAll('[data-close]').forEach(function (button) {
      button.addEventListener('click', function () { button.closest('dialog').close(); });
    });
    document.getElementById('save-directory-status').addEventListener('click', async function () {
      if (!selectedStatusProperty) return;
      const status = document.getElementById('directory-review-status').value;
      const note = document.getElementById('directory-review-note').value;
      const saveButton = document.getElementById('save-directory-status');
      const editMessage = document.getElementById('status-edit-message');
      saveButton.disabled = true;
      saveButton.textContent = 'Saving…';
      editMessage.textContent = '';
      editMessage.hidden = true;
      try {
        await window.TURISTA_API.request('municipal-data', {
          method: 'PATCH',
          body: {
            registrationId: selectedStatusProperty.id,
            status: status,
            note: note
          }
        });
        const statusLabel = status === 'approved'
          ? 'Active'
          : status === 'rejected'
            ? 'Inactive'
            : 'For verification';
        selectedStatusProperty.status = statusLabel;
        selectedStatusProperty.reviewStatus = status;
        selectedStatusProperty.reviewNote = note;
        directoryDataMessage.textContent = selectedStatusProperty.name + ' is now ' + statusLabel + '.';
        renderDirectory();
        const profileStatus = document.getElementById('directory-profile-status');
        profileStatus.textContent =
          status === 'approved' ? 'Active / Approved' : status === 'rejected' ? 'Inactive / Rejected' : 'For verification';
        profileStatus.className = 'directory-profile-status ' + status;
        detailsDialog.close();
      } catch (error) {
        editMessage.textContent = error.message || 'Could not update the municipal record status.';
        editMessage.hidden = false;
      } finally {
        saveButton.disabled = false;
        saveButton.textContent = 'Save changes';
      }
    });
    detailsDialog.addEventListener('click', function (event) { if (event.target === detailsDialog) detailsDialog.close(); });
    renderDirectory();
  </script>
  <script>
    window.TURISTA_OFFICER.requireOfficer().then(async function (officer) {
      if (!officer) return;
      const message = document.getElementById('directory-data-message');
      try {
        const data = await window.TURISTA_API.request('municipal-data');
        data.properties.forEach(function (registration) {
          var propertyPhotos = Array.isArray(registration.photos) ? registration.photos.filter(function (source) {
            return typeof source === 'string' && source.startsWith('data:image/');
          }) : [];
          var dbPhoto = propertyPhotos.length > 0 ? propertyPhotos[0] : '';
          var listing = {
            id: registration.id,
            name: registration.name,
            barangay: registration.barangay,
            owner: registration.ownerName,
            ownerRole: registration.ownerRole,
            ownerEmail: registration.email,
            ownerPhone: registration.phone,
            address: registration.address,
            type: registration.type,
            rooms: registration.rooms,
            capacity: registration.capacity,
            standardRate: registration.standardRate,
            businessName: registration.businessName,
            permitNumber: registration.permitNumber,
            updatedAt: registration.updatedAt,
            dot: registration.dot === 'Yes' ? 'Yes' : 'No',
            status: registration.reviewStatus === 'approved' ? 'Active' : registration.reviewStatus === 'rejected' ? 'Inactive' : 'For verification',
            reviewStatus: registration.reviewStatus,
            reviewNote: registration.reviewNote || '',
            image: dbPhoto,
            photos: propertyPhotos,
            photoCount: propertyPhotos.length,
            supportingDocuments: Array.isArray(registration.supportingDocuments) ? registration.supportingDocuments : [],
            icon: 'bi-house-heart',
            dataSource: 'Municipal database record'
          };
          var existingIndex = properties.findIndex(function (property) {
            return property.id === listing.id ||
              property.name.trim().toLowerCase() === listing.name.trim().toLowerCase();
          });
          if (existingIndex === -1) properties.push(listing);
          else properties[existingIndex] = listing;
        });
        while (barangayFilter.options.length > 1) barangayFilter.remove(1);
        Array.from(new Set(properties.map(function (property) { return property.barangay; }))).sort().forEach(function (barangay) {
          const option = document.createElement('option');
          option.value = barangay;
          option.textContent = 'Brgy. ' + barangay;
          barangayFilter.append(option);
        });
        message.textContent = data.properties.length + ' database registration(s) loaded.';
        renderDirectory();
      } catch (error) {
        message.textContent = error.message || 'Could not load the homestay directory from the database.';
        console.error('Homestay directory load failed.', error);
      }
    });
  </script>
</body>
</html>
