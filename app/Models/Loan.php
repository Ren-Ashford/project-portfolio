<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Loan extends Model
{
    /** @use HasFactory<\Database\Factories\LoanFactory> */
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'borrow_date' => 'datetime',
        'return_date' => 'datetime',
        'returned_at' => 'datetime',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope to get active borrowings
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'borrowed');
    }

    /**
     * Scope to get returned items
     */
    public function scopeReturned($query)
    {
        return $query->where('status', 'returned');
    }

    /**
     * Scope to get overdue loans
     */
    public function scopeOverdue($query)
    {
        return $query->where('status', 'overdue')->orWhere(function ($q) {
            $q->where('status', 'borrowed')
                ->where('return_date', '<', Carbon::today());
        });
    }

    /**
     * Check if loan is overdue
     */
    public function isOverdue()
    {
        return $this->status === 'borrowed' && $this->return_date->isBefore(Carbon::today());
    }

    /**
     * Get days until due
     */
    public function daysUntilDue()
    {
        return $this->return_date->diffInDays(Carbon::today());
    }
}
