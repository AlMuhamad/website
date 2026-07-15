<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <a class="navbar-brand" href="index.php">Hidden Haus Coffee&tea</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ml-auto">
            <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="menu.php">Menu</a></li>
            <li class="nav-item"><a class="nav-link" href="cart.php">Cart</a></li>
            <?php if (isset($_SESSION['user_id'])): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown"
                        aria-haspopup="true" aria-expanded="false">
                        Account
                    </a>
                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">
                        <a class="dropdown-item" href="profile.php">Profile</a>
                        <a class="dropdown-item" href="change_password.php">Change Password</a>
                        <a class="dropdown-item" href="history.php">Transaction History</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="logout.php">Logout</a>
                    </div>
                </li>
                <?php if ($_SESSION['role'] == 'admin'): ?>
                    <li class="nav-item"><a class="nav-link" href="admin.php">Admin Panel</a></li>
                <?php endif; ?>
            <?php else: ?>
                <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>

<!-- Custom CSS -->
<style>
    .navbar-dark .navbar-nav .nav-link {
        color: rgba(255, 255, 255, 0.75);
        transition: color 0.3s;
    }

    .navbar-dark .navbar-nav .nav-link:hover,
    .navbar-dark .navbar-nav .nav-link:focus {
        color: rgba(255, 255, 255, 0.95);
    }

    .navbar-brand {
        font-size: 1.5em;
        font-weight: bold;
        color: #fff;
        transition: color 0.3s;
    }

    .navbar-brand:hover,
    .navbar-brand:focus {
        color: #ccc;
    }

    .nav-item.active .nav-link {
        color: #fff;
        background-color: #333;
        border-radius: 5px;
    }

    .nav-item .dropdown-menu {
        background-color: #333;
        border: none;
    }

    .nav-item .dropdown-item {
        color: #fff;
        transition: background-color 0.3s, color 0.3s;
    }

    .nav-item .dropdown-item:hover,
    .nav-item .dropdown-item:focus {
        color: #333;
        background-color: #fff;
    }
</style>