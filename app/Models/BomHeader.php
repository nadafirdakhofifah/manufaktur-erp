<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BomHeader extends Model
{
    protected $fillable = [
        'product_id',
        'version',
        'created_date'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function details()
    {
        return $this->hasMany(BomDetail::class, 'bom_id');
    }
}