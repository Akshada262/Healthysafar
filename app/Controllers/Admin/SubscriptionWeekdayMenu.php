<?php

namespace App\Controllers\Admin;

use App\Controllers\Admin\AdminBaseController;
use App\Models\SubscriptionPlanModel;
use App\Models\SubscriptionWeekdayMenuModel;
use App\Models\MenuModel;

class SubscriptionWeekdayMenu extends AdminBaseController
{
    protected SubscriptionPlanModel $plans;
    protected SubscriptionWeekdayMenuModel $weekdayMenus;
    protected MenuModel $menus;

    public function __construct()
    {
        $this->plans = new SubscriptionPlanModel();
        $this->weekdayMenus = new SubscriptionWeekdayMenuModel();
        $this->menus = new MenuModel();
    }

    public function index($planId)
    {
        $plan = $this->plans->find($planId);
        if (!$plan) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $allMenus = $this->menus->findAll();
        $existingMenus = $this->weekdayMenus->getByPlanId($planId);

        $menuMap = [];
        foreach ($existingMenus as $menu) {
            $menuMap[$menu['weekday']] = $menu;
        }

        return view('admin/subscription_weekday_menus/index', [
            'plan' => $plan,
            'allMenus' => $allMenus,
            'menuMap' => $menuMap,
        ]);
    }

    public function update($planId)
    {
        $plan = $this->plans->find($planId);
        if (!$plan) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [];
        for ($weekday = 1; $weekday <= 7; $weekday++) {
            $menuId = $this->request->getPost('menu_' . $weekday);
            if ($menuId) {
                $data[] = [
                    'subscription_plan_id' => $planId,
                    'weekday' => $weekday,
                    'menu_id' => $menuId,
                ];
            }
        }

        // Delete existing and insert new
        $this->weekdayMenus->where('subscription_plan_id', $planId)->delete();
        if (!empty($data)) {
            $this->weekdayMenus->insertBatch($data);
        }

        return redirect()->to(site_url('admin/subscription-plans/' . $planId . '/weekday-menus'))
                         ->with('success', 'Weekday menus updated successfully.');
    }
}
