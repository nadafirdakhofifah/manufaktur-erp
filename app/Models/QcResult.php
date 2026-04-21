<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QcResult extends Model
{
    protected $fillable = [
        'wo_id',
        'passed_qty',
        'failed_qty',
        'remarks',
        'check_date'
    ];

    public function workOrder()
    {
        return $this->belongsTo(WorkOrder::class, 'wo_id');
    }
}