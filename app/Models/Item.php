<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    /** @use HasFactory<\Database\Factories\ItemFactory> */
    use HasFactory;

    protected $guarded = [];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    /**
     * Scope to get items with low quantity
     */
    public function scopeLowQuantity($query, $threshold = 5)
    {
        return $query->where('quantity', '<', $threshold);
    }

    /**
     * Scope to get items in certain condition
     */
    public function scopeByCondition($query, $condition)
    {
        return $query->where('condition', $condition);
    }

    /**
     * Get active borrowed quantity of this item
     */
    public function getActiveBorrowedQuantity()
    {
        return $this->loans()
            ->where('status', 'borrowed')
            ->sum('quantity');
    }
}
