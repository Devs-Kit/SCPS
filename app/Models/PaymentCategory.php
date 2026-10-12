<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'token_price',
        'description',
        'is_active',
    ];

    protected $casts = [
        'token_price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function getPesoAmountAttribute()
    {
        return $this->token_price * 5; // 1 token = ₱5
    }
}
