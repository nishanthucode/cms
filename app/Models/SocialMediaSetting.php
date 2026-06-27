<?php
namespace App\Models;
use App\Models\Traits\BelongsToUser;
use Illuminate\Database\Eloquent\Model;

class SocialMediaSetting extends Model
{
    use BelongsToUser;
    protected $fillable = ['user_id', 'facebook', 'instagram', 'linkedin', 'twitter', 'youtube', 'whatsapp'];
}
