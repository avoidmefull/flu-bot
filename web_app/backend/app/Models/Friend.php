<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Friend extends Model
{
    use HasFactory;

    public const FRIENDS_MULTIPLIER = 0.1;
    public const FRIENDS_OF_FRIENDS_MULTIPLIER = 0.025;

    protected $primaryKey = null;

    public $incrementing = false;

    protected $fillable = [
        'user_id',
        'inviter_id',
        'earnings',
        'total_earnings'
    ];

    protected $hidden = [
        'inviter_id',
        'total_earnings',
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        'created_at' => 'timestamp',
        'updated_at' => 'timestamp'
    ];

    public function getAvatarAttribute(?string $avatar): string
    {
        $storage = Storage::disk('avatars');

        if ($avatar && $storage->exists($avatar)) {
            return $storage->url($avatar);
        }

        return $storage->url('default');
    }
}
