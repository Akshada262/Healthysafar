<?php
$password = '05F@b2005';
$hash = password_hash($password, PASSWORD_DEFAULT);

// SQL to update existing admin user password
$sql = "UPDATE customers SET password_hash = '$hash' WHERE role = 'admin' AND (username = 'admin' OR email = 'admin@hsafar.com')";

echo "SQL to update admin password:\n";
echo $sql . "\n\n";
echo "Password: $password\n";
echo "Hash: $hash\n";
?>
