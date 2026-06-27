<?php
namespace App\Models;
use App\Models\Traits\BelongsToUser;
use Illuminate\Database\Eloquent\Model;

class GalleryAlbum extends Model
{
    use BelongsToUser;
    protected $fillable = ['user_id', 'name', 'slug'];

    public function images()
    {
        return $this->hasMany(GalleryImage::class, 'album_id')->orderBy('display_order');
    }
}
