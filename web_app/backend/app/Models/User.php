<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\{HasMany, HasOne};
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasUuids, HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'telegram_id',
        'username',
        'referral_token',
        'avatar_uuid'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'referral_token',
        'avatar_uuid',
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        'created_at' => 'timestamp',
        'updated_at' => 'timestamp'
    ];

    protected $appends = [
        'avatar'
    ];

    public function activity(): HasOne
    {
        return $this->hasOne(Activity::class);
    }

    public function balance(): HasOne
    {
        return $this->hasOne(Balance::class);
    }

    public function farming(): HasOne
    {
        return $this->hasOne(Farming::class);
    }

    public function games(): HasMany
    {
        return $this->hasMany(Game::class);
    }

    public function inviter(): HasOne
    {
        return $this->hasOne(Friend::class);
    }

    public function friends(): HasMany
    {
        return $this->hasMany(Friend::class, 'inviter_id');
    }

    public function getAvatarAttribute(): string
    {

        $storage = Storage::disk('avatars');

        if ($storage->exists($this->avatar_uuid)) {
            return $storage->url($this->avatar_uuid);
        }

        return $storage->url('default');
    }

}
