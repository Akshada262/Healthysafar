<?php
require_once 'app/Config/Paths.php';
require_once 'system/Config/BaseConfig.php';
require_once 'system/Config/Config.php';
require_once 'system/Config/DotEnv.php';
require_once 'system/Config/Services.php';
require_once 'system/Database/Config.php';
require_once 'system/Database/BaseConnection.php';
require_once 'system/Database/MySQLi/Connection.php';

$dotenv = new CodeIgniter\Config\DotEnv(ROOTPATH);
$dotenv->load();

$dbConfig = new \Config\Database();
$db = $dbConfig->default;

$conn = new \CodeIgniter\Database\MySQLi\Connection($db);

$result = $conn->query('DESCRIBE subscription_weekday_menus');
echo "Table structure for subscription_weekday_menus:\n";
foreach ($result->getResult() as $row) {
    echo $row->Field . ' - ' . $row->Type . ' - ' . ($row->Null == 'YES' ? 'NULL' : 'NOT NULL') . ' - ' . ($row->Default ?? 'NULL') . "\n";
}
