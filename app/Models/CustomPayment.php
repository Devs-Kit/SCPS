<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class CustomPayment extends Model
{
    protected $fillable = [
        'title',
        'description',
        'category',
        'peso_amount',
        'token_amount',
        'expiration_date',
        'status',
        'created_by',
    ];

    protected $casts = [
        'expiration_date' => 'date',
        'peso_amount' => 'decimal:2',
    ];

    // Check if payment is expired
    public function isExpired()
    {
        return $this->expiration_date < now() || $this->status !== 'active';
    }

    // Check if payment is active
    public function isActive()
    {
        return $this->status === 'active' && $this->expiration_date >= now();
    }

    // Get remaining days until expiration
    public function getRemainingDaysAttribute()
    {
        if ($this->isExpired()) {
            return 0;
        }
        return max(0, now()->diffInDays($this->expiration_date, false));
    }

    // Relationship to User (creator)
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Relationship to Transactions
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
