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

  <!-- Custom CSS -->
  <style>
    /* =============================
       Global Styles
    ============================= */
    body, h1, h2, h3, h4, h5, h6, p, a, span, div {
      font-family: 'Inter', sans-serif;
      color: black; /* Default text color black */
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
      color: #174d94 !important; /* Navbar links blue */
    }

    .nav-link:hover {
      text-decoration: underline;
    }

    /* =============================
       Buttons
    ============================= */
    .btn-report-lost,
    .btn-report-found {
      background-color: #174d94 !important;
      color: #fff !important;
      border: none;
      padding: 6px 14px;
      border-radius: 6px;
      font-weight: 500;
    }

    .btn-report-lost:hover,
    .btn-report-found:hover {
      opacity: 0.9;
    }

    /* =============================
       Cards
    ============================= */
    .card-custom {
      border: 1px solid #ddd;
      border-radius: 10px;
      overflow: hidden;
      transition: transform 0.2s ease-in-out;
    }

    .card-custom:hover {
      transform: scale(1.02);
    }

    /* Force all texts inside cards to black */
    .card-custom *,
    .card-custom {
      color: black !important;
    }

    /* =============================
       Search Bar
    ============================= */
    .form-control-sm {
      border: 1px solid #174d94;
      color: black; /* Search input text black */
    }

    .form-control-sm:focus {
      border-color: #174d94;
      box-shadow: 0 0 5px rgba(23, 77, 148, 0.5);
    }

    /* =============================
       Item Texts
    ============================= */
    #items-list,
    #items-list * {
      color: black !important; /* Everything inside items-list black */
    }

    #items-list .card-title,
    #items-list .card-text,
    #items-list .text-muted,
    #items-list .text-primary,
    #items-list .text-secondary {
      color: black !important; /* Override Bootstrap utility classes */
    }

    .card-select {
      position: absolute;
      top: 10px;
      right: 10px;
      transform: scale(1.2);
      display: none; /* hidden until edit mode */
    }
    
    .card.edit-mode .card-select {
      display: block; /* visible when card has edit-mode */
    }

    #items-list img:hover {
      transform: scale(1.03);
      transition: transform 0.2s ease-in-out;
    }

    /* Additional spacing */
    .container {
      max-width: 1200px;
    }
    
    .card-img-top {
      transition: transform 0.2s ease-in-out;
    }
    
    .card:hover .card-img-top {
      transform: scale(1.05);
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

      <!-- Toggler (for mobile) -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Navbar Links -->
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav mx-auto">
          <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('pickup-guidelines') }}">Pickup Guidelines</a></li>
        </ul>

        <!-- Right Side -->
        <div class="d-flex align-items-center gap-2">
        <button class="btn btn-report-lost" onclick="window.location.href='{{ route('report-found-item.create') }}'">
    Report Found Item
</button>

          <!-- Profile Dropdown -->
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
                <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="">Notifications</a></li>

        <li><hr class="dropdown-divider"></li>
        <li><a class="dropdown-item text-danger" href="#" data-bs-toggle="modal" data-bs-target="#logoutModal">Log Out</a></li>
    </ul>
</div>
        </div>
      </div>
    </div>
  </nav>

  <!-- Success Alert -->
  @if(session('success'))
  <div class="alert alert-success alert-dismissible fade show mx-5 mt-3" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
  @endif

  <!-- Content -->
  <div class="container mt-4"> 
    <!-- Header + Search -->
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h4>Items List</h4>
      <div class="d-flex align-items-center">
        <img src="{{ asset('assets/searchbarimage.png') }}" alt="Search" class="me-2">
        <input type="text" id="searchInput" class="form-control form-control-sm" placeholder="Search Lost Items">
      </div>
    </div>

    <!-- Items Grid -->
    <div id="items-list" class="row g-4">
      @forelse($items as $item)
        <div class="col-md-4">
          <div class="card card-custom shadow-sm">
            <div class="d-flex align-items-center p-3">
              <img src="{{ asset('assets/catprofileimage.png') }}" class="rounded-circle me-2" alt="User" width="40" height="40">
              <div>
                <div class="fw-semibold">{{ $item->student_name }}</div>
                <div class="text-muted small">{{ $item->date_found->format('Y-m-d') }}</div>
              </div>
            </div>

            <img src="{{ $item->photo_url }}" class="card-img-top" alt="Item Image" style="height:150px; object-fit:cover;">

            <div class="card-body">
              <h5 class="card-title">{{ $item->item_name }}</h5>
              <p class="mb-1"><strong>Contact:</strong> {{ $item->contact_details }}</p>
              <p>{{ $item->description }}</p>
            </div>
          </div>
        </div>
      @empty
        <div class="col-12">
          <p class="text-center">No items reported yet.</p>
        </div>
      @endforelse
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Search Filter -->
  <script>
    const searchInput = document.getElementById('searchInput');

    function applySearchFilter() {
      const query = searchInput.value.trim().toLowerCase();
      document.querySelectorAll('#items-list .card-custom').forEach(card => {
        const titleElem = card.querySelector('.card-title');
        const title = titleElem ? titleElem.textContent.toLowerCase() : '';
        card.style.display = title.includes(query) ? '' : 'none';
      });
    }

    if (searchInput) {
      searchInput.addEventListener('input', applySearchFilter);
    }
  </script>

  <!-- Logout Modal -->
  <div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-body text-center">
          <p>Are you sure you want to log out?</p>
          <div class="d-flex justify-content-center gap-3">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <form method="POST" action="{{ route('logout') }}" id="logoutForm">
              @csrf
              <button type="submit" class="btn btn-danger">Log Out</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
    // Intercept logout form submission
    document.getElementById('logoutForm')?.addEventListener('submit', function(e) {
      const logoutModal = bootstrap.Modal.getInstance(document.getElementById("logoutModal"));
      if (logoutModal) logoutModal.hide();
    });

    // Add hover effects for images
    document.addEventListener('DOMContentLoaded', function() {
      const cardImages = document.querySelectorAll('#items-list .card-img-top');
      cardImages.forEach(img => {
        img.addEventListener('mouseenter', function() {
          this.style.transform = 'scale(1.05)';
        });
        img.addEventListener('mouseleave', function() {
          this.style.transform = 'scale(1)';
        });
      });
    });
  </script>

</body>
</html>