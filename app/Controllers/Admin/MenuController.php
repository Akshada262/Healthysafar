<?php

namespace App\Controllers\Admin;

use App\Controllers\Admin\AdminBaseController;
use App\Models\MenuModel;
use App\Models\SubscriptionPlanModel;

class MenuController extends AdminBaseController
{
    protected $menuModel;

    public function __construct()
    {
        $this->menuModel = new MenuModel();
    }

    public function index()
    {
        $data['menus'] = $this->menuModel->findAll();
        return view('admin/menus/index', $data);
    }

    public function edit($id)
    {
        $menu = $this->menuModel->find($id);

        if (!$menu) {
            return redirect()->back()->with('error', 'Menu not found');
        }

        $planModel = new SubscriptionPlanModel();
        $data['menu'] = $menu;
        $data['subscription_plans'] = $planModel->getActivePlans();
        return view('admin/menus/edit', $data);
    }

    public function store()
    {
        $validation = \Config\Services::validation();
        $validation->setRules([
            'menu_name' => 'required',
            'weekday' => 'required|in_list[Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('error', $validation->getErrors());
        }

        $data = [
            'menu_name'         => $this->request->getPost('menu_name'),
            'weekday'           => $this->request->getPost('weekday'),
            'short_description' => $this->request->getPost('short_description'),
            'long_description'  => $this->request->getPost('long_description'),
            'is_active'         => 1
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

        $this->menuModel->insert($data);

        return redirect()->back()->with('success', 'Menu added');
    }

    public function update($id)
    {
        $menu = $this->menuModel->find($id);

        if (!$menu) {
            return redirect()->back()->with('error', 'Menu not found');
        }

        $validation = \Config\Services::validation();
        $validation->setRules([
            'menu_name' => 'required',
            'weekday' => 'required|in_list[Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('error', $validation->getErrors());
        }

        $data = [
            'menu_name'         => $this->request->getPost('menu_name'),
            'weekday'           => $this->request->getPost('weekday'),
            'short_description' => $this->request->getPost('short_description'),
            'long_description'  => $this->request->getPost('long_description')
        ];

        // Handle image upload
        $image = $this->request->getFile('image');
        if ($image && $image->isValid() && !$image->hasMoved()) {
            $newName = $image->getRandomName();
            $image->move(FCPATH . 'uploads/menus', $newName);
            $data['image'] = 'uploads/menus/' . $newName;
        }

        $this->menuModel->update($id, $data);

        return redirect()->to(site_url('admin/menus'))->with('success', 'Menu updated successfully');
    }

    public function toggleStatus($id)
    {
        $menu = $this->menuModel->find($id);

        if (!$menu) {
            return redirect()->back()->with('error', 'Menu not found');
        }

        $this->menuModel->update($id, [
            'is_active' => $menu['is_active'] ? 0 : 1
        ]);

        return redirect()->back()->with('success', 'Menu status updated');
    }

    public function getMenusByWeekday()
    {
        $weekday = $this->request->getGet('weekday');
        $active = $this->request->getGet('active');

        $query = $this->menuModel;

        if ($weekday) {
            $query = $query->where('weekday', $weekday);
        }

        if ($active !== null) {
            $query = $query->where('is_active', (int)$active);
        }

        $menus = $query->findAll();

        return $this->response->setJSON(['menus' => $menus]);
    }

    public function getDeliveryDays()
    {
        $planId = $this->request->getGet('plan_id');
        $planModel = new SubscriptionPlanModel();
        $plan = $planModel->find($planId);

        if (!$plan) {
            return $this->response->setJSON(['error' => 'Plan not found'], 404);
        }

        $deliveryDays = json_decode($plan['delivery_days'], true) ?: [];
        return $this->response->setJSON(['delivery_days' => $deliveryDays]);
    }
}
