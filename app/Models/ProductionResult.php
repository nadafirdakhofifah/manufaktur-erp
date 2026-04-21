<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductionResult extends Model
{
    protected $fillable = [
        'wo_id',
        'product_id',
        'quantity_produced',
        'quantity_good',
        'quantity_defect',
        'production_date',
        'notes'
    ];

    public function workOrder()
    {
        return $this->belongsTo(WorkOrder::class, 'wo_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}