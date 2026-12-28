<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" type="image/png" href="assets/logo.png">
  <title>Back Up Old TURISTA Data</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
  <link href="assets/css/turista.css" rel="stylesheet">
<body class="bg-light page-export-legacy-data">
  <main class="container py-5 inline-style-export-legacy-data-1" >
    <section class="card border-0 shadow-sm">
      <div class="card-body p-4 p-md-5">
        <h1 class="h3 fw-bold">Export older TURISTA browser data</h1>
        <p>This page reads saved profiles and guest logs from an older version of TURISTA and downloads a JSON backup. Sign in to the frontend-only app and choose the backup file to import it into this browser.</p>
        <div class="alert alert-warning" role="note">
          The backup contains owner details, guest personal information, property photos, and password verifiers. Keep it private and delete it after importing.
        </div>
        <p class="small text-secondary">Open this page using the same address and port where you used the older app. Then choose the downloaded backup file on the owner sign-in page.</p>
        <button class="btn btn-success" id="download-backup" type="button">Download browser data backup</button>
        <p class="mt-3 mb-0 small" id="backup-status" role="status" aria-live="polite"></p>
      </div>
    </section>
  </main>
  <script>
    document.getElementById('download-backup').addEventListener('click', function () {
      const status = document.getElementById('backup-status');
      try {
        const registrations = JSON.parse(localStorage.getItem('turista.homestayRegistrations.v1') || '[]');
        const guestLogs = JSON.parse(localStorage.getItem('turista.homestayGuestLogs.v1') || '{}');
        if (!Array.isArray(registrations) || !guestLogs || Array.isArray(guestLogs) || typeof guestLogs !== 'object') {
          throw new Error('The saved browser data has an unexpected format and could not be backed up.');
        }
        const backup = {
          format: 'turista-homestay-browser-backup-v1',
          exportedAt: new Date().toISOString(),
          registrations: registrations,
          guestLogs: guestLogs
        };
        const url = URL.createObjectURL(new Blob([JSON.stringify(backup)], { type: 'application/json' }));
        const link = document.createElement('a');
        link.href = url;
        link.download = 'turista-browser-backup-' + new Date().toISOString().slice(0, 10) + '.json';
        link.click();
        URL.revokeObjectURL(url);
        status.className = 'mt-3 mb-0 small text-success';
        status.textContent = registrations.length + ' owner profile(s) and their guest records were included. Keep the downloaded backup private.';
      } catch (error) {
        status.className = 'mt-3 mb-0 small text-danger';
        status.textContent = error.message || 'The backup could not be created from this browser.';
      }
    });
  </script>
</body>
</html>
