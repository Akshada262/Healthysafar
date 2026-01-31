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

// Check if columns exist
$result = $conn->query("SHOW COLUMNS FROM subscription_plans LIKE 'menu_change_enabled'");
if ($result->num_rows == 0) {
    $sql = "ALTER TABLE subscription_plans ADD COLUMN menu_change_enabled TINYINT(1) DEFAULT 0 AFTER choice_per_day_limit";
    if ($conn->query($sql) === TRUE) {
        echo "Column menu_change_enabled added successfully.\n";
    } else {
        echo "Error adding column menu_change_enabled: " . $conn->error . "\n";
    }
} else {
    echo "Column menu_change_enabled already exists.\n";
}

$result = $conn->query("SHOW COLUMNS FROM subscription_plans LIKE 'menu_change_limit'");
if ($result->num_rows == 0) {
    $sql = "ALTER TABLE subscription_plans ADD COLUMN menu_change_limit INT(11) DEFAULT 0 AFTER menu_change_enabled";
    if ($conn->query($sql) === TRUE) {
        echo "Column menu_change_limit added successfully.\n";
    } else {
        echo "Error adding column menu_change_limit: " . $conn->error . "\n";
    }
} else {
    echo "Column menu_change_limit already exists.\n";
}

$conn->close();
?>
