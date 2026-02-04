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

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'] ?? 'User';

// Generate CSRF token if not set
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Handle add to cart or buy now action
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action'], $_GET['product_id'], $_GET['quantity'], $_GET['csrf_token'])) {
    $product_id = filter_input(INPUT_GET, 'product_id', FILTER_VALIDATE_INT);
    $quantity = filter_input(INPUT_GET, 'quantity', FILTER_VALIDATE_INT);
    $action = $_GET['action'];
    $csrf_token = $_GET['csrf_token'];

    // Validate CSRF token
    if ($csrf_token !== $_SESSION['csrf_token']) {
        die("Invalid CSRF token.");
    }

    if ($product_id && $quantity > 0) {
        // Fetch product details
        $query = $conn->prepare("SELECT product_name, product_price, farmer_name, product_image FROM products WHERE product_id = ?");
        $query->bind_param("i", $product_id);
        $query->execute();
        $result = $query->get_result();
        $product = $result->fetch_assoc();

        if ($product) {
            $product_name = $product['product_name'];
            $price = $product['product_price'];
            $farmName = $product['farmer_name'];

            // Check if the product is already in the cart
            $query = $conn->prepare("SELECT id FROM cart WHERE user_id = ? AND id = ?");
            $query->bind_param("ii", $user_id, $product_id);
            $query->execute();
            $result = $query->get_result();

            if ($result->num_rows > 0) {
                $query = $conn->prepare("UPDATE cart SET quantity = quantity + ? WHERE user_id = ? AND id = ?");
                $query->bind_param("iii", $quantity, $user_id, $product_id);
            } else {
                $query = $conn->prepare("INSERT INTO cart (user_id, id, product, price, quantity, farmer_name) VALUES (?, ?, ?, ?, ?, ?)");
                $query->bind_param("iisdis", $user_id, $product_id, $product_name, $price, $quantity, $farmName);

            }
            $query->execute();

            if ($action === "buy_now") {
                header("Location: ../cart&Payments/cart.php");
                exit();
            } else {
                echo "success";
                exit();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>

<nav class="navbar navbar-expand-lg bg-light shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="usersHome.php">
            <img src="../assets/download.jpg" alt="Logo" width="40" height="34" class="d-inline-block align-text-top">
            Poultry Farm Management
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link fw-semibold" href="usersHome.php">Home</a></li>
                <li class="nav-item"><a class="nav-link fw-semibold" href="Products.php">Products</a></li>
                <li class="nav-item"><a class="nav-link fw-semibold" href="#">About Us</a></li>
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
        <h5 class="offcanvas-title fw-bold">Welcome, <?= htmlspecialchars($user_name); ?>!</h5>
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

<div class="container">
    <div class="row">
        <?php
        $query = "SELECT * FROM products";
        $result = $conn->query($query);

        while ($row = $result->fetch_assoc()):
        ?>
            <div class='col-md-4'>
                <div class='card m-auto my-4 shadow p-1' style='width: 18rem; border:2px solid green;'>
                    <img src='../assets/<?= htmlspecialchars($row['product_image']); ?>' class='card-img-top p-1 rounded-3' alt='Product' height='200px'>
                    <div class='card-body'>
                        <h5 class='card-title m-0'><?= htmlspecialchars($row['product_name']); ?></h5>
                        <p class='card-text'>Farm: <b><?= htmlspecialchars($row['farmer_name']); ?></b></p>
                        <p class='card-text'>Price: <b><?= htmlspecialchars($row['product_price']); ?>₹</b></p>
                        <a href="#" onclick="addToCart(<?= $row['product_id']; ?>)" class='btn btn-primary'>Add To Cart</a>
                        <a href='products.php?action=buy_now&product_id=<?= $row['product_id']; ?>&quantity=1&csrf_token=<?= $_SESSION['csrf_token']; ?>' class='btn btn-warning'>Buy Now</a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<script>
function addToCart(productId) {
    fetch(`products.php?action=add_to_cart&product_id=${encodeURIComponent(productId)}&quantity=1&csrf_token=<?= $_SESSION['csrf_token']; ?>`)
        .then(response => response.text())
        .then(data => {
            alert(data.trim() === "success" ? "Product added to cart!" : "Failed to add product.");
        })
        .catch(error => console.error("Error:", error));
}
</script>

    <footer class="footer mt-auto">
        <div class="text-center">
            <p>&copy; 2025 Poultry Farm Management. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
