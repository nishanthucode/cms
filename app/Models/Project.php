<?php
namespace App\Models;
use App\Models\Traits\BelongsToUser;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use BelongsToUser;
    protected $fillable = ['user_id', 'category_id', 'title', 'description', 'location', 'completion_date', 'slug', 'is_active'];
    protected $casts = ['is_active' => 'boolean', 'completion_date' => 'date'];

    public function category()
    {
        return $this->belongsTo(ProjectCategory::class, 'category_id');
    }

    public function images()
    {
        return $this->hasMany(ProjectImage::class)->orderBy('display_order');
    }
}
