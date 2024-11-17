<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\AsCollection;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasUuids, HasFactory;

    public const KIND_INITIAL = 'INITIAL';
    public const KIND_ONGOING = 'ONGOING';

    public const TYPE_SOCIAL_SUBSCRIPTION = 'SOCIAL_SUBSCRIPTION';
    public const TYPE_PROGRESS_TARGET = 'PROGRESS_TARGET';

    public const STATUS_NOT_STARTED = 'NOT_STARTED';
    public const STATUS_STARTED = 'STARTED';
    public const STATUS_READY_FOR_CLAIM = 'READY_FOR_CLAIM';
    public const STATUS_FINISHED = 'FINISHED';

    protected $fillable = [
        'kind',
        'type',
        'icon',
        'title',
        'description',
        'reward',
        'specs',
        'hidden'
    ];

    protected $hidden = [
        'specs',
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        'reward' => 'float',
        'specs' => AsCollection::class,
        'hidden' => 'boolean',
        'created_at' => 'timestamp',
        'updated_at' => 'timestamp'
    ];
}
