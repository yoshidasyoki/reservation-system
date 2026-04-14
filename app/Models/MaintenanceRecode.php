<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MaintenanceRecode extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'maintenance_category_id',
        'title',
        'comment',
        'maintenance_date',
    ];

    protected function casts(): array
    {
        return [
            'maintenance_date' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function maintenanceCategory()
    {
        return $this->belongsTo(MaintenanceCategory::class);
    }
}
