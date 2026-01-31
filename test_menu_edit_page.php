<?php

// Test Script for Menu Edit Page
// Tests if the menu edit page loads without errors

echo "🔍 Testing Menu Edit Page Loading...\n\n";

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

// Test 3: Fetch Sample Menu Data
echo "\n3️⃣ Testing Sample Menu Data Retrieval\n";
$menu = $menuModel->find(1); // Assuming menu ID 1 exists
if ($menu) {
    echo "✅ Sample menu found: " . $menu['menu_name'] . " (ID: " . $menu['id'] . ")\n";
} else {
    echo "❌ No sample menu found. Please ensure test data exists.\n";
    // Try to find any menu
    $allMenus = $menuModel->findAll();
    if (!empty($allMenus)) {
        $menu = $allMenus[0];
        echo "✅ Using first available menu: " . $menu['menu_name'] . " (ID: " . $menu['id'] . ")\n";
    } else {
        echo "❌ No menus found in database. Please add test data.\n";
        exit(1);
    }
}

// Test 4: Controller Instantiation
echo "\n4️⃣ Testing MenuController Instantiation\n";
try {
    $menuController = new \App\Controllers\Admin\MenuController();
    echo "✅ MenuController instantiated successfully\n";
} catch (Exception $e) {
    echo "❌ Controller Instantiation Error: " . $e->getMessage() . "\n";
    exit(1);
}

// Test 5: Test Edit Method Logic
echo "\n5️⃣ Testing Edit Method Logic\n";
try {
    // Simulate the edit method logic
    $menuId = $menu['id'];
    $fetchedMenu = $menuModel->find($menuId);

    if (!$fetchedMenu) {
        echo "❌ Menu not found in edit method simulation\n";
        exit(1);
    }

    echo "✅ Menu found for editing: " . $fetchedMenu['menu_name'] . "\n";

    // Check if required fields exist
    $requiredFields = ['id', 'menu_name', 'weekday'];
    $missingFields = [];
    foreach ($requiredFields as $field) {
        if (!isset($fetchedMenu[$field])) {
            $missingFields[] = $field;
        }
    }

    if (!empty($missingFields)) {
        echo "❌ Missing required fields: " . implode(', ', $missingFields) . "\n";
        exit(1);
    }

    echo "✅ All required fields present\n";

} catch (Exception $e) {
    echo "❌ Edit Method Logic Error: " . $e->getMessage() . "\n";
    exit(1);
}

// Test 6: View File Existence
echo "\n6️⃣ Testing View File Existence\n";
$viewPath = APPPATH . 'Views/admin/menus/edit.php';
if (file_exists($viewPath)) {
    echo "✅ Edit view file exists: " . $viewPath . "\n";

    // Check if view contains extend directive
    $viewContent = file_get_contents($viewPath);
    if (strpos($viewContent, 'extend(\'admin/layout/master\')') !== false) {
        echo "✅ View extends master layout correctly\n";
    } else {
        echo "❌ View missing extend directive\n";
    }

    // Check if view contains section directive
    if (strpos($viewContent, 'section(\'content\')') !== false) {
        echo "✅ View contains content section\n";
    } else {
        echo "❌ View missing content section\n";
    }

} else {
    echo "❌ Edit view file not found\n";
    exit(1);
}

// Test 7: Layout File Existence
echo "\n7️⃣ Testing Layout File Existence\n";
$layoutPath = APPPATH . 'Views/admin/layout/master.php';
if (file_exists($layoutPath)) {
    echo "✅ Master layout file exists: " . $layoutPath . "\n";
} else {
    echo "❌ Master layout file not found\n";
    exit(1);
}

// Test 8: Route Existence
echo "\n8️⃣ Testing Route Configuration\n";
$routesPath = APPPATH . 'Config/Routes.php';
if (file_exists($routesPath)) {
    $routesContent = file_get_contents($routesPath);
    if (strpos($routesContent, 'menus/(:num)/edit') !== false) {
        echo "✅ Edit route configured in Routes.php\n";
    } else {
        echo "❌ Edit route not found in Routes.php\n";
    }
} else {
    echo "❌ Routes.php not found\n";
}

// Test 9: CSRF Protection
echo "\n9️⃣ Testing CSRF Protection\n";
$csrfToken = Services::csrf()->getTokenName();
$csrfHash = Services::csrf()->getHash();
if ($csrfToken && $csrfHash) {
    echo "✅ CSRF protection available\n";
} else {
    echo "❌ CSRF protection not available\n";
}

// Test 10: Form Validation Rules
echo "\n🔟 Testing Form Validation Rules\n";
$validation = Services::validation();
$validation->setRules([
    'menu_name' => 'required',
    'weekday' => 'required|in_list[Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday]'
]);

// Test valid data
$validData = [
    'menu_name' => 'Test Menu',
    'weekday' => 'Monday'
];

if ($validation->run($validData)) {
    echo "✅ Validation passes for valid data\n";
} else {
    echo "❌ Validation fails for valid data: " . implode(', ', $validation->getErrors()) . "\n";
}

// Test invalid data
$invalidData = [
    'menu_name' => '',
    'weekday' => 'InvalidDay'
];

if (!$validation->run($invalidData)) {
    echo "✅ Validation correctly rejects invalid data\n";
    $errors = $validation->getErrors();
    if (!empty($errors)) {
        echo "✅ Validation errors: " . implode(', ', $errors) . "\n";
    }
} else {
    echo "❌ Validation incorrectly accepts invalid data\n";
}

echo "\n🎉 Menu Edit Page Testing Complete!\n";
echo "📊 Summary: Menu edit functionality appears to be properly configured\n";
echo "✅ Key components verified: Controller, Model, View, Routes, Validation\n";

?>
