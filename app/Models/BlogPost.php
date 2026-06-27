<?php
namespace App\Models;
use App\Models\Traits\BelongsToUser;
use Illuminate\Database\Eloquent\Model;

class BlogPost extends Model
{
    use BelongsToUser;
    protected $fillable = [
        'user_id',
        'category_id',
        'author_id',
        'title',
        'slug',
        'body',
        'featured_image',
        'meta_title',
        'meta_description',
        'published_at',
        'is_published'
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function category()
    {
        return $this->belongsTo(BlogCategory::class, 'category_id');
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function tags()
    {
        return $this->belongsToMany(BlogTag::class, 'blog_post_tag', 'blog_post_id', 'blog_tag_id');
    }
}
