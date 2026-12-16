<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Documentation extends Model
{
    use \App\Models\Concerns\HasUniqueSlug;

    protected $guarded = []; // Mengizinkan semua field diisi
}