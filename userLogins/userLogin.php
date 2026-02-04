<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "mysql8";
$database = "dk_poultry";

// Create a connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        echo "<script>
        alert('Both fields are required.');
        window.location.href = 'login.php';
        </script>";
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>
        alert('Invalid email format.');
        window.location.href = '../login.php';
        </script>";
        exit();
    }

    // Check in users table
    $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($userId, $userName, $hashedPassword);
        $stmt->fetch();

        if (password_verify($password, $hashedPassword)) {
            $_SESSION['user_id'] = $userId;
            $_SESSION['user_name'] = $userName; // Store user name
            $_SESSION['user_type'] = "user";
            $_SESSION['user_email'] = $email;

            echo "<script>
            alert('Login Successful. Welcome, $userName!');
            window.location.href = 'usersHome.php';
            </script>";
            exit();
        } else {
            echo "<script>
            alert('Incorrect password.');
            window.location.href = '../login.php';
            </script>";
            exit();
        }
    }
    
    // If email not found in both tables
    echo "<script>
    alert('User not found. Please register.');
    window.location.href = '../registration.html';
    </script>";
    exit();
}

$conn->close();
?>
