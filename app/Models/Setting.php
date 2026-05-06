<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'is_selected',
        'is_auto_approval',
        'approval_condition',
        'approval_threshold_days',
    ];

    public $timestamps = false;

    protected $casts = [
        'is_selected' => 'boolean',
        'is_auto_approval' => 'boolean',
    ];
}
