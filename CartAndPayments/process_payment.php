<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "mysql8";
$database = "dk_poultry";

// Establish database connection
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
$payment_method = $_POST['payment_method'] ?? 'cod'; // Default to COD
$address = trim($_POST['address']); // Get the entered address

// Retrieve cart items for the user
$cartQuery = $conn->prepare("SELECT product, price, quantity,farmer_name, (price * quantity) AS total_price FROM cart WHERE user_id = ?");
$cartQuery->bind_param("i", $user_id);
$cartQuery->execute();
$cartResult = $cartQuery->get_result();

if ($cartResult->num_rows > 0) {
    $orderDate = date('Y-m-d H:i:s'); // Current timestamp

    // Insert each cart item into the orders table, including address
    $insertOrder = $conn->prepare("INSERT INTO orders (user_id, product, price, quantity, total_price, address, order_date,farm_name) VALUES (?, ?, ?, ?, ?, ?, ?,?)");

    while ($row = $cartResult->fetch_assoc()) {
        $product = $row['product'];
        $price = $row['price'];
        $quantity = $row['quantity'];
        $total_price = $row['total_price'];
        $farm_name = $row['farmer_name'];

        $insertOrder->bind_param("isiiisss", $user_id, $product, $price, $quantity, $total_price, $address, $orderDate,$farm_name);
        $insertOrder->execute();
    }
    $insertOrder->close();

    // Remove items from the cart
    $deleteCart = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
    $deleteCart->bind_param("i", $user_id);
    $deleteCart->execute();
    $deleteCart->close();

    // Redirect to orders page with success message
    echo "<script>
            alert('Order placed successfully!');
            window.location.href = 'orders.php';
          </script>";
    exit();
} else {
    echo "Your cart is empty.";
}

$conn->close();
?>
