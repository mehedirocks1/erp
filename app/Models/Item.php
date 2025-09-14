<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Item extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'type','name','code','unit',
        'pack_capacity','pack_name','pack_ratio',
        'bulk_pack_name','bulk_pack_unit','bulk_pack_ratio',
        'trade_price','avg_price','retail_price',
        'reorder_label','stock_avg_price',
        'is_active','group_id',
    ];

    public function group() { return $this->belongsTo(ItemGroup::class, 'group_id'); }
}
