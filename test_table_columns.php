<?php

// Simple script to check table columns using mysqli
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hsafar_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SHOW COLUMNS FROM subscription_weekday_menus";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "Columns in subscription_weekday_menus table:\n";
    while($row = $result->fetch_assoc()) {
        echo "- " . $row["Field"] . "\n";
    }
} else {
    echo "0 results";
}

$conn->close();
?>
