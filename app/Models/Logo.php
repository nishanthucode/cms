<?php

namespace App\Models;

use App\Models\Traits\BelongsToUser;
use Illuminate\Database\Eloquent\Model;

class Logo extends Model
{
    use BelongsToUser;

    protected $fillable = [
        'user_id',
        'name',
        'logo_path',
        'alt_text',
        'display_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
