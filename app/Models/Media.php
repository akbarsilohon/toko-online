<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Media extends Model {
    protected $table = 'media';
    protected $fillable = [
        'user_id',
        'filename',
        'alt',
        'mime_type',
        'width',
        'height',
        'size'
    ];
}