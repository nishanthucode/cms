<?php

namespace App\Models;

use App\Models\Traits\BelongsToUser;
use Illuminate\Database\Eloquent\Model;

class FooterLink extends Model
{
    use BelongsToUser;

    protected $fillable = [
        'user_id', 
        'footer_category_id', 
        'label', 
        'url', 
        'display_order', 
        'is_active', 
        'open_in_new_tab'
    ];

    public function category()
    {
        return $this->belongsTo(FooterCategory::class, 'footer_category_id');
    }
}
