<?php

namespace Modules\Blog\Models;

use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Admin\Models\Admin;

class Blog extends Model
{
    use HasFactory, Searchable;

    protected $fillable = ['title', 'description', 'is_active', 'author_id'];

    protected array $searchableFields = ['title', 'description'];

    protected array $sortableColumns = ['id', 'title', 'is_active', 'created_at'];

    // Blog has many comments
    public function comments()
    {
        return $this->hasMany(Comment::class , 'blog_id');
    }
    

    // Blog has many likes
   public function likes()
    {
        return $this->hasMany(Like::class , 'blog_id');
    }
    

    public function author()
    {
        return $this->belongsTo(Admin::class, 'author_id');
    }
}
