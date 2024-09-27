<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Friend extends Model
{
    use HasFactory;

    public const FRIEND_MULTIPLIER = 0.1;
    public const FRIEND_OF_FRIEND_MULTIPLIER = 0.025;

    protected $primaryKey = null;

    public $incrementing = false;

    protected $fillable = [
        'user_id',
        'inviter_id'
    ];

    protected $hidden = [
        'inviter_id',
        'total_earnings',
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        'earnings' => 'float',
        'total_earnings' => 'float',
        'created_at' => 'timestamp',
        'updated_at' => 'timestamp'
    ];

    protected function setKeysForSaveQuery($query): Builder
    {
        $query->where([
            'user_id' => $this->getAttribute('user_id'),
            'inviter_id' => $this->getAttribute('inviter_id')
        ]);

        return $query;
    }

    public function user(bool $isInviter = false): BelongsTo
    {
        return $this->belongsTo(User::class, $isInviter ? 'inviter_id' : 'user_id');
    }

    public function getAvatarAttribute(?string $avatar = null): string
    {
        $storage = Storage::disk('avatars');

        if ($avatar && $storage->exists($avatar)) {
            return $storage->url($avatar);
        }

        return $storage->url('default');
    }
}
