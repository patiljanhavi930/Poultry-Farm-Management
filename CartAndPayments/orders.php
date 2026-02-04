<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "mysql8";
$database = "dk_poultry";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'];

if (!$user_id) {
    die("Please log in to view your orders.");
}

// Retrieve and merge user's orders by order date
$query = $conn->prepare("
    SELECT order_date, 
           GROUP_CONCAT(product SEPARATOR ', ') AS products, 
           GROUP_CONCAT(quantity SEPARATOR ', ') AS quantities, 
           SUM(total_price) AS total_price
    FROM orders 
    WHERE user_id = ? 
    GROUP BY order_date 
    ORDER BY order_date DESC
");

$query->bind_param("i", $user_id);
$query->execute();
$result = $query->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order History</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script> 
    <link rel="stylesheet" href="../styles.css">
</head>
<body>

<nav class="navbar navbar-expand-lg bg-light shadow-sm">
        <div class="container-fluid">
            <!-- Brand -->
            <a class="navbar-brand fw-bold" href="../userLogins/usersHome.php">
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
                        <a class="nav-link fw-semibold" href="../userLogins/usersHome.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="../userLogins/Products.php">Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="#">About Us</a>
                    </li>
                </ul>

                <!-- Cart Button -->
                <ul class="navbar-nav d-flex align-items-center">

                    <li class="nav-item me-2">
                        <a href="cart.php" class="btn btn-light shadow-sm">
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

    <div class="offcanvas offcanvas-end" tabindex="-1" id="sidebarMenu">
        <div class="offcanvas-header bg-primary text-white">
            <h5 class="offcanvas-title fw-bold">Welcome, <?php echo $_SESSION['user_name']; ?>!</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column">
            <ul class="list-unstyled">
                <li><a href="orders.php" class="text-decoration-none d-block">My Orders History</a></li>
            </ul>
            <ul class="list-unstyled mt-auto">
                <li><a href="../logout.php" class="text-decoration-none d-block text-danger fw-semibold">Logout</a></li>
            </ul>
        </div>
    </div>


<div class="container my-4">
    <h2>Order History</h2>

    <?php if ($result->num_rows > 0): ?>
        <table class="table table-bordered">
            <thead class="table-success">
                <tr>
                    <th>Products</th>
                    <th>Quantities</th>
                    <th>Total (₹)</th>
                    <th>Order Date</th>
                    <th>Status</th>
                    <th>Bills</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['products']); ?></td>
                        <td><?= htmlspecialchars($row['quantities']); ?></td>
                        <td><?= htmlspecialchars($row['total_price']); ?></td>
                        <td><?= htmlspecialchars($row['order_date']); ?></td>
                        <td>Completed</td>
                        <td>
                            <a href="generate_bill.php?order_date=<?= urlencode($row['order_date']) ?>" 
                            class="btn btn-success" target="_blank">Get Bill</a>
                        </td>

                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No orders found.</p>
    <?php endif; ?>
</div>

<footer class="footer mt-auto">
        <div class="container">
            <p>&copy; 2025 Poultry Farm Management. All rights reserved.</p>
        </div>
</footer>
</body>
</html>
