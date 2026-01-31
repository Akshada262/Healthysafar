<?php

// Define the base path
define('FCPATH', __DIR__ . DIRECTORY_SEPARATOR);

// Include the autoloader
require_once FCPATH . 'vendor/autoload.php';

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

// Sample menus data
$menus = [
    [
        'subscription_plan_id' => $planId,
        'weekday' => 'Monday',
        'menu_name' => 'Noodles',
        'short_description' => 'bdndmndmnsdmvnmfn',
        'long_description' => 'wdjfbfhdhfeufihfdndfbfddnjd...',
        'is_active' => 1,
        'image' => null,
    ],
    [
        'subscription_plan_id' => $planId,
        'weekday' => 'Tuesday',
        'menu_name' => 'Pizza',
        'short_description' => '',
        'long_description' => '-',
        'is_active' => 1,
        'image' => 'uploads/menus/pizza.jpg', // assuming an image path
    ],
];

foreach ($menus as $menuData) {
    try {
        $menuId = $menuModel->insert($menuData);
        if ($menuId) {
            echo "Inserted menu: " . $menuData['menu_name'] . " with ID: $menuId\n";
        } else {
            echo "Failed to insert menu: " . $menuData['menu_name'] . "\n";
            print_r($menuModel->errors());
        }
    } catch (Exception $e) {
        echo "Exception inserting menu: " . $menuData['menu_name'] . " - " . $e->getMessage() . "\n";
    }
}

echo "Sample menus insertion completed.\n";
