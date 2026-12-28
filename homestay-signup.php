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
  <title>Homestay Registration | TURISTA</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">  <link href="assets/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="assets/css/turista.css" rel="stylesheet">
  
</head>
<body class="page-homestay-signup">
  <main class="signup-card">
    <a href="index.php" class="close-link" aria-label="Back to landing page" title="Back to landing page"><i class="bi bi-x-lg" aria-hidden="true"></i></a>
    <header class="d-flex align-items-center justify-content-center gap-3">
      <img src="assets/logo.png" alt="" class="brand-logo">
      <div><img src="assets/turistatext.png" alt="TURISTA" class="brand-text-img"><div class="small text-secondary">Santa Monica &bull; Surigao del Norte</div></div>
    </header>
    <h1 class="h3 text-center fw-bold mt-4 mb-2">Homestay Registration</h1>
    <p class="text-secondary text-center mb-4">Enter operator and property details for Municipal Tourism Office review.</p>

    <div class="document-notice mb-4" role="note">
      <strong><i class="bi bi-info-circle me-1"></i>Required supporting documents:</strong>
      Upload clear PDF copies of the following three documents. Other file formats are not accepted.
    </div>

    <div class="alert alert-warning small py-2" role="note">
      Registration details and property photos are stored in the TURISTA database. Use an account password you do not use elsewhere.
    </div>
    <form id="homestay-signup-form" novalidate>
      <h2 class="section-heading">1. Owner / authorized representative</h2>
      <div class="row g-3">
        <div class="col-md-6"><label for="owner-name" class="form-label">Full legal name</label><input id="owner-name" name="ownerName" class="form-control" autocomplete="name" required></div>
        <div class="col-md-6"><label for="owner-role" class="form-label">Relationship to property</label><select id="owner-role" name="ownerRole" class="form-select" required><option value="" selected disabled>Select one</option><option>Owner</option><option>Authorized representative</option><option>Property manager</option></select></div>
        <div class="col-md-6"><label for="contact-email" class="form-label">Email address</label><input type="email" id="contact-email" name="email" class="form-control" autocomplete="email" required></div>
        <div class="col-md-6"><label for="contact-phone" class="form-label">Mobile number</label><input type="tel" id="contact-phone" name="phone" class="form-control" autocomplete="tel" required></div>
        <div class="col-md-6"><label for="account-password" class="form-label">Create password</label><input type="password" id="account-password" name="password" class="form-control" autocomplete="new-password" minlength="12" aria-describedby="password-help" required><div id="password-help" class="form-text">Use at least 12 characters.</div></div>
      </div>

      <h2 class="section-heading">2. Homestay / establishment details</h2>
      <div class="row g-3">
        <div class="col-md-6"><label for="property-name" class="form-label">Registered / operating name</label><input id="property-name" name="propertyName" class="form-control" required></div>
        <div class="col-md-6"><label for="property-type" class="form-label">Type of accommodation</label><select id="property-type" name="propertyType" class="form-select" required><option value="" selected disabled>Select one</option><option>Homestay</option><option>Resort</option><option>Guesthouse / inn</option><option>Other lodging</option></select></div>
        <div class="col-12"><label for="property-address" class="form-label">Complete property address</label><input id="property-address" name="propertyAddress" class="form-control" autocomplete="street-address" required></div>
        <div class="col-md-6"><label for="barangay" class="form-label">Barangay</label><input id="barangay" name="barangay" class="form-control" required></div>
        <div class="col-md-3"><label for="rooms" class="form-label">Guest rooms</label><input type="number" id="rooms" name="rooms" class="form-control" min="1" step="1" required></div>
        <div class="col-md-3"><label for="beds" class="form-label">Guest capacity</label><input type="number" id="beds" name="capacity" class="form-control" min="1" step="1" required></div>
        <div class="col-md-6"><label for="standard-rate" class="form-label">Standard room rate per night (optional)</label><input type="number" id="standard-rate" name="standardRate" class="form-control" min="0" step="0.01" inputmode="decimal" placeholder="₱"></div>
        <div class="col-md-6"><label for="business-name" class="form-label">Business registration name (if applicable)</label><input id="business-name" name="businessName" class="form-control"></div>
        <div class="col-md-6"><label for="permit-number" class="form-label">Current business permit number (if available)</label><input id="permit-number" name="permitNumber" class="form-control"></div>
        <div class="col-12">
          <label for="homestay-profile-photo" class="form-label">Homestay / owner profile photo</label>
          <div class="photo-upload">
            <input type="file" id="homestay-profile-photo" name="profilePhoto" class="form-control" accept="image/jpeg,image/png,image/webp" required aria-describedby="profile-photo-help profile-photo-status">
            <div id="profile-photo-help" class="form-text">Choose a JPEG, PNG, or WebP photo (maximum 8 MB). The image is compressed before saving.</div>
            <div id="profile-photo-status" class="form-text" role="status" aria-live="polite"></div>
          </div>
        </div>
        <div class="col-12">
          <label for="property-photos" class="form-label">Property photos <span class="text-secondary fw-normal">(optional, up to 3)</span></label>
          <div class="photo-upload">
            <input type="file" id="property-photos" name="propertyPhotos" class="form-control" accept="image/jpeg,image/png,image/webp" multiple aria-describedby="photo-help photo-status">
            <div id="photo-help" class="form-text">Choose JPEG, PNG, or WebP photos (up to 8 MB each). Images are compressed before being saved in the TURISTA database.</div>
            <div id="photo-status" class="form-text" role="status" aria-live="polite"></div>
            <div id="photo-previews" class="photo-preview-grid" aria-label="Selected property photo previews"></div>
          </div>
        </div>
      </div>

      <h2 class="section-heading">3. Supporting documents</h2>
      <p class="small text-secondary">Only PDF files are accepted (maximum 5 MB per document).</p>
      <div class="document-list mb-3">
        <label class="document-upload" for="business-permit-file">
          <span class="document-title">Business / Mayor's Permit</span>
          <input type="file" id="business-permit-file" name="businessPermit" class="form-control" accept="application/pdf,.pdf" required aria-describedby="business-permit-status">
          <span id="business-permit-status" class="form-text document-status"></span>
        </label>
        <label class="document-upload" for="dti-file">
          <span class="document-title">DTI Registration</span>
          <input type="file" id="dti-file" name="dtiRegistration" class="form-control" accept="application/pdf,.pdf" required aria-describedby="dti-status">
          <span id="dti-status" class="form-text document-status"></span>
        </label>
        <label class="document-upload" for="dot-file">
          <span class="document-title">DOT Accreditation</span>
          <input type="file" id="dot-file" name="dotAccreditation" class="form-control" accept="application/pdf,.pdf" required aria-describedby="dot-status">
          <span id="dot-status" class="form-text document-status"></span>
        </label>
      </div>
      <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox" id="confirm-details" required>
        <label class="form-check-label small" for="confirm-details">I confirm that the details I entered are accurate and understand that the MTO may request additional information.</label>
      </div>
      <div id="signup-message" class="small text-danger mb-3" role="status" aria-live="polite"></div>
      <button type="submit" class="btn btn-teal w-100">Continue Registration</button>
    </form>
    <p class="small text-secondary text-center mt-3 mb-2">Property photos and all three supporting PDF documents are stored in the TURISTA database for Municipal Tourism Office review.</p>
    <p class="small text-center mb-0">Already registered? <a href="homestay-login.php" class="auth-link">Sign in</a></p>
  </main>
  <script src="assets/js/turista-store.js?v=20261228"></script>
  <script>
    const signupForm = document.getElementById('homestay-signup-form');
    const signupMessage = document.getElementById('signup-message');
    const photoInput = document.getElementById('property-photos');
    const photoStatus = document.getElementById('photo-status');
    const photoPreviews = document.getElementById('photo-previews');
    const maxPhotoCount = 3;
    const maxPhotoBytes = 8 * 1024 * 1024;
    const maxStoredPhotoBytes = 220 * 1024;
    const maxDocumentBytes = 5 * 1024 * 1024;
    const profilePhotoInput = document.getElementById('homestay-profile-photo');
    const profilePhotoStatus = document.getElementById('profile-photo-status');
    const documentInputs = [
      { id: 'business-permit-file', key: 'businessPermit', label: 'Business / Mayor\'s Permit', statusId: 'business-permit-status' },
      { id: 'dti-file', key: 'dtiRegistration', label: 'DTI Registration', statusId: 'dti-status' },
      { id: 'dot-file', key: 'dotAccreditation', label: 'DOT Accreditation', statusId: 'dot-status' }
    ];

    profilePhotoInput.addEventListener('change', function () {
      profilePhotoStatus.classList.remove('text-danger', 'text-success');
      const file = profilePhotoInput.files[0];
      if (!file) {
        profilePhotoStatus.textContent = '';
        return;
      }
      if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type) || file.size > maxPhotoBytes) {
        profilePhotoInput.value = '';
        profilePhotoStatus.classList.add('text-danger');
        profilePhotoStatus.textContent = 'Choose a JPEG, PNG, or WebP photo no larger than 8 MB.';
        return;
      }
      profilePhotoStatus.classList.add('text-success');
      profilePhotoStatus.textContent = file.name + ' selected.';
    });

    for (const documentInput of documentInputs) {
      const input = document.getElementById(documentInput.id);
      const status = document.getElementById(documentInput.statusId);
      input.addEventListener('change', function () {
        status.classList.remove('text-danger', 'text-success');
        const file = input.files[0];
        if (!file) {
          status.textContent = '';
          return;
        }
        const isPdf = file.type === 'application/pdf' || /\.pdf$/i.test(file.name);
        if (!isPdf || file.size > maxDocumentBytes) {
          input.value = '';
          status.classList.add('text-danger');
          status.textContent = 'Choose a PDF file no larger than 5 MB.';
          return;
        }
        status.classList.add('text-success');
        status.textContent = file.name + ' selected.';
      });
    }

    function readDocument(file) {
      return new Promise(function (resolve, reject) {
        const reader = new FileReader();
        reader.onload = function () {
          const comma = String(reader.result).indexOf(',');
          resolve(comma >= 0 ? 'data:application/pdf;base64,' + String(reader.result).slice(comma + 1) : '');
        };
        reader.onerror = function () { reject(new Error('A supporting PDF could not be read.')); };
        reader.readAsDataURL(file);
      });
    }

    photoInput.addEventListener('change', function () {
      photoPreviews.replaceChildren();
      photoStatus.classList.remove('text-danger', 'text-success');
      if (photoInput.files.length > maxPhotoCount) {
        photoInput.value = '';
        photoStatus.classList.add('text-danger');
        photoStatus.textContent = 'Choose no more than ' + maxPhotoCount + ' photos.';
        return;
      }
      for (const file of photoInput.files) {
        if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type) || file.size > maxPhotoBytes) {
          photoInput.value = '';
          photoPreviews.replaceChildren();
          photoStatus.classList.add('text-danger');
          photoStatus.textContent = 'Each photo must be a JPEG, PNG, or WebP image no larger than 8 MB.';
          return;
        }
        const preview = document.createElement('div');
        preview.className = 'photo-preview';
        const image = document.createElement('img');
        image.src = URL.createObjectURL(file);
        image.alt = 'Preview of ' + file.name;
        image.onload = function () { URL.revokeObjectURL(image.src); };
        const name = document.createElement('span');
        name.textContent = file.name;
        preview.append(image, name);
        photoPreviews.append(preview);
      }
      if (photoInput.files.length) {
        photoStatus.classList.add('text-success');
        photoStatus.textContent = photoInput.files.length + ' photo' + (photoInput.files.length === 1 ? '' : 's') + ' selected. They will be compressed and saved in the TURISTA database.';
      } else {
        photoStatus.textContent = '';
      }
    });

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
      let blob = await new Promise(function (resolve) { canvas.toBlob(resolve, 'image/jpeg', 0.76); });
      if (!blob) throw new Error('A selected photo could not be prepared. Try another image.');
      for (let quality = 0.66; blob.size > maxStoredPhotoBytes && quality >= 0.42; quality -= 0.08) {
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

    signupForm.addEventListener('submit', async function (event) {
      event.preventDefault();
      signupMessage.classList.remove('text-success');
      signupMessage.classList.add('text-danger');
      if (!signupForm.reportValidity()) return;

      const formData = new FormData(signupForm);
      const registration = {
        ownerName: String(formData.get('ownerName')).trim(),
        ownerRole: String(formData.get('ownerRole')),
        email: String(formData.get('email')).trim(),
        phone: String(formData.get('phone')).trim(),
        name: String(formData.get('propertyName')).trim(),
        type: String(formData.get('propertyType')),
        address: String(formData.get('propertyAddress')).trim(),
        barangay: String(formData.get('barangay')).trim(),
        rooms: Number(formData.get('rooms')),
        capacity: Number(formData.get('capacity')),
        standardRate: Number(formData.get('standardRate')) || 0,
        businessName: String(formData.get('businessName')).trim(),
        permitNumber: String(formData.get('permitNumber')).trim(),
        password: String(formData.get('password'))
      };
      try {
        registration.photos = await Promise.all(Array.from(photoInput.files).map(compressPhoto));
        const profilePhotoFile = profilePhotoInput.files[0];
        if (!profilePhotoFile) throw new Error('Homestay / owner profile photo is required.');
        registration.profilePhoto = await compressPhoto(profilePhotoFile);
        registration.documents = {};
        for (const documentInput of documentInputs) {
          const input = document.getElementById(documentInput.id);
          const file = input.files[0];
          if (!file) {
            throw new Error(documentInput.label + ' PDF is required.');
          }
          if (file.type !== 'application/pdf' && !/\.pdf$/i.test(file.name)) {
            throw new Error(documentInput.label + ' must be a PDF file.');
          }
          if (file.size > maxDocumentBytes) {
            throw new Error(documentInput.label + ' must be no larger than 5 MB.');
          }
          registration.documents[documentInput.key] = {
            fileName: file.name,
            data: await readDocument(file)
          };
        }
      } catch (error) {
        signupMessage.textContent = error.message;
        console.error('Unable to prepare homestay registration files.', error);
        return;
      }
      if (!Number.isInteger(registration.rooms) || registration.rooms < 1 ||
          !Number.isInteger(registration.capacity) || registration.capacity < 1) {
        signupMessage.textContent = 'Enter a valid room count and guest capacity.';
        return;
      }

      try {
        const result = await window.TURISTA_API.request('owner-register', {
          method: 'POST',
          body: registration
        });
        window.TURISTA_API.setCsrfToken(result.csrfToken);
      } catch (error) {
        signupMessage.textContent = error.message || 'Could not save your homestay registration.';
        console.error('Unable to save homestay registration.', error);
        return;
      }

      window.location.replace('homestay-dashboard.php');
    });
  </script>
</body>
</html>
