<?php

namespace App\Models;

use CodeIgniter\Model;

class SubscriptionPlanModel extends Model
{
    protected $table            = 'subscription_plans';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields = [
        'title',
        'slug',
        'short_description',
        'long_description',
        'thumbnail_url',
        'banner_url',
        'base_price',
        'pricing_type',
        'menu_mode',
        'choice_per_day_limit',
        'is_active',
        'sort_order',
        'delivery_days',
        'menu_change_enabled',
        'menu_change_limit',
        'cut_off_hour',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Get all active plans for frontend listing.
     */
    public function getActivePlans(): array
    {
        return $this->where('is_active', 1)
                    ->orderBy('sort_order', 'ASC')
                    ->orderBy('id', 'DESC')
                    ->findAll();
    }

    /**
     * Find a single active plan by slug.
     */
    public function getBySlug(string $slug): ?array
    {
        return $this->where('slug', $slug)
                    ->where('is_active', 1)
                    ->first();
    }
}