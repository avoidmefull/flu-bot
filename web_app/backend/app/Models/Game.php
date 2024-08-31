<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    use HasFactory;

    protected $primaryKey = null;

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'count',
        'total_earnings',
        'start_time'
    ];

    protected $hidden = [
        'user_id',
        'count',
        'total_earnings'
    ];

    protected $casts = [
        'start_time' => 'timestamp'
    ];
}
