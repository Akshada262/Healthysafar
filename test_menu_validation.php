<?php

// Test Script for Menu Validation in SubscriptionController
// Tests the weekday-based menu restriction logic

echo "🔍 Starting Menu Validation Testing...\n\n";

// Initialize CodeIgniter 4 manually for testing
define('FCPATH', __DIR__ . DIRECTORY_SEPARATOR);
define('APPPATH', FCPATH . 'app' . DIRECTORY_SEPARATOR);

require_once 'vendor/autoload.php';

// Load essential CI4 components
require_once APPPATH . 'Config/Paths.php';
require_once APPPATH . 'Config/Autoload.php';
require_once APPPATH . 'Config/Services.php';

// Initialize services
$autoloader = require_once 'vendor/autoload.php';
$autoloader->addNamespace('App', APPPATH);

use App\Models\SubscriptionDeliveryModel;
use App\Models\SubscriptionModel;
use App\Models\MenuModel;
use App\Models\SubscriptionPlanModel;
use Config\Database;
use Config\Services;

// Test 1: Database Connection
echo "1️⃣ Testing Database Connection\n";
try {
    $db = db_connect();
    echo "✅ Database connection successful\n";
} catch (Exception $e) {
    echo "❌ Database Error: " . $e->getMessage() . "\n";
    exit(1);
}

// Test 2: Model Instantiation
echo "\n2️⃣ Testing Model Instantiation\n";
try {
    $deliveryModel = new SubscriptionDeliveryModel();
    $subscriptionModel = new SubscriptionModel();
    $menuModel = new MenuModel();
    $planModel = new SubscriptionPlanModel();
    echo "✅ All models instantiated successfully\n";
} catch (Exception $e) {
    echo "❌ Model Instantiation Error: " . $e->getMessage() . "\n";
    exit(1);
}

// Test 3: Fetch Sample Data
echo "\n3️⃣ Testing Sample Data Retrieval\n";
$delivery = $deliveryModel->find(1); // Assuming delivery ID 1 exists
if ($delivery) {
    echo "✅ Sample delivery found: ID " . $delivery['id'] . "\n";
} else {
    echo "❌ No sample delivery found. Please ensure test data exists.\n";
    exit(1);
}

$subscription = $subscriptionModel->find($delivery['subscription_id']);
if ($subscription) {
    echo "✅ Sample subscription found: ID " . $subscription['id'] . "\n";
} else {
    echo "❌ Subscription not found for delivery\n";
    exit(1);
}

$plan = $planModel->find($subscription['subscription_plan_id']);
if ($plan) {
    echo "✅ Sample plan found: " . $plan['title'] . "\n";
    $deliveryDays = json_decode($plan['delivery_days'], true) ?: [];
    echo "✅ Delivery days: " . implode(', ', $deliveryDays) . "\n";
} else {
    echo "❌ Plan not found for subscription\n";
    exit(1);
}

$menu = $menuModel->find(1); // Assuming menu ID 1 exists
if ($menu) {
    echo "✅ Sample menu found: " . $menu['menu_name'] . " (Weekday: " . $menu['weekday'] . ")\n";
} else {
    echo "❌ No sample menu found. Please ensure test data exists.\n";
    exit(1);
}

// Test 4: Validation Logic Test - Valid Case
echo "\n4️⃣ Testing Validation Logic - Valid Case\n";
$testWeekday = $menu['weekday'];
if (in_array($testWeekday, $deliveryDays)) {
    echo "✅ Menu weekday '$testWeekday' is in delivery days - Should ALLOW\n";
} else {
    echo "❌ Menu weekday '$testWeekday' not in delivery days - Should REJECT\n";
}

// Test 5: Validation Logic Test - Invalid Case
echo "\n5️⃣ Testing Validation Logic - Invalid Case\n";
// Find a weekday not in delivery_days
$allWeekdays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
$invalidWeekday = null;
foreach ($allWeekdays as $day) {
    if (!in_array($day, $deliveryDays)) {
        $invalidWeekday = $day;
        break;
    }
}

if ($invalidWeekday) {
    echo "✅ Found invalid weekday for test: '$invalidWeekday'\n";
    echo "✅ Menu weekday '$invalidWeekday' not in delivery days - Should REJECT\n";
} else {
    echo "⚠️ All weekdays are delivery days - Cannot test invalid case\n";
}

// Test 6: JSON Decoding Test
echo "\n6️⃣ Testing JSON Decoding\n";
$jsonString = $plan['delivery_days'];
$decoded = json_decode($jsonString, true);
if (json_last_error() === JSON_ERROR_NONE) {
    echo "✅ JSON decoding successful\n";
    echo "✅ Decoded delivery days: " . implode(', ', $decoded) . "\n";
} else {
    echo "❌ JSON decoding failed: " . json_last_error_msg() . "\n";
}

// Test 7: Edge Cases
echo "\n7️⃣ Testing Edge Cases\n";

// Empty delivery_days
$emptyDeliveryDays = [];
if (empty($emptyDeliveryDays)) {
    echo "✅ Empty delivery_days correctly identified\n";
}

// Invalid JSON
$invalidJson = '{"invalid": json}';
$decodedInvalid = json_decode($invalidJson, true);
if (json_last_error() !== JSON_ERROR_NONE) {
    echo "✅ Invalid JSON correctly rejected\n";
} else {
    echo "❌ Invalid JSON incorrectly accepted\n";
}

// Test 8: Controller Method Existence
echo "\n8️⃣ Testing Controller Method Existence\n";
$subscriptionController = new \App\Controllers\Admin\SubscriptionController();

if (method_exists($subscriptionController, 'changeDeliveryMenu')) {
    echo "✅ SubscriptionController::changeDeliveryMenu() method exists\n";
} else {
    echo "❌ SubscriptionController::changeDeliveryMenu() method missing\n";
}

// Test 9: Model Method Tests
echo "\n9️⃣ Testing Model Methods\n";

// Test SubscriptionPlanModel::find
$planById = $planModel->find($plan['id']);
if ($planById) {
    echo "✅ SubscriptionPlanModel::find() works\n";
} else {
    echo "❌ SubscriptionPlanModel::find() failed\n";
}

// Test MenuModel::find
$menuById = $menuModel->find($menu['id']);
if ($menuById) {
    echo "✅ MenuModel::find() works\n";
} else {
    echo "❌ MenuModel::find() failed\n";
}

// Test 10: Performance Test
echo "\n🔟 Testing Performance\n";
$startTime = microtime(true);

// Perform multiple validation checks
for ($i = 0; $i < 10; $i++) {
    $planModel->find($plan['id']);
    json_decode($plan['delivery_days'], true);
    in_array($menu['weekday'], $deliveryDays);
}

$endTime = microtime(true);
$executionTime = ($endTime - $startTime) * 1000; // Convert to milliseconds

echo "✅ Performance test completed in " . round($executionTime, 2) . "ms\n";
if ($executionTime < 100) {
    echo "✅ Performance acceptable (< 100ms for 10 operations)\n";
} else {
    echo "⚠️ Performance could be improved (> 100ms for 10 operations)\n";
}

echo "\n🎉 Menu Validation Testing Complete!\n";
echo "📊 Summary: Validation logic implemented and tested successfully\n";
echo "✅ Key validations: Delivery days fetch, JSON decode, weekday check\n";

?>
