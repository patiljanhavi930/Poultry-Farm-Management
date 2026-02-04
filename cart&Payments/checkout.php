<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

// Database connection
$servername = "localhost";
$username = "root";
$password = "mysql8";
$database = "dk_poultry";

$conn = new mysqli($servername, $username, $password, $database);


$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'] ?? 'User';
$user_email = $_SESSION['user_email'] ?? 'Not Provided';

// Fetch cart items for the logged-in user
$query = "SELECT id, product, price, quantity, farmer_name 
          FROM cart 
          WHERE user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$cart_items = [];
$total_amount = 0;
while ($row = $result->fetch_assoc()) {
    $cart_items[] = $row;
    $total_amount += $row['price'] * $row['quantity'];
}
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>

<div class="container mt-4">
    <h2 class="text-center">Checkout</h2>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card p-3 shadow-sm">
                <h5>Customer Details</h5>
                <p><strong>Name:</strong> <?php echo htmlspecialchars($user_name); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($user_email); ?></p>

                <h5 class="mt-3">Order Summary</h5>
                <ul class="list-group">
                    <?php foreach ($cart_items as $item): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <?php echo htmlspecialchars($item['product']) . " (Farmer: " . htmlspecialchars($item['farmer_name']) . ")"; ?>
                            <span><?php echo $item['quantity'] . ' x ₹' . $item['price']; ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <h5 class="mt-3">Total Amount: ₹<?php echo number_format($total_amount, 2); ?></h5>

                <form action="process_payment.php" method="post">
                    <div class="mb-3">
                        <label class="form-label">Delivery Address:</label>
                        <textarea class="form-control" name="address" rows="3" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Choose Payment Method:</label>
                        <select class="form-select" name="payment_method" id="paymentMethod" required>
                            <option value="upi">UPI</option>
                            <option value="card">Credit/Debit Card</option>
                            <option value="cod">Cash on Delivery (COD)</option>
                        </select>
                    </div>

                    <div id="upiSection" class="payment-details d-none">
                        <label class="form-label">Enter UPI ID:</label>
                        <input type="text" class="form-control" name="upi_id" placeholder="example@upi">
                    </div>

                    <div id="cardSection" class="payment-details d-none">
                        <label class="form-label">Card Number:</label>
                        <input type="text" class="form-control" name="card_number" placeholder="1234 5678 9012 3456">
                        <label class="form-label">Expiry Date:</label>
                        <input type="month" class="form-control" name="card_expiry">
                        <label class="form-label">CVV:</label>
                        <input type="text" class="form-control" name="card_cvv" placeholder="123">
                    </div>

                    <button type="submit" class="btn btn-success w-100 mt-3">Place Order</button>
                    <input type="button" class="btn btn-danger w-100 mt-2" onclick="cancelPayment()" value="Cancel Payment">
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('paymentMethod').addEventListener('change', function () {
        document.querySelectorAll('.payment-details').forEach(section => section.classList.add('d-none'));
        const selected = this.value;
        if (selected === 'upi') document.getElementById('upiSection').classList.remove('d-none');
        if (selected === 'card') document.getElementById('cardSection').classList.remove('d-none');
    });

    function cancelPayment() {
        let flag = confirm("Are you sure you want to cancel the payment?");
        if (flag) {
            window.location.href = "../cart&Payments/cart.php";
        }
    }
</script>

</body>
</html>
