<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Activity extends Model
{
    use HasFactory;

    public const DAILY_REWARDS = [
        0 => ['points' => 0, 'tickets' => 0],
        1 => ['points' => 10, 'tickets' => 1],
        2 => ['points' => 20, 'tickets' => 2],
        3 => ['points' => 30, 'tickets' => 3],
        4 => ['points' => 40, 'tickets' => 4],
        5 => ['points' => 50, 'tickets' => 5],
        6 => ['points' => 60, 'tickets' => 6],
        7 => ['points' => 70, 'tickets' => 7]
    ];

    protected $primaryKey = null;

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'user_id'
    ];

    protected $hidden = [
        'user_id'
    ];

    protected $casts = [
        'last_joined_at' => 'timestamp'
    ];

    protected function setKeysForSaveQuery($query): Builder
    {
        $query->where('user_id', $this->getAttribute('user_id'));

        return $query;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
