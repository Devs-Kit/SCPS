<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wallet extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'token_balance'];
    protected $casts = ['token_balance' => 'decimal:2'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ✅ NEW: Blockchain relationship (for balance snapshots)
    public function blockchainBlocks()
    {
        return $this->morphMany(BlockchainLedger::class, 'reference');
    }
}
