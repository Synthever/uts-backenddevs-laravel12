<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'image',
        'price',
        'stock',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'stock' => 'integer',
    ];
    public function getImageDataUriAttribute(): string
    {
        // Image stored as pure base64, add data URI prefix for display
        return 'data:image/jpeg;base64,' . $this->image;
    }
}
