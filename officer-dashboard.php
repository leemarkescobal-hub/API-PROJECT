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
  <title>Municipal Tourism Dashboard | TURISTA</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">  <link href="assets/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="assets/css/turista.css" rel="stylesheet">
  
</head>
<body class="page-officer-dashboard">
  <div class="app-shell">
    <aside class="sidebar" aria-label="Officer dashboard navigation">
      <a class="brand" href="officer-dashboard.php#overview" aria-label="Municipal dashboard">
        <img src="assets/logo.png" alt="" class="brand-logo">
        <span><img src="assets/turistatext.png" alt="TURISTA" class="brand-wordmark"><span class="brand-subtitle">Santa Monica, Siargao</span></span>
      </a>

      <div class="user-box">
        <img src="assets/santamonica.png" alt="Santa Monica seal" class="avatar inline-style-officer-dashboard-1" >
        <div><div class="user-name" data-officer-name>Loading officer…</div><span class="user-role" data-officer-role>Municipal officer</span><div class="user-office">Santa Monica</div><button class="officer-profile-link" type="button" aria-haspopup="dialog" aria-controls="officer-profile-dialog" data-officer-profile-open>View profile</button></div>
      </div>

      <div class="nav-label"><span>Municipal workspace</span><span>6 modules</span></div>
      <nav class="side-nav">
        <a class="side-link active" href="officer-dashboard.php#overview"><i class="bi bi-grid-1x2"></i><span>Municipal Dashboard</span></a>
        <a class="side-link" href="homestay-registrations.php"><i class="bi bi-house-add"></i><span>New Homestay Registrations</span></a>
        <a class="side-link" href="monthly-report.php"><i class="bi bi-file-earmark-bar-graph"></i><span>Report</span></a>
        <a class="side-link" href="centralized-registry.php"><i class="bi bi-people"></i><span>Centralized Registry</span></a>
        <a class="side-link" href="homestay-directory.php"><i class="bi bi-house"></i><span>Homestays Directory</span></a>
        <a class="side-link" href="analytics.php"><i class="bi bi-graph-up-arrow"></i><span>Tourism Analytics</span></a>
      </nav>

      <a class="side-exit" id="officer-sign-out" href="officer-login.php"><i class="bi bi-box-arrow-left me-1"></i>Sign out</a>
    </aside>

    <main class="main" id="overview">
      <header class="topbar">
        <div class="topbar-title">
          <div class="title-icon" aria-hidden="true"><i class="bi bi-grid-1x2"></i></div>
          <div><h1>Municipal Tourism Dashboard</h1><div class="topbar-sub">Town-wide tourist arrival and lodging performance</div></div>
        </div>
        <span class="connection-badge" id="connection-badge"><i class="bi bi-check-circle me-1"></i>Database connected</span>
      </header>

      <div class="main-content">
        <div class="notice" id="officer-access-message" role="alert" hidden></div>
        <div class="notice" id="dashboard-message" role="status"><i class="bi bi-info-circle" aria-hidden="true"></i><span>Loading municipal records…</span></div>

        <section class="welcome" aria-labelledby="welcome-title">
          <div>
            <div class="welcome-label"><i class="bi bi-bar-chart-line me-1"></i>Municipal tourism overview</div>
            <h2 id="welcome-title">Santa Monica Accommodation &amp; Guest Dashboard</h2>
            <p>Lodging, arrivals, and reporting information for municipal tourism staff.</p>
          </div>
          <div class="welcome-actions">
            <a class="btn btn-report" href="monthly-report.php"><i class="bi bi-file-earmark-text me-1"></i>Report</a>
            <button class="btn btn-light" type="button" id="print-report"><i class="bi bi-printer me-1"></i>Print dashboard</button>
          </div>
        </section>

        <div class="dashboard-grid">
          <section class="panel" id="directory" aria-labelledby="performance-title">
            <div class="panel-header">
              <div><h2 class="panel-title" id="performance-title"><i class="bi bi-house-heart me-1"></i>Homestay Performance &amp; Guest Distribution</h2><div class="panel-subtitle">Check-in volume, room totals, and occupancy</div></div>
              <span class="occupancy-chip" id="occupancy-summary">Occupancy: —</span>
            </div>
            <div class="property-list" id="registry">
              <p class="registration-empty">Loading homestay data…</p>
            </div>
          </section>

          <aside>
            <section class="panel" aria-labelledby="registrations-title">
              <div class="panel-header"><div><h2 class="panel-title" id="registrations-title"><i class="bi bi-house-add me-1"></i>New homestay registrations</h2><div class="panel-subtitle">Dedicated application review module</div></div><span class="occupancy-chip" id="registration-summary">Loading…</span></div>
              <p class="registration-note">Review new owner applications and their required documents in the registrations module.</p>
              <a class="registration-link" href="homestay-registrations.php">Open registrations module <i class="bi bi-arrow-right"></i></a>
              <details class="mt-3" data-admin-only hidden>
                <summary class="fw-bold small">Manage officer accounts</summary>
                <form id="officer-create-form" class="mt-3">
                  <label class="form-label small" for="new-officer-name">Officer full name</label>
                  <input class="form-control form-control-sm mb-2" id="new-officer-name" maxlength="120" required>
                  <label class="form-label small" for="new-officer-email">Work email</label>
                  <input class="form-control form-control-sm mb-2" id="new-officer-email" type="email" required>
                  <label class="form-label small" for="new-officer-password">Temporary password (12+ characters)</label>
                  <input class="form-control form-control-sm mb-2" id="new-officer-password" type="password" minlength="12" required>
                  <label class="form-label small" for="new-officer-role">Role</label>
                  <select class="form-select form-select-sm mb-2" id="new-officer-role"><option value="officer">Municipal officer</option><option value="admin">System administrator</option></select>
                  <button class="btn btn-sm btn-success w-100" type="submit">Create officer account</button>
                  <p id="officer-admin-message" class="small mt-2 mb-0" role="status" aria-live="polite"></p>
                </form>
                <div id="officer-account-list" class="registration-list"></div>
              </details>
            </section>
            <section class="panel" aria-labelledby="checkins-title">
              <div class="panel-header"><div><h2 class="panel-title" id="checkins-title"><i class="bi bi-person-check me-1"></i>Latest guest arrivals</h2><div class="panel-subtitle">Submitted by approved properties</div></div><span class="occupancy-chip">Recent</span></div>
              <div class="checkin-list" id="checkin-list" aria-live="polite">
                <p class="registration-empty">Loading guest arrivals…</p>
              </div>
            </section>
            <section class="panel side-panel" id="reports" aria-labelledby="reports-title">
              <div class="panel-header"><div><h2 class="panel-title" id="reports-title"><i class="bi bi-file-earmark-text me-1"></i>Reports workspace</h2><div class="panel-subtitle">Monthly and annual tourism reporting</div></div></div>
              <p class="small text-secondary mt-3 mb-2">Review and verify generated reports before official submission.</p>
              <div class="quick-links">
                <a class="quick-link" href="monthly-report.php"><i class="bi bi-file-earmark-bar-graph"></i>Open report</a>
                <button class="quick-link w-100 text-start" type="button" id="print-monthly"><i class="bi bi-printer"></i>Print dashboard</button>
                <a class="quick-link" href="index.php" target="_blank" rel="noopener"><i class="bi bi-globe2"></i>Open public landing page</a>
              </div>
            </section>
          </aside>
        </div>
      </div>

      <footer class="footer"><div><strong>TURISTA · Municipal Tourism Dashboard</strong><br><small>Municipal Tourism Office · Santa Monica, Surigao del Norte</small></div><small>Database-connected application</small></footer>
    </main>
  </div>
  <?php require __DIR__ . '/includes/officer-profile-dialog.php'; ?>
  <script src="assets/js/turista-store.js"></script>
  <script src="assets/js/turista-officer.js"></script>
  <script src="assets/js/turista-ui.js"></script>
  <script>
    const registrationSummary = document.getElementById('registration-summary');
    let municipalData = { properties: [], guests: [] };
    const emptyMessage = function (container, text) {
      const message = document.createElement('p');
      message.className = 'registration-empty';
      message.textContent = text;
      container.replaceChildren(message);
    };
    async function loadMunicipalData() {
      const session = await window.TURISTA_OFFICER.requireOfficer();
      if (!session) return;
      try {
        municipalData = await window.TURISTA_API.request('municipal-data');
        renderDashboard();
        if (session.role === 'admin' && !document.getElementById('officer-create-form').dataset.bound) {
          loadOfficerAccounts();
          document.getElementById('officer-create-form').addEventListener('submit', createOfficer);
          document.getElementById('officer-account-list').addEventListener('click', deactivateOfficer);
          document.getElementById('officer-create-form').dataset.bound = 'true';
        }
      } catch (error) {
        document.getElementById('connection-badge').textContent = 'Database unavailable';
        document.getElementById('dashboard-message').textContent = error.message || 'Municipal records could not be loaded.';
        console.error('Failed to load municipal dashboard data.', error);
      }
    }
    function renderDashboard() {
      const properties = municipalData.properties || [];
      const guests = municipalData.guests || [];
      const approved = properties.filter(function (property) { return property.reviewStatus === 'approved'; });
      const pending = properties.filter(function (property) {
        return !property.isDemoSample && property.reviewStatus === 'pending';
      });
      const approvedIds = new Set(approved.map(function (property) { return property.id; }));
      const stays = guests.filter(function (guest) { return approvedIds.has(guest.propertyId); });
      const nights = stays.reduce(function (sum, guest) {
        const length = (Date.parse(guest.departure + 'T00:00:00Z') - Date.parse(guest.arrival + 'T00:00:00Z')) / 86400000;
        return sum + Math.max(0, length) * guest.guests;
      }, 0);
      const now = new Date();
      const today = now.getFullYear() + '-' + String(now.getMonth() + 1).padStart(2, '0') + '-' + String(now.getDate()).padStart(2, '0');
      const currentGuests = stays.filter(function (guest) { return guest.arrival <= today && guest.departure > today; })
        .reduce(function (sum, guest) { return sum + guest.guests; }, 0);
      const capacity = approved.reduce(function (sum, property) { return sum + property.capacity; }, 0);
      document.getElementById('occupancy-summary').textContent = 'Current guest capacity: ' + currentGuests + ' / ' + capacity;
      registrationSummary.textContent = pending.length + ' pending';
      document.getElementById('connection-badge').textContent = 'Database records loaded';
      document.getElementById('dashboard-message').textContent = pending.length ?
        pending.length + ' homestay registration(s) are waiting for review.' :
        'No homestay registrations are waiting for review.';
      renderPerformance(approved, stays);
      renderLatestArrivals(stays);
    }
    function renderPerformance(properties, guests) {
      const container = document.getElementById('registry');
      container.replaceChildren();
      if (!properties.length) {
        emptyMessage(container, 'No approved homestays are registered yet.');
        return;
      }
      const now = new Date();
      const today = now.getFullYear() + '-' + String(now.getMonth() + 1).padStart(2, '0') + '-' + String(now.getDate()).padStart(2, '0');
      properties.forEach(function (property) {
        const arrivals = guests.filter(function (g) { return g.propertyId === property.id; });
        const totalGuests = arrivals.reduce(function (sum, g) { return sum + g.guests; }, 0);
        const currentGuests = arrivals
          .filter(function (g) { return g.arrival <= today && g.departure > today; })
          .reduce(function (sum, g) { return sum + g.guests; }, 0);
        const pct = property.capacity > 0 ? Math.round((currentGuests / property.capacity) * 100) : 0;

        const article = document.createElement('article');
        article.className = 'property';

        const top = document.createElement('div');
        top.className = 'property-top';

        const icon = document.createElement('span');
        icon.className = 'property-icon';
        icon.innerHTML = '<i class="bi bi-house"></i>';
        let avatar = icon;
        if (property.profilePhoto) {
          const ownerPhoto = document.createElement('img');
          ownerPhoto.className = 'property-icon property-owner-photo';
          ownerPhoto.src = property.profilePhoto;
          ownerPhoto.alt = (property.ownerName || 'Homestay owner') + ' profile photo';
          ownerPhoto.addEventListener('error', function () {
            ownerPhoto.replaceWith(icon);
          }, { once: true });
          avatar = ownerPhoto;
        }

        const details = document.createElement('div');
        const name = document.createElement('div');
        name.className = 'property-name';
        name.textContent = property.name;
        const location = document.createElement('div');
        location.className = 'property-location';
        location.textContent = 'Barangay ' + property.barangay + ' \u00b7 ' + property.rooms + ' rooms';
        details.append(name, location);

        const totals = document.createElement('div');
        totals.className = 'guest-count';
        totals.textContent = totalGuests + ' guest' + (totalGuests !== 1 ? 's' : '');
        const stayCount = document.createElement('small');
        stayCount.textContent = arrivals.length + ' stay' + (arrivals.length !== 1 ? 's' : '');
        totals.append(stayCount);

        const occ = document.createElement('span');
        occ.className = 'occupancy';
        occ.textContent = pct + '%';

        top.append(avatar, details, totals, occ);

        const track = document.createElement('div');
        track.className = 'progress-track';
        track.setAttribute('aria-label', pct + ' percent occupancy');
        const fill = document.createElement('div');
        fill.className = 'progress-value';
        fill.style.width = pct + '%';
        track.append(fill);

        article.append(top, track);
        container.append(article);
      });
    }
    function renderLatestArrivals(guests) {
      const container = document.getElementById('checkin-list');
      container.replaceChildren();
      const sorted = guests.slice().sort(function (a, b) { return b.arrival.localeCompare(a.arrival); }).slice(0, 6);
      if (!sorted.length) {
        emptyMessage(container, 'No guest stays have been reported by approved properties.');
        return;
      }
      sorted.forEach(function (guest) {
        const item = document.createElement('article');
        item.className = 'checkin-item';

        const avatar = document.createElement('span');
        avatar.className = 'checkin-avatar';
        avatar.innerHTML = '<i class="bi bi-person" aria-hidden="true"></i>';

        const body = document.createElement('div');
        const guestName = document.createElement('div');
        guestName.className = 'checkin-name';
        guestName.textContent = guest.name;
        const detail = document.createElement('div');
        detail.className = 'checkin-detail';
        detail.textContent = guest.propertyName + ' \u00b7 ' + guest.guests + ' guest' + (guest.guests !== 1 ? 's' : '') + ' \u00b7 Brgy. ' + guest.barangay;
        body.append(guestName, detail);

        const time = document.createElement('div');
        time.className = 'checkin-time';
        const arrDate = new Date(guest.arrival + 'T00:00:00');
        time.textContent = arrDate.toLocaleDateString('en-PH', { month: 'short', day: 'numeric' });
        const status = document.createElement('span');
        const now = new Date();
        const today = now.getFullYear() + '-' + String(now.getMonth() + 1).padStart(2, '0') + '-' + String(now.getDate()).padStart(2, '0');
        status.textContent = guest.arrival <= today && guest.departure > today ? 'Checked in' : guest.departure <= today ? 'Checked out' : 'Upcoming';
        time.append(status);

        item.append(avatar, body, time);
        container.append(item);
      });
    }
    async function loadOfficerAccounts() {
      const result = await window.TURISTA_API.request('officer-accounts');
      const list = document.getElementById('officer-account-list');
      list.replaceChildren();
      result.officers.forEach(function (account) {
        const item = document.createElement('article');
        item.className = 'registration-item';
        const title = document.createElement('strong');
        title.textContent = account.fullName + ' · ' + account.role;
        const email = document.createElement('span');
        email.textContent = account.email + (account.active ? '' : ' · inactive');
        item.append(title, email);
        if (account.active && account.id !== municipalData.officer.id) {
          const disable = document.createElement('button');
          disable.type = 'button';
          disable.className = 'btn btn-sm btn-outline-danger mt-2';
          disable.dataset.officerId = String(account.id);
          disable.textContent = 'Deactivate account';
          item.append(disable);
        }
        list.append(item);
      });
    }
    async function createOfficer(event) {
      event.preventDefault();
      const message = document.getElementById('officer-admin-message');
      try {
        await window.TURISTA_API.request('officer-accounts', {
          method: 'POST',
          body: {
            fullName: document.getElementById('new-officer-name').value.trim(),
            email: document.getElementById('new-officer-email').value.trim(),
            password: document.getElementById('new-officer-password').value,
            role: document.getElementById('new-officer-role').value
          }
        });
        event.currentTarget.reset();
        message.textContent = 'Officer account created.';
        await loadOfficerAccounts();
      } catch (error) {
        message.textContent = error.message || 'Officer account could not be created.';
        console.error('Officer account creation failed.', error);
      }
    }
    async function deactivateOfficer(event) {
      const button = event.target.closest('button[data-officer-id]');
      if (!button || !window.confirm('Deactivate this officer account? They will no longer be able to sign in.')) return;
      try {
        await window.TURISTA_API.request('officer-accounts', { method: 'DELETE', body: { id: button.dataset.officerId } });
        await loadOfficerAccounts();
      } catch (error) {
        window.alert(error.message || 'Officer account could not be deactivated.');
        console.error('Officer account deactivation failed.', error);
      }
    }
    loadMunicipalData();
    document.getElementById('print-report').addEventListener('click', function () {
      window.print();
    });
    document.getElementById('print-monthly').addEventListener('click', function () {
      window.print();
    });
  </script>
</body>
</html>
