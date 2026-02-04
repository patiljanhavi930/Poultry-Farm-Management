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

// Ensure the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$user_id = $_SESSION['user_id'];

// Add or update quantity
if (isset($_GET['product'], $_GET['price'], $_GET['quantity'], $_GET['farmer_name'])) {
    $product = $_GET['product'];
    $price = $_GET['price'];
    $quantity = $_GET['quantity'];
    $farmer_name = $_GET['farmer_name']; // New field for farm name

    $query = $conn->prepare("INSERT INTO cart (user_id, product, price, quantity, farmer_name) 
                             VALUES (?, ?, ?, ?, ?) 
                             ON DUPLICATE KEY UPDATE quantity = quantity + VALUES(quantity)");
    $query->bind_param("isdss", $user_id, $product, $price, $quantity, $farmer_name);
    $query->execute();
    header("Location: cart.php");
    exit();
}

// Remove item from cart
if (isset($_GET['remove'])) {
    $product = $_GET['remove'];
    $query = $conn->prepare("DELETE FROM cart WHERE user_id = ? AND product = ?");
    $query->bind_param("is", $user_id, $product);
    $query->execute();
    header("Location: cart.php");
    exit();
}

// Clear entire cart
if (isset($_GET['clear'])) {
    $query = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
    $query->bind_param("i", $user_id);
    $query->execute();
    header("Location: cart.php");
    exit();
}

// Update quantity
if (isset($_GET['update'], $_GET['product'])) {
    $product = $_GET['product'];
    $change = $_GET['update'] === 'increase' ? 1 : -1;
    
    $query = $conn->prepare("UPDATE cart SET quantity = quantity + ? WHERE user_id = ? AND product = ?");
    $query->bind_param("iis", $change, $user_id, $product);
    $query->execute();
    
    // Remove product if quantity reaches zero
    $query = $conn->prepare("DELETE FROM cart WHERE user_id = ? AND product = ? AND quantity <= 0");
    $query->bind_param("is", $user_id, $product);
    $query->execute();
    
    header("Location: cart.php");
    exit();
}

// Retrieve cart items
$query = $conn->prepare("SELECT product, price, quantity, farmer_name FROM cart WHERE user_id = ?");
$query->bind_param("i", $user_id);
$query->execute();
$result = $query->get_result();

$cart_items = [];
$total = 0;
while ($row = $result->fetch_assoc()) {
    $cart_items[] = $row;
    $total += $row['price'] * $row['quantity'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>

<nav class="navbar navbar-expand-lg bg-light shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="../userLogins/usersHome.php">
            <img src="../assets/download.jpg" alt="Logo" width="40" height="34" class="d-inline-block align-text-top">
            Poultry Farm Management
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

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

            <ul class="navbar-nav d-flex align-items-center">
                <li class="nav-item me-2">
                    <a href="../cart&Payments/cart.php" class="btn btn-light shadow-sm">
                        <img src="../assets/cart3.svg" alt="Cart" width="30" height="24">
                    </a>
                </li>
                <li class="nav-item">
                    <button type="button" class="btn btn-dark shadow-sm px-3 fw-semibold" 
                            data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu">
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
            <li><a href="logout.php" class="text-decoration-none d-block text-danger fw-semibold">Logout</a></li>
        </ul>
    </div>
</div>

<div class="container my-4">
    <h2 class="text-center">Shopping Cart</h2>

    <?php if (!empty($cart_items)): ?>
        <table class="table table-bordered table-hover">
            <thead class="table-success">
                <tr>
                    <th>Product</th>
                    <th>Farm Name</th>
                    <th>Price (₹)</th>
                    <th>Quantity</th>
                    <th>Subtotal (₹)</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cart_items as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['product']); ?></td>
                        <td><?= htmlspecialchars($item['farmer_name']); ?></td>
                        <td><?= htmlspecialchars($item['price']); ?></td>
                        <td>
                            <a href="cart.php?update=decrease&product=<?= urlencode($item['product']); ?>" class="btn btn-sm btn-outline-secondary">-</a>
                            <?= htmlspecialchars($item['quantity']); ?>
                            <a href="cart.php?update=increase&product=<?= urlencode($item['product']); ?>" class="btn btn-sm btn-outline-secondary">+</a>
                        </td>
                        <td><?= $item['price'] * $item['quantity']; ?></td>
                        <td>
                            <a href="cart.php?remove=<?= urlencode($item['product']); ?>" class="btn btn-danger btn-sm">Remove</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <h4 class="text-center">Total Amount: ₹<?= $total; ?></h4>
        <div class="d-flex justify-content-between">
            <a href="cart.php?clear=true" class="btn btn-warning">Clear Cart</a>
            <a href="checkout.php" class="btn btn-success">Proceed to Checkout</a>
        </div>
    <?php else: ?>
        <p class="text-center text-muted">Your cart is empty.</p>
        <div class="d-flex gap-3 justify-content-center lead fw-normal">
            <a class="icon-link btn btn-primary" href="../userLogins/Products.php">Explore Products</a>
        </div>
    <?php endif; ?>
</div>

<footer class="footer mt-auto"><p>&copy; 2025 Poultry Farm Management. All rights reserved.</p></footer>
</body>
</html>
