<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// Added "implements MustVerifyEmail" here
class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'school_id',
        'course',
        'section',
        'email',
        'password',
        'role'
    ];

    protected $hidden = [
        'password',
        'remember_token'
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed'
        ];
    }

    public function wallet()
    {
        return $this->hasOne(Wallet::class);
    }

    public function contributions()
    {
        return $this->hasMany(\App\Models\Contribution::class, 'user_id');
    }

    // Add this relationship to check student payments
    public function transactions()
    {
        return $this->hasMany(\App\Models\Transaction::class, 'user_id');
    }
}
