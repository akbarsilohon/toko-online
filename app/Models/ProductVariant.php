<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductVariant extends Model {
    use HasFactory;
    protected $table = 'product_variants';
    protected $fillable = [
        'product_id',
        'name',
        'description',
        'attributes',
        'price',
        'discon_type',
        'discount',
        'stock',
        'sold',
    ];

    protected $casts = [
        'attributes' => 'array',
        'price' => 'decimal:2',
        'discount' => 'decimal:2',
    ];

    public function product(): BelongsTo {
        return $this->belongsTo(Product::class);
    }
}