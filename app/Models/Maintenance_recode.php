<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Maintenance_recode extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'maintenance_category_id',
        'title',
        'comment',
        'maintenance_date',
    ];
}
