<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gym extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'city',
        'description',
    ];

    public function boxers()
    {
        return $this->hasMany(Boxer::class);
    }
}
