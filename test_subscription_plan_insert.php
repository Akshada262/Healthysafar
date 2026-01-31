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

// Load the model
$model = new \App\Models\SubscriptionPlanModel();

// Test data for insertion
$data = [
    'title' => 'Test Plan',
    'slug' => 'test-plan-' . time(),
    'short_description' => 'A test subscription plan',
    'long_description' => 'This is a test plan to verify the fix.',
    'base_price' => 100.00,
    'pricing_type' => 'per_package',
    'menu_mode' => 'fixed',
    'choice_per_day_limit' => 1,
    'is_active' => 1,
    'sort_order' => 0,
    'delivery_days' => json_encode(['monday', 'wednesday', 'friday']),
];

try {
    $planId = $model->insert($data);
    if ($planId) {
        echo "SUCCESS: Subscription plan inserted with ID: $planId\n";
    } else {
        echo "FAILURE: Insert returned false\n";
        print_r($model->errors());
    }
} catch (Exception $e) {
    echo "EXCEPTION: " . $e->getMessage() . "\n";
}
