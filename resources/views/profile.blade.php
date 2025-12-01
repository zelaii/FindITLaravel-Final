<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FindIT - Profile</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
        }

        /* Navbar Styles */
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

        /* Buttons */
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

        /* Profile Styles */
        .profile-container {
            max-width: 600px;
            margin: 50px auto;
            background-color: white;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .profile-pic {
            width: 130px;
            height: 130px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid #1c2b4a;
            transition: 0.3s;
        }

        .profile-pic:hover {
            transform: scale(1.05);
        }

        .edit-btn {
            background-color: #1c2b4a;
            color: white;
            border: none;
        }

        .edit-btn:hover {
            background-color: #253b67;
        }

        .save-btn {
            background-color: #198754;
            color: white;
            border: none;
        }

        .save-btn:hover {
            background-color: #157347;
        }

        #fileInput {
            display: none;
        }

        .back-button {
            transition: transform 0.2s ease-in-out;
        }

        .back-button:hover {
            transform: translateX(-5px);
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
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="#" data-bs-toggle="modal" data-bs-target="#logoutModal">Log Out</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Back Button -->
    <div class="container mt-3">
        <a href="{{ route('dashboard') }}" class="text-decoration-none back-button">
            <img src="{{ asset('assets/backbutton.png') }}" class="me-2" alt="Back" style="height: 24px;">
            <span class="text-primary fw-medium">Back to Dashboard</span>
        </a>
    </div>

    <!-- Profile Section -->
    <div class="profile-container text-center">
        <h3 class="mb-4 fw-bold" style="color: #1c2b4a;">My Profile</h3>

        <!-- Success/Error Messages -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Profile Form - FIXED: Removed duplicate profile picture section -->
        <form id="profileForm" method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="text-start mt-4">
            @csrf
            @method('PUT')

            <!-- Profile Picture Section - ONLY ONE -->
            <div class="mb-3 text-center">
               <img 
    id="profilePic"
    src="{{ Auth::user()->profile_pic ? Storage::url('profile-uploads/' . Auth::user()->profile_pic) : asset('assets/profilepicuser.png') }}" 
    alt="Profile Picture"
    class="profile-pic mb-2"
>
                
                <input type="file" id="fileInput" name="profile_picture" accept="image/*">
                
                <div>
                    <button type="button" class="btn btn-sm mt-2 edit-btn" onclick="document.getElementById('fileInput').click()">
                        Change Picture
                    </button>
                </div>
                
                <!-- File name display -->
                <div id="fileName" class="small text-muted mt-1"></div>
                
                @error('profile_picture')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- User Info Fields -->
            <div class="mb-3">
                <label for="first_name" class="form-label fw-semibold">First Name</label>
                <input type="text" class="form-control @error('first_name') is-invalid @enderror" name="first_name" id="first_name" value="{{ old('first_name', $user->first_name) }}">
                @error('first_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="last_name" class="form-label fw-semibold">Last Name</label>
                <input type="text" class="form-control @error('last_name') is-invalid @enderror" name="last_name" id="last_name" value="{{ old('last_name', $user->last_name) }}">
                @error('last_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Student ID</label>
                <input type="text" class="form-control" value="{{ $user->student_id }}" disabled>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" class="form-control" value="{{ $user->email }}" disabled>
            </div>

            <div class="d-flex justify-content-end">
                <button type="submit" class="btn save-btn px-4" id="submitBtn">Save Changes</button>
            </div>
        </form>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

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
        const fileInput = document.getElementById("fileInput");
        const profilePic = document.getElementById("profilePic");
        const profilePicNav = document.getElementById("profilePicNav");
        const fileNameDisplay = document.getElementById("fileName");
        const submitBtn = document.getElementById("submitBtn");

        // Preview the image before upload
        fileInput.addEventListener("change", function () {
            const file = this.files[0];
            if (file) {
                // Validate file size (2MB)
                if (file.size > 2 * 1024 * 1024) {
                    alert('File size must be less than 2MB');
                    this.value = '';
                    fileNameDisplay.textContent = '';
                    return;
                }

                // Validate file type
                const validTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif', 'image/webp'];
                if (!validTypes.includes(file.type)) {
                    alert('Please select a valid image file (JPEG, PNG, JPG, GIF, WEBP)');
                    this.value = '';
                    fileNameDisplay.textContent = '';
                    return;
                }

                // Show file name
                fileNameDisplay.textContent = 'Selected: ' + file.name;

                // Preview image
                const reader = new FileReader();
                reader.onload = function (e) {
                    profilePic.src = e.target.result;
                    // Also update navbar profile picture preview
                    if (profilePicNav) {
                        profilePicNav.src = e.target.result;
                    }
                };
                reader.readAsDataURL(file);
            } else {
                fileNameDisplay.textContent = '';
            }
        });

        // Show loading state on form submission
        document.getElementById('profileForm').addEventListener('submit', function(e) {
            if (submitBtn) {
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Saving...';
                submitBtn.disabled = true;
            }
        });

        // Intercept logout form submission
        document.getElementById('logoutForm').addEventListener('submit', function(e) {
            const logoutModal = bootstrap.Modal.getInstance(document.getElementById("logoutModal"));
            if (logoutModal) logoutModal.hide();
        });

        // Refresh profile pictures after successful update
        @if(session('success'))
            console.log('Profile updated successfully, refreshing images...');
            // Force refresh of profile pictures
            setTimeout(() => {
                const timestamp = new Date().getTime();
                const profilePics = document.querySelectorAll('#profilePic, #profilePicNav');
                
                profilePics.forEach(img => {
                    // Create new image source with timestamp to bypass cache
                    const currentSrc = img.src.split('?')[0];
                    img.src = currentSrc + '?t=' + timestamp;
                });
                
                // Re-enable submit button if still disabled
                if (submitBtn && submitBtn.disabled) {
                    submitBtn.innerHTML = 'Save Changes';
                    submitBtn.disabled = false;
                }
            }, 1000);
        @endif

        // Debug: Check if images are loading properly
        window.addEventListener('load', function() {
            console.log('Profile pic src:', profilePic.src);
            console.log('Nav profile pic src:', profilePicNav ? profilePicNav.src : 'Not found');
        });
    </script>

</body>
</html>