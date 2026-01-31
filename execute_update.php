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

$plain_password = '05F@b2005';
$hash = password_hash($plain_password, PASSWORD_DEFAULT);

$sql = "UPDATE customers SET username = 'admin', password_hash = '$hash' WHERE role = 'admin' AND email = 'admin@hsafar.com'";

if ($conn->query($sql) === TRUE) {
    echo "Admin credentials updated successfully.\n";
    echo "Username: admin\n";
    echo "Password: $plain_password\n";
    echo "Hash: $hash\n";
} else {
    echo "Error updating record: " . $conn->error;
}

$conn->close();
?>
