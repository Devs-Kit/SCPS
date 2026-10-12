<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;
    protected $fillable = ['title', 'description', 'event_date', 'target_tokens', 'status','course'];

    public function contributions()
    {
        return $this->hasMany(Contribution::class);
    }
}
