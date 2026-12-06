<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $fillable = ['title', 'image', 'description'];

    public function getImageUrlAttribute(): string
    {
        return asset($this->image);
    }
}
