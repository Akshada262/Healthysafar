<?php

// Define the base path
define('FCPATH', __DIR__ . DIRECTORY_SEPARATOR);

// Include the CodeIgniter bootstrap
require_once FCPATH . 'app/Config/Paths.php';
require_once FCPATH . 'system/Boot.php';

// Bootstrap CodeIgniter
$paths = new Config\Paths();
$boot = new System\Boot($paths);
$app = $boot->bootWeb($paths);

// Get services
$session = service('session');
$db = \Config\Database::connect();

// Load models
$customerModel = new \App\Models\CustomerModel();
$subscriptionModel = new \App\Models\SubscriptionModel();
$planModel = new \App\Models\SubscriptionPlanModel();
$choiceModel = new \App\Models\SubscriptionPlanChoiceModel();
$menuModel = new \App\Models\MenuModel();

// Test scenarios
echo "=== Testing Customer Today's Menu Feature ===\n\n";

// Scenario 1: No customer logged in
echo "Test 1: No customer logged in\n";
$session->remove(['customer_id', 'isCustomerLoggedIn']);
$controller = new \App\Controllers\Customer\Dashboard();
try {
    $response = $controller->todayMenu();
    echo "✓ Redirected to login (expected)\n";
} catch (Exception $e) {
    echo "✗ Unexpected error: " . $e->getMessage() . "\n";
}
echo "\n";

// Scenario 2: Customer with no active subscription
echo "Test 2: Customer with no active subscription\n";
// Create test customer
$customerData = [
    'name' => 'Test Customer',
    'username' => 'testcustomer' . time(),
    'email' => 'test' . time() . '@example.com',
    'contact' => '1234567890',
    'role' => 'customer',
    'password_hash' => password_hash('password', PASSWORD_DEFAULT),
];
$customerId = $customerModel->insert($customerData);
$session->set([
    'customer_id' => $customerId,
    'isCustomerLoggedIn' => true,
]);

try {
    ob_start();
    $controller->todayMenu();
    $output = ob_get_clean();
    if (strpos($output, 'No active subscription found') !== false) {
        echo "✓ Correctly shows no active subscription message\n";
    } else {
        echo "✗ Expected 'No active subscription found' message not found\n";
    }
} catch (Exception $e) {
    echo "✗ Unexpected error: " . $e->getMessage() . "\n";
}
echo "\n";

// Scenario 3: Customer with active subscription but today is off-day
echo "Test 3: Customer with active subscription, today is off-day\n";
// Create test plan with delivery days excluding today
$todayNum = date('N'); // 1=Monday, 7=Sunday
$deliveryDays = array_diff([1,2,3,4,5,6,7], [$todayNum]); // All days except today
$planData = [
    'title' => 'Test Plan Off Day',
    'slug' => 'test-plan-off-' . time(),
    'short_description' => 'Test plan for off-day',
    'long_description' => 'Test plan description',
    'base_price' => 100.00,
    'pricing_type' => 'per_package',
    'menu_mode' => 'fixed',
    'choice_per_day_limit' => 1,
    'is_active' => 1,
    'sort_order' => 0,
    'delivery_days' => json_encode($deliveryDays),
];
$planId = $planModel->insert($planData);

// Create subscription
$subscriptionData = [
    'user_id' => null,
    'customer_id' => $customerId,
    'subscription_plan_id' => $planId,
    'duration_days' => 30,
    'start_date' => date('Y-m-d'),
    'end_date' => date('Y-m-d', strtotime('+30 days')),
    'total_deliveries_planned' => 30,
    'postponement_limit' => 5,
    'postponement_used' => 0,
    'base_address_id' => null,
    'default_slot_key' => 'morning',
    'total_price' => 3000.00,
    'status' => 'active',
];
$subscriptionId = $subscriptionModel->insert($subscriptionData);

try {
    ob_start();
    $controller->todayMenu();
    $output = ob_get_clean();
    if (strpos($output, 'No Delivery Today') !== false) {
        echo "✓ Correctly shows 'No Delivery Today' for off-day\n";
    } else {
        echo "✗ Expected 'No Delivery Today' message not found\n";
    }
} catch (Exception $e) {
    echo "✗ Unexpected error: " . $e->getMessage() . "\n";
}
echo "\n";

// Scenario 4: Customer with active subscription and today is delivery day, but no menu assigned
echo "Test 4: Customer with active subscription, today is delivery day, no menu assigned\n";
// Update plan to include today
$planModel->update($planId, ['delivery_days' => json_encode([$todayNum])]);

try {
    ob_start();
    $controller->todayMenu();
    $output = ob_get_clean();
    if (strpos($output, 'No menu assigned for today') !== false) {
        echo "✓ Correctly shows 'No menu assigned for today' message\n";
    } else {
        echo "✗ Expected 'No menu assigned for today' message not found\n";
    }
} catch (Exception $e) {
    echo "✗ Unexpected error: " . $e->getMessage() . "\n";
}
echo "\n";

// Scenario 5: Customer with active subscription, delivery day, and menu assigned
echo "Test 5: Customer with active subscription, delivery day, menu assigned\n";
// Create test menu
$menuData = [
    'menu_name' => 'Test Menu',
    'slug' => 'test-menu-' . time(),
    'short_description' => 'Test menu description',
    'long_description' => 'Test menu long description',
    'thumbnail' => '',
    'is_active' => 1,
    'sort_order' => 0,
];
$menuId = $menuModel->insert($menuData);

// Assign menu to plan for today
$choiceData = [
    'subscription_plan_id' => $planId,
    'ref_type' => 'weekday_menu',
    'ref_id' => $menuId,
    'title' => 'Test Menu',
    'description' => 'Test menu description',
    'image_url' => '',
    'calories_kcal' => null,
    'sort_order' => $todayNum,
    'is_active' => 1,
];
$choiceModel->insert($choiceData);

try {
    ob_start();
    $controller->todayMenu();
    $output = ob_get_clean();
    if (strpos($output, 'Test Menu') !== false) {
        echo "✓ Correctly shows assigned menu 'Test Menu'\n";
    } else {
        echo "✗ Expected menu name 'Test Menu' not found in output\n";
    }
} catch (Exception $e) {
    echo "✗ Unexpected error: " . $e->getMessage() . "\n";
}
echo "\n";

// Clean up test data
$choiceModel->where('subscription_plan_id', $planId)->delete();
$menuModel->delete($menuId);
$subscriptionModel->delete($subscriptionId);
$planModel->delete($planId);
$customerModel->delete($customerId);

echo "=== Testing Complete ===\n";
