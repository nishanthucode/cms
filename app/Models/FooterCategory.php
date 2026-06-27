<?php

namespace App\Models;

use App\Models\Traits\BelongsToUser;
use Illuminate\Database\Eloquent\Model;

class FooterCategory extends Model
{
    use BelongsToUser;

    protected $fillable = ['user_id', 'name', 'display_order', 'is_active'];

    public function links()
    {
        return $this->hasMany(FooterLink::class)->orderBy('display_order');
    }
}
