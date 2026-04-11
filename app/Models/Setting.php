<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'is_auto_approval',
        'approval_threshold_days'
    ];

    public $timestamps = false;
}
