<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ItemGroup extends Model
{
    use SoftDeletes;



    protected $fillable = [
        'name',
        'parent_id',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'bool',
    ];

    /** Parent group */
    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    /** Child groups */
    public function children()
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    /** This group's items */
    public function items()
    {
        return $this->hasMany(Item::class, 'group_id');
    }

    /** Scope: only active groups */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
