<?php

// Simple test to check if image column exists and model works

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hsafar_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check menus table
$result = $conn->query("DESCRIBE menus");
$menusColumns = [];
while ($row = $result->fetch_assoc()) {
    $menusColumns[] = $row['Field'];
}

echo "Menus table columns: " . implode(', ', $menusColumns) . "\n";

if (in_array('image', $menusColumns)) {
    echo "✅ Image column exists in menus table\n";
} else {
    echo "❌ Image column missing in menus table\n";
}

// Check subscription_weekday_menus table
$result = $conn->query("DESCRIBE subscription_weekday_menus");
$swmColumns = [];
while ($row = $result->fetch_assoc()) {
    $swmColumns[] = $row['Field'];
}

echo "Subscription weekday menus table columns: " . implode(', ', $swmColumns) . "\n";

if (in_array('image', $swmColumns)) {
    echo "✅ Image column exists in subscription_weekday_menus table\n";
} else {
    echo "❌ Image column missing in subscription_weekday_menus table\n";
}

$conn->close();

echo "Test completed.\n";
?>
