<?php
namespace App\Models;
use App\Models\Traits\BelongsToUser;
use Illuminate\Database\Eloquent\Model;

class JobListing extends Model
{
    use BelongsToUser;
    protected $fillable = ['user_id', 'title', 'description', 'location', 'experience_required', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];

    public function applications()
    {
        return $this->hasMany(JobApplication::class);
    }
}
