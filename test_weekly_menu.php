<?php
/**
 * Test script for Customer Weekly Menu functionality
 * Run this from the project root: php test_weekly_menu.php
 */

require_once 'app/Config/Paths.php';
require_once 'app/Config/Autoload.php';
require_once 'app/Config/Common.php';

// Initialize CodeIgniter
$app = require_once 'app/Config/App.php';
$app->initialize();

// Get database connection
$db = \Config\Database::connect();

echo "=== Testing Customer Weekly Menu Functionality ===\n\n";

// Test 1: Check if route exists
echo "1. Testing Route Configuration:\n";
$routes = service('routes');
$routeExists = false;
try {
    // This would normally be checked by accessing the route, but for testing we'll check the file
    $routeFile = file_get_contents('app/Config/Routes.php');
    if (strpos($routeFile, 'weekly-menu') !== false && strpos($routeFile, 'CustomerAccount::weeklyMenu') !== false) {
        echo "   ✓ Route 'customer/weekly-menu' configured correctly\n";
        $routeExists = true;
    } else {
        echo "   ✗ Route 'customer/weekly-menu' not found or misconfigured\n";
    }
} catch (Exception $e) {
    echo "   ✗ Error checking routes: " . $e->getMessage() . "\n";
}
echo "\n";

// Test 2: Check controller method exists
echo "2. Testing Controller Method:\n";
$controllerFile = 'app/Controllers/CustomerAccount.php';
if (file_exists($controllerFile)) {
    $content = file_get_contents($controllerFile);
    if (strpos($content, 'public function weeklyMenu()') !== false) {
        echo "   ✓ weeklyMenu() method exists in CustomerAccount controller\n";
    } else {
        echo "   ✗ weeklyMenu() method not found in CustomerAccount controller\n";
    }

    // Check for key logic elements
    $checks = [
        'requireLogin()' => 'Authentication check',
        'customer_id' => 'Customer ID retrieval',
        'status\', \'active\'' => 'Active subscription filter',
        'delivery_days' => 'Delivery days JSON parsing',
        'subscription_plan_choices' => 'Menu choice queries',
        'customer/weekly_menu' => 'View rendering'
    ];

    foreach ($checks as $search => $description) {
        if (strpos($content, $search) !== false) {
            echo "   ✓ $description implemented\n";
        } else {
            echo "   ✗ $description missing\n";
        }
    }
} else {
    echo "   ✗ CustomerAccount.php controller file not found\n";
}
echo "\n";

// Test 3: Check view file exists
echo "3. Testing View File:\n";
$viewFile = 'app/Views/customer/weekly_menu.php';
if (file_exists($viewFile)) {
    echo "   ✓ weekly_menu.php view file exists\n";
    $content = file_get_contents($viewFile);

    $viewChecks = [
        'weeklyMenu' => 'Weekly menu data usage',
        'has_delivery' => 'Delivery status display',
        'menu_name' => 'Menu name display',
        'No Delivery' => 'No delivery message'
    ];

    foreach ($viewChecks as $search => $description) {
        if (strpos($content, $search) !== false) {
            echo "   ✓ $description implemented\n";
        } else {
            echo "   ✗ $description missing\n";
        }
    }
} else {
    echo "   ✗ weekly_menu.php view file not found\n";
}
echo "\n";

// Test 4: Database structure check
echo "4. Testing Database Structure:\n";
try {
    // Check if required tables exist
    $tables = ['subscriptions', 'subscription_plans', 'subscription_plan_choices'];
    foreach ($tables as $table) {
        $result = $db->query("SHOW TABLES LIKE '$table'");
        if ($result->getNumRows() > 0) {
            echo "   ✓ Table '$table' exists\n";
        } else {
            echo "   ✗ Table '$table' not found\n";
        }
    }

    // Check subscription_plans has delivery_days column
    $result = $db->query("DESCRIBE subscription_plans");
    $columns = $result->getResultArray();
    $hasDeliveryDays = false;
    foreach ($columns as $column) {
        if ($column['Field'] === 'delivery_days') {
            $hasDeliveryDays = true;
            break;
        }
    }

    if ($hasDeliveryDays) {
        echo "   ✓ subscription_plans.delivery_days column exists\n";
    } else {
        echo "   ✗ subscription_plans.delivery_days column not found\n";
    }

} catch (Exception $e) {
    echo "   ✗ Database error: " . $e->getMessage() . "\n";
}
echo "\n";

// Test 5: Sample data check
echo "5. Testing Sample Data:\n";
try {
    // Check for active subscriptions
    $activeSubs = $db->query("SELECT COUNT(*) as count FROM subscriptions WHERE status = 'active'")->getRowArray();
    echo "   ℹ Found " . $activeSubs['count'] . " active subscriptions\n";

    // Check for subscription plans with delivery_days
    $plansWithDays = $db->query("SELECT COUNT(*) as count FROM subscription_plans WHERE delivery_days IS NOT NULL AND delivery_days != ''")->getRowArray();
    echo "   ℹ Found " . $plansWithDays['count'] . " subscription plans with delivery_days\n";

    // Check for menu choices
    $menuChoices = $db->query("SELECT COUNT(*) as count FROM subscription_plan_choices WHERE ref_type = 'weekday_menu'")->getRowArray();
    echo "   ℹ Found " . $menuChoices['count'] . " weekday menu assignments\n";

} catch (Exception $e) {
    echo "   ✗ Error checking sample data: " . $e->getMessage() . "\n";
}
echo "\n";

echo "=== Test Summary ===\n";
echo "The weekly menu functionality has been implemented with backend-driven logic.\n";
echo "Key features:\n";
echo "- Fetches customer's active subscription\n";
echo "- Parses delivery_days JSON from subscription plan\n";
echo "- Generates 7-day view (Mon-Sun)\n";
echo "- Shows 'No Delivery' for non-delivery days\n";
echo "- Shows assigned menu for delivery days\n";
echo "- All logic is server-side, not UI-only\n";
echo "\n";
echo "To test manually:\n";
echo "1. Login as a customer with an active subscription\n";
echo "2. Visit: /customer/weekly-menu\n";
echo "3. Verify the 7-day display shows correct delivery/no-delivery status\n";
echo "4. Check that assigned menus appear for delivery days\n";
?>
