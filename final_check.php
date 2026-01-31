<?php
require_once 'app/Config/Paths.php';
require_once 'system/Config/Paths.php';
require_once 'system/Config/Autoload.php';
require_once 'system/Config/Services.php';
require_once 'system/Config/Database.php';
require_once 'system/Boot.php';

$db = \Config\Database::connect();

echo "Checking subscription_weekday_menus table...\n";

// Check if table exists
$result = $db->query('SHOW TABLES LIKE \'subscription_weekday_menus\'');
if ($result->getNumRows() == 0) {
    echo "Table does not exist. Creating it...\n";
    $db->query("CREATE TABLE `subscription_weekday_menus` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `subscription_plan_id` int(11) NOT NULL,
        `weekday` tinyint(1) NOT NULL,
        `menu_id` int(11) DEFAULT NULL,
        `menu_name` varchar(255) DEFAULT NULL,
        `short_description` varchar(255) DEFAULT NULL,
        `long_description` text DEFAULT NULL,
        `is_active` tinyint(1) DEFAULT 1,
        `image` varchar(255) DEFAULT NULL,
        `created_at` datetime DEFAULT current_timestamp(),
        `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");
    echo "Table created successfully.\n";
} else {
    echo "Table exists.\n";
    // Check if image column exists
    $columns = $db->query('SHOW COLUMNS FROM subscription_weekday_menus');
    $hasImage = false;
    foreach ($columns->getResultArray() as $col) {
        if ($col['Field'] == 'image') {
            $hasImage = true;
            break;
        }
    }

    if (!$hasImage) {
        echo "Adding image column...\n";
        $db->query('ALTER TABLE subscription_weekday_menus ADD COLUMN image VARCHAR(255) NULL AFTER long_description');
        echo "Image column added successfully.\n";
    } else {
        echo "Image column already exists.\n";
    }
}

echo "Database check complete.\n";
?>
