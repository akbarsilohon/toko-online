<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductCategory extends Model {
    protected $table = 'product_categories';
    protected $fillable = [
        'title',
        'slug',
        'description',
        'media_id',
    ];

    public function products(): HasMany {
        return $this->hasMany(Product::class, 'category_id');
    }

    public function media(): BelongsTo {
        return $this->belongsTo(Media::class, 'media_id');
    }
}