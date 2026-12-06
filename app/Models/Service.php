<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'title',
        'category',
        'suitable_for',
        'price',
        'image',
        'description',
    ];

    public function getImageUrlAttribute(): string
    {
        return $this->image
            ? asset($this->image)
            : 'https://placehold.co/600x400?text=Invishield+PPF';
    }
}
