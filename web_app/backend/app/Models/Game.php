<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Game extends Model
{
    use HasUuids, HasFactory;

    public const STATUS_STARTED = 'STARTED';
    public const STATUS_FINISHED = 'FINISHED';
    public const STATUS_CANCELED = 'CANCELED';

    protected $fillable = [
        'user_id',
        'score',
        'status'
    ];

    protected $hidden = [
        'user_id',
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        'score' => 'float',
        'created_at' => 'timestamp',
        'updated_at' => 'timestamp'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // public function setScoreAttribute(?int $score): void
    // {
    //     $this->makeHiddenIf($score === null, 'score');

    //     $this->attributes['score'] = $score;
    // }
}
