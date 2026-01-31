<?php

namespace App\Controllers\Admin;

use App\Controllers\Admin\AdminBaseController;
use App\Models\SubscriptionPlanModel;
use App\Models\SubscriptionWeekdayMenuModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class SubscriptionPlanMenus extends AdminBaseController
{
    protected SubscriptionPlanModel $plans;
    protected SubscriptionWeekdayMenuModel $weekdayMenus;

    public function __construct()
    {
        $this->plans = new SubscriptionPlanModel();
        $this->weekdayMenus = new SubscriptionWeekdayMenuModel();
    }

    public function index(int $planId)
    {
        $plan = $this->plans->find($planId);
        if (!$plan) {
            throw PageNotFoundException::forPageNotFound('Subscription plan not found');
        }

        $menus = $this->weekdayMenus->where('subscription_plan_id', $planId)->findAll();

        // Create menu map for easy lookup
        $menuMap = [];
        foreach ($menus as $menu) {
            $menuMap[$menu['weekday']] = $menu;
        }

        // Get delivery days for the plan
        $deliveryDays = $this->getDeliveryDays($plan);
        if (empty($deliveryDays)) {
            $deliveryDays = [1, 2, 3, 4, 5, 6, 7]; // Default to all days if none configured
        }

        // Generate full weekday menu list (all 7 days)
        $weekdayMenus = [];
        $weekdayNames = [
            1 => 'Monday',
            2 => 'Tuesday',
            3 => 'Wednesday',
            4 => 'Thursday',
            5 => 'Friday',
            6 => 'Saturday',
            7 => 'Sunday',
        ];
        for ($weekdayNum = 1; $weekdayNum <= 7; $weekdayNum++) {
            $weekdayMenus[$weekdayNum] = [
                'weekday' => $weekdayNames[$weekdayNum],
                'menu' => $menuMap[$weekdayNum] ?? null,
                'has_delivery' => in_array($weekdayNum, $deliveryDays),
            ];
        }

        return view('admin/subscription_plans/menu_management', [
            'plan' => $plan,
            'weekdayMenus' => $weekdayMenus,
            'deliveryDays' => $deliveryDays,
        ]);
    }

    public function save(int $planId)
    {
        $plan = $this->plans->find($planId);
        if (!$plan) {
            throw PageNotFoundException::forPageNotFound('Subscription plan not found');
        }

        $rules = [
            'menu_name' => 'required|min_length[3]',
            'weekday' => 'required|integer|greater_than[0]|less_than_equal_to[7]',
            'short_description' => 'permit_empty|max_length[255]',
            'long_description' => 'permit_empty',
            'is_active' => 'permit_empty|in_list[0,1]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $weekday = (int) $this->request->getPost('weekday');
        $deliveryDays = $this->getDeliveryDays($plan);

        // Validate weekday is allowed for this plan
        if (!in_array($weekday, $deliveryDays)) {
            return redirect()->back()->withInput()->with('error', 'Selected weekday is not available for this plan');
        }

        // For fixed mode, check if menu already exists for this weekday
        if (($plan['menu_mode'] ?? 'fixed') === 'fixed') {
            $existing = $this->weekdayMenus->where('subscription_plan_id', $planId)
                                           ->where('weekday', $weekday)
                                           ->first();
            if ($existing) {
                return redirect()->back()->withInput()->with('error', 'A menu already exists for this weekday in fixed mode');
            }
        }

        $data = [
            'subscription_plan_id' => $planId,
            'weekday' => $weekday,
            'menu_name' => trim($this->request->getPost('menu_name')),
            'short_description' => trim($this->request->getPost('short_description')),
            'long_description' => trim($this->request->getPost('long_description')),
            'is_active' => $this->request->getPost('is_active') ? 1 : 0,
        ];

        // Handle image upload
        $image = $this->request->getFile('image');
        if ($image && $image->isValid() && !$image->hasMoved()) {
            // Validate image type and size
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $maxSize = 5 * 1024 * 1024; // 5MB

            if (!in_array($image->getMimeType(), $allowedTypes)) {
                return redirect()->back()->withInput()->with('error', 'Invalid image type. Only JPEG, PNG, GIF, and WebP are allowed.');
            }

            if ($image->getSize() > $maxSize) {
                return redirect()->back()->withInput()->with('error', 'Image size too large. Maximum size is 5MB.');
            }

            $newName = $image->getRandomName();
            $uploadPath = FCPATH . 'uploads/menus';

            // Ensure directory exists
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            if ($image->move($uploadPath, $newName)) {
                $data['image'] = 'uploads/menus/' . $newName;
            } else {
                return redirect()->back()->withInput()->with('error', 'Failed to upload image. Please try again.');
            }
        } elseif ($image && !$image->isValid()) {
            return redirect()->back()->withInput()->with('error', 'Invalid image file. Please select a valid image.');
        }

        if ($this->weekdayMenus->insert($data)) {
            return redirect()->back()->with('success', 'Menu added successfully');
        }

        return redirect()->back()->with('error', 'Failed to add menu');
    }

    public function delete(int $menuId)
    {
        $menu = $this->weekdayMenus->find($menuId);
        if (!$menu) {
            throw PageNotFoundException::forPageNotFound('Menu not found');
        }

        if ($this->weekdayMenus->delete($menuId)) {
            return redirect()->back()->with('success', 'Menu deleted successfully');
        }

        return redirect()->back()->with('error', 'Failed to delete menu');
    }

    public function edit(int $menuId)
    {
        $menu = $this->weekdayMenus->find($menuId);
        if (!$menu) {
            throw PageNotFoundException::forPageNotFound('Menu not found');
        }

        $plan = $this->plans->find($menu['subscription_plan_id']);
        if (!$plan) {
            throw PageNotFoundException::forPageNotFound('Subscription plan not found');
        }

        $deliveryDays = $this->getDeliveryDays($plan);
        if (empty($deliveryDays)) {
            $deliveryDays = [1, 2, 3, 4, 5, 6, 7]; // Default to all days if none configured
        }

        return view('admin/subscription_plans/menu_edit', [
            'plan' => $plan,
            'menu' => $menu,
            'deliveryDays' => $deliveryDays,
        ]);
    }

    public function update(int $menuId)
    {
        $menu = $this->weekdayMenus->find($menuId);
        if (!$menu) {
            throw PageNotFoundException::forPageNotFound('Menu not found');
        }

        $plan = $this->plans->find($menu['subscription_plan_id']);
        if (!$plan) {
            throw PageNotFoundException::forPageNotFound('Subscription plan not found');
        }

        $rules = [
            'menu_name' => 'required|min_length[3]',
            'weekday' => 'required|integer|greater_than[0]|less_than_equal_to[7]',
            'short_description' => 'permit_empty|max_length[255]',
            'long_description' => 'permit_empty',
            'is_active' => 'permit_empty|in_list[0,1]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $weekday = (int) $this->request->getPost('weekday');
        $deliveryDays = $this->getDeliveryDays($plan);

        // Validate weekday is allowed for this plan
        if (!in_array($weekday, $deliveryDays)) {
            return redirect()->back()->withInput()->with('error', 'Selected weekday is not available for this plan');
        }

        // For fixed mode, check if another menu exists for this weekday (excluding current)
        if (($plan['menu_mode'] ?? 'fixed') === 'fixed') {
            $existing = $this->weekdayMenus->where('subscription_plan_id', $plan['id'])
                                           ->where('weekday', $weekday)
                                           ->where('id !=', $menuId)
                                           ->first();
            if ($existing) {
                return redirect()->back()->withInput()->with('error', 'A menu already exists for this weekday in fixed mode');
            }
        }

        $data = [
            'weekday' => $weekday,
            'menu_name' => trim($this->request->getPost('menu_name')),
            'short_description' => trim($this->request->getPost('short_description')),
            'long_description' => trim($this->request->getPost('long_description')),
            'is_active' => $this->request->getPost('is_active') ? 1 : 0,
        ];

        // Handle image upload
        $image = $this->request->getFile('image');
        if ($image && $image->isValid() && !$image->hasMoved()) {
            $newName = $image->getRandomName();
            $image->move(FCPATH . 'uploads/menus', $newName);
            $data['image'] = 'uploads/menus/' . $newName;
        }

        if ($this->weekdayMenus->update($menuId, $data)) {
            return redirect()->to(site_url('admin/subscription-plans/' . $plan['id'] . '/menus'))->with('success', 'Menu updated successfully');
        }

        return redirect()->back()->with('error', 'Failed to update menu');
    }

    /**
     * Get delivery days for a plan as array of weekday numbers
     */
    private function getDeliveryDays(array $plan): array
    {
        $deliveryDaysStr = $plan['delivery_days'] ?? '';
        if (empty($deliveryDaysStr)) {
            return [1, 2, 3, 4, 5, 6, 7]; // Default to all days
        }

        $days = json_decode($deliveryDaysStr, true);
        if (!is_array($days)) {
            return [1, 2, 3, 4, 5, 6, 7]; // Fallback if invalid JSON
        }

        $weekdayMap = [
            'Monday' => 1,
            'Tuesday' => 2,
            'Wednesday' => 3,
            'Thursday' => 4,
            'Friday' => 5,
            'Saturday' => 6,
            'Sunday' => 7,
        ];

        $filteredDays = [];
        foreach ($days as $day) {
            if (isset($weekdayMap[$day])) {
                $filteredDays[] = $weekdayMap[$day];
            }
        }

        if (empty($filteredDays)) {
            return [1, 2, 3, 4, 5, 6, 7]; // Fallback if no valid days
        }

        return $filteredDays;
    }
}
