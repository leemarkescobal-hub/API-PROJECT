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
  <title>Officer Sign Up | TURISTA</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">  <link href="assets/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="assets/css/turista.css" rel="stylesheet">
  
</head>
<body class="page-officer-signup">
  <main class="signup-card">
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

    <div class="portal-icon" aria-hidden="true"><i class="bi bi-person-plus"></i></div>
    <h1 class="h3 text-center fw-bold mb-2">Officer Sign Up</h1>
    <p class="text-secondary text-center mb-4">One-time setup for the first TURISTA administrator</p>

    <div class="alert alert-warning small py-2" role="note">
      Create the first system administrator. This form is disabled after initial setup is complete.
    </div>
    <form id="officer-signup-form" novalidate>
      <div class="mb-3">
        <label for="full-name" class="form-label">Full name</label>
        <input type="text" class="form-control" id="full-name" name="fullName" autocomplete="name" required>
      </div>
      <div class="mb-3">
        <label for="email" class="form-label">Work email</label>
        <input type="email" class="form-control" id="email" name="email" autocomplete="email" required>
      </div>
      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" id="password" name="password" autocomplete="new-password" minlength="12" required>
      </div>
      <div id="signup-message" class="small text-danger mb-3" role="status" aria-live="polite"></div>
      <button type="submit" class="btn btn-teal w-100">Create Administrator</button>
    </form>

    <p class="small text-center mb-4">
      <a href="officer-login.php" class="login-link">Return to officer sign in</a>
    </p>
  </main>
  <script src="assets/js/turista-store.js"></script>
  <script>
    const signupMessage = document.getElementById('signup-message');
    document.getElementById('officer-signup-form').addEventListener('submit', async function (event) {
      event.preventDefault();
      signupMessage.textContent = '';
      if (!event.currentTarget.reportValidity()) return;
      try {
        const result = await window.TURISTA_API.request('officer-setup', {
          method: 'POST',
          body: {
            fullName: document.getElementById('full-name').value.trim(),
            email: document.getElementById('email').value.trim(),
            password: document.getElementById('password').value
          }
        });
        window.TURISTA_API.setCsrfToken(result.csrfToken);
        window.location.href = 'officer-dashboard.php';
      } catch (error) {
        signupMessage.textContent = error.message || 'Could not set up the first administrator.';
        console.error('First administrator setup failed.', error);
      }
    });
  </script>
</body>
</html>
