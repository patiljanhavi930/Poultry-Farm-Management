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

// Ensure the farmer is logged in
if (!isset($_SESSION['user_name'])) {
    die("Access denied. Please log in as a farmer.");
}

$farmer_id = $_SESSION['user_id'];

// Fetch farm name
$query = "SELECT f_farmname FROM farmers WHERE f_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $farmer_id);
$stmt->execute();
$result = $stmt->get_result();
$farm = $result->fetch_assoc();
$farm_name = $farm['f_farmname'] ?? 'Unknown Farm';

// Handle product addition
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];
    $product_image = $_POST['product_image']; 

    $query = "INSERT INTO products (farmer_id, farmer_name, product_name, product_price, product_image) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("issss", $farmer_id, $farm_name, $product_name, $product_price, $product_image);
    $stmt->execute();
}

// Handle product deletion
if (isset($_GET['delete'])) {
    $product_id = $_GET['delete'];
    $query = "DELETE FROM products WHERE product_id = ? AND farmer_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $product_id, $farmer_id);
    $stmt->execute();
}

// Fetch all products by this farmer
$query = "SELECT * FROM products WHERE farmer_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $farmer_id);
$stmt->execute();
$products = $stmt->get_result();


//To fetch the sales details
//$farm_name  // Fetch dynamically based on login/session
// Use prepared statements to prevent SQL injection
$query = "SELECT * FROM orders WHERE farm_name = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $farm_name);
$stmt->execute();
$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farmer's Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script> 
    <link rel="stylesheet" href="../styles.css">
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg bg-light shadow-sm">
        <div class="container-fluid">
            <!-- Brand -->
            <a class="navbar-brand fw-bold" href="farmersHome.php">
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
                        <a class="nav-link fw-semibold" href="farmersHome.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="#">About Us</a>
                    </li>
                </ul>

                <!-- Cart Button -->
                <ul class="navbar-nav d-flex align-items-center">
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
                        <h5 class="offcanvas-title fw-bold">Welcome, Farmer <?php echo $_SESSION['user_name']; ?>!</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
                    </div>
                    <div class="offcanvas-body d-flex flex-column">
                        <ul class="list-unstyled">
                        <li><a href="farmersProducts.php" class="text-decoration-none d-block">My Products</a></li>
                        </ul>
                        <ul class="list-unstyled mt-auto">
                            <li><a href="../logout.php" class="text-decoration-none d-block text-danger fw-semibold">Logout</a></li>
                        </ul>
                    </div>
                </div>  

<!-- Welcome Section -->
<div class="container text-center my-4">
    <h2 class="fw-bold">Welcome, <?php echo htmlspecialchars($farm_name); ?></h2>
    <h5 class="text-secondary">Add or Remove Your Products</h5>
</div>

<!-- Product Form -->
<div class="container">
    <div class="card p-4 shadow-sm mx-auto" style="max-width: 500px;">
        <h4 class="text-center">Add New Product</h4>
        <form method="post">
            <div class="mb-3">
                <input type="text" class="form-control" name="product_name" placeholder="Product Name" required>
            </div>
            <div class="mb-3">
                <input type="number" step="0.01" class="form-control" name="product_price" placeholder="Price" required>
            </div>
            <div class="mb-3">
                <input type="text" class="form-control" name="product_image" placeholder="Image name & type (e.g image.jpeg)" required>
            </div>
            <button type="submit" name="add_product" class="btn btn-primary w-100">Add Product</button>
        </form>
    </div>
</div>

<!-- Product List -->
<div class="container my-4">
    <h4 class="text-center mb-3">Your Products List</h4>
    <div class="table-responsive">
        <table class="table table-bordered table-striped text-center">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Image</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $products->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['product_id']; ?></td>
                    <td><?php echo htmlspecialchars($row['product_name']); ?></td>
                    <td>₹<?php echo htmlspecialchars($row['product_price']); ?></td>
                    <td><img src="../assets/<?php echo htmlspecialchars($row['product_image']); ?>" width="50"></td>
                    <td>
                        <a href="farmersproducts.php?delete=<?php echo $row['product_id']; ?>" class="btn btn-danger btn-sm">
                            Delete
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="container my-4">
    <h4 class="text-center mb-3">Sales Report</h4>
    <div class="table-responsive">
        <table class="table table-bordered table-striped text-center">
            <thead class="table-dark">
                <tr>
                    <th>Product Name</th>
                    <th>Total Quantity Sold</th>
                    <th>Total Sales (₹)</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // SQL query to get product name, total quantity sold, and total sales for the logged-in farmer
                $query = "SELECT product, SUM(quantity) AS total_quantity, SUM(total_price) AS total_sales
                          FROM orders
                          WHERE farm_name = ?
                          GROUP BY product";
                
                $stmt = $conn->prepare($query);
                $stmt->bind_param("s", $farm_name);
                $stmt->execute();
                $result = $stmt->get_result();
                $totalAmount = 0;
                
                // Display each row in the table
                while ($row = $result->fetch_assoc()):
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['product']); ?></td>
                    <td><?php echo $row['total_quantity']; ?></td>
                    <td>₹<?php echo number_format($row['total_sales'], 2); $totalAmount += $row['total_sales'];?></td>
                </tr>
                <?php endwhile; ?>
                <tr>
                    <td><b>Total Sales Amount</b></td>
                    <td></td>
                    <td><b>₹<?php echo $totalAmount;?></b></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>



<!-- Footer -->
<footer class="bg-dark text-white text-center py-3">
    &copy; 2025 Poultry Farm Management. All rights reserved.
</footer>

</body>
</html>
