<?php
// Test admin login functionality
require_once 'public/index.php'; // Bootstrap CodeIgniter

use App\Models\AdminModel;

$adminModel = new AdminModel();

// Test login with new credentials
$login = 'admin';
$password = '05F@b2005';

$admin = $adminModel->getAdminByLogin($login);

if ($admin) {
    if ($adminModel->verifyPassword($admin, $password)) {
        echo "Login test successful: Admin logged in with username '$login' and password '$password'.\n";
        echo "Admin details: ID=" . $admin['id'] . ", Username=" . $admin['username'] . ", Email=" . $admin['email'] . "\n";
    } else {
        echo "Login test failed: Password verification failed.\n";
    }
} else {
    echo "Login test failed: Admin user not found.\n";
}
?>
