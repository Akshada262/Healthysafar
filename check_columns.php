<?php

// Initialize CodeIgniter 4 manually for testing
define('FCPATH', __DIR__ . DIRECTORY_SEPARATOR);
define('APPPATH', FCPATH . 'app' . DIRECTORY_SEPARATOR);

require_once 'vendor/autoload.php';

// Load essential CI4 components
require_once APPPATH . 'Config/Paths.php';
require_once APPPATH . 'Config/Autoload.php';
require_once APPPATH . 'Config/Services.php';

use Config\Database;

$db = Database::connect();
$result = $db->query('SHOW COLUMNS FROM subscription_weekday_menus');
$columns = $result->getResultArray();
echo 'Columns in subscription_weekday_menus table:' . PHP_EOL;
foreach ($columns as $col) {
    echo '- ' . $col['Field'] . PHP_EOL;
}
?>
