<?php

namespace App\Models;

use CodeIgniter\Model;

class SubscriptionModel extends Model
{
    protected $table            = 'subscriptions';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

   protected $allowedFields = [
    'customer_id',
    'subscription_plan_id',
    'title',
    'slug',
    'short_description',
    'long_description',
    'base_price',
    'pricing_type',
    'menu_type',
    'duration',
    'active',
    'sort_order',
    'delivery_days',
    'cutoff_time',
    'replacement_limit',
    'menu_change_credits',
    'used_menu_changes',
    'cutoff_hour',
    'status',
    'start_date',
    'end_date',
    'menu_change_used',
    'postponement_used',
    'created_at',
    'updated_at'
];


    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getActiveSubscriptions()
    {
        return $this->where('status', 'active')->findAll();
    }
}