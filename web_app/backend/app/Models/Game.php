<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Game extends Model
{
    use HasUuids, HasFactory;

    protected $fillable = [
        'user_id',
        'score'
    ];

    protected $hidden = [
        'user_id',
        'score',
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        'created_at' => 'timestamp',
        'updated_at' => 'timestamp'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /*public function setScoreAttribute(?int $score): void
    {
        if ($score) {
            $this->makeVisible('score');
        }

        $this->attributes['score'] = $score;
    }*/
}
