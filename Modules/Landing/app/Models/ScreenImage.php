<?php

namespace Modules\Landing\App\Models;

use Illuminate\Database\Eloquent\Model;

class ScreenImage extends Model
{
    protected $table = 'landing_screen_images';

    protected $fillable = [
        'image',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    public function getImageUrlAttribute(): string
    {
        return $this->image ? asset('storage/'.$this->image) : '';
    }
}
