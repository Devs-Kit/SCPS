<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_id',
        'user_id',
        'type',
        'tokens_amount',
        'peso_amount',
        'event_id',
        'custom_payment_id',
        'description',
        'status',
        'blockchain_hash',
    ];

    protected $casts = [
        'tokens_amount' => 'decimal:2',
        'peso_amount' => 'decimal:2',
    ];

    // Auto-generate unique Transaction ID
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($transaction) {
            if (empty($transaction->transaction_id)) {
                // Format: ISPSC-YYYYMMDD-RANDOM6CHARS
                $transaction->transaction_id = 'ISPSC-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
            }
        });
    }

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    // ✅ NEW: Blockchain relationship
    public function blockchainRecord()
    {
        return $this->hasOne(BlockchainLedger::class, 'transaction_id');
    }

    // Polymorphic relationship
    public function blockchainBlocks()
    {
        return $this->morphMany(BlockchainLedger::class, 'reference');
    }

    public function customPayment()
    {
        return $this->belongsTo(CustomPayment::class);
    }
}
