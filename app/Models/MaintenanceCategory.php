<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaintenanceCategory extends Model
{
    protected $fillable = [
        'name',
    ];

    public $timestamps = false;

    protected $casts = [
        'is_auto_check' => 'boolean',
    ];
}
