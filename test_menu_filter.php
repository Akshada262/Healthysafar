<?php
// Test script to verify menu filtering logic for update menu page

require_once 'app/Config/Database.php';
require_once 'app/Config/Autoload.php';

use Config\Database;

$db = Database::connect();

// Simulate a delivery ID (use 0 as in the URL, but assume a valid one exists)
$deliveryId = 1; // Replace with a valid delivery ID for testing
$customerId = 1; // Replace with a valid customer ID

// Fetch delivery with subscription info (similar to updateMenu method)
$delivery = $db->table('subscription_deliveries d')
    ->select('d.*, s.status AS subscription_status, s.customer_id, sp.base_price AS current_plan_price')
    ->join('subscriptions s', 's.id = d.subscription_id', 'left')
    ->join('subscription_plans sp', 'sp.id = d.subscription_plan_id', 'left')
    ->where('d.id', $deliveryId)
    ->where('s.customer_id', $customerId)
    ->get()->getRowArray();

if (!$delivery) {
    echo "No delivery found for ID $deliveryId and customer $customerId\n";
    exit;
}

$weekday = date('l', strtotime($delivery['delivery_date']));

echo "Testing menu filtering for delivery ID: $deliveryId\n";
echo "Weekday: $weekday\n\n";

// Get current menu if assigned
$currentMenu = null;
$currentMenuPlanPrice = 0;
if (!empty($delivery['menu_id'])) {
    $currentMenu = $db->table('menus')
        ->where('id', $delivery['menu_id'])
        ->get()->getRowArray();

    if ($currentMenu) {
        // Get the plan price for the current menu
        $currentMenuPlan = $db->table('subscription_plan_choices spc')
            ->join('subscription_plans sp', 'sp.id = spc.subscription_plan_id', 'left')
            ->where('spc.ref_id', $delivery['menu_id'])
            ->where('spc.ref_type', 'weekday_menu')
            ->get()->getRowArray();
        $currentMenuPlanPrice = (float) ($currentMenuPlan['base_price'] ?? 0);
    }
}

echo "Current Menu: " . ($currentMenu ? $currentMenu['menu_name'] : 'No menu assigned') . "\n";
echo "Current Menu Plan Price: ₹$currentMenuPlanPrice\n\n";

// Fetch available menus using the new filtering logic
$menus = $db->table('menus m')
    ->select('m.*, sp.base_price AS plan_price')
    ->join('subscription_weekday_menus swm', 'swm.menu_id = m.id', 'inner')
    ->join('subscription_plans sp', 'sp.id = swm.subscription_plan_id', 'inner')
    ->where('m.weekday', $weekday)
    ->where('m.is_active', 1)
    ->where('sp.base_price <', $currentMenuPlanPrice)
    ->where('m.id !=', $delivery['menu_id'])
    ->groupBy('m.id')
    ->orderBy('m.menu_name', 'ASC')
    ->get()->getResultArray();

echo "Filtered menus (base_price < ₹$currentMenuPlanPrice, excluding current menu):\n";
if (empty($menus)) {
    echo "No menus found matching the criteria.\n";
} else {
    foreach ($menus as $menu) {
        echo "- {$menu['menu_name']} (Plan Price: ₹{$menu['plan_price']})\n";
    }
}

echo "\nTotal menus displayed: " . count($menus) . "\n";

// Also fetch all menus for comparison
$allMenus = $db->table('menus')
    ->where('weekday', $weekday)
    ->where('is_active', 1)
    ->orderBy('menu_name', 'ASC')
    ->get()->getResultArray();

echo "\nAll active menus for $weekday (without filtering):\n";
foreach ($allMenus as $menu) {
    echo "- {$menu['menu_name']}\n";
}

echo "\nTotal all menus: " . count($allMenus) . "\n";

// Check if current menu is excluded
$currentMenuExcluded = true;
foreach ($menus as $menu) {
    if ($menu['id'] == $delivery['menu_id']) {
        $currentMenuExcluded = false;
        break;
    }
}

if ($currentMenuExcluded) {
    echo "✅ Current menu is correctly excluded from the list.\n";
} else {
    echo "❌ Error: Current menu is still in the filtered list.\n";
}

// Check if all filtered menus have lower price
$allLowerPrice = true;
foreach ($menus as $menu) {
    if ((float)$menu['plan_price'] >= $currentMenuPlanPrice) {
        $allLowerPrice = false;
        break;
    }
}

if ($allLowerPrice) {
    echo "✅ All filtered menus have prices lower than the current menu's plan price.\n";
} else {
    echo "❌ Error: Some filtered menus have prices equal to or higher than the current menu's plan price.\n";
}

if (count($menus) <= count($allMenus)) {
    echo "✅ Filtering logic appears correct: Showing " . count($menus) . " out of " . count($allMenus) . " menus.\n";
} else {
    echo "❌ Error: Filtered menus exceed total menus, which shouldn't happen.\n";
}
?>
