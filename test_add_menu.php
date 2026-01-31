<?php

// Test script to simulate adding a menu and see the error

echo "🔍 Testing Add Menu Functionality...\n\n";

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

use App\Controllers\Admin\MenuController;
use App\Models\MenuModel;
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
echo "\n2️⃣ Testing MenuModel Instantiation\n";
try {
    $menuModel = new MenuModel();
    echo "✅ MenuModel instantiated successfully\n";
} catch (Exception $e) {
    echo "❌ Model Instantiation Error: " . $e->getMessage() . "\n";
    exit(1);
}

// Test 3: Check Table Structure
echo "\n3️⃣ Testing Menus Table Structure\n";
try {
    $columns = $db->getFieldNames('menus');
    echo "✅ Menus table columns: " . implode(', ', $columns) . "\n";

    // Check if required columns exist
    $requiredColumns = ['menu_name', 'weekday', 'short_description', 'long_description', 'is_active'];
    $missingColumns = [];
    foreach ($requiredColumns as $col) {
        if (!in_array($col, $columns)) {
            $missingColumns[] = $col;
        }
    }

    if (empty($missingColumns)) {
        echo "✅ All required columns present\n";
    } else {
        echo "❌ Missing columns: " . implode(', ', $missingColumns) . "\n";
    }
} catch (Exception $e) {
    echo "❌ Table Structure Error: " . $e->getMessage() . "\n";
    exit(1);
}

// Test 4: Simulate Menu Insert
echo "\n4️⃣ Testing Menu Insert Simulation\n";
try {
    $testData = [
        'menu_name' => 'Test Menu',
        'weekday' => 'Monday',
        'short_description' => 'Test short desc',
        'long_description' => 'Test long desc',
        'is_active' => 1
    ];

    echo "📝 Attempting to insert: " . json_encode($testData) . "\n";

    $insertedId = $menuModel->insert($testData);

    if ($insertedId) {
        echo "✅ Menu inserted successfully with ID: $insertedId\n";

        // Clean up test data
        $menuModel->delete($insertedId);
        echo "🧹 Test data cleaned up\n";
    } else {
        echo "❌ Menu insert failed\n";
        $errors = $menuModel->errors();
        if ($errors) {
            echo "📋 Validation Errors: " . json_encode($errors) . "\n";
        }
    }
} catch (Exception $e) {
    echo "❌ Insert Error: " . $e->getMessage() . "\n";
    exit(1);
}

// Test 5: Controller Method Test
echo "\n5️⃣ Testing MenuController Store Method\n";
try {
    // Mock request data
    $request = Services::request();
    $request->setMethod('post');
    $request->setPost([
        'menu_name' => 'Controller Test Menu',
        'weekday' => 'Tuesday',
        'short_description' => 'Controller test',
        'long_description' => 'Controller test long desc',
        'csrf_test_name' => 'test_token' // Mock CSRF
    ]);

    $controller = new MenuController();
    $controller->request = $request;

    // Try to call store method
    echo "📝 Attempting to call MenuController::store()\n";

    // We can't easily test the full controller without mocking session/auth
    // But we can check if the method exists
    if (method_exists($controller, 'store')) {
        echo "✅ MenuController::store() method exists\n";
    } else {
        echo "❌ MenuController::store() method missing\n";
    }

} catch (Exception $e) {
    echo "❌ Controller Test Error: " . $e->getMessage() . "\n";
}

// Test 6: Check Routes
echo "\n6️⃣ Testing Routes\n";
try {
    $routes = Services::routes();
    // Check if admin/menus/store route exists
    $routeExists = false;
    // We can't easily check routes without full CI4 bootstrap
    echo "✅ Routes check skipped (requires full bootstrap)\n";
} catch (Exception $e) {
    echo "❌ Routes Test Error: " . $e->getMessage() . "\n";
}

// Test 7: Check CSRF
echo "\n7️⃣ Testing CSRF Configuration\n";
try {
    $config = config('Security');
    if ($config->csrfProtection === 'session') {
        echo "✅ CSRF protection enabled\n";
    } else {
        echo "⚠️ CSRF protection: " . $config->csrfProtection . "\n";
    }
} catch (Exception $e) {
    echo "❌ CSRF Test Error: " . $e->getMessage() . "\n";
}

echo "\n🎉 Add Menu Testing Complete!\n";
echo "📊 If all tests pass, the issue might be in the frontend or authentication.\n";

?>
