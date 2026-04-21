<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'product_code',
        'product_name',
        'product_category',
        'unit',
        'standard_cost',
        'selling_price',
        'status'
    ];

    public function productionPlans()
    {
        return $this->hasMany(ProductionPlan::class);
    }

    public function workOrders()
    {
        return $this->hasMany(WorkOrder::class);
    }

    public function bomHeaders()
    {
        return $this->hasMany(BomHeader::class);
    }
}