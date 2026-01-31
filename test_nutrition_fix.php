<?php

// Bootstrap CodeIgniter
require_once 'vendor/autoload.php';
require_once 'app/Config/Paths.php';

$paths = new \Config\Paths();
$app = \CodeIgniter\Boot::bootWeb($paths);

// Get the database connection
$db = \Config\Database::connect();

// Load the models
$planModel = new \App\Models\SubscriptionPlanModel();
$nutritionModel = new \App\Models\SubscriptionPlanNutritionModel();

// Test data for plan insertion
$planData = [
    'title' => 'Test Plan for Nutrition Fix',
    'slug' => 'test-plan-nutrition-fix-' . time(),
    'short_description' => 'Testing nutrition insert fix',
    'long_description' => 'This plan tests the fix for duplicate primary key error in nutrition table.',
    'base_price' => 150.00,
    'pricing_type' => 'per_package',
    'menu_mode' => 'fixed',
    'choice_per_day_limit' => 1,
    'is_active' => 1,
    'sort_order' => 0,
    'delivery_days' => json_encode(['monday', 'tuesday', 'wednesday']),
];

try {
    echo "Inserting subscription plan...\n";
    $planId = $planModel->insert($planData);
    if ($planId) {
        echo "SUCCESS: Plan inserted with ID: $planId\n";

        // Now test nutrition insert
        echo "Inserting nutrition data...\n";
        $nutritionData = [
            'subscription_plan_id' => $planId,
            'calories_kcal' => 2000,
            'protein_g' => 50.0,
            'carbs_g' => 250.0,
            'fats_g' => 70.0,
            'notes' => 'Test nutrition data',
        ];

        $existingNut = $nutritionModel->getByPlanId($planId);
        if ($existingNut && !empty($existingNut['id'])) {
            echo "Updating existing nutrition...\n";
            $result = $nutritionModel->update((int)$existingNut['id'], $nutritionData);
            echo $result ? "SUCCESS: Nutrition updated\n" : "FAILURE: Nutrition update failed\n";
        } else {
            echo "Inserting new nutrition...\n";
            unset($nutritionData['id']); // Ensure id is not passed
            $result = $nutritionModel->insert($nutritionData);
            echo $result ? "SUCCESS: Nutrition inserted with ID: $result\n" : "FAILURE: Nutrition insert failed\n";
        }

        // Test update scenario
        echo "Testing update scenario...\n";
        $updatedNutrition = [
            'subscription_plan_id' => $planId,
            'calories_kcal' => 2200,
            'protein_g' => 55.0,
            'carbs_g' => 260.0,
            'fats_g' => 75.0,
            'notes' => 'Updated test nutrition data',
        ];

        $existingNut = $nutritionModel->getByPlanId($planId);
        if ($existingNut && !empty($existingNut['id'])) {
            $result = $nutritionModel->update((int)$existingNut['id'], $updatedNutrition);
            echo $result ? "SUCCESS: Nutrition updated in update scenario\n" : "FAILURE: Nutrition update failed in update scenario\n";
        } else {
            unset($updatedNutrition['id']);
            $result = $nutritionModel->insert($updatedNutrition);
            echo $result ? "SUCCESS: Nutrition inserted in update scenario with ID: $result\n" : "FAILURE: Nutrition insert failed in update scenario\n";
        }

    } else {
        echo "FAILURE: Plan insert returned false\n";
        print_r($planModel->errors());
    }
} catch (Exception $e) {
    echo "EXCEPTION: " . $e->getMessage() . "\n";
}
