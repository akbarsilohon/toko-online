<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Option extends Model {
    protected $table = 'options';
    protected $fillable = ['key', 'value'];

    protected static function booted() {
        static::saved(function ($option) {
            Cache::forget("option_{$option->key}");
        });

        static::deleted(function ($option) {
            Cache::forget("option_{$option->key}");
        });
    }
}
