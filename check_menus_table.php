<?php

// Script to check and add the 'image' column to menus table

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hsafar_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if image column exists
$result = $conn->query("DESCRIBE menus");
$columns = [];
while ($row = $result->fetch_assoc()) {
    $columns[] = $row['Field'];
}

if (!in_array('image', $columns)) {
    $sql = "ALTER TABLE menus ADD COLUMN image VARCHAR(255) NULL AFTER long_description";
    if ($conn->query($sql) === TRUE) {
        echo "Column 'image' added successfully to menus table\n";
    } else {
        echo "Error adding column: " . $conn->error . "\n";
    }
} else {
    echo "Image column already exists in menus table\n";
}

$conn->close();
?>
