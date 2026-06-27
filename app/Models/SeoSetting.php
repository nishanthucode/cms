<?php
namespace App\Models;
use App\Models\Traits\BelongsToUser;
use Illuminate\Database\Eloquent\Model;

class SeoSetting extends Model
{
    use BelongsToUser;
    protected $fillable = ['user_id', 'page', 'meta_title', 'meta_description', 'og_title', 'og_description', 'og_image', 'slug'];
}
