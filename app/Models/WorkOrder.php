<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkOrder extends Model
{
    protected $fillable = [
        'plan_id',
        'product_id',
        'quantity',
        'start_date',
        'end_date',
        'actual_end_date',
        'status'
    ];

    public function plan()
    {
        return $this->belongsTo(ProductionPlan::class, 'plan_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function results()
    {
        return $this->hasMany(ProductionResult::class, 'wo_id');
    }

    public function qcResults()
    {
        return $this->hasMany(QcResult::class, 'wo_id');
    }
}