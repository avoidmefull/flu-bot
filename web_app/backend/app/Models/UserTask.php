<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\AsCollection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class UserTask extends Model
{
    use HasFactory;

    protected $primaryKey = null;

    public $incrementing = false;

    protected $fillable = [
        'user_id',
        'task_id',
        'status'
    ];

    protected $hidden = [
        'specs',
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        'specs' => AsCollection::class,
        'hidden' => 'boolean',
        'created_at' => 'timestamp',
        'updated_at' => 'timestamp',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }

    public function getIconAttribute(?string $icon = null): string
    {
        $storage = Storage::disk('icons');

        if ($icon && $storage->exists($icon)) {
            return $storage->url($icon);
        }

        return $storage->url('default-task');
    }

    public function getStatusAttribute(?string $status = null): string
    {
        if ($status) {
            return $status;
        }

        return Task::STATUS_NOT_STARTED;
    }
}
