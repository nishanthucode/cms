<?php
namespace App\Models;
use App\Models\Traits\BelongsToUser;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use BelongsToUser;
    protected $fillable = ['user_id', 'category_id', 'name', 'description', 'specifications', 'brochure_path', 'slug', 'is_active'];
    protected $casts = ['specifications' => 'array', 'is_active' => 'boolean'];

    public function category()
    {
        return $this->belongsTo(ProductCategory::class, 'category_id');
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderBy('display_order');
    }
}
