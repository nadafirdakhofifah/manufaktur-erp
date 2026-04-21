<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductionPlan extends Model
{
    protected $fillable = [
        'product_id',
        'planned_quantity',
        'planned_date',
        'status',
        'notes'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function workOrders()
    {
        return $this->hasMany(WorkOrder::class, 'plan_id');
    }
}