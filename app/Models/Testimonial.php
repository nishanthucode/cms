<?php
namespace App\Models;
use App\Models\Traits\BelongsToUser;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use BelongsToUser;
    protected $fillable = ['user_id', 'client_name', 'company_name', 'photo_path', 'review', 'rating', 'is_approved'];
    protected $casts = ['is_approved' => 'boolean'];
}
