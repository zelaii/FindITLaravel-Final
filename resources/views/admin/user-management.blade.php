<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - User Management</title>
    
    <!-- Fonts & Bootstrap -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        /* =============================
           Global Styles
        ============================= */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #F6F9FF;
            color: #333;
            line-height: 1.5;
        }

        /* =============================
           Navbar
        ============================= */
        .navbar {
            background-color: #fff;
            border-bottom: 2px solid #174D94;
            padding: 12px 40px;
        }

        .navbar-nav {
            margin-left: 250px !important;
        }

        .navbar-brand,
        .nav-link {
            color: #174D94 !important;
            font-weight: 200;
            font-size: 16px;
        }

        .nav-link:hover {
            text-decoration: underline;
        }

        .btn-report-lost {
            background-color: #174D94 !important;
            color: #fff !important;
            border: none;
            padding: 6px 14px;
            border-radius: 6px;
            font-weight: 500;
        }

        /* =============================
           Page Header / Title Bar
        ============================= */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 1px;
        }

        .title-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .title-section h2 {
            font-size: 24px;
            font-weight: 600;
            color: #174D94;
        }

        .user-count {
            color: #707070;
            font-weight: 500;
        }

        /* =============================
           Search Bar + Actions
        ============================= */
        .actions-section {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .search-bar {
            display: flex;
            align-items: center;
            background: #fff;
            border: 1px solid #174D94;
            border-radius: 8px;
            padding: 6px 12px;
            min-width: 280px;
        }

        .search-bar input {
            border: none;
            outline: none;
            font-size: 15px;
            background: transparent;
            width: 100%;
            color: #174D94;
        }

        .search-bar input::placeholder {
            color: #707070;
        }

        .search-icon {
            color: #707070;
            font-size: 16px;
        }

        .edit-users-btn {
            background-color: #174D94;
            color: #fff;
            padding: 8px 16px;
            border-radius: 6px;
            font-weight: 500;
            font-size: 14px;
            border: none;
            cursor: pointer;
        }

        /* =============================
           User Table
        ============================= */
        .user-table {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        }

        .table-header {
            display: grid;
            grid-template-columns: 50px 60px 1fr 120px 140px 140px 50px;
            padding: 15px 20px;
            background: #F8F9FA;
            font-weight: 600;
            color: #174D94;
            font-size: 14px;
            border-bottom: 1px solid #e0e0e0;
        }

        .user-row {
            display: grid;
            grid-template-columns: 50px 60px 1fr 120px 140px 140px 50px;
            align-items: center;
            padding: 15px 20px;
            border-bottom: 1px solid #f0f0f0;
            transition: background 0.2s ease;
        }

        .user-row:hover {
            background: #f6faff;
        }

        .user-row:last-child {
            border-bottom: none;
        }

        /* =============================
           User Row Content
        ============================= */
        .checkbox {
            width: 16px;
            height: 16px;
            border: 2px solid #ddd;
            border-radius: 3px;
            cursor: pointer;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #DAEAFF;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #174D94;
            font-weight: 600;
            font-size: 16px;
        }

        .user-info {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .user-name {
            font-weight: 600;
            color: #333;
            font-size: 16px;
        }

        .user-email {
            color: #707070;
            font-size: 14px;
            text-decoration: underline;
        }

        .role-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            text-align: center;
        }

        .role-participant {
            background-color: #DAEAFF;
            color: #174D94;
        }

        .role-admin {
            background-color: #174D94;
            color: white;
        }

        .date-text {
            color: #707070;
            font-size: 14px;
        }
       .menu-container {
    position: relative; /* allow absolute dropdown positioning */
}

.menu-dropdown {
    display: none;
    position: absolute;
    right: 0;
    top: 28px; /* move BELOW the 3 dots */
    background: #fff;
    width: 160px;
    border-radius: 8px;
    border: 1px solid #ddd;
    box-shadow: 0px 4px 12px rgba(0,0,0,0.15);
    z-index: 20;
    padding: 6px 0;
}



        .menu-btn {
            background: none;
            border: none;
            cursor: pointer;
            padding: 5px;
            color: #707070;
            font-size: 18px;
        }

        .menu-btn:hover {
            color: #174D94;
        }

        /* =============================
           Responsive Design
        ============================= */
        @media (max-width: 768px) {
            .title-bar {
                flex-direction: column;
                align-items: flex-start;
            }

            .search-bar {
                min-width: 100%;
            }

            .table-header {
                display: none;
            }

            .user-row {
                display: flex;
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
                padding: 20px;
            }

            .access-text {
                margin-left: -30px;
                min-width: 80px;
                text-align: left;
            }
        }
    </style>
</head>
<body>

    <!-- Navigation Bar -->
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
                    <li class="nav-item"><a class="nav-link active" href="{{ route('admin.users') }}">Users</a></li>
                </ul>

                <!-- Profile Dropdown -->
                <div class="dropdown ms-5">
                    <img src="{{ asset('assets/adminpic.png') }}" alt="Profile" class="rounded-circle" height="40" 
                         id="profileDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">

                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="#" data-bs-toggle="modal" data-bs-target="#logoutModal">Log Out</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mt-4">
        <!-- Title Bar -->
        <div class="title-bar d-flex justify-content-between align-items-center mb-3">
            <h2>All Users <span class="user-count" id="user-count">{{ $users->count() }}</span></h2>
            <div class="actions-section d-flex align-items-center gap-2">
                <div class="search-bar d-flex align-items-center">
                    <span class="search-icon me-2">🔍</span>
                    <input type="text" id="searchInput" class="form-control form-control-sm" placeholder="Search Users">
                </div>
            </div>
        </div>

        <!-- User Table -->
        <div class="user-table">
            <!-- Table Header -->
            <div class="table-header">
                <div></div>
                <div></div>
                <div>Name</div>
                <div>Access</div>
                <div>Date Added</div>
                <div></div>
            </div>

            <div id="user-rows">
    @forelse($users as $user)

        @php
            $initials = strtoupper(substr($user->first_name, 0, 1) . substr($user->last_name, 0, 1));
            $fullName = $user->first_name . ' ' . $user->last_name;
            $access = $user->is_admin ? 'Admin' : 'Participant';
            $dateAdded = $user->created_at->format('M. j, Y');
            $lastActive = $user->last_active ? $user->last_active->format('M. j, Y') : '--';
        @endphp

        <div class="user-row">
            
            <div class="user-select">
                <input type="checkbox">
            </div>

            <div class="user-avatar">{{ $initials }}</div>

            <div class="user-info">
                <div class="user-name">{{ $fullName }}</div>
                <div class="user-email">{{ $user->email }}</div>
            </div>

            <div class="access-badge {{ strtolower($access) }}">
                {{ $access }}
            </div>

            <div class="text-col">{{ $lastActive }}</div>

            <div class="text-col">{{ $dateAdded }}</div>

            <!-- Three-dot menu -->
            <div class="menu-container">
                <button class="menu-btn">⋮</button>

                <div class="menu-dropdown">

                  @if($user->is_blocked)
<form action="{{ route('admin.unblock-user', $user->id) }}" method="POST" onsubmit="event.stopPropagation();">
    @csrf
    <button type="submit" class="dropdown-item">Unblock</button>
</form>
@else
<form action="{{ route('admin.block-user', $user->id) }}" method="POST" onsubmit="event.stopPropagation();">
    @csrf
    <button type="submit" class="dropdown-item">Block</button>
</form>
@endif



                </div>
            </div>

        </div>

    @empty
        <div class="text-center py-4">No users found.</div>
    @endforelse
</div>


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Search Filter Script -->
    <script>
        document.getElementById("searchInput").addEventListener("keyup", function() {
            let filter = this.value.toLowerCase();
            let rows = document.querySelectorAll("#user-rows .user-row");

            rows.forEach(row => {
                let name = row.querySelector(".user-name").textContent.toLowerCase();
                let email = row.querySelector(".user-email").textContent.toLowerCase();
                row.style.display = (name.includes(filter) || email.includes(filter)) ? "" : "none";
            });
        });
    </script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    document.querySelectorAll(".menu-btn").forEach(btn => {
        btn.addEventListener("click", function (e) {
            e.stopPropagation();
            const dropdown = this.nextElementSibling;

            // Close others
            document.querySelectorAll(".menu-dropdown").forEach(dd => {
                if (dd !== dropdown) dd.style.display = "none";
            });

            dropdown.style.display =
                dropdown.style.display === "block" ? "none" : "block";
        });
    });

    document.addEventListener("click", () => {
        document.querySelectorAll(".menu-dropdown").forEach(dd => dd.style.display = "none");
    });

});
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

</body>
</html>