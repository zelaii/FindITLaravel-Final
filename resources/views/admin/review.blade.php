<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FindIT - Admin Review</title>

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

    .card-footer {
      background-color: #f8f9fa;
      border-top: 1px solid #dee2e6;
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

    .container {
      max-width: 1200px;
    }
    
    .card-img-top {
      transition: transform 0.2s ease-in-out;
    }
    
    .card-custom:hover .card-img-top {
      transform: scale(1.05);
    }

    /* Button styles */
   .btn-success {
  background-color: #CBF3BB !important;
  border-color: #CBF3BB !important;
  color: #000 !important;
}

.btn-danger {
  background-color: #e8a1a4 !important;
  border-color: #e8a1a4 !important;
  color: #000 !important;
}

.btn-success:hover,
.btn-danger:hover {
  opacity: 0.8;
}

    /* Edit mode styles */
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

    /* Additional spacing and hover effects */
    .card-body {
      padding: 1.25rem;
    }

    .card-title {
      margin-bottom: 0.75rem;
      font-weight: 600;
    }

    .card-subtitle {
      color: #6c757d !important;
      margin-bottom: 0.5rem;
    }

    .card-text {
      margin-bottom: 0.5rem;
    }

    .text-muted.small {
      font-size: 0.875rem;
    }

    /* Form button spacing */
    .card-footer form {
      margin: 0;
    }

    .card-footer .btn {
      min-width: 80px;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-custom py-3">
    <div class="container">
      <!-- Brand -->
      <a class="navbar-brand fw-bold" href="{{ route('admin.dashboard') }}">
        <img src="{{ asset('assets/finditlogo.png') }}" alt="Logo" style="height: 40px; width: auto; margin-right: 8px;">
      </a>

      <!-- Toggler (for mobile) -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Navbar Links -->
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav mx-auto">
          <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Home</a></li>
        </ul>

        <!-- Right Side -->
        <div class="d-flex align-items-center gap-2">
          <button class="btn btn-report-lost" onclick="window.location.href='{{ route('admin.review') }}'">
            For Review
          </button>
          
          <!-- Profile Dropdown -->
          <div class="dropdown ms-3">
            <img src="{{ asset('assets/adminpic.png') }}" alt="Profile" class="rounded-circle" height="40" id="profileDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item text-danger" href="#" data-bs-toggle="modal" data-bs-target="#logoutModal">Log Out</a></li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </nav>

  <!-- Success/Error Alerts -->
  @if(session('success'))
  <div class="alert alert-success alert-dismissible fade show mx-5 mt-3" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
  @endif

  @if(session('error'))
  <div class="alert alert-danger alert-dismissible fade show mx-5 mt-3" role="alert">
    {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
  @endif

  <!-- Content -->
  <div class="container mt-4"> 
    <!-- Header + Search -->
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h4>Items Pending Review</h4>
      <div class="d-flex align-items-center">
        <img src="{{ asset('assets/searchbarimage.png') }}" alt="Search" class="me-2">
        <input type="text" id="searchInput" class="form-control form-control-sm" placeholder="Search Items">
      </div>
    </div>

    <!-- Items Grid -->
    <div id="items-list" class="row g-4">
      <!-- Dynamic cards will load here -->
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Dynamic Loading and Search Script -->
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Load items dynamically
     // Load items dynamically
function loadItems() {
fetch("{{ route('admin.items-for-review-list') }}")
        .then(response => response.text())
        .then(data => {
            // Check if the response contains HTML structure (indicating a full page)
            if (data.includes('<!DOCTYPE html>') || data.includes('<html') || data.includes('<nav')) {
                console.error('Received full page instead of partial HTML. Check your controller.');
                document.getElementById("items-list").innerHTML = '<div class="col-12"><p class="text-center text-danger">Error loading items. Please refresh the page.</p></div>';
                return;
            }
            
            document.getElementById("items-list").innerHTML = data;
            applySearchFilter(); // Apply filter after loading
            addImageHoverEffects(); // Add hover effects to new images
        })
        .catch(err => {
            console.error('Failed to load items:', err);
            document.getElementById("items-list").innerHTML = '<div class="col-12"><p class="text-center text-danger">Error loading items. Please try again.</p></div>';
        });
}

      // Search filter
      function applySearchFilter() {
        const searchInput = document.getElementById('searchInput');
        if (!searchInput) return;
        
        const query = searchInput.value.trim().toLowerCase();
        document.querySelectorAll('#items-list .card-custom').forEach(card => {
          const titleElem = card.querySelector('.card-title');
          const subtitleElem = card.querySelector('.card-subtitle');
          const title = titleElem ? titleElem.textContent.toLowerCase() : '';
          const subtitle = subtitleElem ? subtitleElem.textContent.toLowerCase() : '';
          
          const matches = title.includes(query) || subtitle.includes(query);
          card.style.display = matches ? '' : 'none';
        });
      }

      // Add hover effects to images
      function addImageHoverEffects() {
        const cardImages = document.querySelectorAll('#items-list .card-img-top');
        cardImages.forEach(img => {
          img.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.05)';
          });
          img.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1)';
          });
        });
      }

      // Event listeners
      const searchInput = document.getElementById('searchInput');
      if (searchInput) {
        searchInput.addEventListener('input', applySearchFilter);
      }

      // Initial load
      loadItems();

      // Auto-refresh every 10 seconds to check for new items
      setInterval(loadItems, 10000);
    });

    // Logout functionality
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

</body>
</html>