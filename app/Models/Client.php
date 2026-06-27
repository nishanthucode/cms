<?php
namespace App\Models;
use App\Models\Traits\BelongsToUser;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use BelongsToUser;
    protected $fillable = ['user_id', 'name', 'logo_path', 'website_url', 'display_order', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];
}
