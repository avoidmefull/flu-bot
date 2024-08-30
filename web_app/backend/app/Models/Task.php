<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasUuids, HasFactory;

    protected $hidden = [
        'specs',
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        'specs' => 'array',
        'created_at' => 'timestamp',
        'updated_at' => 'timestamp'
    ];
}
