<?php
// Database Connection
$host = "localhost";  // Change if your database is hosted remotely
$user = "root";       // Change to your database username
$pass = "mysql8";           // Change to your database password
$dbname = "dk_poultry"; // Change to your database name

$conn = new mysqli($host, $user, $pass, $dbname);

// Check Connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Collect Data from Form
$name = trim($_POST['name']);
$email = trim($_POST['email']);
$password1 = $_POST['password1'];
$password2 = $_POST['password2'];

// Validate Fields
if (empty($name) || empty($email) || empty($password1) || empty($password2)) {
    die("All fields are required.");
}


// Hash Password for Security
$hashed_password = password_hash($password1, PASSWORD_DEFAULT);

// Check if Email Already Exists
$check_email = "SELECT * FROM users WHERE email = ?";
$stmt = $conn->prepare($check_email);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
        echo "<script>
        alert('Email Already Exists. Please Login');
        window.location.href = '../login.html';
        </script>";
}

// Insert Data into Database
$sql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $name, $email, $hashed_password);

if ($stmt->execute()) {
    echo "<script>
        alert('Registration Successfull. Please Login');
        window.location.href = '../login.html';
        </script>";
    
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
