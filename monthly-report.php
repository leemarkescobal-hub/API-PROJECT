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
  <title>Tourism Report | TURISTA</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">  <link href="assets/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="assets/css/turista.css" rel="stylesheet">
  
</head>
<body class="page-monthly-report">
<div class="app-shell">

  <!-- ── Sidebar ── -->
  <aside class="sidebar" aria-label="Officer dashboard navigation">
    <a class="brand" href="officer-dashboard.php#overview" aria-label="Municipal dashboard">
      <img src="assets/logo.png" alt="" class="brand-logo">
      <span><img src="assets/turistatext.png" alt="TURISTA" class="brand-wordmark"><span class="brand-subtitle">Santa Monica, Siargao</span></span>
    </a>
    <div class="user-box">
      <img src="assets/santamonica.png" alt="Santa Monica seal" class="avatar inline-style-monthly-report-1" >
      <div>
        <div class="user-name" data-officer-name>Loading officer…</div>
        <span class="user-role" data-officer-role>Municipal officer</span>
        <div class="user-office">Santa Monica</div>
        <button class="officer-profile-link" type="button" aria-haspopup="dialog" aria-controls="officer-profile-dialog" data-officer-profile-open>View profile</button>
      </div>
    </div>
    <div class="nav-label"><span>Municipal workspace</span><span>6 modules</span></div>
    <nav class="side-nav">
      <a class="side-link" href="officer-dashboard.php#overview"><i class="bi bi-grid-1x2"></i><span>Municipal Dashboard</span></a>
      <a class="side-link" href="homestay-registrations.php"><i class="bi bi-house-add"></i><span>New Homestay Registrations</span></a>
      <a class="side-link active" href="monthly-report.php" aria-current="page"><i class="bi bi-file-earmark-bar-graph"></i><span>Report</span></a>
      <a class="side-link" href="centralized-registry.php"><i class="bi bi-people"></i><span>Centralized Registry</span></a>
      <a class="side-link" href="homestay-directory.php"><i class="bi bi-house"></i><span>Homestays Directory</span></a>
      <a class="side-link" href="analytics.php"><i class="bi bi-graph-up-arrow"></i><span>Tourism Analytics</span></a>
    </nav>
    <a class="side-exit" id="officer-sign-out" href="officer-login.php"><i class="bi bi-box-arrow-left me-1"></i>Sign out</a>
  </aside>

  <!-- ── Main ── -->
  <main class="main">
    <header class="topbar">
      <div class="title-group">
        <div class="title-icon"><i class="bi bi-file-earmark-bar-graph"></i></div>
        <div>
          <span class="topbar-kicker">Municipal Tourism Office</span>
          <h1>Tourism Report</h1>
          <p>Accommodation &amp; tourist arrival summary for Santa Monica</p>
        </div>
      </div>
      <span class="connection-badge" id="report-connection"><i class="bi bi-shield-check me-1"></i>Database report</span>
    </header>

    <div class="content">
      <div class="notice">
        <i class="bi bi-info-circle-fill"></i>
        <span><strong>Working report:</strong> Figures use owner-submitted stays and payment amounts. Verify totals before using them as official receipts.</span>
      </div>

      <!-- Toolbar -->
      <section class="toolbar" aria-label="Report period controls">
        <div class="period-controls">
          <span class="period-label"><i class="bi bi-calendar3 me-1 text-success"></i>Report period</span>
          <select class="form-select" id="report-type" aria-label="Report period type">
            <option value="monthly">Monthly</option>
            <option value="annual">Annual</option>
          </select>
          <select class="form-select" id="report-month" aria-label="Month">
            <option value="0">January</option><option value="1">February</option><option value="2">March</option>
            <option value="3">April</option><option value="4">May</option><option value="5">June</option>
            <option value="6">July</option><option value="7">August</option><option value="8">September</option>
            <option value="9">October</option><option value="10">November</option><option value="11">December</option>
          </select>
          <select class="form-select" id="report-year" aria-label="Year"></select>
        </div>
        <div class="actions">
          <span class="period-summary" id="period-summary"></span>
          <button class="btn btn-light border" type="button" id="copy-summary"><i class="bi bi-copy me-1"></i>Copy summary</button>
          <button class="btn btn-teal" type="button" id="print-report"><i class="bi bi-printer me-1"></i>Print report</button>
        </div>
      </section>

      <div id="action-message" role="status" aria-live="polite"></div>

      <!-- Live report sheet -->
      <section id="live-report-sheet" class="report-sheet" aria-live="polite">
        <div  class="inline-style-monthly-report-2">
          <i class="bi bi-hourglass-split inline-style-monthly-report-3" ></i>
          Loading report data…
        </div>
      </section>

      <div class="bottom-links">
        <a class="back-link" href="officer-dashboard.php"><i class="bi bi-arrow-left"></i>Back to dashboard</a>
        <a class="back-link" href="centralized-registry.php">Open central registry <i class="bi bi-arrow-right"></i></a>
      </div>
    </div><!-- /content -->

    <footer class="app-footer">
      <div><strong>TURISTA · Santa Monica Tourism Monitoring System</strong><span>Municipal Tourism Office · Local Government Unit of Santa Monica, Siargao Island</span></div>
      <span>Tourism reporting workspace<br>Verify against official MTO/DOT form before submission.</span>
    </footer>
  </main>

</div><!-- /app-shell -->

<?php require __DIR__ . '/includes/officer-profile-dialog.php'; ?>

<script src="assets/js/turista-store.js"></script>
<script src="assets/js/turista-officer.js"></script>
<script src="assets/js/turista-ui.js"></script>
<script>
  /* ── Period selectors ── */
  const reportMonth = document.getElementById('report-month');
  const reportYear  = document.getElementById('report-year');
  const reportType  = document.getElementById('report-type');
  const now = new Date();
  const currentYear = now.getFullYear();
  for (let y = currentYear - 2; y <= currentYear + 1; y++) {
    const opt = document.createElement('option');
    opt.value = String(y); opt.textContent = String(y);
    reportYear.append(opt);
  }
  reportMonth.value = String(now.getMonth());
  reportYear.value  = String(currentYear);
  reportType.value = 'monthly';

  function updateReportType() {
    const annual = reportType.value === 'annual';
    reportMonth.disabled = annual;
    reportMonth.setAttribute('aria-disabled', annual ? 'true' : 'false');
    renderReport();
  }
  reportType.addEventListener('change', updateReportType);

  /* ── State ── */
  let reportData = { properties: [], guests: [] };
  let currentOfficerName = '';
  const fmt = new Intl.NumberFormat('en-PH');
  const currencyFmt = new Intl.NumberFormat('en-PH', { style: 'currency', currency: 'PHP', maximumFractionDigits: 2 });
  const liveReport = document.getElementById('live-report-sheet');
  const maleFields = ['municipalityMale', 'provinceMale', 'otherProvinceMale', 'foreignMale'];
  const femaleFields = ['municipalityFemale', 'provinceFemale', 'otherProvinceFemale', 'foreignFemale'];
  let currentSexTotals = { male: 0, female: 0, unclassified: 0 };
  updateReportType();

  /* ── Helpers ── */
  function el(tag, cls, txt) {
    const e = document.createElement(tag);
    if (cls) e.className = cls;
    if (txt !== undefined) e.textContent = txt;
    return e;
  }
  function fmtDate(str) {
    return new Date(str + 'T00:00:00').toLocaleDateString('en-PH', { day: 'numeric', month: 'short', year: 'numeric' });
  }
  function visitorSexCount(guest, fields) {
    if (Array.isArray(guest.nationalities) && guest.nationalities.length) {
      const property = fields[0].endsWith('Male') ? 'male' : 'female';
      return guest.nationalities.reduce(function (sum, entry) {
        return sum + (Number(entry[property]) || 0);
      }, 0);
    }
    return fields.reduce(function (sum, field) {
      return sum + (Number(guest[field]) || 0);
    }, 0);
  }
  function isFilipinoNationality(nationality) {
    const normalized = String(nationality || '').trim().toLowerCase().replace(/[^a-z]/g, '');
    return ['filipino', 'filipina', 'philippine', 'philippines'].includes(normalized);
  }

  /* ── Main render ── */
  function renderReport() {
    const month     = Number(reportMonth.value);
    const year      = Number(reportYear.value);
    const annual    = reportType.value === 'annual';
    const periodKey = annual ? String(year) : year + '-' + String(month + 1).padStart(2, '0');
    const monthName = annual ? 'Annual' : reportMonth.options[reportMonth.selectedIndex].text;
    const periodName = annual ? year + ' annual period' : monthName + ' ' + year;

    const approved   = reportData.properties.filter(p => p.reviewStatus === 'approved');
    const propById   = new Map(approved.map(p => [p.id, p]));
    const periodGuests = reportData.guests.filter(g =>
      annual ? g.arrival.slice(0, 4) === periodKey : g.arrival.slice(0, 7) === periodKey
    );

    /* aggregate per property */
    const propRows = new Map();
    const domesticNationalities = new Map();
    const internationalNationalities = new Map();
    let totalVisitors = 0, totalMale = 0, totalFemale = 0, totalUnclassified = 0;
    let totalNights = 0, totalReceipts = 0;

    periodGuests.forEach(function (g) {
      const prop = propById.get(g.propertyId);
      if (!prop) return;
      const nights = Math.max(0, (Date.parse(g.departure + 'T00:00:00Z') - Date.parse(g.arrival + 'T00:00:00Z')) / 86400000);
      const male = visitorSexCount(g, maleFields);
      const female = visitorSexCount(g, femaleFields);
      const unclassified = Math.max(0, Number(g.guests) - male - female);
      totalVisitors += Number(g.guests) || 0;
      totalMale += male;
      totalFemale += female;
      totalUnclassified += unclassified;
      totalNights   += g.guests * nights;
      const paymentAmount = Number(g.paymentAmount) || 0;
      totalReceipts += paymentAmount;
      const row = propRows.get(prop.id) || {
        prop, stays: 0, visitors: 0, male: 0, female: 0, unclassified: 0, nights: 0, receipts: 0
      };
      row.stays    += 1;
      row.visitors += Number(g.guests) || 0;
      row.male += male;
      row.female += female;
      row.unclassified += unclassified;
      row.nights   += g.guests * nights;
      row.receipts += paymentAmount;
      propRows.set(prop.id, row);
      if (Array.isArray(g.nationalities) && g.nationalities.length) {
        g.nationalities.forEach(function (entry) {
          const nationality = String(entry.nationality || '').trim() || 'Not provided';
          const count = (Number(entry.male) || 0) + (Number(entry.female) || 0);
          const destination = isFilipinoNationality(nationality) ? domesticNationalities : internationalNationalities;
          destination.set(nationality, (destination.get(nationality) || 0) + count);
        });
      } else {
        const domesticCount =
          (Number(g.municipalityMale) || 0) + (Number(g.municipalityFemale) || 0) +
          (Number(g.provinceMale) || 0) + (Number(g.provinceFemale) || 0) +
          (Number(g.otherProvinceMale) || 0) + (Number(g.otherProvinceFemale) || 0);
        const foreignCount =
          (Number(g.foreignMale) || 0) + (Number(g.foreignFemale) || 0);
        if (domesticCount > 0) {
          const label = 'Domestic (legacy records)';
          domesticNationalities.set(label, (domesticNationalities.get(label) || 0) + domesticCount);
        }
        if (foreignCount > 0) {
          const label = 'International (legacy records)';
          internationalNationalities.set(label, (internationalNationalities.get(label) || 0) + foreignCount);
        }
      }
    });
    currentSexTotals = { male: totalMale, female: totalFemale, unclassified: totalUnclassified };

    document.getElementById('period-summary').textContent = periodName;
    document.getElementById('period-summary').setAttribute('title', 'Currently displayed report period');
    document.getElementById('action-message').textContent =
      'Showing ' + periodGuests.length + ' stay record(s) for ' + periodName + '.';

    /* ── Build report sheet ── */
    liveReport.replaceChildren();

    /* Header */
    const heading = el('header', 'report-heading');
    const seal = el('img', 'municipal-seal');
    seal.src = 'assets/santamonica.png'; seal.alt = 'Santa Monica seal';
    const reportTitle = el('div', 'report-title');
    reportTitle.append(
      el('div', 'report-kicker', 'Republic of the Philippines · Province of Surigao del Norte'),
      Object.assign(el('h2'), { textContent: 'Municipality of Santa Monica' }),
      el('p', null, 'Municipal Tourism Office')
    );
    const documentMeta = el('div', 'report-document-meta');
    documentMeta.append(
      el('span', null, 'Form MTO-AR-01'),
      el('span', null, annual ? 'Annual report' : 'Monthly report'),
      el('span', null, 'Generated: ' + new Date().toLocaleDateString('en-PH', { day: '2-digit', month: 'short', year: 'numeric' }))
    );
    const headerMain = el('div', 'report-header-main');
    headerMain.append(seal, reportTitle);
    heading.append(
      documentMeta,
      headerMain,
      el('div', 'report-period-badge', annual
        ? year + ' · Annual Accommodation & Tourist Arrival Report'
        : monthName + ' ' + year + ' · Monthly Accommodation & Tourist Arrival Report'),
      el('div', 'report-watermark', 'Working copy — verify before submission')
    );
    liveReport.append(heading);

    /* Part I — Summary cards */
    liveReport.append(el('h3', 'section-label', annual ? 'Part I — Annual lodging summary' : 'Part I — Monthly lodging summary'));
    const summGrid = el('div', 'summary-grid');
    const summData = [
      { label: 'Total visitors recorded', value: totalVisitors, format: fmt.format.bind(fmt), sub: periodGuests.length + ' stay records', icon: 'bi-people-fill' },
      { label: 'Total guest stays', value: periodGuests.length, format: fmt.format.bind(fmt), sub: 'Check-ins this month', icon: 'bi-house-check-fill' },
      { label: 'Total guest-nights', value: Math.round(totalNights), format: fmt.format.bind(fmt), sub: 'Nights × party size', icon: 'bi-moon-stars-fill' },
      { label: 'Tourism receipts', value: totalReceipts, format: function (amount) { return currencyFmt.format(amount); }, sub: annual ? 'Guest payments recorded this year' : 'Guest payments recorded this month', icon: 'bi-cash-coin' },
      { label: 'Approved accommodations', value: approved.length, format: fmt.format.bind(fmt), sub: approved.reduce((s,p)=>s+p.rooms,0)+' total registered rooms', icon: 'bi-building-fill' },
      { label: 'Male visitors', value: totalMale, format: fmt.format.bind(fmt), sub: 'From submitted residence and sex counts', icon: 'bi-person-fill' },
      { label: 'Female visitors', value: totalFemale, format: fmt.format.bind(fmt), sub: 'From submitted residence and sex counts', icon: 'bi-person-fill' },
      { label: 'Unclassified visitors', value: totalUnclassified, format: fmt.format.bind(fmt), sub: 'Visitors without recorded male/female counts', icon: 'bi-person' }
    ];
    summData.forEach(function (d) {
      const card = el('div', 'summary-card');
      card.innerHTML = '<span class="sc-label">' + d.label + '</span>' +
        '<i class="summary-icon bi ' + d.icon + '" aria-hidden="true"></i>' +
        '<strong class="sc-value">0</strong>' +
        '<small class="sc-sub">' + d.sub + '</small>';
      summGrid.append(card);
      window.TURISTA_UI.animateCount(card.querySelector('.sc-value'), d.value, d.format);
    });
    liveReport.append(summGrid);

    /* Part I — Table */
    liveReport.append(el('h3', 'section-label', 'Part I — Property breakdown'));
    const tableWrap = el('div', 'table-wrap');
    const table = el('table', 'report-table');
    const thead = el('thead');
    const hrow  = el('tr');
    ['Homestay / Lodging', 'Barangay', 'Rooms', 'Guest Stays', 'Visitors', 'Sex breakdown (M / F)', 'Guest-nights', 'Tourism receipts'].forEach(function (h) {
      hrow.append(el('th', null, h));
    });
    thead.append(hrow);
    table.append(thead);

    const tbody = el('tbody');
    let tStays = 0, tVis = 0, tMale = 0, tFemale = 0, tNights = 0, tReceipts = 0;
    propRows.forEach(function (row) {
      tStays  += row.stays;
      tVis    += row.visitors;
      tMale += row.male;
      tFemale += row.female;
      tNights += row.nights;
      tReceipts += row.receipts;
      const tr = el('tr');
      const nameTd = el('td');
      nameTd.append(el('span', 'prop-name', row.prop.name));
      tr.append(nameTd);
      [row.prop.barangay, row.prop.rooms, row.stays, row.visitors, 'M ' + row.male + ' / F ' + row.female].forEach(function (v) {
        tr.append(el('td', null, String(v)));
      });
      const nightsTd = el('td');
      nightsTd.innerHTML = '<span class="nights-pill">' + fmt.format(Math.round(row.nights)) + '</span>';
      tr.append(nightsTd);
      tr.append(el('td', null, currencyFmt.format(row.receipts)));
      tbody.append(tr);
    });

    if (!tbody.childElementCount) {
      const etr = el('tr');
      const etd = el('td', 'table-empty', 'No guest stays were recorded for approved properties in ' + periodName + '.');
      etd.colSpan = 8;
      etr.append(etd);
      tbody.append(etr);
    }

    /* Totals row */
    const tfoot = el('tfoot');
    const trow  = el('tr');
    [
      el('td', null, 'Total'),
      el('td', null, '—'),
      el('td', null, String(approved.reduce(function (s,p) { return s+p.rooms; }, 0))),
      el('td', null, String(tStays)),
      el('td', null, String(tVis)),
      el('td', null, 'M ' + tMale + ' / F ' + tFemale),
      Object.assign(el('td'), { innerHTML: '<span class="nights-pill">' + fmt.format(Math.round(tNights)) + '</span>' }),
      el('td', null, currencyFmt.format(tReceipts))
    ].forEach(function (td) { trow.append(td); });
    tfoot.append(trow);
    table.append(tbody, tfoot);
    tableWrap.append(table);
    liveReport.append(tableWrap);

    /* Part II — Nationalities */
    liveReport.append(el('h3', 'section-label', 'Part II — Visitor nationalities'));
    const originsGrid = el('div', 'origins-grid');

    const domestic = Array.from(domesticNationalities.entries()).sort(function (a, b) { return b[1] - a[1]; });
    const foreign = Array.from(internationalNationalities.entries()).sort(function (a, b) { return b[1] - a[1]; });
    const domTotal = domestic.reduce(function (s, e) { return s + e[1]; }, 0);
    const forTotal = foreign.reduce(function (s, e) { return s + e[1]; }, 0);
    const maxOrig = Math.max(1, domTotal, forTotal);

    function buildNationalityPanel(title, icon, list, total) {
      const panel = el('div', 'origin-panel');
      panel.append(
        Object.assign(el('h4'), { innerHTML: '<i class="bi ' + icon + ' me-1 text-success"></i>' + title }),
        el('p', null, total + ' visitor' + (total !== 1 ? 's' : '') + ' · ' + list.length + ' nationality group' + (list.length !== 1 ? 's' : ''))
      );
      if (!list.length) {
        panel.append(el('p', 'origin-empty', 'No ' + title.toLowerCase() + ' reported this period.'));
      } else {
        const rl = el('div', 'ranking-list');
        list.slice(0, 8).forEach(function (entry) {
          const item = el('div', 'ranking-item');
          const name  = el('span', 'ranking-name', entry[0]);
          const track = el('div', 'ranking-track');
          const fill  = el('div', 'ranking-fill');
          fill.style.width = (entry[1] / maxOrig * 100) + '%';
          track.append(fill);
          const val = el('span', 'ranking-value', entry[1] + ' · ' + Math.round(entry[1] / total * 100) + '%');
          item.append(name, track, val);
          rl.append(item);
        });
        panel.append(rl);
      }
      return panel;
    }
    originsGrid.append(
      buildNationalityPanel('Domestic visitors', 'bi-geo-alt-fill', domestic, domTotal),
      buildNationalityPanel('International visitors', 'bi-globe-asia-australia', foreign, forTotal)
    );
    liveReport.append(originsGrid);

    /* Cert note */
    const certNote = el('div', 'cert-note');
    certNote.innerHTML =
      '<span><i class="bi bi-info-circle me-1"></i>Payment amounts are entered by homestay owners and are not independently verified.</span>' +
      '<span>Not certified or submitted to the Department of Tourism.</span>';
    liveReport.append(certNote);

    /* Signatures */
    const sigs = el('div', 'signatures');
    const prepared = el('div', 'signature');
    prepared.append(
      el('strong', null, 'Prepared by: Municipal Tourism Officer'),
      el('span', null, currentOfficerName || 'Officer name not available')
    );
    const reviewed = el('div', 'signature');
    reviewed.append(
      el('strong', null, 'Reviewed by: Local Chief Executive / Authorized Representative'),
      el('span', null, 'Name / Signature / Date')
    );
    sigs.append(prepared, reviewed);
    liveReport.append(sigs);
  }

  /* ── Period change listeners ── */
  [reportMonth, reportYear].forEach(function (s) { s.addEventListener('change', renderReport); });

  /* ── Print ── */
  document.getElementById('print-report').addEventListener('click', function () { window.print(); });

  /* ── Copy summary ── */
  document.getElementById('copy-summary').addEventListener('click', async function () {
    const msg = document.getElementById('action-message');
    const annual = reportType.value === 'annual';
    const reportPeriod = annual
      ? reportYear.value + ' Annual Report'
      : reportMonth.options[reportMonth.selectedIndex].text + ' ' + reportYear.value + ' Monthly Report';
    const text = 'TURISTA ' + reportPeriod +
      ' | Male: ' + fmt.format(currentSexTotals.male) +
      ' | Female: ' + fmt.format(currentSexTotals.female) +
      ' | Unclassified: ' + fmt.format(currentSexTotals.unclassified);
    try {
      await navigator.clipboard.writeText(text);
      msg.textContent = 'Summary copied to clipboard.';
    } catch (e) {
      msg.textContent = 'Clipboard unavailable — use Print instead.';
    }
  });

  /* Load municipal records from the database. */
  window.TURISTA_OFFICER.requireOfficer().then(async function (officer) {
    if (!officer) return;
    currentOfficerName = officer.fullName || '';
    try {
      reportData = await window.TURISTA_API.request('municipal-data');
      document.getElementById('report-connection').innerHTML =
        '<i class="bi bi-check-circle-fill me-1"></i>Database records loaded';
      renderReport();
    } catch (error) {
      document.getElementById('report-connection').textContent = 'Database unavailable';
      document.getElementById('action-message').textContent = error.message || 'Could not load report data.';
      const errorState = el('div', 'report-error-state');
      errorState.append(
        el('i', 'bi bi-exclamation-circle report-error-icon'),
        document.createTextNode(error.message || 'Could not load database report data.')
      );
      liveReport.replaceChildren(errorState);
      console.error('Tourism report load failed:', error);
    }
  });
</script>
</body>
</html>
