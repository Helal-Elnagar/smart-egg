<?php

namespace Modules\Blog\Models;

use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Admin\Models\Admin;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Blog extends Model implements HasMedia
{
    use HasFactory, Searchable, InteractsWithMedia;

    protected $fillable = ['title', 'description', 'is_active', 'author_id'];

    protected array $searchableFields = ['title', 'description'];

    protected array $sortableColumns = ['id', 'title', 'is_active', 'created_at'];

    public function registerMediaConversions(Media $media = null): void
    {
        $this->addMediaConversion('thumb')
              ->width(300)
              ->height(300)
              ->sharpen(10);
              
        $this->addMediaConversion('large')
              ->width(1200)
              ->height(800)
              ->sharpen(10);
    }

    // Blog has many comments
    public function comments()
    {
        return $this->hasMany(Comment::class, 'blog_id');
    }

    // Blog has many likes
    public function likes()
    {
        return $this->hasMany(Like::class, 'blog_id');
    }

    public function author()
    {
        return $this->belongsTo(Admin::class, 'author_id');
    }
}
