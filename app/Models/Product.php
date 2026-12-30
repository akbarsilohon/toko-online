<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model {
    use HasFactory;
    protected $table = 'products';
    protected $fillable = [
        'title',
        'slug',
        'thumbnail_id',
        'content'
    ];

    public function thumbnail(): BelongsTo {
        return $this->belongsTo(Media::class, 'thumbnail_id');
    }

    public function variants(): HasMany {
        return $this->hasMany(ProductVariant::class);
    }
}