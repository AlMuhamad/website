<?php
include '../action/config.php';
session_start();

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Admin</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .container {
            flex: 1;
        }

        footer {
            margin-top: auto;
        }
    </style>
</head>

<body>

    <?php include 'admin_navbar.php'; ?>

    <div class="container mt-5">
        <h1 class="text-center">Halaman Admin</h1>
        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">User Management</h5>
                        <p class="card-text">Add, update, or delete users.</p>
                        <a href="manage_users.php" class="btn btn-primary">Manage Users</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Menu Management</h5>
                        <p class="card-text">Add, update, or delete menu items.</p>
                        <a href="manage_menu.php" class="btn btn-primary">Manage Menu</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Order Reports</h5>
                        <p class="card-text">View order reports.</p>
                        <a href="admin_manage_transactions.php" class="btn btn-primary">View Reports</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-dark text-light">
        <div class="container py-4">
            <div class="row">
                <div class="col-md-4">
                    <h5>About Us</h5>
                    <p>
                        Di Hidden Haus, kami mengundang Anda untuk menemukan keseimbangan antara produktivitas dan
                        relaksasi, menjadikannya tujuan utama Anda untuk bekerja dan bersantai dalam kenyamanan komplek
                        perumahan kami.
                    </p>
                </div>
                <div class="col-md-4">
                    <h5>Contact Us</h5>
                    <p>Blok F.1, Jl. Bukit Cengkeh 2 No.9, Tugu, Kec. Cimanggis, Kota Depok, Jawa Barat 16451</p>
                    <p>Phone: (021) 22330058</p>
                    <p>Email: hiddenhaus@gmail.com</p>
                </div>
                <div class="col-md-4">
                    <h5>Follow Us</h5>
                    <ul class="list-inline">
                        <li class="list-inline-item"><a href="#">Facebook</a></li>
                        <li class="list-inline-item"><a href="#">Instagram </a></li>
                        <li class="list-inline-item"><a href="#">Twitter</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="container-fluid bg-secondary text-center py-2">
            <p>&copy; <?php echo date("Y"); ?> Hidden Haus Coffe&Tea | All rights reserved.</p>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>