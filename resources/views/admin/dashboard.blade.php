<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FindIT - Lost & Found (Admin)</title>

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
    .btn-edit-mode {
  background-color: #CBF3BB !important;
  color: #000 !important;
  border-color: #CBF3BB !important;
}

.btn-edit-mode:hover {
  background-color: #b0e0a3 !important;
  border-color: #b0e0a3 !important;
  color: #000 !important;
}

    .btn-report-lost:hover {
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

    .card-custom * {
      color: black !important;
    }

    /* =============================
       Search Bar
    ============================= */
    .form-control-sm {
      border: 1px solid #174d94;
      color: black;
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
      color: black !important;
    }

    .card-select {
      position: absolute;
      top: 10px;
      right: 10px;
      transform: scale(1.2);
      display: none;
    }
    
    .edit-mode .card-select {
      display: block;
    }

    #items-list img:hover {
      transform: scale(1.03);
      transition: transform 0.2s ease-in-out;
    }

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
      <a class="navbar-brand fw-bold" href="{{ route('admin.dashboard') }}">
        <img src="{{ asset('assets/finditlogo.png') }}" alt="Logo" style="height: 40px; width: auto; margin-right: 8px;">
      </a>

      <!-- Toggler -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Navbar Links -->
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav mx-auto">
          <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Home</a></li>
         <li class="nav-item"><a class="nav-link" href="{{ route('admin.users') }}">Users</a></li>

        </ul>

        <!-- Right Side -->
        <div class="d-flex align-items-center gap-2">
          <button class="btn btn-report-lost" id="editDeleteBtn">
            Mark as Claimed
          </button>
          <button class="btn btn-report-lost" onclick="window.location.href='{{ route('admin.review') }}'">
            For Review
          </button>

          <!-- Profile Dropdown -->
          <div class="dropdown ms-3">
            <img src="{{ asset('assets/adminpic.png') }}" alt="Profile" class="rounded-circle" height="40" id="profileDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                            <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#logoutModal">Notifications</a></li>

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
          <div class="card card-custom shadow-sm mb-4 position-relative" data-id="{{ $item->id }}">
            <input type="checkbox" class="form-check-input card-select" 
                   onchange="updateSelection({{ $item->id }}, this.checked)">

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
              <small class="text-muted">Approved: {{ $item->date_approved->format('M j, Y g:i A') }}</small>
            </div>
          </div>
        </div>
      @empty
        <div class="col-12">
          <p class="text-center">No approved items yet.</p>
        </div>
      @endforelse
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Edit Mode, Search, and Claim Script -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        let editMode = false;
        let selectedIds = new Set();

        const editDeleteBtn = document.getElementById('editDeleteBtn');
        const itemsList = document.getElementById('items-list');
        const searchInput = document.getElementById('searchInput');

        if (!editDeleteBtn || !itemsList) {
            console.warn('Missing #editDeleteBtn or #items-list in DOM.');
            return;
        }

        // Initial button label
        editDeleteBtn.textContent = 'Mark as Claimed';

        // Button click handler: enter edit mode OR perform claim
        editDeleteBtn.addEventListener('click', () => {
            if (!editMode) {
                enterEditMode();
            } else {
                handleClaim();
            }
        });

        // Enter edit mode: show checkboxes and reset selection
       function enterEditMode() {
    editMode = true;
    selectedIds.clear();
    updateButtonText();
    document.querySelectorAll('.card-custom').forEach(card => card.classList.add('edit-mode'));
    attachCheckboxHandlers();
    // Add edit mode class to button
    editDeleteBtn.classList.add('btn-edit-mode');
}

        // Exit edit mode
       function exitEditMode() {
    editMode = false;
    selectedIds.clear();
    editDeleteBtn.textContent = 'Mark as Claimed';
    document.querySelectorAll('.card-custom').forEach(card => {
        card.classList.remove('edit-mode');
        const cb = card.querySelector('.card-select');
        if (cb) cb.checked = false;
    });
    // Remove edit mode class from button
    editDeleteBtn.classList.remove('btn-edit-mode');
}

        // Claim flow
        function handleClaim() {
            if (selectedIds.size === 0) {
                alert('Please select at least one item to mark as claimed.');
                return;
            }
            if (!confirm(`Mark ${selectedIds.size} item(s) as claimed?`)) return;

            const ids = Array.from(selectedIds);
            
            fetch('{{ route("admin.mark-as-claimed") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ ids: ids })
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    alert('Items marked as claimed successfully.');
                    exitEditMode();
                    loadItems();
                } else {
                    alert('Error: Mark as claimed failed');
                }
            })
            .catch(err => alert('Request failed: ' + err));
        }

        // Update selection
        function updateSelection(id, checked) {
            if (!id) return;
            if (checked) selectedIds.add(String(id));
            else selectedIds.delete(String(id));
            updateButtonText();
        }

        function updateButtonText() {
            if (!editMode) {
                editDeleteBtn.textContent = 'Mark as Claimed';
                return;
            }
            const n = selectedIds.size;
            editDeleteBtn.textContent = n > 0 ? `Mark as Claimed (${n})` : 'Mark as Claimed';
        }

        // Attach checkbox handlers
        function attachCheckboxHandlers() {
            document.querySelectorAll('.card-select').forEach(cb => {
                const newCb = cb.cloneNode(true);
                cb.parentNode.replaceChild(newCb, cb);
                const id = getIdFromCheckbox(newCb);
                newCb.checked = selectedIds.has(String(id));
                newCb.addEventListener('change', (e) => updateSelection(id, e.target.checked));
            });
        }

        function getIdFromCheckbox(cb) {
            return cb.dataset.id ||
                   cb.getAttribute('data-id') ||
                   (cb.closest('.card-custom') && cb.closest('.card-custom').dataset.id) ||
                   null;
        }

        // Load items dynamically
        function loadItems() {
            fetch('{{ route("admin.get-approved-items") }}')
                .then(res => res.text())
                .then(html => {
                    itemsList.innerHTML = html;
                    attachCheckboxHandlers();
                    if (editMode) {
                        document.querySelectorAll('.card-custom').forEach(card => card.classList.add('edit-mode'));
                    }
                    applySearchFilter();
                })
                .catch(err => console.error('Failed to load items:', err));
        }

        // Search filter
        function applySearchFilter() {
            if (!searchInput) return;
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

        window.updateSelection = updateSelection;

        // Add hover effects for images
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