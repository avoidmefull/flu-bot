<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use \Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\{HasMany, HasOne};
use Illuminate\Database\Query\JoinClause;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Storage;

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
        'updated_at'=> 'timestamp'
    ];

    protected $appends = [
        'avatar'
    ];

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

    public function userTasks(): HasMany
    {
        return $this->hasMany(UserTask::class);
    }

    public function allFriends(): Collection
    {
        return Friend::leftJoin('friends as ff', function (JoinClause $join) {
            $join->on('friends.user_id', '=', 'ff.inviter_id')->where(['friends.inviter_id' => $this->id]);
        })
            ->groupBy('friends.user_id')
            ->select(['friends.user_id', 'friends.amount', 'friends.total_amount', DB::raw('COUNT(ff.user_id) AS friends')])
            ->get();
    }

    public function getAvatarAttribute() : string
    {

        $storage = Storage::disk('avatars');

        if ($storage->exists($this->avatar_uuid)) {
            return $storage->url($this->avatar_uuid);
        }

        return $storage->url('default');
    }

}
