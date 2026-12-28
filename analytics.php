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
  <title>Tourism Analytics | TURISTA</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">  <link href="assets/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="assets/css/turista.css" rel="stylesheet">
  
</head>
<body class="page-analytics">
<div class="app-shell">

  <!-- ── Sidebar ── -->
  <aside class="sidebar" aria-label="Officer dashboard navigation">
    <a class="brand" href="officer-dashboard.php#overview" aria-label="Municipal dashboard">
      <img src="assets/logo.png" alt="" class="brand-logo">
      <span><img src="assets/turistatext.png" alt="TURISTA" class="brand-wordmark"><span class="brand-subtitle">Santa Monica, Siargao</span></span>
    </a>
    <div class="user-box">
      <img src="assets/santamonica.png" alt="Santa Monica seal" class="avatar inline-style-analytics-1" >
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
      <a class="side-link" href="monthly-report.php"><i class="bi bi-file-earmark-bar-graph"></i><span>Report</span></a>
      <a class="side-link" href="centralized-registry.php"><i class="bi bi-people"></i><span>Centralized Registry</span></a>
      <a class="side-link" href="homestay-directory.php"><i class="bi bi-house"></i><span>Homestays Directory</span></a>
      <a class="side-link active" href="analytics.php" aria-current="page"><i class="bi bi-graph-up-arrow"></i><span>Tourism Analytics</span></a>
    </nav>
    <a class="side-exit" id="officer-sign-out" href="officer-login.php"><i class="bi bi-box-arrow-left me-1"></i>Sign out</a>
  </aside>

  <!-- ── Main ── -->
  <main class="main">
    <header class="topbar">
      <div class="title-group">
        <div class="title-icon"><i class="bi bi-graph-up-arrow"></i></div>
        <div>
          <span class="topbar-kicker">Municipal Tourism Office</span>
          <h1>Tourism Analytics</h1>
          <p>Arrivals, visitor nationalities, and accommodation performance</p>
        </div>
      </div>
      <span class="connection-badge" id="connection-badge"><i class="bi bi-hourglass-split me-1"></i>Loading…</span>
    </header>

    <div class="content">
      <div class="notice">
        <i class="bi bi-info-circle-fill"></i>
        <span>Visitor totals use party sizes reported by approved homestays. Tourism receipts total the guest payments recorded at check-in.</span>
      </div>

      <!-- Toolbar -->
      <section class="toolbar" aria-label="Analytics controls">
        <div class="toolbar-left">
          <h2>Tourism performance overview</h2>
          <p id="period-caption">Loading data…</p>
        </div>
        <div class="toolbar-actions">
          <label class="visually-hidden" for="period-select">Time range</label>
          <select class="form-select" id="period-select">
            <option value="3">Last 3 months</option>
            <option value="6">Last 6 months</option>
            <option value="12" selected>Last 12 months</option>
          </select>
          <button class="btn btn-light border" id="btn-export" type="button"><i class="bi bi-download me-1"></i>Export CSV</button>
          <button class="btn btn-teal" id="btn-print" type="button"><i class="bi bi-printer me-1"></i>Print</button>
        </div>
      </section>

      <!-- KPI Cards -->
      <section class="kpi-grid" aria-label="Summary statistics">
        <article class="kpi c-teal">
          <div class="kpi-top"><span class="kpi-label">Total visitors</span><span class="kpi-icon"><i class="bi bi-people-fill"></i></span></div>
          <strong class="kpi-value" id="kpi-visitors">—</strong>
          <span class="kpi-foot" id="kpi-visitors-foot">Loading…</span>
        </article>
        <article class="kpi c-blue">
          <div class="kpi-top"><span class="kpi-label">Guest stays</span><span class="kpi-icon"><i class="bi bi-house-check-fill"></i></span></div>
          <strong class="kpi-value" id="kpi-stays">—</strong>
          <span class="kpi-foot">Check-in records in period</span>
        </article>
        <article class="kpi c-amber">
          <div class="kpi-top"><span class="kpi-label">Avg. guest-nights</span><span class="kpi-icon"><i class="bi bi-moon-stars-fill"></i></span></div>
          <strong class="kpi-value" id="kpi-avg-nights">—</strong>
          <span class="kpi-foot">Per visitor in period</span>
        </article>
        <article class="kpi c-rose">
          <div class="kpi-top"><span class="kpi-label">Active properties</span><span class="kpi-icon"><i class="bi bi-building-fill"></i></span></div>
          <strong class="kpi-value" id="kpi-props">—</strong>
          <span class="kpi-foot" id="kpi-props-foot">Approved accommodations</span>
        </article>
        <article class="kpi c-teal">
          <div class="kpi-top"><span class="kpi-label">Tourism receipts</span><span class="kpi-icon"><i class="bi bi-cash-coin"></i></span></div>
          <strong class="kpi-value" id="kpi-receipts">—</strong>
          <span class="kpi-foot">Recorded guest payments in period</span>
        </article>
      </section>

      <!-- Row 1: Trend chart + Origins -->
      <div class="two-col inline-style-analytics-2" >
        <div class="panel">
          <div class="panel-header">
            <div>
              <h2 class="panel-title">Visitor arrivals by month</h2>
              <p class="panel-subtitle">Party sizes reported by approved homestays</p>
            </div>
            <div class="panel-icon"><i class="bi bi-bar-chart-line"></i></div>
          </div>
          <div class="chart-wrap" id="chart-wrap">
            <div class="chart-empty"><i class="bi bi-hourglass-split inline-style-analytics-3" ></i>Loading chart…</div>
          </div>
          <div class="chart-legend">
            <span><i  class="inline-style-analytics-4"></i>Monthly visitors</span>
            <span><i  class="inline-style-analytics-5"></i>Guest stays</span>
          </div>
        </div>

        <div class="panel">
          <div class="panel-header">
            <div>
              <h2 class="panel-title">Visitor nationalities</h2>
              <p class="panel-subtitle">Top reported nationalities</p>
            </div>
            <div class="panel-icon"><i class="bi bi-pin-map-fill"></i></div>
          </div>
          <div class="bar-list" id="nationalities-list">
            <div class="chart-empty">Loading…</div>
          </div>
        </div>
      </div>

      <!-- Row 2: Barangay + Insights -->
      <div class="two-col inline-style-analytics-6" >
        <div class="panel">
          <div class="panel-header">
            <div>
              <h2 class="panel-title">Visitors by barangay</h2>
              <p class="panel-subtitle">Based on homestay location</p>
            </div>
            <div class="panel-icon"><i class="bi bi-map-fill"></i></div>
          </div>
          <div class="bar-list" id="barangay-list">
            <div class="chart-empty">Loading…</div>
          </div>
        </div>

        <div class="panel">
          <div class="panel-header">
            <div>
              <h2 class="panel-title">Quick insights</h2>
              <p class="panel-subtitle">Generated from current period data</p>
            </div>
            <div class="panel-icon"><i class="bi bi-lightbulb-fill"></i></div>
          </div>
          <div class="insight-grid" id="insight-grid">
            <div class="chart-empty inline-style-analytics-7" >Loading…</div>
          </div>
        </div>
      </div>

      <!-- Row 3: Performance table -->
      <div class="panel inline-style-analytics-8" >
        <div class="panel-header">
          <div>
            <h2 class="panel-title">Accommodation performance</h2>
            <p class="panel-subtitle">Guest counts and current occupancy per approved property</p>
          </div>
          <a class="btn btn-sm btn-light border" href="homestay-directory.php">Open directory <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
        <div class="table-wrap">
          <table class="perf-table">
            <thead>
              <tr>
                <th>Homestay</th><th>Barangay</th><th>Rooms</th>
                <th>Visitors (period)</th><th>Stays</th><th>Occupancy (today)</th>
              </tr>
            </thead>
            <tbody id="perf-body">
              <tr><td colspan="6"  class="inline-style-analytics-9">Loading…</td></tr>
            </tbody>
          </table>
        </div>
      </div>

    </div><!-- /content -->

    <footer class="app-footer">
      <div><strong>TURISTA · Santa Monica Tourism Monitoring System</strong><span>Municipal Tourism Office · Local Government Unit of Santa Monica, Siargao Island</span></div>
      <span>Analytics use approved owner-submitted records. Receipts use owner-entered payment amounts.</span>
    </footer>
  </main>

</div><!-- /app-shell -->

<?php require __DIR__ . '/includes/officer-profile-dialog.php'; ?>

<script src="assets/js/turista-store.js"></script>
<script src="assets/js/turista-officer.js"></script>
<script src="assets/js/turista-ui.js"></script>
<script>
  const periodSelect   = document.getElementById('period-select');
  const fmt            = new Intl.NumberFormat('en-PH');
  let   analyticsData  = { properties: [], guests: [] };

  /* ── helpers ── */
  function el(tag, cls, txt) {
    const e = document.createElement(tag);
    if (cls) e.className = cls;
    if (txt !== undefined) e.textContent = txt;
    return e;
  }
  function today() {
    const n = new Date();
    return n.getFullYear() + '-' + String(n.getMonth()+1).padStart(2,'0') + '-' + String(n.getDate()).padStart(2,'0');
  }

  /* ── bar row builder ── */
  function barRow(name, value, max, colorClass) {
    const wrap  = el('div','bar-row');
    const meta  = el('div','bar-meta');
    const label = el('span','bar-name', name);
    const val   = el('span','bar-val', fmt.format(value) + ' visitor' + (value !== 1 ? 's' : ''));
    meta.append(label, val);
    const track = el('div','bar-track');
    const fill  = el('div','bar-fill' + (colorClass ? ' ' + colorClass : ''));
    fill.style.width = max > 0 ? Math.round(value / max * 100) + '%' : '0%';
    track.append(fill);
    wrap.append(meta, track);
    return wrap;
  }

  /* ── SVG line chart ── */
  function buildChart(monthMap) {
    const months   = Array.from(monthMap.values());
    const ns       = 'http://www.w3.org/2000/svg';
    const W = 680, H = 200, PL = 38, PR = 12, PT = 12, PB = 28;
    const iW = W - PL - PR, iH = H - PT - PB;
    const maxV = Math.max(1, ...months.map(m => m.visitors));
    const maxS = Math.max(1, ...months.map(m => m.stays));
    const maxY = Math.max(maxV, maxS);

    const svg = document.createElementNS(ns, 'svg');
    svg.setAttribute('viewBox', '0 0 ' + W + ' ' + H);
    svg.setAttribute('role', 'img');
    svg.setAttribute('aria-label', 'Monthly visitor and stay trends');
    svg.className.baseVal = 'trend-svg';

    const defs = document.createElementNS(ns, 'defs');
    const grad = document.createElementNS(ns, 'linearGradient');
    grad.id = 'grad-dom'; grad.setAttribute('x1','0'); grad.setAttribute('y1','0');
    grad.setAttribute('x2','0'); grad.setAttribute('y2','1');
    const s1 = document.createElementNS(ns, 'stop');
    s1.setAttribute('offset','0%'); s1.setAttribute('stop-color','#079879'); s1.setAttribute('stop-opacity','0.18');
    const s2 = document.createElementNS(ns, 'stop');
    s2.setAttribute('offset','100%'); s2.setAttribute('stop-color','#079879'); s2.setAttribute('stop-opacity','0');
    grad.append(s1, s2); defs.append(grad); svg.append(defs);

    /* grid lines */
    [0,.25,.5,.75,1].forEach(function(frac) {
      const y = PT + iH * (1 - frac);
      const line = document.createElementNS(ns, 'line');
      line.setAttribute('x1', PL); line.setAttribute('x2', W - PR);
      line.setAttribute('y1', y); line.setAttribute('y2', y);
      line.setAttribute('class', 'gridline');
      svg.append(line);
      const txt = document.createElementNS(ns, 'text');
      txt.setAttribute('x', PL - 4); txt.setAttribute('y', y + 3);
      txt.setAttribute('text-anchor', 'end');
      txt.textContent = Math.round(maxY * frac);
      svg.append(txt);
    });

    const xStep = months.length > 1 ? iW / (months.length - 1) : iW;
    const xOf = function(i) { return PL + i * xStep; };
    const yOf = function(v) { return PT + iH * (1 - v / maxY); };

    /* area fill */
    if (months.length > 1) {
      let d = 'M' + xOf(0) + ',' + yOf(months[0].visitors);
      months.forEach(function(m, i) { if (i > 0) d += ' L' + xOf(i) + ',' + yOf(m.visitors); });
      d += ' L' + xOf(months.length - 1) + ',' + (PT + iH) + ' L' + xOf(0) + ',' + (PT + iH) + ' Z';
      const area = document.createElementNS(ns, 'path');
      area.setAttribute('d', d); area.setAttribute('class', 'area-dom'); svg.append(area);
    }

    /* visitor line */
    function polyline(cls, getter) {
      const pts = months.map(function(m, i) { return xOf(i) + ',' + yOf(getter(m)); }).join(' ');
      const line = document.createElementNS(ns, 'polyline');
      line.setAttribute('points', pts); line.setAttribute('class', cls); svg.append(line);
    }
    if (months.length > 1) {
      polyline('line-dom', function(m) { return m.visitors; });
      polyline('line-for', function(m) { return m.stays; });
    }

    /* dots + x-labels */
    months.forEach(function(m, i) {
      const cx = xOf(i);
      [[m.visitors,'dot-dom'],[m.stays,'dot-for']].forEach(function(pair) {
        const c = document.createElementNS(ns, 'circle');
        c.setAttribute('cx', cx); c.setAttribute('cy', yOf(pair[0]));
        c.setAttribute('r', '4'); c.setAttribute('class', pair[1]); svg.append(c);
      });
      if (months.length <= 12 || i % 2 === 0) {
        const txt = document.createElementNS(ns, 'text');
        txt.setAttribute('x', cx); txt.setAttribute('y', H - 4);
        txt.setAttribute('text-anchor', 'middle');
        txt.textContent = m.label; svg.append(txt);
      }
    });

    return svg;
  }

  /* ── main render ── */
  function render() {
    const monthsCount = Number(periodSelect.value);
    const now   = new Date();
    const todayStr   = today();
    const firstMonth = new Date(now.getFullYear(), now.getMonth() - monthsCount + 1, 1);

    const approved  = analyticsData.properties.filter(function(p) { return p.reviewStatus === 'approved'; });
    const propById  = new Map(approved.map(function(p) { return [p.id, p]; }));

    const periodGuests = analyticsData.guests.filter(function(g) {
      const arr = new Date(g.arrival + 'T00:00:00');
      return arr >= firstMonth && arr <= now;
    });

    /* monthly map */
    const monthly = new Map();
    for (let off = monthsCount - 1; off >= 0; off--) {
      const d   = new Date(now.getFullYear(), now.getMonth() - off, 1);
      const key = d.getFullYear() + '-' + String(d.getMonth()+1).padStart(2,'0');
      monthly.set(key, { label: d.toLocaleDateString('en-PH',{month:'short',year:'numeric'}), visitors: 0, stays: 0 });
    }

    const nationalities = new Map();
    const barangays = new Map();
    let totalVis = 0, totalNights = 0, totalReceipts = 0;
    let domesticCount = 0;
    let foreignCount = 0;

    periodGuests.forEach(function(g) {
      const prop = propById.get(g.propertyId);
      if (!prop) return;
      const m = monthly.get(g.arrival.slice(0,7));
      if (m) { m.visitors += g.guests; m.stays += 1; }
      const nights = Math.max(0, (Date.parse(g.departure+'T00:00:00Z') - Date.parse(g.arrival+'T00:00:00Z')) / 86400000);
      totalVis    += g.guests;
      totalNights += g.guests * nights;
      totalReceipts += Number(g.paymentAmount) || 0;
      barangays.set(g.barangay, (barangays.get(g.barangay) || 0) + g.guests);
      if (Array.isArray(g.nationalities) && g.nationalities.length) {
        g.nationalities.forEach(function (entry) {
          const normalized = String(entry.nationality || '').trim().toLowerCase().replace(/[^a-z]/g, '');
          const count = (Number(entry.male) || 0) + (Number(entry.female) || 0);
          const nationality = String(entry.nationality || '').trim() || 'Not recorded';
          nationalities.set(nationality, (nationalities.get(nationality) || 0) + count);
          if (['filipino', 'filipina', 'philippine', 'philippines'].includes(normalized)) {
            domesticCount += count;
          } else {
            foreignCount += count;
          }
        });
      } else {
        domesticCount +=
          (Number(g.municipalityMale) || 0) + (Number(g.municipalityFemale) || 0) +
          (Number(g.provinceMale) || 0) + (Number(g.provinceFemale) || 0) +
          (Number(g.otherProvinceMale) || 0) + (Number(g.otherProvinceFemale) || 0);
        foreignCount += (Number(g.foreignMale) || 0) + (Number(g.foreignFemale) || 0);
      }
    });

    /* KPIs */
    window.TURISTA_UI.animateCount(document.getElementById('kpi-visitors'), totalVis, fmt.format.bind(fmt));
    document.getElementById('kpi-visitors-foot').textContent = periodGuests.length + ' stay record' + (periodGuests.length !== 1 ? 's' : '') + ' in period';
    window.TURISTA_UI.animateCount(document.getElementById('kpi-stays'), periodGuests.length, fmt.format.bind(fmt));
    window.TURISTA_UI.animateCount(document.getElementById('kpi-avg-nights'),
      totalVis > 0 ? totalNights / totalVis : 0, function (value) { return value.toFixed(1); });
    const receiptsFormat = new Intl.NumberFormat('en-PH', {
      style: 'currency', currency: 'PHP', maximumFractionDigits: 2
    });
    window.TURISTA_UI.animateCount(document.getElementById('kpi-receipts'), totalReceipts, function (amount) {
      return receiptsFormat.format(amount);
    });
    window.TURISTA_UI.animateCount(document.getElementById('kpi-props'), approved.length, fmt.format.bind(fmt));
    document.getElementById('kpi-props-foot').textContent    = approved.reduce(function(s,p){return s+p.rooms;},0) + ' total registered rooms';
    document.getElementById('period-caption').textContent    = monthsCount + '-month summary ending ' + now.toLocaleDateString('en-PH',{month:'long',year:'numeric'});

    /* Chart */
    const chartWrap = document.getElementById('chart-wrap');
    chartWrap.replaceChildren();
    if (Array.from(monthly.values()).some(function(m){return m.visitors > 0 || m.stays > 0;})) {
      chartWrap.append(buildChart(monthly));
    } else {
      chartWrap.innerHTML = '<div class="chart-empty"><i class="bi bi-bar-chart chart-empty-icon"></i>No visitor data for this period.</div>';
    }

    /* Nationalities */
    const nationalitiesList = document.getElementById('nationalities-list');
    nationalitiesList.replaceChildren();
    const sortedNationalities = Array.from(nationalities.entries()).sort(function(a,b){return b[1]-a[1];});
    const maxNationality = sortedNationalities.length ? sortedNationalities[0][1] : 1;
    if (sortedNationalities.length) {
      sortedNationalities.slice(0,8).forEach(function(e,i) {
        const nationalityColors = ['', 'blue', 'gold', 'purple', 'rose'];
        nationalitiesList.append(barRow(e[0], e[1], maxNationality, nationalityColors[i % nationalityColors.length]));
      });
    } else {
      nationalitiesList.innerHTML = '<div class="chart-empty">No nationality data in this period.</div>';
    }

    /* Barangays */
    const barangayList = document.getElementById('barangay-list');
    barangayList.replaceChildren();
    const sortedBrgy = Array.from(barangays.entries()).sort(function(a,b){return b[1]-a[1];});
    const maxBrgy = sortedBrgy.length ? sortedBrgy[0][1] : 1;
    if (sortedBrgy.length) {
      sortedBrgy.forEach(function(e,i) {
        barangayList.append(barRow('Brgy. ' + e[0], e[1], maxBrgy, i === 0 ? '' : 'blue'));
      });
    } else {
      barangayList.innerHTML = '<div class="chart-empty">No barangay data in this period.</div>';
    }

    /* Insights */
    const insightGrid = document.getElementById('insight-grid');
    insightGrid.replaceChildren();
    const peakMonth = Array.from(monthly.entries()).sort(function(a,b){return b[1].visitors-a[1].visitors;})[0];
    const topNationality = sortedNationalities.length ? sortedNationalities[0] : null;
    const classifiedCount = domesticCount + foreignCount;
    const insights = [
      { icon:'bi-calendar-event', color:'blue', title:'Peak month', text: peakMonth && peakMonth[1].visitors > 0 ? peakMonth[1].label + ' — ' + fmt.format(peakMonth[1].visitors) + ' visitor' + (peakMonth[1].visitors!==1?'s':'') : 'No data for selected period' },
      { icon:'bi-globe2', color:'purple', title:'Top nationality', text: topNationality ? topNationality[0] + ' · ' + fmt.format(topNationality[1]) + ' visitor' + (topNationality[1]!==1?'s':'') : 'No nationality data recorded' },
      { icon:'bi-pie-chart', color:'gold', title:'Domestic / international mix', text: classifiedCount > 0 ? Math.round(domesticCount/classifiedCount*100) + '% domestic · ' + Math.round(foreignCount/classifiedCount*100) + '% international (recorded visitor categories)' : 'Nationality data not recorded' },
      { icon:'bi-house-check-fill', color:'rose', title:'Capacity', text: approved.length + ' approved properties · ' + approved.reduce(function(s,p){return s+p.rooms;},0) + ' rooms · ' + approved.reduce(function(s,p){return s+p.capacity;},0) + ' guest capacity' }
    ];
    insights.forEach(function(ins) {
      const card = el('div','insight-card accent-' + ins.color);
      const icon = el('i', 'bi ' + ins.icon);
      const details = el('div');
      details.append(el('strong', null, ins.title), el('span', null, ins.text));
      card.append(icon, details);
      insightGrid.append(card);
    });

    /* Performance table */
    const tbody = document.getElementById('perf-body');
    tbody.replaceChildren();
    const todayDate = todayStr;
    approved.forEach(function(prop) {
      const propGuests = periodGuests.filter(function(g){return g.propertyId === prop.id;});
      const vis   = propGuests.reduce(function(s,g){return s+g.guests;},0);
      const stays = propGuests.length;
      const currentGuests = analyticsData.guests
        .filter(function(g){return g.propertyId===prop.id && g.arrival<=todayDate && g.departure>todayDate;})
        .reduce(function(s,g){return s+g.guests;},0);
      const occPct = prop.capacity > 0 ? Math.round(currentGuests/prop.capacity*100) : 0;

      const tr = el('tr');
      const nameTd = el('td');
      nameTd.append(
        el('span', 'prop-name', prop.name),
        el('span', 'prop-brgy', 'Brgy. ' + prop.barangay)
      );
      const brgyTd = el('td', null, prop.barangay);
      const roomsTd = el('td', null, String(prop.rooms));
      const visTd = el('td');
      visTd.innerHTML = '<span class="guests-pill">' + fmt.format(vis) + '</span>';
      const staysTd = el('td', null, String(stays));
      const occTd = el('td');
      occTd.innerHTML = '<div class="occ-wrap"><div class="occ-label"><span>' + currentGuests + '/' + prop.capacity + '</span><span>' + occPct + '%</span></div><div class="occ-track"><div class="occ-fill" style="width:' + occPct + '%"></div></div></div>';
      tr.append(nameTd, brgyTd, roomsTd, visTd, staysTd, occTd);
      tbody.append(tr);
    });
    if (!tbody.childElementCount) {
      const tr = el('tr');
      const td = el('td');
      td.colSpan = 6; td.className = 'occupancy-empty';
      td.textContent = 'No approved properties found.';
      tr.append(td); tbody.append(tr);
    }
  }

  /* ── Export CSV ── */
  document.getElementById('btn-export').addEventListener('click', function() {
    const rows = [['Month','Visitors','Stays']];
    const monthsCount = Number(periodSelect.value);
    const now = new Date();
    const firstMonth = new Date(now.getFullYear(), now.getMonth() - monthsCount + 1, 1);
    const monthly = new Map();
    for (let off = monthsCount - 1; off >= 0; off--) {
      const d = new Date(now.getFullYear(), now.getMonth() - off, 1);
      const key = d.getFullYear() + '-' + String(d.getMonth()+1).padStart(2,'0');
      monthly.set(key, { label: d.toLocaleDateString('en-PH',{month:'short',year:'numeric'}), visitors:0, stays:0 });
    }
    analyticsData.guests.forEach(function(g) {
      const arr = new Date(g.arrival + 'T00:00:00');
      if (arr < firstMonth || arr > now) return;
      const m = monthly.get(g.arrival.slice(0,7));
      if (m) { m.visitors += g.guests; m.stays += 1; }
    });
    monthly.forEach(function(m) { rows.push([m.label, m.visitors, m.stays]); });
    const csv = rows.map(function(r){ return r.map(function(c){ return '"' + String(c).replace(/"/g,'""') + '"'; }).join(','); }).join('\r\n');
    const url = URL.createObjectURL(new Blob(['\uFEFF'+csv],{type:'text/csv;charset=utf-8'}));
    const a = document.createElement('a'); a.href = url; a.download = 'turista-analytics.csv';
    document.body.append(a); a.click(); a.remove(); URL.revokeObjectURL(url);
  });

  document.getElementById('btn-print').addEventListener('click', function() { window.print(); });
  periodSelect.addEventListener('change', render);

  /* Load records from the municipal database. */
  window.TURISTA_OFFICER.requireOfficer().then(async function(officer) {
    if (!officer) return;
    try {
      analyticsData = await window.TURISTA_API.request('municipal-data');
      document.getElementById('connection-badge').innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>Database records loaded';
      render();
    } catch (error) {
      document.getElementById('connection-badge').textContent = 'Database unavailable';
      document.getElementById('period-caption').textContent   = error.message || 'Could not load analytics.';
      console.error('Analytics load failed:', error);
    }
  });
</script>
</body>
</html>
