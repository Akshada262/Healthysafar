<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hsafar_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT id, username, email, password_hash FROM customers WHERE role = 'admin' AND email = 'admin@hsafar.com'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo "Admin user found:\n";
    echo "ID: " . $row["id"] . "\n";
    echo "Username: " . $row["username"] . "\n";
    echo "Email: " . $row["email"] . "\n";
    echo "Password Hash: " . $row["password_hash"] . "\n";

    // Verify the password
    $plain_password = '05F@b2005';
    if (password_verify($plain_password, $row["password_hash"])) {
        echo "Password verification: SUCCESS\n";
    } else {
        echo "Password verification: FAILED\n";
    }
} else {
    echo "No admin user found.\n";
}

$conn->close();
?>
