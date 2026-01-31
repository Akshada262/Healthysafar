<?php
// Test script for menu image upload functionality
echo "Testing Menu Image Upload Functionality\n";
echo "========================================\n\n";

// Test 1: Check if uploads directory exists and is writable
$uploadDir = WRITEPATH . 'uploads/menus';
echo "Test 1: Upload directory check\n";
echo "Directory: $uploadDir\n";
if (is_dir($uploadDir)) {
    echo "✓ Directory exists\n";
    if (is_writable($uploadDir)) {
        echo "✓ Directory is writable\n";
    } else {
        echo "✗ Directory is not writable\n";
    }
} else {
    echo "✗ Directory does not exist\n";
}
echo "\n";

// Test 2: Check database migration
echo "Test 2: Database migration check\n";
$db = \Config\Database::connect();
$columns = $db->getFieldNames('subscription_weekday_menus');
if (in_array('image', $columns)) {
    echo "✓ 'image' column exists in subscription_weekday_menus table\n";
} else {
    echo "✗ 'image' column does not exist in subscription_weekday_menus table\n";
}
echo "\n";

// Test 3: Check model allowed fields
echo "Test 3: Model allowed fields check\n";
$model = new \App\Models\SubscriptionWeekdayMenuModel();
$allowedFields = $model->getAllowedFields();
if (in_array('image', $allowedFields)) {
    echo "✓ 'image' field is in allowedFields\n";
} else {
    echo "✗ 'image' field is not in allowedFields\n";
}
echo "\n";

// Test 4: Check controller methods exist
echo "Test 4: Controller methods check\n";
$controller = new \App\Controllers\Admin\SubscriptionPlanMenus();
if (method_exists($controller, 'save')) {
    echo "✓ save() method exists\n";
} else {
    echo "✗ save() method does not exist\n";
}
if (method_exists($controller, 'update')) {
    echo "✓ update() method exists\n";
} else {
    echo "✗ update() method does not exist\n";
}
echo "\n";

// Test 5: Check view files exist
echo "Test 5: View files check\n";
$viewFiles = [
    APPPATH . 'Views/admin/subscription_plans/menu_management.php',
    APPPATH . 'Views/admin/subscription_plans/menu_edit.php'
];
foreach ($viewFiles as $viewFile) {
    if (file_exists($viewFile)) {
        echo "✓ " . basename($viewFile) . " exists\n";
    } else {
        echo "✗ " . basename($viewFile) . " does not exist\n";
    }
}
echo "\n";

echo "Testing completed!\n";
echo "Note: Manual testing of the web interface is recommended to verify:\n";
echo "- Image upload forms are displayed correctly\n";
echo "- Images are uploaded and stored properly\n";
echo "- Image thumbnails are displayed in the table\n";
echo "- Edit form shows current image preview\n";
?>
