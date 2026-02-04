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

if (!isset($_SESSION['user_id'])) {
    die("Please log in to view your bill.");
}

$user_id = $_SESSION['user_id'];
$order_date = isset($_GET['order_date']) ? $_GET['order_date'] : die("Order date missing!");

// Fetch user details
$user_query = $conn->prepare("SELECT name, email FROM users WHERE id = ?");
$user_query->bind_param("i", $user_id);
$user_query->execute();
$user_result = $user_query->get_result();
$user = $user_result->fetch_assoc();

// Fetch farm name (assuming farm details are stored in a farmers table)
$farm_query = $conn->query("SELECT f_name FROM farmers LIMIT 1");
$farm = $farm_query->fetch_assoc();

// Fetch order details including delivery address
$order_query = $conn->prepare("
    SELECT GROUP_CONCAT(product SEPARATOR ', ') AS products, 
           GROUP_CONCAT(quantity SEPARATOR ', ') AS quantities, 
           SUM(total_price) AS total_price,
           address
    FROM orders 
    WHERE user_id = ? AND order_date = ?
    GROUP BY order_date, address
");

$order_query->bind_param("is", $user_id, $order_date);
$order_query->execute();
$order_result = $order_query->get_result();
$order = $order_result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bill Poultry Farm Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        h2{

            font-family:times-new-roman;
            padding:5px;
            font-weight:100;
            font-style:italic;
            color:white;
            background-color:green;
        }
    </style>
</head>
<body class="container mt-4 w-5 h-5">

    <div class="border p-4 shadow-sm">
        <h2 class="text-center">Order Bill</h2>
        <hr>

        <p><strong>Name:</strong> <?= htmlspecialchars($user['name']) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
        <p><strong>Delivered At:</strong> <?= htmlspecialchars($order['address']) ?></p>
        <p><strong>Date & Time:</strong> <?php echo $order_date;?></p>
        <p><strong>Purchased From:</strong> <?= htmlspecialchars($farm['f_name']) ?> Farm, Poultry Farm Management</p>
        
        <hr>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Products</th>
                    <th>Quantities</th>
                    <th>Total Price (₹)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><?= htmlspecialchars($order['products']) ?></td>
                    <td><?= htmlspecialchars($order['quantities']) ?></td>
                    <td><?= htmlspecialchars($order['total_price']) ?></td>
                </tr>
            </tbody>
        </table>
        <div class="text-center"><button class="btn btn-primary" onClick="window.print()" >Print</button>

        </div>
        <hr>
        <p class="text-center">Thank you for your purchase!</p>
    </div>


</body>
</html>

<?php
$conn->close();
?>
