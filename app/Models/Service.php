<?php
namespace App\Models;
use App\Models\Traits\BelongsToUser;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use BelongsToUser;
    protected $fillable = ['user_id', 'title', 'description', 'icon_path', 'cover_image_path', 'card_bg_color', 'slug', 'meta_title', 'meta_description', 'display_order', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];
}
