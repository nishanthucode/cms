<?php
// HeroSlider.php
namespace App\Models;
use App\Models\Traits\BelongsToUser;
use Illuminate\Database\Eloquent\Model;

class HeroSlider extends Model
{
    use BelongsToUser;
    protected $fillable = ['user_id', 'title', 'subtitle', 'image_path', 'button_text', 'button_link', 'display_order', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];
}
