<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TopUpRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'peso_amount',
        'tokens_requested',
        'status',
        'admin_notes',
        'approved_by',
        'approved_at',
    ];

    protected $casts = [
        'peso_amount' => 'decimal:2',
        'tokens_requested' => 'decimal:2',
        'approved_at' => 'datetime',
    ];

    // Auto-calculate tokens when creating
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($request) {
            if (empty($request->tokens_requested)) {
                $request->tokens_requested = $request->peso_amount / 5; // 1 token = ₱5
            }
        });
    }

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // ✅ NEW: Blockchain relationship
    public function blockchainBlocks()
    {
        return $this->morphMany(BlockchainLedger::class, 'reference');
    }
}
