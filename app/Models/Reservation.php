<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Reservation extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'approval_status_id',
        'title',
        'start_datetime',
        'end_datetime',
        'run_time',
        'comment',
    ];
}
