<?php
namespace App\Models;
use App\Models\Traits\BelongsToUser;
use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    use BelongsToUser;
    protected $fillable = ['user_id', 'name', 'email', 'phone', 'message', 'service_interest', 'status'];
}
