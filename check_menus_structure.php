<?php
require 'app/Config/Database.php';
$db = \Config\Database::connect();
$result = $db->query('DESCRIBE menus');
echo "Menus table structure:\n";
foreach ($result->getResult() as $row) {
    echo $row->Field . ' - ' . $row->Type . "\n";
}
?>
