<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Report Found Item - FindIT</title>

  <!-- Bootstrap & Fonts -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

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
    .btn-primary {
      background-color: #174d94 !important;
      border: none;
    }

    .btn-primary:hover {
      opacity: 0.9;
    }

    .btn-outline-primary {
      border-color: #174d94 !important;
      color: #174d94 !important;
    }

    .btn-outline-primary:hover {
      background-color: #174d94 !important;
      color: white !important;
    }

    /* =============================
       Form & Cards
    ============================= */
    .card {
      border: 1px solid #ddd;
      border-radius: 10px;
    }

    .form-label {
      color: black !important;
    }

    .form-control {
      border: 1px solid #174d94;
      color: black;
    }

    .form-control:focus {
      border-color: #174d94;
      box-shadow: 0 0 5px rgba(23, 77, 148, 0.5);
    }

    /* =============================
       Alerts
    ============================= */
    .alert-success {
      background-color: #d1e7dd;
      border-left: 4px solid #174d94;
      color: #0f5132;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-custom py-3">
  <div class="container">
    <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
      <img src="{{ asset('assets/finditlogo.png') }}" alt="Logo" style="height: 40px; width: auto; margin-right: 8px;">
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav mx-auto">
        <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('pickup-guidelines') }}">Pickup Guidelines</a></li>
      </ul>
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

<!-- Back Button -->
<div class="text-start ps-5 mb-3">
  <a href="{{ route('dashboard') }}">
    <img src="{{ asset('assets/backbutton.png') }}" class="me-2" alt="Back">
  </a>
</div>

<!-- Form Card -->
<div class="d-flex justify-content-center ms-5">
  <div class="card shadow-sm border-primary rounded-3 p-4 w-100" style="max-width: 700px;">
    <form id="reportForm" action="{{ route('report-found-item.store') }}" method="POST" enctype="multipart/form-data" novalidate>
      @csrf
      
      <div class="mb-3">
        <label class="form-label fw-medium">Student Name</label>
<input 
    type="text" 
    name="student_name" 
    class="form-control border-primary rounded-3 @error('student_name') is-invalid @enderror" 
    value="{{ old('student_name', Auth::user()->first_name . ' ' . Auth::user()->last_name) }}" 
    required
    readonly
>
        @error('student_name')
          <div class="invalid-feedback">{{ $message }}</div>
        @else
          <div class="invalid-feedback">Please enter your name.</div>
        @enderror
      </div>

      <div class="mb-3">
        <label class="form-label fw-medium">Item Name</label>
        <input type="text" name="item_name" class="form-control border-primary rounded-3 @error('item_name') is-invalid @enderror" value="{{ old('item_name') }}" required>
        @error('item_name')
          <div class="invalid-feedback">{{ $message }}</div>
        @else
          <div class="invalid-feedback">Please enter the item name.</div>
        @enderror
      </div>

      <div class="mb-3">
        <label class="form-label fw-medium">Contact Details</label>
        <input type="text" id="contact_details" name="contact_details" class="form-control border-primary rounded-3 @error('contact_details') is-invalid @enderror" value="{{ old('contact_details') }}" required>
        @error('contact_details')
          <div class="invalid-feedback">{{ $message }}</div>
        @else
          <div class="invalid-feedback">Please enter a valid email or phone number.</div>
        @enderror
      </div>

      <div class="mb-3">
        <label class="form-label fw-medium">Date</label>
        <input type="date" id="date_found" name="date_found" class="form-control border-primary rounded-3 @error('date_found') is-invalid @enderror" value="{{ old('date_found', date('Y-m-d')) }}" required>
        @error('date_found')
          <div class="invalid-feedback">{{ $message }}</div>
        @else
          <div class="invalid-feedback">Please select a valid date.</div>
        @enderror
      </div>

      <div class="mb-3">
        <label class="form-label fw-medium">Item Description</label>
        <textarea name="description" class="form-control border-primary rounded-3 @error('description') is-invalid @enderror" rows="3" required>{{ old('description') }}</textarea>
        @error('description')
          <div class="invalid-feedback">{{ $message }}</div>
        @else
          <div class="invalid-feedback">Please describe the item.</div>
        @enderror
      </div>

      <div class="mb-3">
        <label class="form-label fw-medium">Upload Photo</label>
        <input type="file" name="photo" class="form-control border-primary rounded-3 @error('photo') is-invalid @enderror" accept="image/*">
        @error('photo')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      <div class="d-flex justify-content-between mt-4">
        <button type="reset" class="btn btn-outline-primary rounded-3 px-4">Clear</button>
        <button type="submit" class="btn btn-primary rounded-3 px-4">Submit</button>
      </div>

    </form>
  </div>
</div>

<script>
  (() => {
    const form = document.getElementById('reportForm');
    const contactInput = document.getElementById('contact_details');

    form.addEventListener('submit', (event) => {
      const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      const phonePattern = /^[0-9]{7,15}$/;
      let valid = true;

      if (!emailPattern.test(contactInput.value) && !phonePattern.test(contactInput.value)) {
        contactInput.classList.add('is-invalid');
        valid = false;
      } else {
        contactInput.classList.remove('is-invalid');
      }

      if (!form.checkValidity() || !valid) {
        event.preventDefault();
        event.stopPropagation();
      }

      form.classList.add('was-validated');
    }, false);
  })();

  // Prevent future dates
  const dateInput = document.getElementById('date_found');
  const today = new Date().toISOString().split('T')[0];
  dateInput.max = today;
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
