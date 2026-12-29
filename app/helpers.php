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


if( !function_exists('format_local_phone')){
    function format_local_phone(?string $phone): string {
        if (empty($phone)) {
            return '';
        }

        $cleaned = preg_replace('/[^0-9]/', '', $phone);
        if(preg_match('/^628[0-9]+$/', $cleaned)){
            $cleaned = '0' . substr($cleaned, 2);
        }

        elseif( preg_match('/^8[0-9]+$/', $cleaned) ){
            $cleaned = '0' . $cleaned;
        }

        return $cleaned;
    }
}