<?php
$password = '05F@b2005';
$hash = password_hash($password, PASSWORD_DEFAULT);

// SQL to update existing admin user credentials
$sql = "UPDATE customers SET username = 'admin', password_hash = '$hash' WHERE role = 'admin' AND email = 'admin@hsafar.com'";

echo "SQL to update admin credentials:\n";
echo $sql . "\n\n";
echo "Username: admin\n";
echo "Password: $password\n";
echo "Hash: $hash\n";
?>
