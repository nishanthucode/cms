<?php
namespace App\Models;
use App\Models\Traits\BelongsToUser;
use Illuminate\Database\Eloquent\Model;

class ContactSetting extends Model
{
    use BelongsToUser;
    protected $fillable = ['user_id', 'address', 'phone_primary', 'phone_secondary', 'email_primary', 'email_secondary', 'map_embed_code'];
}
