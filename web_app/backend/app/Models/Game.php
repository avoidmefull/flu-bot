<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $hidden = [
        'user_id',
        'count',
        'total_earnings'
    ];

    protected $casts = [
        'start_time' => 'timestamp'
    ];
}
