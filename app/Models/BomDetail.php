<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BomDetail extends Model
{
    protected $fillable = [
        'bom_id',
        'component_name',
        'quantity_required',
        'unit'
    ];

    public function bom()
    {
        return $this->belongsTo(BomHeader::class, 'bom_id');
    }
}