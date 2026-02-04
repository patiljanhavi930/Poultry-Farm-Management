<?php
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
    $farmerName = trim($_POST['farmerName']);
    $farmName = trim($_POST['farmName']);
    $email = trim($_POST['email']);
    $password1 = $_POST['password1'];
    $password2 = $_POST['password2'];
    
    // Validate fields
    if (empty($farmerName) || empty($farmName) || empty($email) || empty($password1) || empty($password2)) {
        die("All fields are required.");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email format.");
    }

    if ($password1 !== $password2) {
        die("Passwords do not match.");
    }

    if (!preg_match("/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{6,}$/", $password1)) {
        die("Password must be at least 6 characters long and contain both letters and numbers.");
    }

    // Hash the password
    $hashedPassword = password_hash($password1, PASSWORD_BCRYPT);

    // Insert data into the database
    $stmt = $conn->prepare("INSERT INTO farmers (f_name, f_farmname, f_email, f_password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $farmerName, $farmName, $email, $hashedPassword);

    if ($stmt->execute()) {
        echo "<script>
        alert('Registration Successfull. Please Login');
        window.location.href = '../login.html';
        </script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
