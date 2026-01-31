<?php

// Script to manually add the 'image' column to subscription_weekday_menus table

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hsafar_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "ALTER TABLE subscription_weekday_menus ADD COLUMN image VARCHAR(255) NULL AFTER long_description";

if ($conn->query($sql) === TRUE) {
    echo "Column 'image' added successfully to subscription_weekday_menus table\n";
} else {
    echo "Error adding column: " . $conn->error . "\n";
}

$conn->close();
?>
