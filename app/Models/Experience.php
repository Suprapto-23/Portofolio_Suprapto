<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    protected $fillable = [
        'company',
        'position',
        'location',
        'period',
        'start_date',
        'end_date',
        'is_current',
        'description',
        'responsibilities',
        'company_logo',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'responsibilities' => 'array',
        'is_current' => 'boolean',
        'is_active' => 'boolean',
    ];
}
