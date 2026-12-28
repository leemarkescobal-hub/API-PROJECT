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
  <title>Homestay Owner Sign In | TURISTA</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">  <link href="assets/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="assets/css/turista.css" rel="stylesheet">
  
</head>
<body class="page-homestay-login">
  <main class="auth-card">
    <a href="index.php" class="close-link" aria-label="Back to landing page" title="Back to landing page"><i class="bi bi-x-lg" aria-hidden="true"></i></a>
    <header class="d-flex align-items-center justify-content-center gap-3">
      <img src="assets/logo.png" alt="" class="brand-logo">
      <div><img src="assets/turistatext.png" alt="TURISTA" class="brand-text-img"><div class="small text-secondary">Santa Monica &bull; Surigao del Norte</div></div>
    </header>
    <div class="portal-icon" aria-hidden="true"><i class="bi bi-house-door"></i></div>
    <h1 class="h3 text-center fw-bold mb-2">Homestay Owner Sign In</h1>
    <p class="text-secondary text-center mb-4">Access your guest logbook and property portal</p>
    <div class="alert alert-info small py-2" role="note">
      Sign in to your homestay account to access records stored in the TURISTA database.
    </div>
    <form id="homestay-login-form" novalidate>
      <div class="mb-3">
        <label for="email" class="form-label">Email address</label>
        <input type="email" class="form-control" id="email" name="email" autocomplete="username" required>
      </div>
      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" id="password" name="password" autocomplete="current-password" required>
      </div>
      <div id="login-message" class="small text-danger mb-3" role="status" aria-live="polite"></div>
      <button type="submit" class="btn btn-teal w-100">Sign In</button>
    </form>
    <p class="small text-center mb-0">Don't have an account? <a href="homestay-signup.php" class="auth-link">Register your homestay</a></p>
  </main>
  <script src="assets/js/turista-store.js"></script>
  <script>
    const loginMessage = document.getElementById('login-message');
    document.getElementById('homestay-login-form').addEventListener('submit', async function (event) {
      event.preventDefault();
      loginMessage.textContent = '';
      if (!event.currentTarget.reportValidity()) return;
      try {
        const email = document.getElementById('email').value.trim().toLowerCase();
        const password = document.getElementById('password').value;
        const result = await window.TURISTA_API.request('owner-login', {
          method: 'POST',
          body: { email: email, password: password }
        });
        window.TURISTA_API.setCsrfToken(result.csrfToken);
        window.location.href = 'homestay-dashboard.php';
      } catch (error) {
        loginMessage.textContent = error.message || 'Could not sign in to your homestay account.';
        console.error('Unable to sign in to the homestay owner account.', error);
      }
    });
  </script>
</body>
</html>
