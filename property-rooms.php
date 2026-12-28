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
  <title>Property &amp; Rooms | TURISTA</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">  <link href="assets/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="assets/css/turista.css" rel="stylesheet">
  
</head>
<body class="page-property-rooms">
  <div class="app-shell">
    <aside class="sidebar" aria-label="Homestay owner navigation">
      <a class="brand" href="homestay-dashboard.php" aria-label="TURISTA owner dashboard">
        <img src="assets/logo.png" alt="" class="brand-logo">
        <span><img src="assets/turistatext.png" alt="TURISTA" class="brand-wordmark"><span class="brand-subtitle">Santa Monica, Siargao</span></span>
      </a>
      <div class="owner-box"><img class="owner-avatar" id="owner-avatar" src="assets/logo.png" alt="Homestay owner profile photo"><div><span class="owner-role">Host portal</span><div class="owner-name" id="sidebar-owner">Owner workspace</div><div class="owner-property" id="sidebar-property">Property portal</div></div></div>
      <div class="nav-label">Host workspace <span class="float-end">4 features</span></div>
      <nav class="side-nav">
        <a class="side-link" href="homestay-dashboard.php"><i class="bi bi-grid-1x2"></i><span>Host Dashboard</span></a>
        <a class="side-link" href="homestay-guest-logbook.php"><i class="bi bi-journal-text"></i><span>Guest Logbook</span><span class="nav-count" id="guest-log-count">0</span></a>
        <a class="side-link active" href="property-rooms.php" aria-current="page"><i class="bi bi-house"></i><span>Property &amp; Rooms</span></a>
        <a class="side-link" href="homestay-monthly-report.php"><i class="bi bi-file-earmark-bar-graph"></i><span>Monthly Report</span></a>
      </nav>
      <div class="sidebar-note"><strong><i class="bi bi-info-circle me-1"></i>Database records</strong><br>Property details and guest stays are stored in TURISTA.</div>
      <a class="side-exit" id="sign-out" href="index.php"><i class="bi bi-box-arrow-left me-1"></i>Sign out</a>
    </aside>
    <main class="main">
      <header class="topbar">
        <div class="title-group"><div class="title-icon" aria-hidden="true"><i class="bi bi-buildings"></i></div><div><h1>Property &amp; Rooms</h1><p id="topbar-subtitle">Property details and room availability</p></div></div>
        <span class="today-chip"><i class="bi bi-calendar3 me-1"></i><span id="today-date"></span></span>
      </header>
      <div class="content" id="property-content">
        <section class="welcome">
          <div><div class="welcome-kicker"><i class="bi bi-house-heart me-1"></i>Homestay property</div><h2 id="property-name">Your property and rooms</h2><p id="property-location">Room inventory and availability for today</p></div>
          <div class="welcome-icon" aria-hidden="true"><i class="bi bi-buildings"></i></div>
        </section>
        <div class="notice" role="note"><i class="bi bi-shield-lock" aria-hidden="true"></i><span>Manage room names and nightly rates in your inventory. Room changes and guest stays are saved in the TURISTA database; rooms with current or upcoming stays cannot be removed.</span></div>
        <section class="stats" aria-label="Property and room summary">
          <article class="stat"><div class="stat-top">Registered rooms <span class="stat-icon"><i class="bi bi-door-open"></i></span></div><strong class="stat-value" id="room-total">0</strong><small class="stat-foot">Rooms in your registration</small></article>
          <article class="stat"><div class="stat-top">Occupied today <span class="stat-icon"><i class="bi bi-person-check"></i></span></div><strong class="stat-value" id="occupied-total">0</strong><small class="stat-foot">Rooms with an active stay</small></article>
          <article class="stat"><div class="stat-top">Available today <span class="stat-icon"><i class="bi bi-door-open-fill"></i></span></div><strong class="stat-value" id="available-total">0</strong><small class="stat-foot">Registered rooms without active stays</small></article>
          <article class="stat"><div class="stat-top">Guest capacity <span class="stat-icon"><i class="bi bi-people-fill"></i></span></div><strong class="stat-value" id="capacity-total">0</strong><small class="stat-foot">Registered maximum guests</small></article>
        </section>
        <section class="panel" aria-labelledby="rooms-heading">
          <div class="panel-header"><div><h2 class="panel-title" id="rooms-heading"><i class="bi bi-grid-3x3-gap-fill me-1 text-success"></i>Room inventory</h2><div class="panel-subtitle" id="rooms-subtitle">Room availability based on today’s guest stays</div></div><div class="room-header-actions"><div class="status-legend" aria-label="Room statuses"><span><i class="bi bi-circle-fill available-dot"></i>Available</span><span><i class="bi bi-circle-fill occupied-dot"></i>Occupied</span><span><i class="bi bi-circle-fill upcoming-dot"></i>Upcoming</span></div><button class="btn btn-sm btn-success add-room-btn" id="add-room" type="button"><i class="bi bi-plus-lg me-1"></i>Add room</button></div></div>
          <div class="room-grid" id="room-grid"></div>
          <div class="occupancy"><div><strong id="occupancy-label">Room occupancy</strong><div class="occupancy-track" role="progressbar" aria-label="Current room occupancy" aria-valuemin="0" aria-valuemax="0" aria-valuenow="0" id="occupancy-progress"><div class="occupancy-fill" id="occupancy-fill"></div></div><small id="occupancy-caption">No current room occupancy recorded</small></div><span class="occupancy-total" id="occupancy-count">0 / 0 rooms</span></div>
        </section>
        <section class="panel" aria-labelledby="property-details-heading">
          <div class="panel-header"><div><h2 class="panel-title" id="property-details-heading"><i class="bi bi-card-list me-1 text-success"></i>Property details</h2><div class="panel-subtitle">Information saved with your homestay registration</div></div><button class="btn btn-sm btn-outline-success edit-property-btn" id="edit-property" type="button"><i class="bi bi-pencil-square me-1"></i>Edit property &amp; rooms</button></div>
          <div class="profile-grid" id="profile-grid"></div>
          <div class="photos" id="property-photos" aria-label="Property photos"></div>
          <div class="property-actions"><a class="btn btn-sm btn-light border" href="homestay-guest-logbook.php"><i class="bi bi-journal-text me-1"></i>Open guest logbook</a><a class="btn btn-sm btn-light border" href="homestay-dashboard.php"><i class="bi bi-arrow-left me-1"></i>Back to dashboard</a></div>
          <p class="save-message" id="save-message" role="status" aria-live="polite"></p>
        </section>
        <div class="error-state" id="property-error" role="alert" hidden></div>
      </div>
      <footer class="app-footer"><strong>TURISTA · Homestay Owner Workspace</strong><span>Property and guest stay records are stored in the TURISTA database.</span></footer>
    </main>
  </div>
  <dialog id="edit-property-dialog" aria-labelledby="edit-property-title">
    <form id="edit-property-form">
      <header class="dialog-header"><div><h2 id="edit-property-title">Edit property &amp; room details</h2><p>Changes are saved in the TURISTA database.</p></div><button class="dialog-close" type="button" data-close-dialog aria-label="Close editor"><i class="bi bi-x-lg"></i></button></header>
      <div class="dialog-body">
        <div class="edit-field"><label for="edit-property-name">Registered / operating name</label><input class="form-control" id="edit-property-name" name="name" maxlength="120" required></div>
        <div class="edit-field"><label for="edit-property-type">Type of accommodation</label><select class="form-select" id="edit-property-type" name="type" required><option>Homestay</option><option>Resort</option><option>Guesthouse / inn</option><option>Other lodging</option></select></div>
        <div class="edit-field full"><label for="edit-property-address">Complete property address</label><input class="form-control" id="edit-property-address" name="address" maxlength="200" required></div>
        <div class="edit-field"><label for="edit-property-barangay">Barangay</label><input class="form-control" id="edit-property-barangay" name="barangay" maxlength="80" required></div>
        <div class="edit-field"><label for="edit-business-name">Business registration name</label><input class="form-control" id="edit-business-name" name="businessName" maxlength="120"></div>
        <div class="edit-field"><label for="edit-permit-number">Business permit number</label><input class="form-control" id="edit-permit-number" name="permitNumber" maxlength="80"></div>
        <div class="edit-field"><label for="edit-room-count">Registered guest rooms</label><input class="form-control" id="edit-room-count" name="rooms" type="number" min="1" max="100" step="1" required></div>
        <div class="edit-field"><label for="edit-guest-capacity">Maximum guest capacity</label><input class="form-control" id="edit-guest-capacity" name="capacity" type="number" min="1" max="1000" step="1" required></div>
        <div class="edit-field"><label for="edit-standard-rate">Standard room rate per night (₱)</label><input class="form-control" id="edit-standard-rate" name="standardRate" type="number" min="0" max="10000000" step="0.01"></div>
        <div class="edit-field full"><label for="edit-property-photos">Property photos</label><input class="form-control" id="edit-property-photos" name="photos" type="file" accept="image/jpeg,image/png,image/webp" multiple><span class="current-photo-count" id="current-photo-count"></span><span class="edit-hint">Up to 3 photos, 8 MB each. Selecting photos replaces the current set; leave blank to keep existing photos. Images are compressed and saved in the TURISTA database.</span></div>
        <div class="edit-field full"><div class="edit-hint"><i class="bi bi-info-circle me-1"></i>Room numbers are generated from the room count (101 onward). Changes that would remove a room with an active or upcoming booking are blocked.</div></div>
        <div class="edit-field full"><p class="save-message error" id="edit-error" role="alert"></p></div>
      </div>
      <footer class="dialog-actions"><button class="btn btn-light border" type="button" data-close-dialog>Cancel</button><button class="btn btn-success" id="save-property" type="submit"><i class="bi bi-check2 me-1"></i>Save property details</button></footer>
    </form>
  </dialog>
  <dialog id="edit-room-dialog" aria-labelledby="edit-room-title">
    <form id="edit-room-form">
      <header class="dialog-header"><div><h2 id="edit-room-title">Edit room details</h2><p id="edit-room-subtitle">Update this room’s display name and nightly rate.</p></div><button class="dialog-close" type="button" data-close-room-dialog aria-label="Close room editor"><i class="bi bi-x-lg"></i></button></header>
      <div class="dialog-body">
        <input id="edit-room-number" name="number" type="hidden">
        <div class="edit-field"><label for="edit-room-name">Room name</label><input class="form-control" id="edit-room-name" name="name" maxlength="80" required placeholder="e.g. Ocean View"></div>
        <div class="edit-field"><label for="edit-room-rate">Nightly rate (₱)</label><input class="form-control" id="edit-room-rate" name="rate" type="number" min="0" max="10000000" step="0.01" placeholder="Use standard property rate"></div>
        <div class="edit-field full"><div class="edit-hint">Leave the rate blank to use the standard property rate of <strong id="room-default-rate">not set</strong> per night.</div></div>
        <div class="edit-field full"><p class="save-message error" id="edit-room-error" role="alert"></p></div>
      </div>
      <footer class="dialog-actions"><button class="btn btn-light border" type="button" data-close-room-dialog>Cancel</button><button class="btn btn-success" type="submit"><i class="bi bi-check2 me-1"></i>Save room</button></footer>
    </form>
  </dialog>
  <script src="assets/js/turista-store.js"></script>
  <script src="assets/js/turista-ui.js"></script>
  <script>
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    const dateFormat = new Intl.DateTimeFormat('en-PH', { dateStyle: 'medium' });
    document.getElementById('today-date').textContent = dateFormat.format(today);
    let ownerRegistration;
    let ownerGuestLogs = [];
    const editDialog = document.getElementById('edit-property-dialog');
    const editForm = document.getElementById('edit-property-form');
    const editRoomDialog = document.getElementById('edit-room-dialog');
    const editRoomForm = document.getElementById('edit-room-form');
    const photoInput = document.getElementById('edit-property-photos');
    const maxPhotoCount = 3;
    const maxPhotoBytes = 8 * 1024 * 1024;
    const maxStoredPhotoBytes = 220 * 1024;

    function showMissingRegistration(message) {
      const content = document.getElementById('property-content');
      content.replaceChildren();
      const state = document.createElement('section');
      state.className = 'missing-state';
      const icon = document.createElement('i');
      icon.className = 'bi bi-person-lock text-success fs-1';
      const title = document.createElement('h2');
      title.textContent = 'Owner profile not available';
      const description = document.createElement('p');
      description.className = 'text-secondary small';
      description.textContent = message;
      const login = document.createElement('a');
      login.className = 'btn btn-success mt-2';
      login.href = 'homestay-login.php';
      login.textContent = 'Return to owner sign in';
      state.append(icon, title, description, login);
      content.append(state);
    }

    function stayStatus(guest) {
      const arrival = new Date(guest.arrival + 'T00:00:00');
      const departure = new Date(guest.departure + 'T00:00:00');
      if (arrival <= today && departure > today) return 'occupied';
      if (arrival > today) return 'upcoming';
      return 'departed';
    }

    function formatStayDates(guest) {
      const arrival = dateFormat.format(new Date(guest.arrival + 'T00:00:00'));
      const departure = dateFormat.format(new Date(guest.departure + 'T00:00:00'));
      return arrival + ' – ' + departure;
    }

    function getRoomDetails(roomNumber) {
      const details = Array.isArray(ownerRegistration.roomDetails) ? ownerRegistration.roomDetails : [];
      const room = details.find(function (item) { return item && Number(item.number) === Number(roomNumber); });
      return {
        number: Number(roomNumber),
        name: room && typeof room.name === 'string' && room.name.trim() ? room.name.trim() : 'Room ' + roomNumber,
        rate: room && typeof room.rate === 'number' && Number.isFinite(room.rate) && room.rate >= 0
          ? room.rate : null
      };
    }
    function roomRate(roomNumber) {
      const details = getRoomDetails(roomNumber);
      return details.rate === null ? Number(ownerRegistration.standardRate) || 0 : details.rate;
    }
    async function saveOwnerRegistration(updatedRegistration) {
      const result = await window.TURISTA_API.request('owner-data', {
        method: 'PUT',
        body: updatedRegistration
      });
      ownerRegistration = result.owner;
      return ownerRegistration;
    }
    function openRoomEditor(roomNumber) {
      const details = getRoomDetails(roomNumber);
      document.getElementById('edit-room-number').value = String(roomNumber);
      document.getElementById('edit-room-title').textContent = details.name === 'Room ' + roomNumber
        ? 'Edit room details' : 'Edit ' + details.name;
      document.getElementById('edit-room-subtitle').textContent = 'Room ' + roomNumber + ' · Update the display name and nightly rate.';
      document.getElementById('edit-room-name').value = details.name;
      document.getElementById('edit-room-rate').value = details.rate === null ? '' : String(details.rate);
      document.getElementById('room-default-rate').textContent = Number(ownerRegistration.standardRate) > 0
        ? new Intl.NumberFormat('en-PH', { style: 'currency', currency: 'PHP' }).format(Number(ownerRegistration.standardRate))
        : 'not set';
      document.getElementById('edit-room-error').textContent = '';
      editRoomDialog.showModal();
    }

    function fillEditForm() {
      document.getElementById('edit-property-name').value = ownerRegistration.name || '';
      document.getElementById('edit-property-type').value = ownerRegistration.type || 'Homestay';
      document.getElementById('edit-property-address').value = ownerRegistration.address || '';
      document.getElementById('edit-property-barangay').value = ownerRegistration.barangay || '';
      document.getElementById('edit-business-name').value = ownerRegistration.businessName || '';
      document.getElementById('edit-permit-number').value = ownerRegistration.permitNumber || '';
      document.getElementById('edit-room-count').value = String(Number(ownerRegistration.rooms) || 1);
      document.getElementById('edit-guest-capacity').value = String(Number(ownerRegistration.capacity) || 1);
      document.getElementById('edit-standard-rate').value = Number(ownerRegistration.standardRate) > 0 ? String(ownerRegistration.standardRate) : '';
      document.getElementById('current-photo-count').textContent = (Array.isArray(ownerRegistration.photos) ? ownerRegistration.photos.length : 0) + ' current photo(s).';
      document.getElementById('edit-error').textContent = '';
      photoInput.value = '';
      editDialog.showModal();
    }

    async function compressPhoto(file) {
      const bitmap = await createImageBitmap(file);
      const scale = Math.min(1, 960 / Math.max(bitmap.width, bitmap.height));
      const canvas = document.createElement('canvas');
      canvas.width = Math.max(1, Math.round(bitmap.width * scale));
      canvas.height = Math.max(1, Math.round(bitmap.height * scale));
      const context = canvas.getContext('2d');
      if (!context) {
        bitmap.close();
        throw new Error('This browser could not prepare the selected photos.');
      }
      context.drawImage(bitmap, 0, 0, canvas.width, canvas.height);
      bitmap.close();
      let blob = await new Promise(function (resolve) { canvas.toBlob(resolve, 'image/jpeg', .76); });
      if (!blob) throw new Error('A selected photo could not be prepared. Try another image.');
      for (let quality = .66; blob.size > maxStoredPhotoBytes && quality >= .42; quality -= .08) {
        blob = await new Promise(function (resolve) { canvas.toBlob(resolve, 'image/jpeg', quality); });
        if (!blob) throw new Error('A selected photo could not be prepared. Try another image.');
      }
      if (blob.size > maxStoredPhotoBytes) throw new Error('A photo could not be compressed enough. Please choose a smaller image.');
      return await new Promise(function (resolve, reject) {
        const reader = new FileReader();
        reader.onload = function () { resolve(reader.result); };
        reader.onerror = function () { reject(new Error('A selected photo could not be read.')); };
        reader.readAsDataURL(blob);
      });
    }

    function validateUpdatedRoomDetails(roomCount, capacity) {
      const activeOrUpcoming = ownerGuestLogs.filter(function (guest) {
        return guest && guest.arrival && guest.departure && stayStatus(guest) !== 'departed';
      });
      const invalidRoom = activeOrUpcoming.find(function (guest) {
        const room = Number(guest.room);
        return Number.isInteger(room) && (room < 101 || room >= 101 + roomCount);
      });
      if (invalidRoom) {
        throw new Error('Room count cannot be reduced because ' + (invalidRoom.name || 'a guest') + ' has an active or upcoming stay in Room ' + invalidRoom.room + '.');
      }

      const events = [];
      activeOrUpcoming.forEach(function (guest) {
        const guestCount = Number(guest.guests) || 0;
        if (guestCount > capacity) {
          throw new Error('Guest capacity cannot be lower than the party size for ' + (guest.name || 'an active or upcoming booking') + '.');
        }
        events.push({ date: guest.arrival, change: guestCount });
        events.push({ date: guest.departure, change: -guestCount });
      });
      events.sort(function (first, second) {
        return first.date.localeCompare(second.date) || first.change - second.change;
      });
      let staying = 0;
      events.forEach(function (event) {
        staying += event.change;
        if (staying > capacity) {
          throw new Error('Guest capacity cannot be reduced below ' + staying + ', the combined guests booked at the same time.');
        }
      });
    }

    function renderProfile(owner, guestLogs) {
      document.getElementById('sidebar-owner').textContent = owner.ownerName || 'Homestay owner';
      document.getElementById('sidebar-property').textContent = owner.name || 'Property portal';
      if (owner.profilePhoto) document.getElementById('owner-avatar').src = owner.profilePhoto;
      document.getElementById('guest-log-count').textContent = String(guestLogs.length);
      document.getElementById('topbar-subtitle').textContent = 'Property details and room availability for ' + owner.name;
      document.getElementById('property-name').textContent = owner.name || 'Your property';
      document.getElementById('property-location').textContent = (owner.address || '') + (owner.address && owner.barangay ? ' · ' : '') + (owner.barangay ? 'Brgy. ' + owner.barangay + ', Santa Monica' : '');

      const roomCount = Math.max(0, Number(owner.rooms) || 0);
      const capacity = Math.max(0, Number(owner.capacity) || 0);
      const validGuests = guestLogs.filter(function (guest) {
        return guest && typeof guest.room !== 'undefined' && guest.arrival && guest.departure;
      });
      const activeGuests = validGuests.filter(function (guest) { return stayStatus(guest) === 'occupied'; });
      const occupiedRoomIds = new Set(activeGuests.map(function (guest) { return String(guest.room); }));
      const occupied = Array.from(occupiedRoomIds).filter(function (room) {
        const number = Number(room);
        return Number.isInteger(number) && number >= 101 && number < 101 + roomCount;
      }).length;
      const available = Math.max(0, roomCount - occupied);
      const percent = roomCount ? Math.round(occupied / roomCount * 100) : 0;

      window.TURISTA_UI.animateCount(document.getElementById('room-total'), roomCount);
      window.TURISTA_UI.animateCount(document.getElementById('occupied-total'), occupied);
      window.TURISTA_UI.animateCount(document.getElementById('available-total'), available);
      window.TURISTA_UI.animateCount(document.getElementById('capacity-total'), capacity);
      document.getElementById('rooms-subtitle').textContent = owner.name + ' · ' + roomCount + ' registered ' + (roomCount === 1 ? 'room' : 'rooms');
      document.getElementById('occupancy-label').textContent = percent + '% of registered rooms occupied today';
      window.TURISTA_UI.animateCount(document.getElementById('occupancy-count'), occupied, function (value) {
        return Math.round(value) + ' / ' + roomCount.toLocaleString('en-PH') + ' rooms';
      });
      document.getElementById('occupancy-caption').textContent = occupied ? occupied + ' room' + (occupied === 1 ? '' : 's') + ' currently in use' : 'No current room occupancy recorded';
      document.getElementById('occupancy-fill').style.width = percent + '%';
      const progress = document.getElementById('occupancy-progress');
      progress.setAttribute('aria-valuemax', String(roomCount));
      progress.setAttribute('aria-valuenow', String(occupied));

      const roomGrid = document.getElementById('room-grid');
      roomGrid.replaceChildren();
      for (let index = 0; index < roomCount; index += 1) {
        const roomNumber = String(index + 101);
        const roomDetails = getRoomDetails(roomNumber);
        const currentGuest = activeGuests.find(function (guest) { return String(guest.room) === roomNumber; });
        const nextGuest = currentGuest ? null : validGuests.filter(function (guest) {
          return String(guest.room) === roomNumber && stayStatus(guest) === 'upcoming';
        }).sort(function (first, second) { return first.arrival.localeCompare(second.arrival); })[0];
        const status = currentGuest ? 'occupied' : nextGuest ? 'upcoming' : 'available';
        const card = document.createElement('article');
        card.className = 'room-card ' + status;
        const top = document.createElement('div');
        top.className = 'room-top';
        const number = document.createElement('span');
        number.className = 'room-number';
        number.innerHTML = '<i class="bi bi-door-closed-fill" aria-hidden="true"></i>Room ' + roomNumber;
        const state = document.createElement('span');
        state.className = 'room-state';
        const stateIcon = document.createElement('i');
        stateIcon.className = 'bi ' + (currentGuest ? 'bi-person-check-fill' : nextGuest ? 'bi-clock-fill' : 'bi-check-circle-fill');
        stateIcon.setAttribute('aria-hidden', 'true');
        state.append(stateIcon, document.createTextNode(currentGuest ? 'Occupied' : nextGuest ? 'Upcoming stay' : 'Available'));
        top.append(number, state);
        const roomName = document.createElement('div');
        roomName.className = 'room-custom-name';
        roomName.textContent = roomDetails.name;
        const nightlyRate = document.createElement('div');
        nightlyRate.className = 'room-rate';
        const rate = roomRate(roomNumber);
        nightlyRate.textContent = rate > 0
          ? new Intl.NumberFormat('en-PH', { style: 'currency', currency: 'PHP', maximumFractionDigits: 0 }).format(rate) + ' / night'
          : 'Nightly rate not set';
        const title = document.createElement('h3');
        title.className = 'room-title';
        title.textContent = currentGuest ? currentGuest.name : nextGuest ? nextGuest.name : 'Ready for check-in';
        const detail = document.createElement('div');
        detail.className = 'room-guest';
        detail.textContent = currentGuest ? (Number(currentGuest.guests) || 0) + ' guest' + (Number(currentGuest.guests) === 1 ? '' : 's') + ' currently staying' : nextGuest ? 'Upcoming guest · ' + (Number(nextGuest.guests) || 0) + ' pax' : 'No active or upcoming stay recorded.';
        top.setAttribute('aria-label', 'Room ' + roomNumber + ', ' + (currentGuest ? 'occupied' : nextGuest ? 'upcoming stay' : 'available'));
        card.append(top, roomName, nightlyRate, title, detail);
        if (currentGuest || nextGuest) {
          const dates = document.createElement('div');
          dates.className = 'room-dates';
          const calendarIcon = document.createElement('i');
          calendarIcon.className = 'bi bi-calendar3 me-1';
          calendarIcon.setAttribute('aria-hidden', 'true');
          dates.append(calendarIcon, document.createTextNode(formatStayDates(currentGuest || nextGuest)));
          card.append(dates);
        }
        const action = document.createElement('a');
        action.className = 'room-action';
        action.href = 'homestay-guest-logbook.php';
        action.innerHTML = '<i class="bi bi-journal-text" aria-hidden="true"></i>View guest log';
        card.append(action);
        const editAction = document.createElement('button');
        editAction.className = 'room-action edit-room';
        editAction.type = 'button';
        editAction.innerHTML = '<i class="bi bi-pencil-square" aria-hidden="true"></i>Edit details';
        editAction.addEventListener('click', function () { openRoomEditor(roomNumber); });
        card.append(editAction);
        roomGrid.append(card);
      }
      if (!roomCount) {
        const empty = document.createElement('div');
        empty.className = 'empty-photos';
        empty.textContent = 'No rooms are listed in this property registration.';
        roomGrid.append(empty);
      }

      const fields = [
        ['Property name', owner.name], ['Property type', owner.type], ['Address', owner.address],
        ['Barangay', owner.barangay], ['Owner / representative', owner.ownerName],
        ['Relationship', owner.ownerRole], ['Email', owner.email], ['Mobile number', owner.phone],
        ['Registered rooms', String(roomCount)], ['Guest capacity', String(capacity)],
        ['Standard room rate', Number(owner.standardRate) > 0 ? new Intl.NumberFormat('en-PH', { style: 'currency', currency: 'PHP' }).format(Number(owner.standardRate)) + ' per night' : 'Not provided'],
        ['Registration status', owner.reviewStatus || owner.status || 'Pending review']
      ];
      if (owner.businessName) fields.push(['Business name', owner.businessName]);
      if (owner.permitNumber) fields.push(['Permit number', owner.permitNumber]);
      const profileGrid = document.getElementById('profile-grid');
      profileGrid.replaceChildren();
      fields.forEach(function (field) {
        const item = document.createElement('div');
        item.className = 'profile-field';
        const label = document.createElement('span');
        label.textContent = field[0];
        const value = document.createElement('strong');
        value.textContent = field[1] || 'Not provided';
        item.append(label, value);
        profileGrid.append(item);
      });
      const photos = document.getElementById('property-photos');
      photos.replaceChildren();
      const validPhotos = Array.isArray(owner.photos) ? owner.photos.filter(function (photo) {
        return typeof photo === 'string' && /^data:image\/(jpeg|png|webp);base64,/i.test(photo);
      }) : [];
      if (validPhotos.length) {
        validPhotos.forEach(function (source, index) {
          const image = document.createElement('img');
          image.src = source;
          image.alt = 'Property photo ' + (index + 1);
          photos.append(image);
        });
      } else {
        const emptyPhotoState = document.createElement('div');
        emptyPhotoState.className = 'empty-photos';
        emptyPhotoState.textContent = 'No property photos were included with this registration.';
        photos.append(emptyPhotoState);
      }
    }

    (async function initializePropertyPage() {
      try {
        const data = await window.TURISTA_API.getOwner();
        ownerRegistration = data.owner;
        ownerGuestLogs = data.guests;
        document.getElementById('edit-property').addEventListener('click', fillEditForm);
        document.getElementById('add-room').addEventListener('click', async function () {
          const roomCount = Number(ownerRegistration.rooms) || 0;
          if (roomCount >= 100) {
            document.getElementById('save-message').textContent = 'A property can have at most 100 rooms.';
            return;
          }
          try {
            const roomNumber = roomCount + 101;
            const roomDetails = Array.isArray(ownerRegistration.roomDetails) ? ownerRegistration.roomDetails.slice() : [];
            roomDetails.push({ number: roomNumber, name: 'Room ' + roomNumber, rate: null });
            await saveOwnerRegistration(Object.assign({}, ownerRegistration, {
              rooms: roomCount + 1,
              roomDetails: roomDetails
            }));
            renderProfile(ownerRegistration, ownerGuestLogs);
            document.getElementById('save-message').className = 'save-message';
            document.getElementById('save-message').textContent = 'Room ' + roomNumber + ' added. Add its name and nightly rate from the room card.';
          } catch (error) {
            document.getElementById('save-message').className = 'save-message error';
            document.getElementById('save-message').textContent = error.message || 'The room could not be added.';
            console.error('Unable to add a property room.', error);
          }
        });
        renderProfile(ownerRegistration, ownerGuestLogs);
      } catch (error) {
        console.error('Unable to load property information.', error);
        const errorBox = document.getElementById('property-error');
        errorBox.textContent = error.message || 'Property information could not be loaded. Sign in again.';
        errorBox.hidden = false;
      }
    }());

    photoInput.addEventListener('change', function () {
      const error = document.getElementById('edit-error');
      error.textContent = '';
      if (photoInput.files.length > maxPhotoCount) {
        photoInput.value = '';
        error.textContent = 'Choose no more than ' + maxPhotoCount + ' photos.';
        return;
      }
      for (const file of photoInput.files) {
        if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type) || file.size > maxPhotoBytes) {
          photoInput.value = '';
          error.textContent = 'Each photo must be a JPEG, PNG, or WebP image no larger than 8 MB.';
          return;
        }
      }
    });

    editForm.addEventListener('submit', async function (event) {
      event.preventDefault();
      const error = document.getElementById('edit-error');
      error.textContent = '';
      if (!editForm.reportValidity()) return;
      const formData = new FormData(editForm);
      const roomCount = Number(formData.get('rooms'));
      const capacity = Number(formData.get('capacity'));
      const rate = formData.get('standardRate') === '' ? 0 : Number(formData.get('standardRate'));
      if (!Number.isInteger(roomCount) || roomCount < 1 || roomCount > 100 ||
          !Number.isInteger(capacity) || capacity < 1 || capacity > 1000 ||
          !Number.isFinite(rate) || rate < 0 || rate > 10000000) {
        error.textContent = 'Enter a valid room count, guest capacity, and nightly room rate.';
        return;
      }
      try {
        validateUpdatedRoomDetails(roomCount, capacity);
        const nextPhotos = photoInput.files.length
          ? await Promise.all(Array.from(photoInput.files).map(compressPhoto))
          : ownerRegistration.photos;
        const registration = Object.assign({}, ownerRegistration);
        const previousName = registration.name;
        registration.name = String(formData.get('name')).trim();
        registration.type = String(formData.get('type')).trim();
        registration.address = String(formData.get('address')).trim();
        registration.barangay = String(formData.get('barangay')).trim();
        registration.businessName = String(formData.get('businessName')).trim();
        registration.permitNumber = String(formData.get('permitNumber')).trim();
        registration.rooms = roomCount;
        const existingRoomDetails = Array.isArray(registration.roomDetails) ? registration.roomDetails : [];
        registration.roomDetails = Array.from({ length: roomCount }, function (_, index) {
          const number = index + 101;
          const existingRoom = existingRoomDetails.find(function (room) {
            return room && Number(room.number) === number;
          });
          return existingRoom || { number: number, name: 'Room ' + number, rate: null };
        });
        registration.capacity = capacity;
        registration.standardRate = rate;
        registration.photos = nextPhotos || [];
        if (previousName && previousName !== registration.name) {
          const aliases = Array.isArray(registration.directoryAliases) ? registration.directoryAliases : [];
          if (!aliases.includes(previousName)) aliases.push(previousName);
          registration.directoryAliases = aliases;
        }
        ownerRegistration = await saveOwnerRegistration(registration);
        renderProfile(ownerRegistration, ownerGuestLogs);
        const message = document.getElementById('save-message');
        message.className = 'save-message';
        message.textContent = 'Property details saved to the TURISTA database.';
        editDialog.close();
      } catch (saveError) {
        error.textContent = saveError.message || 'Property details could not be saved.';
        console.error('Unable to update the homestay property registration.', saveError);
      }
    });

    editRoomForm.addEventListener('submit', async function (event) {
      event.preventDefault();
      const error = document.getElementById('edit-room-error');
      error.textContent = '';
      if (!editRoomForm.reportValidity()) return;
      const formData = new FormData(editRoomForm);
      const number = Number(formData.get('number'));
      const name = String(formData.get('name')).trim();
      const rateValue = formData.get('rate');
      const rate = rateValue === '' ? null : Number(rateValue);
      if (!Number.isInteger(number) || number < 101 || number >= 101 + Number(ownerRegistration.rooms) ||
          !name || name.length > 80 || (rate !== null && (!Number.isFinite(rate) || rate < 0 || rate > 10000000))) {
        error.textContent = 'Enter a valid room name and nightly rate.';
        return;
      }
      try {
        const roomDetails = Array.isArray(ownerRegistration.roomDetails)
          ? ownerRegistration.roomDetails.map(function (room) { return Object.assign({}, room); })
          : [];
        const existingRoom = roomDetails.find(function (room) {
          return room && Number(room.number) === number;
        });
        const updatedRoom = { number: number, name: name, rate: rate };
        if (existingRoom) Object.assign(existingRoom, updatedRoom);
        else roomDetails.push(updatedRoom);
        await saveOwnerRegistration(Object.assign({}, ownerRegistration, { roomDetails: roomDetails }));
        renderProfile(ownerRegistration, ownerGuestLogs);
        editRoomDialog.close();
        document.getElementById('save-message').className = 'save-message';
        document.getElementById('save-message').textContent = 'Room ' + number + ' details saved.';
      } catch (saveError) {
        error.textContent = saveError.message || 'Room details could not be saved.';
        console.error('Unable to update property room details.', saveError);
      }
    });

    document.querySelectorAll('[data-close-dialog]').forEach(function (button) {
      button.addEventListener('click', function () { button.closest('dialog').close(); });
    });
    document.querySelectorAll('[data-close-room-dialog]').forEach(function (button) {
      button.addEventListener('click', function () { editRoomDialog.close(); });
    });
    editDialog.addEventListener('click', function (event) {
      if (event.target === editDialog) editDialog.close();
    });
    editRoomDialog.addEventListener('click', function (event) {
      if (event.target === editRoomDialog) editRoomDialog.close();
    });
  </script>
</body>
</html>
