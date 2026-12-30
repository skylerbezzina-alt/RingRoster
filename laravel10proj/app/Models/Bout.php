<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bout extends Model
{
    use HasFactory;

    protected $fillable = [
        'boxer_id',
        'opponent',
        'bout_date',
        'result',
        'rounds',
        'venue',
        'notes',
    ];

    protected $casts = [
        'bout_date' => 'date',
    ];

    public function boxer()
    {
        return $this->belongsTo(Boxer::class);
    }
}
