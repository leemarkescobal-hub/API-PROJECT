<?php
require_once __DIR__ . '/includes/page-init.php';
page_require_user(['owner'], 'homestay-login.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#f2f5fa">
  <link rel="icon" type="image/png" href="assets/logo.png">
  <title>Edit Homestay Registration | TURISTA</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="assets/css/turista.css" rel="stylesheet">
</head>
<body class="page-homestay-signup">
  <main class="signup-card">
    <a href="homestay-dashboard.php" class="close-link" aria-label="Back to owner dashboard" title="Back to owner dashboard"><i class="bi bi-arrow-left" aria-hidden="true"></i></a>
    <header class="d-flex align-items-center justify-content-center gap-3">
      <img src="assets/logo.png" alt="" class="brand-logo">
      <div><img src="assets/turistatext.png" alt="TURISTA" class="brand-text-img"><div class="small text-secondary">Santa Monica &bull; Surigao del Norte</div></div>
    </header>
    <h1 class="h3 text-center fw-bold mt-4 mb-2">Edit Homestay Registration</h1>
    <p class="text-secondary text-center mb-4">Update your registration details or provide missing and replacement documents.</p>
    <div class="document-notice mb-4" role="note">
      <strong><i class="bi bi-info-circle me-1"></i>Review status</strong>
      <div id="review-status-message" class="mt-1">Loading your registration...</div>
    </div>
    <form id="registration-edit-form" novalidate>
      <h2 class="section-heading">1. Owner / authorized representative</h2>
      <div class="row g-3">
        <div class="col-md-6"><label for="owner-name" class="form-label">Full legal name</label><input id="owner-name" class="form-control" autocomplete="name" required></div>
        <div class="col-md-6"><label for="owner-role" class="form-label">Relationship to property</label><select id="owner-role" class="form-select" required><option>Owner</option><option>Authorized representative</option><option>Property manager</option></select></div>
        <div class="col-md-6"><label for="contact-email" class="form-label">Account email</label><input type="email" id="contact-email" class="form-control" readonly aria-describedby="email-help"><div id="email-help" class="form-text">For account security, email changes must be requested from the Municipal Tourism Office.</div></div>
        <div class="col-md-6"><label for="contact-phone" class="form-label">Mobile number</label><input type="tel" id="contact-phone" class="form-control" autocomplete="tel" required></div>
        <div class="col-12">
          <label for="profile-photo-file" class="form-label">Replace owner profile photo <span class="text-secondary fw-normal">(optional)</span></label>
          <div class="photo-upload">
            <img id="current-profile-photo" alt="Current owner profile photo" class="current-profile-photo mb-2">
            <input type="file" id="profile-photo-file" class="form-control" accept="image/jpeg,image/png,image/webp">
            <div class="form-text">Leave empty to keep the current photo. JPEG, PNG, or WebP; maximum 8 MB before compression.</div>
            <div id="profile-photo-status" class="form-text" role="status" aria-live="polite"></div>
          </div>
        </div>
      </div>

      <h2 class="section-heading">2. Homestay / establishment details</h2>
      <div class="row g-3">
        <div class="col-md-6"><label for="property-name" class="form-label">Registered / operating name</label><input id="property-name" class="form-control" required></div>
        <div class="col-md-6"><label for="property-type" class="form-label">Type of accommodation</label><select id="property-type" class="form-select" required><option>Homestay</option><option>Resort</option><option>Guesthouse / inn</option><option>Other lodging</option></select></div>
        <div class="col-12"><label for="property-address" class="form-label">Complete property address</label><input id="property-address" class="form-control" autocomplete="street-address" required></div>
        <div class="col-md-6"><label for="barangay" class="form-label">Barangay</label><input id="barangay" class="form-control" required></div>
        <div class="col-md-3"><label for="rooms" class="form-label">Guest rooms</label><input type="number" id="rooms" class="form-control" min="1" max="100" step="1" required></div>
        <div class="col-md-3"><label for="capacity" class="form-label">Guest capacity</label><input type="number" id="capacity" class="form-control" min="1" max="1000" step="1" required></div>
        <div class="col-md-6"><label for="standard-rate" class="form-label">Standard room rate per night</label><input type="number" id="standard-rate" class="form-control" min="0" max="10000000" step="0.01" inputmode="decimal"></div>
        <div class="col-md-6"><label for="business-name" class="form-label">Business registration name</label><input id="business-name" class="form-control"></div>
        <div class="col-md-6"><label for="permit-number" class="form-label">Current business permit number</label><input id="permit-number" class="form-control"></div>
        <div class="col-12">
          <label for="property-photos" class="form-label">Replace property photos <span class="text-secondary fw-normal">(optional, up to 3)</span></label>
          <div class="photo-upload">
            <div id="current-property-photos" class="photo-preview-grid" aria-label="Current property photos"></div>
            <input type="file" id="property-photos" class="form-control mt-2" accept="image/jpeg,image/png,image/webp" multiple>
            <div class="form-text">Leave empty to keep current photos. Choosing photos replaces the current set; JPEG, PNG, or WebP, maximum 8 MB each.</div>
            <div id="property-photo-status" class="form-text" role="status" aria-live="polite"></div>
          </div>
        </div>
      </div>

      <h2 class="section-heading">3. Supporting documents</h2>
      <p class="small text-secondary">Upload only missing or replacement PDFs. Files you leave empty will be kept as they are. Maximum 5 MB per file.</p>
      <div class="document-list mb-3">
        <label class="document-upload" for="business-permit-file">
          <span class="document-title">Business / Mayor's Permit</span>
          <span id="business-permit-current" class="form-text"></span>
          <input type="file" id="business-permit-file" class="form-control" accept="application/pdf,.pdf">
          <span id="business-permit-status" class="form-text document-status"></span>
        </label>
        <label class="document-upload" for="dti-file">
          <span class="document-title">DTI Registration</span>
          <span id="dti-current" class="form-text"></span>
          <input type="file" id="dti-file" class="form-control" accept="application/pdf,.pdf">
          <span id="dti-status" class="form-text document-status"></span>
        </label>
        <label class="document-upload" for="dot-file">
          <span class="document-title">DOT Accreditation</span>
          <span id="dot-current" class="form-text"></span>
          <input type="file" id="dot-file" class="form-control" accept="application/pdf,.pdf">
          <span id="dot-status" class="form-text document-status"></span>
        </label>
      </div>
      <div id="edit-message" class="small mb-3" role="status" aria-live="polite"></div>
      <button type="submit" class="btn btn-teal w-100" id="save-registration">Save registration changes</button>
      <a href="homestay-dashboard.php" class="btn btn-outline-secondary w-100 mt-2">Back to owner dashboard</a>
    </form>
  </main>
  <script src="assets/js/turista-store.js"></script>
  <script>
    const form = document.getElementById('registration-edit-form');
    const saveButton = document.getElementById('save-registration');
    const message = document.getElementById('edit-message');
    const maxPhotoBytes = 8 * 1024 * 1024;
    const maxStoredPhotoBytes = 220 * 1024;
    const maxDocumentBytes = 5 * 1024 * 1024;
    const documentInputs = [
      { id: 'business-permit-file', key: 'businessPermit', currentId: 'business-permit-current', statusId: 'business-permit-status', type: 'business_permit', label: 'Business / Mayor\'s Permit' },
      { id: 'dti-file', key: 'dtiRegistration', currentId: 'dti-current', statusId: 'dti-status', type: 'dti_registration', label: 'DTI Registration' },
      { id: 'dot-file', key: 'dotAccreditation', currentId: 'dot-current', statusId: 'dot-status', type: 'dot_accreditation', label: 'DOT Accreditation' }
    ];
    let registration;

    function setValue(id, value) {
      const control = document.getElementById(id);
      const textValue = value == null ? '' : String(value);
      if (control instanceof HTMLSelectElement && textValue &&
          !Array.from(control.options).some(function (option) { return option.value === textValue; })) {
        const option = document.createElement('option');
        option.value = textValue;
        option.textContent = textValue;
        control.append(option);
      }
      control.value = textValue;
    }

    function renderRegistration(owner) {
      registration = owner;
      setValue('owner-name', owner.ownerName);
      setValue('owner-role', owner.ownerRole);
      setValue('contact-email', owner.email);
      setValue('contact-phone', owner.phone);
      setValue('property-name', owner.name);
      setValue('property-type', owner.type);
      setValue('property-address', owner.address);
      setValue('barangay', owner.barangay);
      setValue('rooms', owner.rooms);
      setValue('capacity', owner.capacity);
      setValue('standard-rate', owner.standardRate);
      setValue('business-name', owner.businessName);
      setValue('permit-number', owner.permitNumber);
      document.getElementById('review-status-message').textContent =
        owner.reviewStatus === 'approved'
          ? 'Your homestay is approved. Changes to registration details, photos, or documents will return it to Municipal Tourism Office review.'
          : owner.reviewStatus === 'rejected'
            ? 'Your registration needs attention. Save your corrections to return it to pending review.'
            : 'Your registration is pending. You can update details and upload missing or replacement documents without losing files already submitted.';
      document.getElementById('current-profile-photo').src = owner.profilePhoto || 'assets/logo.png';
      const photoContainer = document.getElementById('current-property-photos');
      photoContainer.replaceChildren();
      (Array.isArray(owner.photos) ? owner.photos : []).forEach(function (photo, index) {
        const preview = document.createElement('div');
        preview.className = 'photo-preview';
        const image = document.createElement('img');
        image.src = photo;
        image.alt = 'Current property photo ' + (index + 1);
        preview.append(image);
        photoContainer.append(preview);
      });
      const documents = Array.isArray(owner.supportingDocuments) ? owner.supportingDocuments : [];
      documentInputs.forEach(function (definition) {
        const current = documents.find(function (item) { return item && item.type === definition.type; });
        document.getElementById(definition.currentId).textContent = current
          ? 'Currently uploaded: ' + (current.fileName || 'PDF submitted')
          : 'No file uploaded yet.';
      });
    }

    function readDataUrl(file, expectedMime) {
      return new Promise(function (resolve, reject) {
        const reader = new FileReader();
        reader.onload = function () {
          if (typeof reader.result !== 'string') {
            reject(new Error('A selected file could not be read.'));
            return;
          }
          const comma = reader.result.indexOf(',');
          resolve(comma < 0 ? '' : 'data:' + expectedMime + ';base64,' + reader.result.slice(comma + 1));
        };
        reader.onerror = function () { reject(new Error('A selected file could not be read.')); };
        reader.readAsDataURL(file);
      });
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
        throw new Error('This browser could not prepare the selected photo.');
      }
      context.drawImage(bitmap, 0, 0, canvas.width, canvas.height);
      bitmap.close();
      let blob = await new Promise(function (resolve) { canvas.toBlob(resolve, 'image/jpeg', 0.76); });
      if (!blob) throw new Error('A selected photo could not be prepared. Try another image.');
      for (let quality = 0.66; blob.size > maxStoredPhotoBytes && quality >= 0.42; quality -= 0.08) {
        blob = await new Promise(function (resolve) { canvas.toBlob(resolve, 'image/jpeg', quality); });
        if (!blob) throw new Error('A selected photo could not be prepared. Try another image.');
      }
      if (blob.size > maxStoredPhotoBytes) throw new Error('A photo could not be compressed enough. Choose a smaller image.');
      return readDataUrl(blob, 'image/jpeg');
    }

    function validatePhotoInput(input) {
      const files = Array.from(input.files);
      if (files.length > 3 || files.some(function (file) {
        return !['image/jpeg', 'image/png', 'image/webp'].includes(file.type) || file.size > maxPhotoBytes;
      })) {
        input.value = '';
        throw new Error('Choose up to 3 JPEG, PNG, or WebP photos, no larger than 8 MB each.');
      }
      return files;
    }

    document.getElementById('profile-photo-file').addEventListener('change', function (event) {
      const file = event.target.files[0];
      const status = document.getElementById('profile-photo-status');
      status.textContent = '';
      if (!file) return;
      if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type) || file.size > maxPhotoBytes) {
        event.target.value = '';
        status.className = 'form-text text-danger';
        status.textContent = 'Choose a JPEG, PNG, or WebP photo no larger than 8 MB.';
        return;
      }
      status.className = 'form-text text-success';
      status.textContent = file.name + ' selected.';
    });

    document.getElementById('property-photos').addEventListener('change', function (event) {
      const status = document.getElementById('property-photo-status');
      status.textContent = '';
      try {
        const files = validatePhotoInput(event.target);
        if (files.length) {
          status.className = 'form-text text-success';
          status.textContent = files.length + ' photo' + (files.length === 1 ? '' : 's') + ' selected. They will replace the current set.';
        }
      } catch (error) {
        status.className = 'form-text text-danger';
        status.textContent = error.message;
      }
    });

    documentInputs.forEach(function (definition) {
      const input = document.getElementById(definition.id);
      input.addEventListener('change', function () {
        const status = document.getElementById(definition.statusId);
        status.textContent = '';
        const file = input.files[0];
        if (!file) return;
        const isPdf = file.type === 'application/pdf' || /\.pdf$/i.test(file.name);
        if (!isPdf || file.size > maxDocumentBytes) {
          input.value = '';
          status.className = 'form-text document-status text-danger';
          status.textContent = 'Choose a PDF file no larger than 5 MB.';
          return;
        }
        status.className = 'form-text document-status text-success';
        status.textContent = file.name + ' selected.';
      });
    });

    form.addEventListener('submit', async function (event) {
      event.preventDefault();
      message.textContent = '';
      message.className = 'small mb-3 text-danger';
      if (!form.reportValidity()) return;
      if (!window.confirm('Save these registration changes? If your details or files change, the Municipal Tourism Office may need to review them again.')) return;

      saveButton.disabled = true;
      saveButton.textContent = 'Saving changes...';
      try {
        const payload = {
          ownerName: document.getElementById('owner-name').value.trim(),
          ownerRole: document.getElementById('owner-role').value,
          phone: document.getElementById('contact-phone').value.trim(),
          name: document.getElementById('property-name').value.trim(),
          type: document.getElementById('property-type').value,
          address: document.getElementById('property-address').value.trim(),
          barangay: document.getElementById('barangay').value.trim(),
          rooms: Number(document.getElementById('rooms').value),
          capacity: Number(document.getElementById('capacity').value),
          standardRate: Number(document.getElementById('standard-rate').value) || 0,
          businessName: document.getElementById('business-name').value.trim(),
          permitNumber: document.getElementById('permit-number').value.trim()
        };
        const profileFile = document.getElementById('profile-photo-file').files[0];
        if (profileFile) payload.profilePhoto = await compressPhoto(profileFile);

        const photoFiles = validatePhotoInput(document.getElementById('property-photos'));
        if (photoFiles.length) payload.photos = await Promise.all(photoFiles.map(compressPhoto));

        const documents = {};
        for (const definition of documentInputs) {
          const file = document.getElementById(definition.id).files[0];
          if (!file) continue;
          if ((file.type !== 'application/pdf' && !/\.pdf$/i.test(file.name)) || file.size > maxDocumentBytes) {
            throw new Error(definition.label + ' must be a PDF no larger than 5 MB.');
          }
          documents[definition.key] = {
            fileName: file.name,
            data: await readDataUrl(file, 'application/pdf')
          };
        }
        if (Object.keys(documents).length) payload.documents = documents;

        await window.TURISTA_API.request('owner-data', { method: 'PUT', body: payload });
        window.location.assign('homestay-dashboard.php');
      } catch (error) {
        console.error('Unable to update homestay registration.', error);
        message.textContent = error.message || 'The registration could not be saved. Please try again.';
      } finally {
        saveButton.disabled = false;
        saveButton.textContent = 'Save registration changes';
      }
    });

    (async function initializeRegistrationEditor() {
      try {
        const data = await window.TURISTA_API.getOwner();
        window.TURISTA_API.setCsrfToken(data.csrfToken);
        renderRegistration(data.owner);
      } catch (error) {
        console.error('Unable to load homestay registration.', error);
        message.className = 'small mb-3 text-danger';
        message.textContent = error.message || 'Your registration could not be loaded. Sign in again.';
        saveButton.disabled = true;
      }
    })();
  </script>
</body>
</html>
