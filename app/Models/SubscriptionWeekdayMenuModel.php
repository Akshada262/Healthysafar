<?php

namespace App\Models;

use CodeIgniter\Model;

class SubscriptionWeekdayMenuModel extends Model
{
    protected $table            = 'subscription_weekday_menus';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $useTimestamps    = true;

    protected $allowedFields = [
        'subscription_plan_id',
        'weekday',
        'menu_id',
        'menu_name',
        'short_description',
        'long_description',
        'is_active',
        'image',
    ];

    public function getByPlanId(int $planId): array
    {
        return $this->where('subscription_plan_id', $planId)->findAll();
    }

    public function getMenuForWeekday(int $planId, int $weekday): ?array
    {
        return $this->where('subscription_plan_id', $planId)
                    ->where('weekday', $weekday)
                    ->first();
    }
}
