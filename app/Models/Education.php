<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    protected $table = 'educations';

    protected $fillable = [
        'institution',
        'degree',
        'major',
        'gpa',
        'period',
        'photo',
        'photo_position',
        'description',
        'documentations',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
