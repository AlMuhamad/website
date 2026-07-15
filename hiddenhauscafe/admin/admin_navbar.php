<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <a class="navbar-brand" href="admin_dashboard.php">Halaman Admin</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ml-auto">
            <li class="nav-item">
                <a class="nav-link" href="admin_dashboard.php">Home</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="admin_manage_users.php">Manage Users</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="admin_manage_menu.php">Manage Menu</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="admin_manage_transactions.php">Order Reports</a>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown"
                    aria-haspopup="true" aria-expanded="false">
                    Admin
                </a>
                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                    <a class="dropdown-item" href="admin_profile.php">Profile</a>
                    <a class="dropdown-item" href="admin_change_password.php">Change Password</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="../logout.php">Logout</a>
                </div>
            </li>
        </ul>
    </div>
</nav>

<!-- Custom CSS -->
<style>
    .navbar-dark .navbar-nav .nav-link {
        color: rgba(255, 255, 255, 0.75);
    }

    .navbar-dark .navbar-nav .nav-link:hover,
    .navbar-dark .navbar-nav .nav-link:focus {
        color: rgba(255, 255, 255, 0.95);
    }

    .navbar-brand {
        font-size: 1.5em;
        font-weight: bold;
        color: #ffffff;
    }

    .nav-item.active .nav-link {
        color: #fff;
        background-color: #007bff;
        border-radius: 5px;
    }

    .nav-item .dropdown-menu {
        background-color: #343a40;
        border: none;
    }

    .nav-item .dropdown-item {
        color: #ffffff;
    }

    .nav-item .dropdown-item:hover,
    .nav-item .dropdown-item:focus {
        color: #343a40;
        background-color: #ffffff;
    }
</style>