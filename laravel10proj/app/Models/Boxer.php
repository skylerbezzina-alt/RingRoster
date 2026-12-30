<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Boxer extends Model
{
    use HasFactory;

    protected $fillable = [
        'gym_id',
        'name',
        'nickname',
        'weight_class',
        'stance',
    ];

    public function gym()
    {
        return $this->belongsTo(Gym::class);
    }

    public function bouts()
    {
        return $this->hasMany(Bout::class);
    }
}
