<?php
namespace App\Models;
use App\Models\Traits\BelongsToUser;
use Illuminate\Database\Eloquent\Model;

class AboutUs extends Model
{
    use BelongsToUser;
    protected $table = 'about_us';
    protected $fillable = ['user_id', 'description', 'image_path', 'vision', 'mission', 'founder_intro', 'hero_title', 'hero_description', 'footer_description', 'vision_image_path', 'mission_image_path'];
}
