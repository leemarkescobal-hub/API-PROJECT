<?php
require_once __DIR__ . '/includes/page-init.php';
page_require_approved_owner();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#f2f5fa">
  <link rel="icon" type="image/png" href="assets/logo.png">
  <title>Monthly Owner Report | TURISTA</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">  <link href="assets/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="assets/css/turista.css" rel="stylesheet">
  
</head>
<body class="page-homestay-monthly-report">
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
        <a class="side-link" href="homestay-guest-logbook.php"><i class="bi bi-journal-text"></i><span>Guest Logbook</span><span class="nav-count" id="guest-log-count">0</span></a>
        <a class="side-link" href="property-rooms.php"><i class="bi bi-house"></i><span>Property &amp; Rooms</span></a>
        <a class="side-link active" href="homestay-monthly-report.php" aria-current="page"><i class="bi bi-file-earmark-bar-graph"></i><span>Monthly Report</span></a>
      </nav>
      <div class="sidebar-note"><strong><i class="bi bi-info-circle me-1"></i>Database records</strong><br>Reports use saved homestay and guest stay records.</div>
      <a class="side-exit" id="sign-out" href="index.php"><i class="bi bi-box-arrow-left me-1"></i>Sign out</a>
    </aside>
    <main class="main">
      <header class="topbar">
        <div class="title-group"><div class="title-icon" aria-hidden="true"><i class="bi bi-file-earmark-bar-graph"></i></div><div><h1>Monthly Homestay Report</h1><p id="topbar-subtitle">Monthly guest and room summary</p></div></div>
        <span class="badge text-bg-light border" id="today-label"></span>
      </header>
      <div class="content">
        <div class="notice" role="note"><i class="bi bi-info-circle" aria-hidden="true"></i><span>Receipts use payment amounts entered by the homestay owner at check-in. Approved guest stays are available to authorized Municipal Tourism Office users.</span></div>
        <section class="toolbar" aria-label="Report controls">
          <div class="period-controls">
            <label class="period-label" for="report-month"><i class="bi bi-calendar3 me-1 text-success"></i>Select report month</label>
            <select class="form-select" id="report-month" aria-label="Report month"></select>
            <select class="form-select" id="report-year" aria-label="Report year"></select>
          </div>
          <div class="actions">
            <button class="btn btn-light border" type="button" id="export-report"><i class="bi bi-download me-1"></i>Export CSV</button>
            <button class="btn btn-teal" type="button" id="print-report"><i class="bi bi-printer me-1"></i>Print report</button>
          </div>
        </section>
        <div class="message" id="report-message" role="status" aria-live="polite"></div>
        <article class="report-sheet">
          <header class="report-heading">
            <img class="report-logo" src="assets/santamonica.png" alt="Municipality of Santa Monica emblem">
            <div class="report-kicker">Santa Monica, Surigao del Norte</div>
            <h2 id="property-title">Monthly Homestay Report</h2>
            <p id="property-owner"></p>
            <div class="report-period"><span id="period-label"></span></div>
            <div class="report-mark">Owner copy · Based on saved guest stays</div>
          </header>
          <section class="summary-grid" aria-label="Monthly report totals">
            <div class="summary-card"><span>Guest arrivals</span><strong id="arrival-count">0</strong><small id="arrival-guests-note">0 guests</small></div>
            <div class="summary-card"><span>Guest-nights</span><strong id="guest-nights">0</strong><small>Guest count × nights in selected month</small></div>
            <div class="summary-card"><span>Room occupancy</span><strong id="occupancy-rate">0%</strong><small id="occupancy-note">0 of 0 available room-nights</small></div>
            <div class="summary-card"><span>Recorded receipts</span><strong id="estimated-revenue">₱0</strong><small id="revenue-note">Payments recorded for check-ins this month</small></div>
          </section>
          <h3 class="section-title">Visitor totals by nationality and sex</h3>
          <div class="table-wrap">
            <table class="report-table visitor-summary-table">
              <thead>
                <tr><th scope="col" rowspan="2">Reporting period</th><th scope="colgroup" colspan="3">Domestic · Filipino</th><th scope="colgroup" colspan="3">International · Other nationalities</th><th scope="colgroup" colspan="3">Grand total visitors</th></tr>
                <tr><th scope="col">Male</th><th scope="col">Female</th><th scope="col">Total</th><th scope="col">Male</th><th scope="col">Female</th><th scope="col">Total</th><th scope="col">Male</th><th scope="col">Female</th><th scope="col">Total</th></tr>
              </thead>
              <tbody id="visitor-summary-rows"></tbody>
            </table>
          </div>
          <h3 class="section-title">Guest stays during selected month</h3>
          <div class="table-meta"><span>Showing <strong id="stay-count">0</strong> stays overlapping <strong id="table-period"></strong></span><span>Stay nights are counted only within the selected month.</span></div>
          <div class="table-wrap">
            <table class="report-table">
              <thead><tr><th scope="col">Guest / reference</th><th scope="col">Nationalities</th><th scope="col">Arrival</th><th scope="col">Departure</th><th scope="col">Room</th><th scope="col">Party</th><th scope="col">Nights this month</th><th scope="col">Amount paid</th></tr></thead>
              <tbody id="report-rows"></tbody>
            </table>
          </div>
          <p class="table-note">The summary counts recorded payments for check-ins in the selected month. Each stay row shows the total amount entered for that stay. Figures are not accounting records or official tourism statistics.</p>
        </article>
        <div class="bottom-links"><a class="back-link" href="homestay-dashboard.php"><i class="bi bi-arrow-left me-1"></i>Back to owner dashboard</a><a class="back-link" href="homestay-guest-logbook.php">Open full guest logbook <i class="bi bi-arrow-right ms-1"></i></a></div>
      </div>
      <footer class="app-footer"><div><strong>TURISTA · Homestay Owner Workspace</strong><span>Monthly report generated from saved guest stays.</span></div><span>Report is for review and is not automatically submitted.</span></footer>
    </main>
  </div>
  <script src="assets/js/turista-store.js"></script>
  <script src="assets/js/turista-ui.js"></script>
  <script>
    const reportMessage = document.getElementById('report-message');
    const reportMonth = document.getElementById('report-month');
    const reportYear = document.getElementById('report-year');
    const reportRows = document.getElementById('report-rows');
    const months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
    const currencyFormat = new Intl.NumberFormat('en-PH', { style: 'currency', currency: 'PHP', maximumFractionDigits: 0 });
    const dateFormat = new Intl.DateTimeFormat('en-PH', { day: 'numeric', month: 'short', year: 'numeric', timeZone: 'UTC' });
    const nationalityCategories = [
      { title: 'Domestic · Filipino', male: 'domesticMale', female: 'domesticFemale' },
      { title: 'International · Other nationalities', male: 'internationalMale', female: 'internationalFemale' }
    ];
    let ownerRegistration = null;
    let ownerGuests = [];

    function showUnavailable(message) {
      reportMessage.textContent = message;
      reportMessage.className = 'message alert alert-warning py-2';
      document.getElementById('export-report').disabled = true;
      document.querySelector('.report-sheet').hidden = true;
    }
    function parseDate(value) {
      if (typeof value !== 'string' || !/^\d{4}-\d{2}-\d{2}$/.test(value)) return NaN;
      const timestamp = Date.parse(value + 'T00:00:00Z');
      return Number.isNaN(timestamp) ? NaN : timestamp;
    }
    function formatDate(value) {
      return dateFormat.format(new Date(parseDate(value)));
    }
    function monthRange(year, month) {
      return {
        start: Date.UTC(year, month, 1),
        end: Date.UTC(year, month + 1, 1),
        days: new Date(Date.UTC(year, month + 1, 0)).getUTCDate()
      };
    }
    function rowCell(row, value) {
      const cell = document.createElement('td');
      cell.textContent = String(value);
      row.append(cell);
      return cell;
    }
    function roomLabel(roomNumber) {
      const details = Array.isArray(ownerRegistration.roomDetails) ? ownerRegistration.roomDetails : [];
      const room = details.find(function (item) { return item && Number(item.number) === Number(roomNumber); });
      return room && typeof room.name === 'string' && room.name.trim()
        ? room.name.trim() : 'Room ' + roomNumber;
    }
    function totalVisitorCounts(guests) {
      const totals = {};
      nationalityCategories.forEach(function (category) {
        totals[category.male] = 0;
        totals[category.female] = 0;
      });
      guests.forEach(function (guest) {
        const domesticMale = guest.domesticMale !== undefined
          ? Number(guest.domesticMale) || 0
          : (Number(guest.municipalityMale) || 0) + (Number(guest.provinceMale) || 0) + (Number(guest.otherProvinceMale) || 0);
        const domesticFemale = guest.domesticFemale !== undefined
          ? Number(guest.domesticFemale) || 0
          : (Number(guest.municipalityFemale) || 0) + (Number(guest.provinceFemale) || 0) + (Number(guest.otherProvinceFemale) || 0);
        const internationalMale = guest.internationalMale !== undefined
          ? Number(guest.internationalMale) || 0
          : Number(guest.foreignMale) || 0;
        const internationalFemale = guest.internationalFemale !== undefined
          ? Number(guest.internationalFemale) || 0
          : Number(guest.foreignFemale) || 0;
        totals.domesticMale += domesticMale;
        totals.domesticFemale += domesticFemale;
        totals.internationalMale += internationalMale;
        totals.internationalFemale += internationalFemale;
      });
      return totals;
    }
    function summaryValues(summary) {
      const values = [];
      let maleTotal = 0;
      let femaleTotal = 0;
      nationalityCategories.forEach(function (category) {
        const male = Number(summary[category.male]) || 0;
        const female = Number(summary[category.female]) || 0;
        values.push(male, female, male + female);
        maleTotal += male;
        femaleTotal += female;
      });
      values.push(maleTotal, femaleTotal, maleTotal + femaleTotal);
      return values;
    }
    function renderVisitorSummary(arrivals) {
      const body = document.getElementById('visitor-summary-rows');
      body.replaceChildren();
      if (!arrivals.length) {
        const row = document.createElement('tr');
        const cell = document.createElement('td');
        cell.colSpan = 10;
        cell.className = 'empty-state';
        cell.textContent = 'No guest arrivals were recorded in this report month.';
        row.append(cell);
        body.append(row);
        return;
      }
      const row = document.createElement('tr');
      row.className = 'visitor-summary-total';
      rowCell(row, months[Number(reportMonth.value)] + ' ' + reportYear.value);
      summaryValues(totalVisitorCounts(arrivals.map(function (stay) { return stay.guest; })))
        .forEach(function (value) { rowCell(row, value); });
      body.append(row);
    }
    function renderReport() {
      reportMessage.textContent = '';
      reportMessage.className = 'message';
      const month = Number(reportMonth.value);
      const year = Number(reportYear.value);
      const range = monthRange(year, month);
      const rooms = Number(ownerRegistration.rooms) || 0;
      const stays = ownerGuests.map(function (guest) {
        const arrival = parseDate(guest.arrival);
        const departure = parseDate(guest.departure);
        const overlapStart = Math.max(arrival, range.start);
        const overlapEnd = Math.min(departure, range.end);
        const nights = Math.max(0, Math.round((overlapEnd - overlapStart) / 86400000));
        return { guest: guest, arrival: arrival, departure: departure, nights: nights };
      }).filter(function (stay) { return stay.nights > 0; }).sort(function (first, second) {
        return first.arrival - second.arrival;
      });
      const arrivals = stays.filter(function (stay) { return stay.arrival >= range.start && stay.arrival < range.end; });
      renderVisitorSummary(arrivals);
      const arrivalGuests = arrivals.reduce(function (sum, stay) { return sum + Number(stay.guest.guests); }, 0);
      const guestNights = stays.reduce(function (sum, stay) { return sum + stay.nights * Number(stay.guest.guests); }, 0);
      const roomNights = stays.reduce(function (sum, stay) { return sum + stay.nights; }, 0);
      const availableRoomNights = rooms * range.days;
      const occupancy = availableRoomNights ? Math.round(roomNights / availableRoomNights * 100) : 0;
      const receipts = arrivals.reduce(function (sum, stay) {
        return sum + (Number(stay.guest.paymentAmount) || 0);
      }, 0);
      const period = months[month] + ' ' + year;
      document.getElementById('period-label').textContent = period;
      document.getElementById('table-period').textContent = period;
      window.TURISTA_UI.animateCount(document.getElementById('arrival-count'), arrivals.length);
      document.getElementById('arrival-guests-note').textContent = arrivalGuests + ' guests in ' + arrivals.length + ' check-ins';
      window.TURISTA_UI.animateCount(document.getElementById('guest-nights'), guestNights);
      window.TURISTA_UI.animateCount(document.getElementById('occupancy-rate'), occupancy, function (value) {
        return Math.round(value) + '%';
      });
      document.getElementById('occupancy-note').textContent = roomNights + ' of ' + availableRoomNights + ' available room-nights';
      window.TURISTA_UI.animateCount(document.getElementById('estimated-revenue'), receipts, function (amount) {
        return currencyFormat.format(amount);
      });
      document.getElementById('revenue-note').textContent = 'Recorded payments for ' + arrivals.length + ' check-in(s)';
      document.getElementById('stay-count').textContent = String(stays.length);
      reportRows.replaceChildren();
      if (!stays.length) {
        const row = document.createElement('tr');
        const cell = document.createElement('td');
        cell.className = 'empty-state';
        cell.colSpan = 8;
        cell.textContent = 'No guest stays overlap this report month.';
        row.append(cell);
        reportRows.append(row);
        return;
      }
      stays.forEach(function (stay) {
        const row = document.createElement('tr');
        rowCell(row, (stay.guest.name || 'Guest') + (stay.guest.id ? ' · ' + stay.guest.id : ''));
        rowCell(row, Array.isArray(stay.guest.nationalities) ? stay.guest.nationalities.map(function (entry) {
          return entry.nationality + ' (M' + entry.male + '/F' + entry.female + ')';
        }).join(' · ') || 'Not recorded' : 'Not recorded');
        rowCell(row, formatDate(stay.guest.arrival));
        rowCell(row, formatDate(stay.guest.departure));
        rowCell(row, stay.guest.room ? roomLabel(stay.guest.room) : 'Not assigned');
        rowCell(row, Number(stay.guest.guests) + ' pax');
        rowCell(row, stay.nights);
        rowCell(row, currencyFormat.format(Number(stay.guest.paymentAmount) || 0));
        reportRows.append(row);
      });
    }
    function csvValue(value) {
      return '"' + String(value).replace(/"/g, '""') + '"';
    }
    function exportReport() {
      const month = Number(reportMonth.value);
      const year = Number(reportYear.value);
      const range = monthRange(year, month);
      const monthlyVisitorTotals = totalVisitorCounts(ownerGuests.filter(function (guest) {
        const arrival = parseDate(guest.arrival);
        return arrival >= range.start && arrival < range.end;
      }));
      const rows = [
        ['Monthly Homestay Report', ownerRegistration.name],
        ['Owner', ownerRegistration.ownerName],
        ['Barangay', ownerRegistration.barangay],
        ['Report month', months[month] + ' ' + year],
        [],
        ['Visitor totals by nationality and sex'],
        ['Reporting period', ...nationalityCategories.flatMap(function (category) {
          return [category.title + ' male', category.title + ' female', category.title + ' total'];
        }), 'Grand total male', 'Grand total female', 'Grand total visitors'],
        [months[month] + ' ' + year].concat(summaryValues(monthlyVisitorTotals)),
        [],
        ['Guest', 'Reference', 'Nationalities (M/F)', 'Arrival', 'Departure', 'Room', 'Party size', 'Nights this month', 'Amount paid (PHP)']
      ];
      ownerGuests.forEach(function (guest) {
        const arrival = parseDate(guest.arrival);
        const departure = parseDate(guest.departure);
        const overlapStart = Math.max(arrival, range.start);
        const overlapEnd = Math.min(departure, range.end);
        const nights = Math.max(0, Math.round((overlapEnd - overlapStart) / 86400000));
        if (!nights) return;
        rows.push([guest.name || 'Guest', guest.id || '',
          Array.isArray(guest.nationalities) ? guest.nationalities.map(function (entry) {
            return entry.nationality + ': M' + entry.male + '/F' + entry.female;
          }).join('; ') : '',
          guest.arrival, guest.departure,
          guest.room ? roomLabel(guest.room) : 'Not assigned', guest.guests, nights, (Number(guest.paymentAmount) || 0).toFixed(2)]);
      });
      const csv = rows.map(function (row) { return row.map(csvValue).join(','); }).join('\r\n');
      const url = URL.createObjectURL(new Blob(['\ufeff' + csv], { type: 'text/csv;charset=utf-8' }));
      const link = document.createElement('a');
      link.href = url;
      link.download = 'homestay-monthly-report-' + ownerRegistration.id + '-' + year + '-' + String(month + 1).padStart(2, '0') + '.csv';
      document.body.append(link);
      link.click();
      link.remove();
      URL.revokeObjectURL(url);
    }
    (async function initializeMonthlyReport() {
      try {
        const data = await window.TURISTA_API.getOwner();
        ownerRegistration = data.owner;
        ownerGuests = data.guests;
        document.getElementById('guest-log-count').textContent = String(ownerGuests.length);
        ownerGuests.forEach(function (guest) {
          if (!guest || Number.isNaN(parseDate(guest.arrival)) || Number.isNaN(parseDate(guest.departure)) ||
              parseDate(guest.departure) <= parseDate(guest.arrival) || !Number.isInteger(Number(guest.guests)) ||
              Number(guest.guests) < 1) {
            throw new Error('A guest log entry has invalid dates or party size. Correct or remove that entry from the guest logbook.');
          }
        });
        document.getElementById('sidebar-owner').textContent = ownerRegistration.ownerName;
        document.getElementById('sidebar-property').textContent = ownerRegistration.name;
        if (ownerRegistration.profilePhoto) document.getElementById('owner-avatar').src = ownerRegistration.profilePhoto;
        document.getElementById('property-title').textContent = ownerRegistration.name;
        document.getElementById('property-owner').textContent = 'Monthly report · ' + ownerRegistration.ownerName + ' · Brgy. ' + ownerRegistration.barangay;
        document.getElementById('topbar-subtitle').textContent = 'Monthly guest and room summary for ' + ownerRegistration.name;
        const now = new Date();
        document.getElementById('today-label').textContent = new Intl.DateTimeFormat('en-PH', { dateStyle: 'medium' }).format(now);
        months.forEach(function (month, index) {
          const option = document.createElement('option');
          option.value = String(index);
          option.textContent = month;
          reportMonth.append(option);
        });
        const currentYear = now.getFullYear();
        for (let year = currentYear - 5; year <= currentYear + 1; year += 1) {
          const option = document.createElement('option');
          option.value = String(year);
          option.textContent = String(year);
          reportYear.append(option);
        }
        reportMonth.value = String(now.getMonth());
        reportYear.value = String(currentYear);
        reportMonth.addEventListener('change', renderReport);
        reportYear.addEventListener('change', renderReport);
        document.getElementById('export-report').addEventListener('click', exportReport);
        document.getElementById('print-report').addEventListener('click', function () { window.print(); });
        renderReport();
      } catch (error) {
        console.error('Unable to prepare the homestay owner monthly report.', error);
        showUnavailable(error.message || 'The report could not be loaded. Sign in again.');
      }
    }());
  </script>
</body>
</html>
