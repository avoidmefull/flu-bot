<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Farming extends Model
{
    use HasFactory;

    protected $primaryKey = null;

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'user_id'
    ];

    protected $hidden = [
        'user_id',
        'count',
        'total_earnings'
    ];

    protected $casts = [
        'total_earnings' => 'float',
        'start_time' => 'timestamp',
        'end_time' => 'timestamp'
    ];

    protected $appends = [
        'earnings_rate',
        'earnings'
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

    public function getDurationAttribute(): int
    {
        return 60 * 60 * 8;
    }

    public function getEarningsRateAttribute(): float
    {
        return 0.002;
    }

    public function getEarningsAttribute(): float
    {

        if ($this->start_time) {

            $timeLeft = min(now()->timestamp - $this->start_time, $this->duration);

            return round($timeLeft * $this->earnings_rate, 3);
        }

        return 0;
    }
}
