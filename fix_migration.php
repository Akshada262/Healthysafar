<?php
require_once 'app/Config/Paths.php';
require_once 'system/Boot.php';

use Config\Database;

$db = Database::connect();
$db->query("INSERT INTO migrations (version, class, `group`, namespace, time, batch) VALUES ('2024-01-09-000002', 'App\\\\Database\\\\Migrations\\\\CreateMenusTable', 'default', 'App', " . time() . ", 1)");
echo "Migration record inserted.\n";
