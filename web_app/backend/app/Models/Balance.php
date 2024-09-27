<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Balance extends Model
{
    use HasFactory;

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
        'amount' => 'float'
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
