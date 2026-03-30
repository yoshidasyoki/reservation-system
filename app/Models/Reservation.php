<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Reservation extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'status',
        'title',
        'start',
        'end',
        'run_time',
        'comment',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
