<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FindIT - Lost & Found</title>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

  <style>
    /* =============================
       Global Styles
    ============================= */
    body, h1, h2, h3, h4, h5, h6, p, a, span, div {
      font-family: 'Inter', sans-serif;
      color: black;
    }

    /* =============================
       Navbar
    ============================= */
    .navbar {
      border-bottom: 2px solid #174d94 !important;
      box-shadow: none !important;
      background-color: #fff;
    }

    .navbar-brand,
    .nav-link {
      color: #174d94 !important;
    }

    .nav-link:hover {
      text-decoration: underline;
    }

    /* =============================
       Buttons
    ============================= */
    .btn-report-lost {
      background-color: #174d94 !important;
      color: #fff !important;
      border: none;
      padding: 6px 14px;
      border-radius: 6px;
      font-weight: 500;
    }

    .btn-report-lost:hover {
      opacity: 0.9;
    }

    /* =============================
       Cards
    ============================= */
    .card {
      border: 1px solid #ddd;
      border-radius: 10px;
      overflow: hidden;
      transition: transform 0.2s ease-in-out;
    }

    .card:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    .card * {
      color: black !important;
    }

    /* =============================
       Content Styles
    ============================= */
    .container {
      max-width: 1200px;
    }

    .card-title {
      margin-bottom: 0.5rem;
    }

    .text-muted {
      color: #6c757d !important;
    }

    .fw-semibold {
      font-weight: 600;
    }

    .small {
      font-size: 0.875rem;
    }

    .ms-3 {
      margin-left: 1rem !important;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-custom py-3">
    <div class="container">
      <!-- Brand -->
      <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
        <img src="{{ asset('assets/finditlogo.png') }}" alt="Logo" style="height: 40px; width: auto; margin-right: 8px;">
      </a>

      <!-- Toggler -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Navbar Links -->
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav mx-auto">
          <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Home</a></li>
          <li class="nav-item"><a class="nav-link active" href="{{ route('pickup-guidelines') }}">Pickup Guidelines</a></li>
        </ul>

        <!-- Right Side -->
        <div class="d-flex align-items-center gap-2">
          <button class="btn btn-report-lost" onclick="window.location.href='{{ route('report-found-item.create') }}'">
            Report Found Item
          </button>

          <!-- Profile Dropdown -->
          <div class="dropdown ms-3">
           <!-- Fixed code -->
<div class="dropdown ms-3">
    <img 
        src="{{ Auth::user()->profile_pic ? Storage::url('profile-uploads/' . Auth::user()->profile_pic) : asset('assets/profilepicuser.png') }}" 
        alt="Profile" 
        class="rounded-circle" 
        height="40" 
        id="profilePicNav" 
        role="button" 
        data-bs-toggle="dropdown" 
        aria-expanded="false">
    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
        <li><a class="dropdown-item" href="{{ route('profile') }}">Profile</a></li>
        <li><hr class="dropdown-divider"></li>
        <li><a class="dropdown-item text-danger" href="#" data-bs-toggle="modal" data-bs-target="#logoutModal">Log Out</a></li>
    </ul>
</div>
        </div>
      </div>
    </div>
  </nav>

  <!-- Content -->
  <div class="container mt-4">
    <!-- How to Claim Lost Items -->
    <div class="card mb-4">
      <div class="card-body">
        <div class="d-flex align-items-center mb-3">
          <i class="bi bi-search me-2"></i>
          <h5 class="card-title mb-0">How to Claim Your Lost Items</h5>
        </div>
        <p class="text-muted mb-4">Follow these steps to reclaim your lost item posted on FindIT</p>
        
        <div class="row">
          <div class="col-12">
            <div class="mb-3">
              <h6 class="fw-semibold">1. Search and Identify Your Item</h6>
              <p class="text-muted small">Browse through the found items on FindIT. When you see your lost item, note down the Item ID and description.</p>
            </div>
            
            <div class="mb-3">
              <h6 class="fw-semibold">2. Visit Student Affairs Office</h6>
              <p class="text-muted small">Go to the Student Affairs Office to claim your item. Bring a valid ID and any proof of ownership.</p>
              <div class="ms-3">
                <p class="small mb-1"><strong>Location:</strong> Student Affairs Office, Second Floor Office Building</p>
                <p class="small mb-1"><strong>Hours:</strong> Monday - Friday, 8:00 AM - 5:00 PM</p>
                <p class="small mb-0"><strong>Contact:</strong> (555) 123-4567 or findit@university.edu</p>
              </div>
            </div>
            
            <div class="mb-3">
              <h6 class="fw-semibold">3. Provide Identification & Proof</h6>
              <p class="text-muted small">Present your student ID and provide a detailed description of the item for verification. You may be asked to show proof of ownership.</p>
            </div>
            
            <div class="mb-0">
              <h6 class="fw-semibold">4. Sign Claim Form</h6>
              <p class="text-muted small">Complete and sign the acknowledgment receipt of your item.</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- How to Submit Found Items -->
    <div class="card mb-4">
      <div class="card-body">
        <div class="d-flex align-items-center mb-3">
          <i class="bi bi-plus-circle me-2"></i>
          <h5 class="card-title mb-0">How to Submit Found Items</h5>
        </div>
        <p class="text-muted mb-4">Help others by reporting and submitting found items</p>
        
        <div class="row">
          <div class="col-12">
            <div class="mb-3">
              <h6 class="fw-semibold">1. Report on FindIT Website</h6>
              <p class="text-muted small">Use the "Report Found Item" button to post a new photo and detailed description of the found item. Include location and time where you found it.</p>
            </div>
            
            <div class="mb-3">
              <h6 class="fw-semibold">2. Bring Item to Student Affairs</h6>
              <p class="text-muted small">Take the found item to the Student Affairs Office as soon as possible, preferably within 24 hours of finding it.</p>
              <div class="ms-3">
                <p class="small mb-1"><strong>Location:</strong> Student Affairs Office, Second Floor Office Building</p>
                <p class="small mb-1"><strong>Hours:</strong> Monday - Friday, 8:00 AM - 5:00 PM</p>
                <p class="small mb-0"><strong>Contact:</strong> (555) 123-4567 or findit@university.edu</p>
              </div>
            </div>
            
            <div class="mb-0">
              <h6 class="fw-semibold">3. Complete Submission Form</h6>
              <p class="text-muted small">Fill out the submission form with your contact information and details about where/when you found the item. You'll need to provide your name, student ID number, and contact information so we can reach you if needed.</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Student Affairs Office -->
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-center mb-3">
          <i class="bi bi-building me-2"></i>
          <h5 class="card-title mb-0">Student Affairs Office</h5>
        </div>
        <p class="text-muted mb-4">Visit us for all lost and found inquiries</p>
        
        <div class="row">
          <div class="col-md-6">
            <h6 class="fw-semibold mb-2">Office Hours</h6>
            <p class="small mb-1">Monday - Friday: 8:00 AM - 5:00 PM</p>
            <p class="small mb-1">Saturday: 9:00 AM - 1:00 PM</p>
            <p class="small mb-3">Sunday: Closed</p>
          </div>
          <div class="col-md-6">
            <h6 class="fw-semibold mb-2">Contact Details</h6>
            <p class="small mb-1">Phone: (555) 123-4567</p>
            <p class="small mb-1">Email: findit@university.edu</p>
            <p class="small mb-1">Location: Second Floor, Office Building</p>
            <p class="small mb-0">Room: Student Affairs Office Suite 201</p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Logout Modal -->
  <div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-body text-center">
          <p>Are you sure you want to log out?</p>
          <div class="d-flex justify-content-center gap-3">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="button" class="btn btn-danger" onclick="logout()">Log Out</button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Loading Modal -->
  <div class="modal fade" id="loadingModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content text-center p-4">
        <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
          <span class="visually-hidden">Loading...</span>
        </div>
        <p id="loadingMessage" class="mt-3" style="font-size: 1.2rem;">Logging out...</p>
      </div>
    </div>
  </div>

  <script>
    function showLoading(message = "Loading...") {
      const msgElem = document.getElementById("loadingMessage");
      if (msgElem) msgElem.textContent = message;
      const modal = new bootstrap.Modal(document.getElementById("loadingModal"));
      modal.show();
    }

    function logout() {
      const logoutModal = bootstrap.Modal.getInstance(document.getElementById('logoutModal'));
      if (logoutModal) logoutModal.hide();

      showLoading("Logging out...");

      setTimeout(() => {
        // Use Laravel logout route
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("logout") }}';
        
        const csrf = document.createElement('input');
        csrf.type = 'hidden';
        csrf.name = '_token';
        csrf.value = '{{ csrf_token() }}';
        
        form.appendChild(csrf);
        document.body.appendChild(form);
        form.submit();
      }, 1500);
    }
  </script>

</body>
</html>