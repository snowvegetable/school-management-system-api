<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $table = 'roles';

    protected $fillable = [
        'name',
        'is_deleted'
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'is_deleted',
        'pivot'
    ];
}
