<?php
session_start();
if (!isset($_SESSION['user_name'])) {
    header("Location: login.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script> 
    <link rel="stylesheet" href="../styles.css">
    <style>

        body{
            background:url("../assets/background.jpg");
        }
    </style>
</head>
<body>

    <!-- Top Navigation Bar -->
    <nav class="navbar navbar-expand-lg bg-light shadow-sm">
        <div class="container-fluid">
            <!-- Brand -->
            <a class="navbar-brand fw-bold" href="usersHome.php">
                <img src="../assets/download.jpg" alt="Logo" width="40" height="34" class="d-inline-block align-text-top">
                Poultry Farm Management
            </a>

            <!-- Navbar Toggler for Mobile -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navbar Links -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="usersHome.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="Products.php">Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="#">About Us</a>
                    </li>
                </ul>

                <!-- Cart Button -->
                <ul class="navbar-nav d-flex align-items-center">

                    <li class="nav-item me-2">
                        <a href="../cart&Payments/cart.php" class="btn btn-light shadow-sm">
                            <img src="../assets/cart3.svg" alt="Cart" width="30" height="24">
                        </a>
                    </li>

                    <!-- Profile Button -->
                    <li class="nav-item">
                        <button type="button" class="btn btn-dark shadow-sm px-3 fw-semibold" 
                                data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu">
                            Profile
                        </button>
                    </li>
                </ul>
                
            </div>
        </div>
    </nav>

    <!-- Sidebar -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="sidebarMenu">
        <div class="offcanvas-header bg-primary text-white">
            <h5 class="offcanvas-title fw-bold">Welcome, <?php echo $_SESSION['user_name']; ?>!</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column">
            <ul class="list-unstyled">
            <li><a href="../cart&Payments/orders.php" class="text-decoration-none d-block">My Orders History</a></li>

            </ul>
            <ul class="list-unstyled mt-auto">
                <li><a href="../logout.php" class="text-decoration-none d-block text-danger fw-semibold">Logout</a></li>
            </ul>
        </div>
    </div>

    <!-- Content Section -->
    <main class="flex-grow-1">
        <div class="position-relative overflow-hidden p-3 p-md-5 text-center">
            <div class="col-md-6 mx-auto m-5">
                <h1 class="display-3 fw-bold">Poultry Farm Management</h1>
                <h3 class="text-dark "><i>Buy our Products at Affordable Prices</i></h3>
                <div class="d-flex gap-3 justify-content-center lead fw-normal">
                    <a class="icon-link btn btn-primary" href="Products.php">Explore Products</a>
                </div>
            </div>
        </div>
    </main>
    
    <!-- Footer -->
    <footer class="footer mt-auto">
        <div class="container">
            <p>&copy; 2025 Poultry Farm Management. All rights reserved.</p>
        </div>
</footer>
</body>
</html>
