<?php

use App\Models\Option;
use Illuminate\Support\Facades\Cache;

if(! function_exists('get_option')){
    function get_option( $key, $default = null ){
        return Cache::remember("option_{$key}", now()->addDay(), function () use ($key, $default) {
            $option = Option::where('key', $key)->first();
            return $option ? $option->value : $default;
        });
    }
}