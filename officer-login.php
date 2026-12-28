<?php
require_once __DIR__ . '/includes/page-init.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="<?php echo h(csrf_token()); ?>">
  <link rel="icon" type="image/png" href="assets/logo.png">
  <title>Officer Sign In | TURISTA</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">  <link href="assets/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="assets/css/turista.css" rel="stylesheet">
  
</head>
<body class="page-officer-login">
  <main class="login-card">
    <a href="index.php" class="close-link" aria-label="Back to landing page" title="Back to landing page">
      <i class="bi bi-x-lg" aria-hidden="true"></i>
    </a>
    <header class="d-flex align-items-center justify-content-center gap-3">
      <img src="assets/logo.png" alt="" class="brand-logo">
      <div>
        <img src="assets/turistatext.png" alt="TURISTA" class="brand-text-img">
        <div class="small text-secondary">Santa Monica &bull; Surigao del Norte</div>
      </div>
    </header>

    <div class="portal-icon" aria-hidden="true"><i class="bi bi-shield-lock"></i></div>
    <h1 class="h3 text-center fw-bold mb-2">Officer Sign In</h1>
    <p class="text-secondary text-center mb-4">Municipal Tourism Officer Portal</p>

    <div class="alert alert-info small py-2" role="note">
      Authorized municipal accounts can access shared registration and tourism records in the TURISTA database.
    </div>
    <form id="officer-login-form" novalidate>
      <div class="mb-3">
        <label for="username" class="form-label">Work email</label>
        <input type="text" class="form-control" id="username" name="username" autocomplete="username" required>
      </div>
      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" id="password" name="password" autocomplete="current-password" required>
      </div>
      <div id="login-message" class="small text-danger mb-3" role="status" aria-live="polite"></div>
      <button type="submit" class="btn btn-teal w-100">Sign In</button>
    </form>

    <p class="small text-center mt-3 mb-0">
      <a href="officer-signup.php" class="signup-link" id="initial-setup-link" hidden>Create the first administrator</a>
      <span id="admin-contact-note">Need an account? Contact the system administrator.</span>
    </p>
  </main>
  <script src="assets/js/turista-store.js"></script>
  <script>
    const loginMessage = document.getElementById('login-message');
    document.getElementById('officer-login-form').addEventListener('submit', async function (event) {
      event.preventDefault();
      loginMessage.textContent = '';
      if (!event.currentTarget.reportValidity()) return;
      try {
        const result = await window.TURISTA_API.request('officer-login', {
          method: 'POST',
          body: {
            email: document.getElementById('username').value.trim(),
            password: document.getElementById('password').value
          }
        });
        window.TURISTA_API.setCsrfToken(result.csrfToken);
        window.location.href = 'officer-dashboard.php';
      } catch (error) {
        loginMessage.textContent = error.message || 'Could not sign in to the officer portal.';
        console.error('Municipal officer sign-in failed.', error);
      }
    });
    window.TURISTA_API.request('officer-setup-status')
      .then(function (result) {
        if (result.available) {
          document.getElementById('initial-setup-link').hidden = false;
          document.getElementById('admin-contact-note').hidden = true;
        }
      })
      .catch(function (error) { console.error('Could not check whether first administrator setup is available.', error); });
  </script>
</body>
</html>
