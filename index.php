  <?php
  require_once __DIR__ . '/includes/page-init.php';
  ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" type="image/png" href="assets/logo.png">
  <title>TURISTA | Santa Monica Tourism Unified Recording & Information System</title>
  <meta name="description" content="TURISTA is a tourism monitoring platform concept for accommodation operators and the Municipal Tourism Office of Santa Monica, Surigao del Norte.">
  <meta name="theme-color" content="#ffffff">
  <script>
    document.documentElement.classList.add('landing-page');
    try {
      if (sessionStorage.getItem('turistaSplashSeen') !== 'true') {
        sessionStorage.setItem('turistaSplashSeen', 'true');
        document.documentElement.classList.add('splash-enabled');
      }
    } catch (error) {
      console.warn('The splash screen was skipped because session storage is unavailable.', error);
    }
  </script>

  <!-- Bootstrap 5 + Icons + Font -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="assets/css/turista.css" rel="stylesheet">

  
</head>
<body id="top" class="page-index">
  <section class="splash-screen" id="splash-screen" role="status" aria-live="polite" aria-label="TURISTA welcome screen">
    <div class="splash-content">
      <div class="splash-kicker"><i class="bi bi-sparkle" aria-hidden="true"></i>Welcome to</div>
      <div class="splash-emblem" aria-hidden="true">
        <span class="splash-emblem-glow"></span>
        <img class="splash-logo" src="assets/logo.png" alt="">
      </div>
      <img class="splash-wordmark" src="assets/turistatext.png" alt="TURISTA">
      <div class="splash-location">Santa Monica · Siargao</div>
      <h1>Discover a connected island.</h1>
      <p>Tourism, local stays, and community — brought together in one place.</p>
      <div class="splash-divider" aria-hidden="true"></div>
      <div class="splash-place">
        <span><i class="bi bi-geo-alt-fill" aria-hidden="true"></i>Surigao del Norte</span>
        <span><i class="bi bi-water" aria-hidden="true"></i>Philippines</span>
      </div>
      <div class="splash-loading"><span class="splash-loader" aria-hidden="true"><span></span></span>Preparing your experience</div>
    </div>
  </section>

  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg py-1">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center gap-2" href="#top" aria-label="TURISTA home">
        <img src="assets/logo.png" alt="TURISTA logo" class="brand-logo-img">
        <div>
          <img src="assets/turistatext.png" alt="TURISTA" class="brand-text-img">
          <div class="brand-sub">Santa Monica &bull; Surigao del Norte</div>
        </div>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="nav">
        <div class="landing-nav flex-column flex-lg-row mt-3 mt-lg-0">
          <a class="nav-link" href="#about">About TURISTA</a>
          <a class="nav-link" href="#registry">Homestays</a>
          <a href="#portals" class="btn btn-teal px-3 py-2">Get started <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i></a>
        </div>
      </div>
    </div>
  </nav>

  <!-- HERO -->
  <header class="hero text-center">
    <div class="container">
      <div class="hero-panel">
      <div class="hero-eyebrow"><i class="bi bi-compass" aria-hidden="true"></i>Tourism monitoring for Santa Monica</div>
      <h1>Every stay connects us<br><span>to the island.</span></h1>
      <p class="lead">A clearer way for local stays and the Municipal Tourism Office to bring guest arrivals and tourism records together.</p>

      <div class="portal-wrap" id="portals">
        <p class="portal-note mx-auto">Sign in to manage tourism records securely through the TURISTA database.</p>
        <div class="row g-4 justify-content-center text-start">
          <div class="col-lg-5">
            <div class="portal-card">
              <div class="d-flex align-items-center gap-3">
                <div class="portal-icon"><i class="bi bi-shield-check"></i></div>
                <div>
                  <h2 class="h5 fw-bold mb-0">Municipal Tourism Officer</h2>
                  <small class="text-secondary">Municipal reporting and record review</small>
                </div>
              </div>
              <ul>
                <li><i class="bi bi-check-lg"></i>Review accommodation and arrival records</li>
                <li><i class="bi bi-check-lg"></i>Prepare tourism reporting information</li>
                <li><i class="bi bi-check-lg"></i>Support municipal record verification</li>
              </ul>
              <a href="officer-login.php" class="btn btn-teal w-100 py-2">Sign In as Officer</a>
            </div>
          </div>
          <div class="col-lg-5">
            <div class="portal-card">
              <div class="d-flex align-items-center gap-3">
                <div class="portal-icon"><i class="bi bi-house-door"></i></div>
                <div>
                  <h2 class="h5 fw-bold mb-0">Homestay Owner &amp; Operator</h2>
                  <small class="text-secondary">Guest logbook and property information</small>
                </div>
              </div>
              <ul>
                <li><i class="bi bi-check-lg"></i>Record guest arrivals from a phone or computer</li>
                <li><i class="bi bi-check-lg"></i>Maintain property and room information</li>
                <li><i class="bi bi-check-lg"></i>Support tourism reporting workflows</li>
              </ul>
              <a href="homestay-login.php" class="btn btn-outline-teal w-100 py-2">Homestay Owner Log In</a>
              <p class="portal-signup">New to TURISTA? <a href="homestay-signup.php">Register your homestay</a></p>
            </div>
          </div>
        </div>
      </div>
      </div>
    </div>
  </header>

  <!-- STATS -->
  <section class="stats">
    <div class="container">
      <h2 class="stats-heading text-center mb-2">Tourism snapshot</h2>
      <p class="stats-note">Current totals from approved accommodation records in the TURISTA database.</p>
      <div class="row g-3">
        <div class="col-6 col-lg-3"><div class="stat-card"><div class="stat-num" id="visitor-total">—</div><div class="stat-label">Tourist arrivals</div><div class="stat-sub">Visitors recorded at approved properties</div></div></div>
        <div class="col-6 col-lg-3"><div class="stat-card"><div class="stat-num" id="listing-total">—</div><div class="stat-label">Accommodation listings</div><div class="stat-sub">Approved by the Municipal Tourism Office</div></div></div>
        <div class="col-6 col-lg-3"><div class="stat-card"><div class="stat-num" id="room-total">—</div><div class="stat-label">Guest rooms</div><div class="stat-sub">Active rooms at approved properties</div></div></div>
        <div class="col-6 col-lg-3"><div class="stat-card"><div class="stat-num" id="dot-document-total">—</div><div class="stat-label">DOT accreditation files</div><div class="stat-sub">Submitted PDFs for approved listings</div></div></div>
      </div>
    </div>
  </section>

  <!-- WHY REPLACED -->
  <section class="py-5" id="about">
    <div class="container py-4">
      <div class="text-center mb-5">
        <div class="eyebrow mb-2">Designed for tourism recordkeeping</div>
        <h2 class="section-title">A clearer way to manage accommodation records</h2>
        <p class="text-secondary mx-auto inline-style-index-1" >TURISTA brings accommodation operators and municipal tourism staff together to maintain consistent digital arrival records.</p>
      </div>
      <div class="row g-4">
        <div class="col-lg-6">
          <div class="compare-card compare-old">
            <div class="d-flex align-items-center gap-3">
              <div class="compare-icon text-danger"><i class="bi bi-journal-x"></i></div>
              <div>
                <div class="eyebrow inline-style-index-2" >Paper-based workflow</div>
                <h3 class="h5 fw-bold mb-0">Common recordkeeping challenges</h3>
              </div>
            </div>
            <ul>
              <li><i class="bi bi-x-lg"></i>Paper records can be damaged, misplaced, or difficult to read.</li>
              <li><i class="bi bi-x-lg"></i>Manual counting can take staff time during reporting periods.</li>
              <li><i class="bi bi-x-lg"></i>Incomplete or delayed records make reporting more difficult.</li>
              <li><i class="bi bi-x-lg"></i>Paper logs make it harder to review arrival and room information in one place.</li>
            </ul>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="compare-card compare-new">
            <div class="d-flex align-items-center gap-3">
              <div class="compare-icon text-teal"><i class="bi bi-cpu"></i></div>
              <div>
                <div class="eyebrow">Planned digital workflow</div>
                <h3 class="h5 fw-bold mb-0">Tools TURISTA aims to support</h3>
              </div>
            </div>
            <ul>
              <li><i class="bi bi-check-lg"></i>Record guest arrivals using a phone, tablet, or computer.</li>
              <li><i class="bi bi-check-lg"></i>Organize information to support applicable tourism reporting.</li>
              <li><i class="bi bi-check-lg"></i>Review accommodation, room, and arrival records.</li>
              <li><i class="bi bi-check-lg"></i>Prepare records for municipal review and reporting workflows.</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- REGISTRY -->
  <section class="registry" id="registry">
    <div class="container">
      <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
        <div>
          <div class="eyebrow mb-2">Accommodation Registry</div>
          <h2 class="section-title mb-2">Santa Monica Registered Homestays &amp; Lodgings</h2>
          <p class="text-secondary small mb-0 inline-style-index-3" >Only properties approved by the Municipal Tourism Office are shown.</p>
        </div>
        <a href="homestay-signup.php" class="btn btn-outline-teal px-3 text-nowrap">Register your homestay</a>
      </div>

      <div class="row g-4" id="public-property-list" aria-live="polite">
        <div class="col-12"><p class="text-secondary mb-0">Loading approved accommodation listings…</p></div>
      </div>
    </div>
  </section>

  <!-- CTA -->
  <section class="cta">
    <div class="container">
      <h2>Help improve tourism recordkeeping in Santa Monica</h2>
      <p>Homestay registrations, guest records, and municipal reports are managed through the TURISTA system.</p>
      <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center">
        <a href="homestay-signup.php" class="btn btn-light fw-semibold px-4 py-2 text-teal">Register your homestay</a>
        <a href="officer-login.php" class="btn btn-ghost px-4 py-2">MTO Officer Sign In</a>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <div class="footer-brand-block">
          <a class="footer-brand" href="#top" aria-label="TURISTA home">
            <img class="footer-brand-logo" src="assets/logo.png" alt="">
            <span><img class="footer-brand-wordmark" src="assets/turistatext.png" alt="TURISTA"><span class="footer-brand-place">SANTA MONICA · SIARGAO</span></span>
          </a>
          <p class="footer-description">Bringing local stays and the Municipal Tourism Office together to support clearer tourism records for Santa Monica.</p>
          <span class="footer-status"><i class="bi bi-info-circle-fill" aria-hidden="true"></i>Database-connected tourism records</span>
        </div>
        <div>
          <h2 class="footer-heading">Explore</h2>
          <nav class="footer-links" aria-label="Footer navigation">
            <a href="#portals"><i class="bi bi-arrow-up-right" aria-hidden="true"></i>Choose a portal</a>
            <a href="#registry"><i class="bi bi-arrow-up-right" aria-hidden="true"></i>Accommodation listings</a>
            <a href="#top"><i class="bi bi-arrow-up-right" aria-hidden="true"></i>Back to top</a>
          </nav>
        </div>
        <div>
          <h2 class="footer-heading">Municipality</h2>
          <div class="footer-location">
            <span class="footer-location-icon"><i class="bi bi-geo-alt" aria-hidden="true"></i></span>
            <span>Santa Monica<br>Surigao del Norte<br>Philippines</span>
          </div>
        </div>
      </div>
      <div class="footer-bottom">
        <span><strong>&copy; 2026 TURISTA</strong> · Santa Monica, Surigao del Norte</span>
        <span>Tourism monitoring for local stays and the community.</span>
      </div>
    </div>
  </footer>

  <script src="assets/js/turista-store.js"></script>
  <script>
    (async function loadPublicTourismData() {
      const propertyList = document.getElementById('public-property-list');
      try {
        const results = await Promise.all([
          window.TURISTA_API.request('public-summary'),
          window.TURISTA_API.request('public-properties')
        ]);
        const summary = results[0];
        document.getElementById('visitor-total').textContent = Number(summary.visitorTotal).toLocaleString();
        document.getElementById('listing-total').textContent = Number(summary.listingTotal).toLocaleString();
        document.getElementById('room-total').textContent = Number(summary.roomTotal).toLocaleString();
        document.getElementById('dot-document-total').textContent =
          Number(summary.dotDocumentTotal).toLocaleString() + ' / ' + Number(summary.listingTotal).toLocaleString();

        propertyList.replaceChildren();
        if (!results[1].properties.length) {
          const empty = document.createElement('div');
          empty.className = 'col-12';
          const message = document.createElement('p');
          message.className = 'text-secondary mb-0';
          message.textContent = 'No approved accommodation listings are available yet.';
          empty.append(message);
          propertyList.append(empty);
          return;
        }

        results[1].properties.forEach(function (property) {
          const column = document.createElement('div');
          column.className = 'col-sm-6 col-lg-3';
          const card = document.createElement('article');
          card.className = 'stay-card';
          const image = document.createElement('div');
          image.className = 'stay-img';
          image.setAttribute('aria-hidden', 'true');
          if (Array.isArray(property.photos) && /^data:image\/(?:jpeg|png|webp);base64,/i.test(property.photos[0] || '')) {
            image.style.backgroundImage = 'url("' + property.photos[0] + '")';
          }
          const content = document.createElement('div');
          content.className = 'stay-body';
          const title = document.createElement('h3');
          title.textContent = property.name;
          const location = document.createElement('div');
          location.className = 'stay-loc';
          const icon = document.createElement('i');
          icon.className = 'bi bi-geo-alt-fill';
          icon.setAttribute('aria-hidden', 'true');
          location.append(icon, document.createTextNode(' ' + property.barangay + ', Santa Monica'));
          const metadata = document.createElement('div');
          metadata.className = 'd-flex justify-content-between align-items-center mt-3';
          const rooms = document.createElement('span');
          rooms.className = 'stay-meta';
          rooms.textContent = property.rooms + ' Rooms';
          const accreditation = document.createElement('span');
          accreditation.className = property.dot === 'Yes' ? 'tag tag-dot' : 'tag tag-std';
          accreditation.textContent = property.dot === 'Yes' ? 'DOT Accredited' : 'Registered';
          metadata.append(rooms, accreditation);
          content.append(title, location, metadata);
          card.append(image, content);
          column.append(card);
          propertyList.append(column);
        });
      } catch (error) {
        propertyList.replaceChildren();
        const message = document.createElement('p');
        message.className = 'text-danger mb-0';
        message.textContent = 'Tourism listings could not be loaded. Please try again later.';
        propertyList.append(message);
        console.error('Unable to load public tourism data.', error);
      }
    }());
  </script>
  <script>
    (function () {
      const splash = document.getElementById('splash-screen');
      if (!document.documentElement.classList.contains('splash-enabled')) return;
      let dismissed = false;

      function dismissSplash() {
        if (dismissed) return;
        dismissed = true;
        window.clearTimeout(splashTimer);
        splash.classList.add('is-leaving');
        splash.setAttribute('aria-hidden', 'true');
        document.documentElement.classList.remove('splash-enabled');
        window.setTimeout(function () {
          splash.hidden = true;
        }, 660);
      }

      const introDuration = window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 1400 : 3200;
      const splashTimer = window.setTimeout(dismissSplash, introDuration);
    }());
  </script>
  <script>
    (function () {
      const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      if (reducedMotion || !('requestAnimationFrame' in window)) return;

      const revealItems = document.querySelectorAll(
        '.stats-heading, .stats-note, .stat-card, #about .text-center, .compare-card, #registry > .container > .d-flex, .stay-card, .cta .container'
      );
      if (!revealItems.length) return;

      const pendingItems = new Set(revealItems);
      revealItems.forEach(function (item) {
        item.classList.add('scroll-reveal');
      });
      document.documentElement.classList.add('scroll-effects-ready');

      function animateCount(element) {
        const original = element.textContent.trim();
        const targets = [];
        const countPattern = /\d+/g;
        let match;
        while ((match = countPattern.exec(original)) !== null) {
          targets.push({ value: Number(match[0]), start: match.index, end: countPattern.lastIndex });
        }
        if (!targets.length) return;

        const duration = 1200;
        const startTime = performance.now();
        function updateCount(now) {
          const progress = Math.min((now - startTime) / duration, 1);
          const easedProgress = 1 - Math.pow(1 - progress, 3);
          let result = '';
          let lastIndex = 0;
          targets.forEach(function (target) {
            result += original.slice(lastIndex, target.start);
            result += Math.round(target.value * easedProgress).toLocaleString();
            lastIndex = target.end;
          });
          element.textContent = result + original.slice(lastIndex);
          if (progress < 1) window.requestAnimationFrame(updateCount);
        }
        window.requestAnimationFrame(updateCount);
      }

      function revealVisibleItems() {
        pendingItems.forEach(function (item) {
          const bounds = item.getBoundingClientRect();
          if (bounds.top > window.innerHeight - 40 || bounds.bottom < 24) return;
          item.classList.add('is-visible');
          pendingItems.delete(item);
          const count = item.querySelector('.stat-num');
          if (count) animateCount(count);
        });
      }

      window.addEventListener('scroll', revealVisibleItems, { passive: true });
      window.addEventListener('resize', revealVisibleItems, { passive: true });
      revealVisibleItems();
    }());
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>