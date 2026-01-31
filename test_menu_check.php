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

// Get the database connection
$db = \Config\Database::connect();

// Load the models
$planModel = new \App\Models\SubscriptionPlanModel();
$menuModel = new \App\Models\SubscriptionWeekdayMenuModel();

// Find the plan by slug
$plan = $planModel->where('slug', 'protein-salad-300ml')->first();

if (!$plan) {
    echo "Plan not found with slug 'protein-salad-300ml'\n";
    exit;
}

$planId = $plan['id'];
echo "Plan ID: $planId\n";

// Get menus for this plan
$menus = $menuModel->getByPlanId($planId);

echo "Number of menus: " . count($menus) . "\n";

if (!empty($menus)) {
    foreach ($menus as $menu) {
        echo "Menu: " . $menu['menu_name'] . " - Active: " . ($menu['is_active'] ? 'Yes' : 'No') . "\n";
    }
} else {
    echo "No menus found for this plan.\n";
}
